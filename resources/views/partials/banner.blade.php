@php $h = crc32($event->title) % 360; @endphp
@if($event->banner)
<img class="banner {{ $class ?? '' }}" src="{{ asset('uploads/banners/'.$event->banner) }}" alt="">
@else
<div class="banner ph {{ $class ?? '' }}" style="background:linear-gradient(135deg,hsl({{ $h }},60%,38%),hsl({{ ($h + 50) % 360 }},70%,55%))">{{ mb_substr($event->title, 0, 1) }}</div>
@endif
