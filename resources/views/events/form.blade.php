@extends('layouts.app')
@section('title', $event->exists ? 'Edit event' : 'New event')
@section('content')
@php
  $tts = old('tt_id') !== null
    ? collect(old('tt_id'))->map(fn ($id, $i) => ['id' => $id, 'name' => old("tt_name.$i"), 'price' => old("tt_price.$i"), 'quota' => old("tt_quota.$i")])->all()
    : $rows;
  $when = old('starts_at', $event->starts_at?->format('Y-m-d\TH:i'));
@endphp
<h1 class="h2 mb-3">{{ $event->exists ? 'Edit event' : 'Publish an event' }}</h1>
@include('partials.errors')
<form method="post" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}" enctype="multipart/form-data" class="panel row g-3">
@csrf @if($event->exists) @method('PUT') @endif
<div class="col-12"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="120" required value="{{ old('title', $event->title) }}"></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" required>{{ old('description', $event->description) }}</textarea></div>
<div class="col-md-4"><label class="form-label">Date and time</label><input type="datetime-local" class="form-control" name="starts_at" required value="{{ $when }}"></div>
<div class="col-md-8"><label class="form-label">Venue</label><input class="form-control" name="venue" maxlength="120" required value="{{ old('venue', $event->venue) }}"></div>
<div class="col-md-4"><label class="form-label">Total capacity</label><input type="number" min="1" class="form-control" name="capacity" required value="{{ old('capacity', $event->capacity) }}"></div>
<div class="col-md-4"><label class="form-label">Base price (USD)</label><input type="number" min="0" step="0.01" class="form-control" name="price" required value="{{ old('price', $event->price) }}"></div>
<div class="col-md-4"><label class="form-label">Category</label>
<select class="form-select" name="category_id"><option value="">None</option>
@foreach($cats as $c)<option value="{{ $c->id }}" @selected((int) old('category_id', $event->category_id) === $c->id)>{{ $c->name }}</option>@endforeach</select>
<input class="form-control mt-1" name="category_new" maxlength="40" placeholder="...or add a new category" value="{{ old('category_new') }}"></div>
<div class="col-12"><label class="form-label">Banner image (JPG, PNG or WebP, up to 2 MB)</label><input type="file" class="form-control" name="banner" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-12"><label class="form-label">Ticket types</label>
@foreach($tts as $t)
<div class="row g-2 mb-2"><input type="hidden" name="tt_id[]" value="{{ (int) ($t['id'] ?? 0) }}">
<div class="col-6"><input class="form-control" name="tt_name[]" maxlength="60" placeholder="Name (e.g. VIP)" value="{{ $t['name'] ?? '' }}"></div>
<div class="col-3"><input type="number" step="0.01" min="0" class="form-control" name="tt_price[]" placeholder="Price" value="{{ $t['price'] ?? '' }}"></div>
<div class="col-3"><input type="number" min="1" class="form-control" name="tt_quota[]" placeholder="Quota" value="{{ $t['quota'] ?? '' }}"></div></div>
@endforeach
<div class="form-text">Empty a row's name to remove that type (only if nobody booked it). Each type's quota is also capped by the total capacity.</div></div>
<div class="col-12"><button class="btn btn-primary">Save event</button> <a class="btn btn-link" href="{{ route('dashboard') }}">Cancel</a></div>
</form>
@endsection
