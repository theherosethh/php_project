<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Admin sees every event, an organizer only their own. Includes sold tickets and revenue per event. */
    public function index(Request $request)
    {
        $user = $request->user();
        $events = Event::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->withSold()
            ->withSum(['bookings as revenue' => fn ($q) => $q->where('status', 'confirmed')], 'total')
            ->withCount('waitlistEntries as wl')
            ->orderByDesc('starts_at')->get();

        return view('admin.dashboard', [
            'events' => $events, 'sold' => $events->sum('sold'), 'revenue' => $events->sum('revenue'),
        ]);
    }

    public function bookings(Request $request, Event $event)
    {
        abort_unless($request->user()->canManage($event), 403, 'You do not have permission to do that.');
        return view('admin.bookings', [
            'event' => $event,
            'bookings' => $event->bookings()->with(['user', 'items.ticketType'])->latest('id')->get(),
            'waitlist' => $event->waitlistEntries()->with('user')->orderBy('created_at')->get(),
        ]);
    }
}
