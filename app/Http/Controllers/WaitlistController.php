<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\WaitlistEntry;
use Illuminate\Http\Request;

class WaitlistController extends Controller
{
    /** AJAX: join the waitlist for a sold-out event. */
    public function store(Request $request, Event $event)
    {
        if ($event->availability()['left'] > 0) {
            return response()->json(['ok' => false, 'error' => 'Seats are available. Reload and book.'], 422);
        }
        WaitlistEntry::firstOrCreate(['event_id' => $event->id, 'user_id' => $request->user()->id]);
        return response()->json(['ok' => true]);
    }
}
