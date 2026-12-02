<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\WaitlistEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    /** Public list: search by title, filter by category and date range. */
    public function index(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'cat' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]) + ['q' => '', 'cat' => 0, 'from' => '', 'to' => ''];
        $f = array_map(fn ($v) => $v ?? '', $f);

        $events = Event::query()->withSold()->withMin('ticketTypes', 'price')->with('category')
            ->filter($f)->orderBy('starts_at')->get();

        return view('events.index', ['events' => $events, 'cats' => Category::orderBy('name')->get(), 'f' => $f]);
    }

    public function show(Event $event)
    {
        $event->load('category', 'organizer');
        $user = Auth::user();
        return view('events.show', [
            'event' => $event,
            'av' => $event->availability(),
            'past' => $event->starts_at->isPast(),
            'onWaitlist' => $user && WaitlistEntry::where('event_id', $event->id)->where('user_id', $user->id)->exists(),
        ]);
    }

    /** JSON endpoint polled by the event page (live remaining seats). */
    public function availability(Event $event)
    {
        $a = $event->availability();
        return response()->json(['ok' => true, 'left' => $a['left'], 'types' => (object) $a['types']]);
    }

    public function calendar(Request $request)
    {
        $m = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('m')) ? $request->query('m') : now()->format('Y-m');
        $first = Carbon::createFromFormat('Y-m-d', $m . '-01')->startOfDay();
        $byDay = Event::whereBetween('starts_at', [$first->copy()->startOfMonth(), $first->copy()->endOfMonth()])
            ->orderBy('starts_at')->get()->groupBy(fn ($e) => $e->starts_at->day);
        return view('events.calendar', ['first' => $first, 'byDay' => $byDay]);
    }

    public function create()
    {
        return view('events.form', [
            'event' => new Event(), 'cats' => Category::orderBy('name')->get(),
            'rows' => [['id' => 0, 'name' => 'General', 'price' => '', 'quota' => ''], [], []],
        ]);
    }

    public function edit(Event $event)
    {
        $this->authorizeManage($event);
        $rows = $event->ticketTypes()->orderBy('id')->get()->map(fn ($t) => ['id' => $t->id, 'name' => $t->name, 'price' => $t->price, 'quota' => $t->quota])->all();
        return view('events.form', ['event' => $event, 'cats' => Category::orderBy('name')->get(), 'rows' => [...$rows, [], []]]);
    }

    public function store(Request $request)
    {
        return $this->persist($request, null);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeManage($event);
        return $this->persist($request, $event);
    }

    public function destroy(Event $event)
    {
        $this->authorizeManage($event);
        $this->deleteBanner($event->banner);
        $event->delete();
        return redirect()->route('dashboard')->with('success', 'Event deleted.');
    }

    private function authorizeManage(Event $event): void
    {
        abort_unless(Auth::user()->canManage($event), 403, 'You do not have permission to do that.');
    }

    private function deleteBanner(?string $name): void
    {
        if ($name) {
            File::delete(public_path('uploads/banners/' . basename($name)));
        }
    }

    /** Validates the event and its ticket-type rows, then saves everything in one transaction. */
    private function persist(Request $request, ?Event $event)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'venue' => ['required', 'string', 'min:2', 'max:120'],
            'starts_at' => array_filter(['required', 'date', $event ? null : 'after:now']),
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'price' => ['required', 'numeric', 'min:0', 'max:100000'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'category_new' => ['nullable', 'string', 'max:40'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tt_id.*' => ['nullable', 'integer'],
            'tt_name.*' => ['nullable', 'string', 'max:60'],
            'tt_price.*' => ['nullable', 'numeric', 'min:0'],
            'tt_quota.*' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ]);

        // ticket-type rows
        $errors = []; $keep = []; $remove = [];
        $names = $request->input('tt_name', []); $prices = $request->input('tt_price', []); $quotas = $request->input('tt_quota', []);
        foreach ($request->input('tt_id', []) as $i => $tid) {
            $tid = (int) $tid;
            $name = trim((string) ($names[$i] ?? ''));
            $type = $tid && $event ? TicketType::where('id', $tid)->where('event_id', $event->id)->first() : null;
            if ($tid && !$type) { $errors[] = 'Invalid ticket type.'; continue; }
            if ($name === '') {
                if ($type) { $type->hasBookings() ? $errors[] = 'A ticket type with bookings cannot be removed.' : $remove[] = $type->id; }
                continue;
            }
            if (($prices[$i] ?? '') === '' || ($quotas[$i] ?? '') === '') { $errors[] = "Ticket type \"$name\" needs a price and a quota."; continue; }
            $keep[] = ['id' => $tid, 'name' => $name, 'price' => (float) $prices[$i], 'quota' => (int) $quotas[$i]];
        }
        if (!$keep) $errors[] = 'Add at least one ticket type.';
        if ($event && !$errors) {
            $sold = $event->ticketsSold();
            if ((int) $data['capacity'] < $sold) $errors[] = "Capacity cannot be below the $sold tickets already sold.";
        }
        if ($errors) throw ValidationException::withMessages(['tickets' => $errors]);

        $banner = $event?->banner;
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $name = $file->hashName(); // random generated name
            $file->move(public_path('uploads/banners'), $name);
            $this->deleteBanner($banner);
            $banner = $name;
        }

        $saved = DB::transaction(function () use ($data, $event, $keep, $remove, $banner) {
            $categoryId = filled($data['category_new'] ?? null)
                ? Category::firstOrCreate(['name' => trim($data['category_new'])])->id
                : ($data['category_id'] ?? null);
            $fields = [
                'category_id' => $categoryId, 'title' => $data['title'], 'description' => $data['description'], 'venue' => $data['venue'],
                'starts_at' => $data['starts_at'], 'capacity' => $data['capacity'], 'price' => $data['price'], 'banner' => $banner,
            ];
            if ($event) { $event->update($fields); } else { $event = Event::create($fields + ['user_id' => Auth::id()]); }

            TicketType::whereIn('id', $remove)->where('event_id', $event->id)->delete();
            foreach ($keep as $t) {
                $values = ['name' => $t['name'], 'price' => $t['price'], 'quota' => $t['quota']];
                $t['id'] ? $event->ticketTypes()->whereKey($t['id'])->update($values) : $event->ticketTypes()->create($values);
            }
            return $event;
        });

        return redirect()->route('events.show', $saved)->with('success', 'Event saved.');
    }
}
