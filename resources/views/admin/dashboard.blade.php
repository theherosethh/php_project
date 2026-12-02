@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
<h1 class="h2 mb-0">{{ auth()->user()->isAdmin() ? 'All events' : 'My events' }}</h1>
<a class="btn btn-primary" href="{{ route('events.create') }}">New event</a></div>
<div class="row g-3 mb-3">
<div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Events</div><div class="h3 mb-0">{{ $events->count() }}</div></div></div>
<div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Tickets sold</div><div class="h3 mb-0">{{ (int) $sold }}</div></div></div>
<div class="col-12 col-md-3"><div class="panel"><div class="small text-secondary">Revenue</div><div class="h3 mb-0">${{ number_format($revenue, 2) }}</div></div></div></div>
<div class="panel table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Event</th><th>Date</th><th>Sold</th><th>Waitlist</th><th>Revenue</th><th></th></tr></thead><tbody>
@forelse($events as $x)
<tr><td><a href="{{ route('events.show', $x) }}">{{ $x->title }}</a></td><td>{{ $x->starts_at->format('D j M Y, g:i A') }}</td>
<td>{{ (int) $x->sold }} / {{ $x->capacity }}</td><td>{{ $x->wl }}</td><td>${{ number_format($x->revenue ?? 0, 2) }}</td>
<td class="text-end text-nowrap">
<a class="btn btn-sm btn-outline-secondary" href="{{ route('events.bookings', $x) }}">Bookings</a>
<a class="btn btn-sm btn-outline-primary" href="{{ route('events.edit', $x) }}">Edit</a>
<form class="d-inline" method="post" action="{{ route('events.destroy', $x) }}" onsubmit="return confirm('Delete this event and all its bookings?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty
<tr><td colspan="6" class="text-secondary">No events yet.</td></tr>
@endforelse
</tbody></table></div>
@endsection
