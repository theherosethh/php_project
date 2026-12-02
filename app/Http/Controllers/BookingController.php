<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use RuntimeException;

class BookingController extends Controller
{
    /** "My bookings": a user only ever sees their own. */
    public function mine(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['event', 'items.ticketType'])->latest('id')->get();
        return view('bookings.mine', ['bookings' => $bookings]);
    }

    /** AJAX: reserve tickets, answer with JSON. */
    public function store(Request $request, BookingService $service)
    {
        $request->validate(['event_id' => ['required', 'integer'], 'qty' => ['required', 'array']]);
        try {
            $booking = $service->book($request->user(), (int) $request->input('event_id'), $request->input('qty'));
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }
        return response()->json([
            'ok' => true, 'reference' => $booking->reference, 'total' => (float) $booking->total, 'count' => (int) $booking->items->sum('qty'),
        ]);
    }

    public function ticket(Request $request, string $reference)
    {
        $booking = Booking::with(['event', 'user', 'items.ticketType'])->where('reference', strtoupper($reference))->firstOrFail();
        abort_unless($booking->user_id === $request->user()->id || $request->user()->canManage($booking->event), 403, 'You do not have permission to do that.');
        return view('bookings.ticket', ['booking' => $booking]);
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = $request->user();
        $mine = $booking->user_id === $user->id;
        abort_unless($mine || $user->canManage($booking->event), 403, 'You do not have permission to do that.');
        $booking->update(['status' => 'cancelled']);
        return ($mine ? redirect()->route('bookings.mine') : redirect()->route('events.bookings', $booking->event_id))->with('success', 'Booking cancelled.');
    }
}
