<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

class UserController extends Controller
{
    // ... your other existing methods ...

public function overridePassword(Request $request) 
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'new_password' => 'required|min:6'
    ]);

    $user = User::where('email', $request->email)->first();
    $user->password = Hash::make($request->new_password);
    $user->save();

    \App\Models\AuditLog::create([
        'admin_name' => \Illuminate\Support\Facades\Auth::user()->name,
        'action' => 'Password overridden',
        'target_user' => $user->email,
    ]);

    return back()->with('success', 'User password has been updated!');
}
}