@extends('layouts.app')
@section('title', 'My bookings')
@section('content')
<h1 class="h2 mb-3">My bookings</h1>
@forelse($bookings as $b)
<div class="panel mb-3 d-flex flex-wrap justify-content-between gap-3">
<div><h2 class="h5 mb-1"><a href="{{ route('events.show', $b->event_id) }}">{{ $b->event->title }}</a>
@if($b->status === 'cancelled')<span class="badge text-bg-secondary">Cancelled</span>@endif</h2>
<div class="small">{{ $b->event->starts_at->format('D j M Y, g:i A') }}, {{ $b->event->venue }}</div>
<div class="small text-secondary">@foreach($b->items as $i){{ $i->qty }} x {{ $i->ticketType->name }}&nbsp; @endforeach</div>
<div class="small">Reference <strong>{{ $b->reference }}</strong>, total ${{ number_format($b->total, 2) }}</div></div>
<div class="d-flex gap-2 align-items-start">
@if($b->status === 'confirmed')
<a class="btn btn-sm btn-outline-primary" href="{{ route('tickets.show', $b->reference) }}">Ticket</a>
@if($b->event->starts_at->isFuture())
<form method="post" action="{{ route('bookings.cancel', $b) }}" onsubmit="return confirm('Cancel this booking?')">@csrf<button class="btn btn-sm btn-outline-danger">Cancel</button></form>
@endif @endif</div></div>
@empty
<div class="panel text-secondary">No bookings yet. <a href="{{ route('events.index') }}">Browse events</a>.</div>
@endforelse
@endsection
