@extends('layouts.app')
@section('title', 'Users')
@section('content')
<h1 class="h2 mb-3">Users</h1>
<div class="panel table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr></thead><tbody>
@foreach($users as $x)
<tr><td>{{ $x->name }}</td><td>{{ $x->email }}</td>
<td><form method="post" action="{{ route('users.update', $x) }}" class="d-flex gap-1">@csrf @method('PUT')
<select name="role" class="form-select form-select-sm" style="width:130px" aria-label="Role">@foreach(['user','organizer','admin'] as $ro)<option @selected($ro === $x->role)>{{ $ro }}</option>@endforeach</select>
<button class="btn btn-sm btn-outline-primary">Save</button></form></td>
<td>@if($x->id !== auth()->id())<form method="post" action="{{ route('users.destroy', $x) }}" onsubmit="return confirm('Delete this user and their bookings?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>@endif</td></tr>
@endforeach
</tbody></table></div>
@endsection
