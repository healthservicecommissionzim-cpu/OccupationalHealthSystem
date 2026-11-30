<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password request view.
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            Log::warning('Password reset attempted for non-existent email', [
                'email' => $request->email,
                'ip_address' => $request->ip(),
            ]);
        } else {
            Log::info('Password reset link requested', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
            ]);
        }

        // Send password reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Log the result
        if ($status === Password::RESET_LINK_SENT) {
            Log::info('Password reset link sent successfully', [
                'email' => $request->email,
                'status' => $status,
            ]);
        } else {
            Log::error('Password reset link failed to send', [
                'email' => $request->email,
                'status' => $status,
                'message' => __($status),
            ]);
        }

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
