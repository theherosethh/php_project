@extends('layouts.app')
@section('title', 'Bookings')
@section('content')
<h1 class="h2">Bookings: {{ $event->title }}</h1>
<p><a href="{{ route('dashboard') }}">Back to dashboard</a></p>
<div class="panel table-responsive mb-4"><table class="table align-middle mb-0">
<thead><tr><th>Ref</th><th>Attendee</th><th>Tickets</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)
<tr><td>{{ $b->reference }}</td><td>{{ $b->user->name }}<br><span class="small text-secondary">{{ $b->user->email }}</span></td>
<td>@foreach($b->items as $i){{ $i->qty }} x {{ $i->ticketType->name }}<br>@endforeach</td>
<td>${{ number_format($b->total, 2) }}</td><td>{{ $b->status }}</td>
<td>@if($b->status === 'confirmed')<form method="post" action="{{ route('bookings.cancel', $b) }}" onsubmit="return confirm('Cancel this booking?')">@csrf<button class="btn btn-sm btn-outline-danger">Cancel</button></form>@endif</td></tr>
@empty
<tr><td colspan="6" class="text-secondary">No bookings yet.</td></tr>
@endforelse
</tbody></table></div>
<h2 class="h4">Waitlist ({{ $waitlist->count() }})</h2>
<div class="panel">@forelse($waitlist as $w)<div>{{ $w->user->name }} <span class="text-secondary small">{{ $w->user->email }}</span></div>@empty<span class="text-secondary">Nobody is waiting.</span>@endforelse</div>
@endsection
