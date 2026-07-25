<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users']);

        $user = User::where('email', $request->email)->first();

        // Delete any existing tokens
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        // Create new token
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email'      => $user->email,
            'token'      => Hash::make($token),
            'created_at' => now(),
        ]);

        // Send email
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
        Mail::send(new ResetPasswordMail($resetUrl, $user->name));

        return back()->with('status', 'Password reset link sent to your email!');
    }

    public function showReset($token, Request $request)
    {
        $email = $request->email;

        // Verify token exists
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetRecord) {
            return redirect()->route('password.forgot')->withErrors(['token' => 'Invalid reset link.']);
        }

        // Check if token is expired (1 hour)
        if ($resetRecord->created_at < now()->subHour()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.forgot')->withErrors(['token' => 'Reset link has expired.']);
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email'                 => 'required|email|exists:users',
            'token'                 => 'required',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        // Verify token
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (!$resetRecord || !Hash::check($validated['token'], $resetRecord->token)) {
            return back()->withErrors(['token' => 'Invalid reset link.']);
        }

        // Check expiration
        if ($resetRecord->created_at < now()->subHour()) {
            DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();
            return back()->withErrors(['token' => 'Reset link has expired.']);
        }

        // Update password
        $user = User::where('email', $validated['email'])->first();
        $user->update(['password' => Hash::make($validated['password'])]);

        // Delete token
        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')->with('status', 'Password reset successfully! Please login with your new password.');
    }
}
