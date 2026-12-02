<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BookingService
{
    /**
     * Reserve tickets. $qty maps ticket_type_id => quantity.
     * Capacity is re-checked inside a transaction with a row lock, so overbooking is rejected.
     *
     * @throws RuntimeException with a user-facing message when the booking is refused
     */
    public function book(User $user, int $eventId, array $qty): Booking
    {
        return DB::transaction(function () use ($user, $eventId, $qty) {
            $event = Event::whereKey($eventId)->lockForUpdate()->first();
            if (!$event) {
                throw new RuntimeException('Event not found.');
            }
            if ($event->starts_at->isPast()) {
                throw new RuntimeException('This event has already started.');
            }

            $av = $event->availability();
            $count = 0;
            $sum = 0.0;
            $rows = [];
            foreach ($qty as $typeId => $n) {
                $n = (int) $n;
                if ($n <= 0) {
                    continue;
                }
                if ($n > 10) {
                    throw new RuntimeException('You can book at most 10 tickets per type.');
                }
                $t = $av['types'][(int) $typeId] ?? null;
                if (!$t) {
                    throw new RuntimeException('Invalid ticket type.');
                }
                if ($n > $t['left']) {
                    throw new RuntimeException($t['left'] < 1 ? "{$t['name']} is sold out." : "Only {$t['left']} \"{$t['name']}\" ticket(s) left.");
                }
                $rows[] = ['ticket_type_id' => (int) $typeId, 'qty' => $n, 'unit_price' => $t['price']];
                $count += $n;
                $sum += $n * $t['price'];
            }
            if ($count < 1) {
                throw new RuntimeException('Choose at least one ticket.');
            }
            if ($count > $av['left']) {
                throw new RuntimeException("Only {$av['left']} seat(s) left for this event.");
            }

            $booking = Booking::create([
                'reference' => Str::upper(Str::random(8)),
                'user_id' => $user->id,
                'event_id' => $event->id,
                'total' => $sum,
            ]);
            $booking->items()->createMany($rows);
            return $booking->load('items');
        });
    }
}
