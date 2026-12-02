@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<h1 class="h2">Sign in</h1>@include('partials.errors')
<form method="post" action="{{ route('login') }}" class="panel">@csrf
<label class="form-label">Email</label><input type="email" class="form-control mb-2" name="email" required value="{{ old('email') }}">
<label class="form-label">Password</label><input type="password" class="form-control mb-3" name="password" required>
<button class="btn btn-primary w-100">Sign in</button></form>
<div class="small text-secondary mt-3">Demo: admin@example.com / Admin123!, organizer@example.com / Organizer123!, user@example.com / User123!</div>
</div></div>
@endsection
