<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail; // 👈 CRITICAL: This imports the real Laravel Email manager

class AuthController extends Controller
{
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        // --- NEW: Status Check ---
        if (Auth::user()->status !== 'active') {
            Auth::logout(); // Immediately log them out
            return back()->withErrors([
                'email' => 'Your account has been disabled. Please contact the administrator.',
            ])->withInput($request->only('email'));
        }
        // -------------------------

        $request->session()->regenerate();
        $userRole = Auth::user()->role ? strtolower(trim(Auth::user()->role)) : 'employee';

        // Simplified redirect logic
        return redirect("/{$userRole}/dashboard");
    }

    return redirect()->back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->only('email'));
}

    /**
     * Generate 6-Digit Code and Send a Real Local Email
     */
    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->withErrors(['forgot_email' => 'Email address not found inside system records.']);
        }

        // 1. Generate unique 6-digit confirmation string token
        $code = rand(100000, 999999);

        // 2. Save target user state properties inside application session
        session([
            'reset_code' => $code,
            'reset_email' => $request->email
        ]);

        // 3. SEND THE EMAIL: This executes the real email transmission system
        Mail::raw("Hello,\n\nYou requested a password reset for your Helpdesk Account. Your 6-digit verification code is: {$code}\n\nIf you did not request this, please ignore this email.", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Your Password Reset Verification Code');
        });

        // Redirect with success notification, hiding the code from the frontend completely!
        return redirect()->back()
            ->with('step', 'verify')
            ->with('status', 'A secure 6-digit verification code has been dispatched to your email address.');
    }

    /**
     * Match Verification Input and Update User Password
     */
    public function verifyAndUpdatePassword(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'password' => 'required|min:6',
            'email' => 'required|email'
        ]);

        $sessionCode = session('reset_code');
        $sessionEmail = session('reset_email');

        // Check if session values exist or code is wrong
        if (!$sessionCode || $request->code != $sessionCode || $request->email !== $sessionEmail) {
            return redirect()->back()
                ->with('step', 'verify')
                ->withErrors(['code' => 'Invalid or expired verification code. Please request a new one.']);
        }

        // Update database row password
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Clear verification tokens out from memory context logs
        session()->forget(['reset_code', 'reset_email']);

        return redirect('/login')->with('status', 'Your password has been securely updated! Please log in with your new password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}