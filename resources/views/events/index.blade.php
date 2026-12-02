@extends('layouts.app')
@section('title', 'Events')
@section('content')
<h1 class="display-6 mb-3">Find something to go to</h1>
<form class="panel row g-2 mb-4" method="get" action="{{ route('events.index') }}">
<div class="col-12 col-md-4"><input class="form-control" name="q" placeholder="Search by title" aria-label="Search by title" value="{{ $f['q'] }}"></div>
<div class="col-6 col-md-2"><select class="form-select" name="cat" aria-label="Category"><option value="">All categories</option>
@foreach($cats as $c)<option value="{{ $c->id }}" @selected((int) $f['cat'] === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="col-6 col-md-2"><input type="date" class="form-control" name="from" title="From" aria-label="From date" value="{{ $f['from'] }}"></div>
<div class="col-6 col-md-2"><input type="date" class="form-control" name="to" title="To" aria-label="To date" value="{{ $f['to'] }}"></div>
<div class="col-6 col-md-2 d-flex gap-1"><button class="btn btn-primary flex-fill">Filter</button><a class="btn btn-outline-secondary" href="{{ route('events.index') }}">Clear</a></div>
</form>
@if($events->isEmpty())<div class="panel text-center text-secondary">No events match. Try a different search or date range.</div>@endif
<div class="row g-3">
@foreach($events as $ev)
@php $left = max(0, $ev->capacity - (int) $ev->sold); @endphp
<div class="col-12 col-md-6 col-lg-4"><a href="{{ route('events.show', $ev) }}" class="text-decoration-none text-reset"><div class="ticket">
@include('partials.banner', ['event' => $ev])
<div class="p-3"><div class="small text-secondary">{{ $ev->category->name ?? 'Event' }}</div><h2 class="h5 mb-1">{{ $ev->title }}</h2>
<div class="small">{{ $ev->starts_at->format('D j M Y, g:i A') }}</div><div class="small text-secondary">{{ $ev->venue }}</div></div>
<div class="stub"><strong>From ${{ number_format($ev->ticket_types_min_price ?? $ev->price, 2) }}</strong>
<span class="seats {{ $left ? '' : 'out' }}">{{ $left ? $left.' seats left' : 'Sold out' }}</span></div>
</div></a></div>
@endforeach
</div>
@endsection
