<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class TestPasswordReset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:password-reset {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test password reset email functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing password reset for: {$email}");
        
        // Check if user exists
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User not found with email: {$email}");
            return 1;
        }
        
        $this->info("User found: {$user->name} (ID: {$user->id})");
        
        // Test basic email sending
        $this->info("\n--- Testing basic email functionality ---");
        try {
            Mail::raw('This is a test email from HSC-OHS', function ($message) use ($email) {
                $message->to($email)
                        ->subject('HSC-OHS Test Email');
            });
            $this->info("✓ Basic test email sent successfully");
        } catch (\Exception $e) {
            $this->error("✗ Failed to send basic email: " . $e->getMessage());
            return 1;
        }
        
        // Test password reset
        $this->info("\n--- Testing password reset email ---");
        try {
            $status = Password::sendResetLink(['email' => $email]);
            
            if ($status === Password::RESET_LINK_SENT) {
                $this->info("✓ Password reset email sent successfully");
                $this->info("Status: " . $status);
            } else {
                $this->error("✗ Password reset failed");
                $this->error("Status: " . $status);
                $this->error("Message: " . __($status));
            }
        } catch (\Exception $e) {
            $this->error("✗ Exception occurred: " . $e->getMessage());
            $this->error("Trace: " . $e->getTraceAsString());
            return 1;
        }
        
        // Check password_reset_tokens table
        $this->info("\n--- Checking password_reset_tokens table ---");
        $tokens = \DB::table('password_reset_tokens')
            ->where('email', $email)
            ->orderBy('created_at', 'desc')
            ->first();
            
        if ($tokens) {
            $this->info("✓ Token found in database");
            $this->info("Created at: " . $tokens->created_at);
        } else {
            $this->warn("No tokens found in database");
        }
        
        $this->info("\n✓ Test completed. Check the email inbox for: {$email}");
        
        return 0;
    }
}
