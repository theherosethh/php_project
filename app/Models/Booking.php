<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['reference', 'user_id', 'event_id', 'total', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    /** The many-to-many link: bookings <-> ticket types through booking_items. */
    public function ticketTypes()
    {
        return $this->belongsToMany(TicketType::class, 'booking_items')->withPivot('qty', 'unit_price');
    }
}
