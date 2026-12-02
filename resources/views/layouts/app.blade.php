<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Events') | Doorlist</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-md nav-top"><div class="container">
<a class="navbar-brand brand" href="{{ route('events.index') }}">Door<b>list</b></a>
<button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nv" aria-label="Menu"><span class="navbar-toggler-icon" style="filter:invert(1)"></span></button>
<div class="collapse navbar-collapse" id="nv"><ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}">Events</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('calendar') }}">Calendar</a></li>
@auth
<li class="nav-item"><a class="nav-link" href="{{ route('bookings.mine') }}">My bookings</a></li>
@if(in_array(auth()->user()->role, ['admin','organizer']))<li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>@endif
@if(auth()->user()->isAdmin())<li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>@endif
@endauth
</ul><ul class="navbar-nav align-items-md-center">
@auth
<li class="nav-item text-light small me-md-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</li>
<li class="nav-item"><form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Sign out</button></form></li>
@else
<li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign in</a></li>
<li class="nav-item"><a class="btn btn-sm btn-warning" href="{{ route('register') }}">Create account</a></li>
@endauth
</ul></div></div></nav>
<main class="container py-4">
@foreach(['success','info','warning','danger'] as $k)
@if(session($k))<div class="alert alert-{{ $k }} alert-dismissible">{{ session($k) }}<button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
@endforeach
@yield('content')
</main>
<footer class="container py-4 text-secondary small">Doorlist, a demo event booking system (Laravel).</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
