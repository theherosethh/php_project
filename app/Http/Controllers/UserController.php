<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('id')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(['user', 'organizer', 'admin'])]]);
        if ($user->id === $request->user()->id) {
            return back()->with('danger', 'You cannot change your own role.');
        }
        $user->update(['role' => $data['role']]);
        return back()->with('success', 'Role updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('danger', 'You cannot delete yourself.');
        }
        foreach ($user->events()->whereNotNull('banner')->pluck('banner') as $banner) {
            File::delete(public_path('uploads/banners/' . basename($banner)));
        }
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
