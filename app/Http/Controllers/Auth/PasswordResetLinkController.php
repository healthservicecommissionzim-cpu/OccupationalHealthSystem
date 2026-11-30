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
            
            // Still show generic error for security (don't reveal if email exists)
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }
        
        Log::info('Password reset link requested', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => $request->ip(),
        ]);

        try {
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
                
                return back()->with('status', 'We have emailed your password reset link!');
            } else {
                Log::error('Password reset link failed to send', [
                    'email' => $request->email,
                    'status' => $status,
                    'message' => __($status),
                ]);
                
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
            }
        } catch (\Exception $e) {
            Log::error('Password reset exception', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Failed to send password reset email. Please contact support.']);
        }
    }
}
