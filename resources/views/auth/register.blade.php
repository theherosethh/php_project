@extends('layouts.app')
@section('title', 'Create account')
@section('content')
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<h1 class="h2">Create account</h1>@include('partials.errors')
<form method="post" action="{{ route('register') }}" class="panel">@csrf
<label class="form-label">Name</label><input class="form-control mb-2" name="name" required value="{{ old('name') }}">
<label class="form-label">Email</label><input type="email" class="form-control mb-2" name="email" required value="{{ old('email') }}">
<label class="form-label">Password</label><input type="password" class="form-control mb-2" name="password" minlength="8" required>
<label class="form-label">Repeat password</label><input type="password" class="form-control mb-2" name="password_confirmation" required>
<label class="form-label">I want to</label><select class="form-select mb-3" name="role"><option value="user">Book tickets</option><option value="organizer" @selected(old('role') === 'organizer')>Publish events</option></select>
<button class="btn btn-primary w-100">Create account</button></form>
</div></div>
@endsection
