@extends('layouts.app')
@section('title', $event->title)
@section('content')
<div class="row g-4" id="event-root" data-availability="{{ route('events.availability', $event) }}" data-book="{{ route('bookings.store') }}" data-waitlist="{{ route('waitlist.store', $event) }}">
<div class="col-lg-8">@include('partials.banner', ['event' => $event, 'class' => 'big'])
<h1 class="mt-3">{{ $event->title }}</h1>
<p class="text-secondary">{{ $event->category->name ?? 'Event' }}, organised by {{ $event->organizer->name }}</p>
<p style="white-space:pre-line">{{ $event->description }}</p>
@auth @if(auth()->user()->canManage($event))
<a class="btn btn-sm btn-outline-primary" href="{{ route('events.edit', $event) }}">Edit</a>
<a class="btn btn-sm btn-outline-secondary" href="{{ route('events.bookings', $event) }}">Bookings</a>
@endif @endauth</div>

<div class="col-lg-4"><div class="panel">
<div class="mb-2"><strong>{{ $event->starts_at->format('D j M Y, g:i A') }}</strong><br>{{ $event->venue }}</div>
<div class="mb-3"><span class="seats"><span id="left">{{ $av['left'] }}</span> of {{ $event->capacity }} seats left</span></div>

@if($past)
<div class="alert alert-secondary mb-0">This event has already started.</div>
@elseif(!auth()->check())
<a class="btn btn-primary w-100" href="{{ route('login') }}">Sign in to book</a>
@else
<form id="book">@csrf<input type="hidden" name="event_id" value="{{ $event->id }}">
@foreach($av['types'] as $tid => $t)
<div class="d-flex align-items-center justify-content-between mb-2 gap-2">
<div><div class="fw-semibold">{{ $t['name'] }} <span class="text-secondary">${{ number_format($t['price'], 2) }}</span></div>
<div class="small text-secondary" id="tl{{ $tid }}">{{ $t['left'] < 1 ? 'Sold out' : $t['left'].' left' }}</div></div>
<input type="number" class="form-control" style="width:80px" min="0" max="{{ min(10, $t['left']) }}" value="0" name="qty[{{ $tid }}]"
 aria-label="Quantity of {{ $t['name'] }}" data-type="{{ $tid }}" data-price="{{ $t['price'] }}" @disabled($t['left'] < 1)>
</div>
@endforeach
<div class="d-flex justify-content-between my-3"><span>Total</span><strong id="tot">$0.00 for 0 tickets</strong></div>
<button class="btn btn-primary w-100" id="submit" @disabled($av['left'] < 1)>Book tickets</button>
<div id="msg" class="mt-3" aria-live="polite"></div>
</form>
<div id="soldout" class="mt-3 {{ $av['left'] > 0 ? 'd-none' : '' }}">
<div class="alert alert-warning">This event is sold out.</div>
<button class="btn btn-outline-primary w-100" id="wl" @disabled($onWaitlist)>{{ $onWaitlist ? 'You are on the waitlist' : 'Join the waitlist' }}</button></div>
@endif
</div></div></div>
@endsection
@push('scripts')<script src="{{ asset('js/event.js') }}"></script>@endpush
