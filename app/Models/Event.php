<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Event extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'starts_at', 'venue', 'capacity', 'price', 'banner'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'price' => 'float', 'capacity' => 'integer'];
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function waitlistEntries()
    {
        return $this->hasMany(WaitlistEntry::class);
    }

    /** Search by title, filter by category and date range. Upcoming events only unless a start date is given. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        $q->when($f['from'], fn ($q, $v) => $q->where('starts_at', '>=', Carbon::parse($v)->startOfDay()), fn ($q) => $q->where('starts_at', '>=', now()));
        $q->when($f['to'], fn ($q, $v) => $q->where('starts_at', '<', Carbon::parse($v)->addDay()->startOfDay()));
        $q->when($f['q'], fn ($q, $v) => $q->where('title', 'like', '%' . $v . '%'));
        $q->when($f['cat'], fn ($q, $v) => $q->where('category_id', $v));
        return $q;
    }

    /** Adds a "sold" column (confirmed tickets) to each row. */
    public function scopeWithSold(Builder $q): Builder
    {
        return $q->addSelect(['events.*', 'sold' => DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->selectRaw('COALESCE(SUM(booking_items.qty), 0)')
            ->where('bookings.status', 'confirmed')
            ->whereColumn('bookings.event_id', 'events.id')]);
    }

    private function soldBase()
    {
        return DB::table('booking_items')
            ->join('bookings', 'bookings.id', '=', 'booking_items.booking_id')
            ->where('bookings.status', 'confirmed');
    }

    public function ticketsSold(): int
    {
        return (int) $this->soldBase()->where('bookings.event_id', $this->id)->sum('booking_items.qty');
    }

    /** Remaining seats overall and per ticket type (a type is also capped by the seats left for the event). */
    public function availability(): array
    {
        $sold = $this->ticketsSold();
        $left = max(0, $this->capacity - $sold);
        $types = [];
        foreach ($this->ticketTypes()->orderBy('price')->orderBy('id')->get() as $t) {
            $s = (int) $this->soldBase()->where('booking_items.ticket_type_id', $t->id)->sum('booking_items.qty');
            $types[$t->id] = ['name' => $t->name, 'price' => (float) $t->price, 'left' => max(0, min($t->quota - $s, $left))];
        }
        return ['left' => $left, 'sold' => $sold, 'types' => $types];
    }
}
