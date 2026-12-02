@extends('layouts.app')
@section('title', 'Ticket '.$booking->reference)
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="ticket">
<div class="p-4 text-center">
<h1 class="h3">{{ $booking->event->title }}</h1><div>{{ $booking->event->starts_at->format('D j M Y, g:i A') }}</div><div class="text-secondary mb-3">{{ $booking->event->venue }}</div>
<div id="qr" class="d-inline-block p-2 bg-white" data-ref="{{ $booking->reference }}"></div>
<div class="fs-4 fw-bold mt-2">{{ $booking->reference }}</div>
@if($booking->status !== 'confirmed')<div class="badge text-bg-secondary">Cancelled</div>@endif</div>
<div class="stub"><span>{{ $booking->user->name }}</span><span>@foreach($booking->items as $i){{ $i->qty }} x {{ $i->ticketType->name }} @endforeach</span></div>
</div></div></div>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="{{ asset('js/ticket.js') }}"></script>
@endpush
