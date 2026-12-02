@extends('layouts.app')
@section('title', 'Calendar')
@section('content')
@php $days = $first->daysInMonth; $pad = $first->dayOfWeekIso - 1; @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
<a class="btn btn-outline-primary btn-sm" href="{{ route('calendar', ['m' => $first->copy()->subMonth()->format('Y-m')]) }}">Previous</a>
<h1 class="h3 mb-0">{{ $first->format('F Y') }}</h1>
<a class="btn btn-outline-primary btn-sm" href="{{ route('calendar', ['m' => $first->copy()->addMonth()->format('Y-m')]) }}">Next</a></div>
<div class="cal">
@foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dn)<div class="h">{{ $dn }}</div>@endforeach
@for($i = 0; $i < $pad; $i++)<div class="empty"></div>@endfor
@for($d = 1; $d <= $days; $d++)
<div><span class="text-secondary">{{ $d }}</span>
@foreach($byDay[$d] ?? [] as $x)<a href="{{ route('events.show', $x) }}">{{ $x->title }}</a>@endforeach</div>
@endfor
</div>
@endsection
