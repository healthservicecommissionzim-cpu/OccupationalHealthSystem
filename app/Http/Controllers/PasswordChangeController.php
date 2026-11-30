<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PasswordChangeController extends Controller
{
    /**
     * Show the password change form.
     */
    public function showChangeForm()
    {
        $user = auth()->user();
        
        // If user doesn't need to change password, redirect to dashboard
        if (!$user->must_change_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.change-password');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        // Validate the request
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password', // New password must be different from current
            ],
        ], [
            'new_password.different' => 'New password must be different from your current password.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
        }

        DB::beginTransaction();
        try {
            // Update password and clear must_change_password flag
            $user->update([
                'password' => Hash::make($validated['new_password']),
                'must_change_password' => false,
                'password_changed_at' => now(),
            ]);

            DB::commit();

            // Log the password change
            \App\Services\ForensicAuditService::log([
                'action' => 'PASSWORD_CHANGED_FIRST_LOGIN',
                'resource_type' => 'User',
                'resource_path' => '/password/change',
                'auditable_type' => 'App\\Models\\User',
                'auditable_id' => $user->id,
                'affected_entity' => "{$user->name} ({$user->email})",
                'component' => 'PasswordChangeController@updatePassword',
                'http_code' => 200,
                'status' => 'SUCCESS',
                'classification' => 'SECURITY_SENSITIVE',
                'data_after' => [
                    'password_changed' => true,
                    'must_change_password' => false,
                    'changed_at' => now()->toIso8601String(),
                ],
            ]);

            Log::info('User changed password on first login', [
                'user_id' => $user->id,
                'email' => $user->email,
                'timestamp' => now(),
            ]);

            // Redirect to intended URL or dashboard
            $intendedUrl = session()->pull('url.intended', route('dashboard'));
            
            return redirect($intendedUrl)
                ->with('success', 'Password changed successfully! You can now access the system.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to change password', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Failed to change password. Please try again.'])
                ->withInput();
        }
    }
}
