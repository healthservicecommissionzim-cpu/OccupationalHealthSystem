<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class CheckMailConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:mail-config';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check mail configuration settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("=== Mail Configuration ===\n");
        
        $configs = [
            'mail.default' => Config::get('mail.default'),
            'mail.mailers.smtp.transport' => Config::get('mail.mailers.smtp.transport'),
            'mail.mailers.smtp.host' => Config::get('mail.mailers.smtp.host'),
            'mail.mailers.smtp.port' => Config::get('mail.mailers.smtp.port'),
            'mail.mailers.smtp.encryption' => Config::get('mail.mailers.smtp.encryption'),
            'mail.mailers.smtp.username' => Config::get('mail.mailers.smtp.username'),
            'mail.mailers.smtp.password' => Config::get('mail.mailers.smtp.password') ? '***SET***' : 'NOT SET',
            'mail.from.address' => Config::get('mail.from.address'),
            'mail.from.name' => Config::get('mail.from.name'),
        ];
        
        foreach ($configs as $key => $value) {
            $this->line("{$key}: " . ($value ?? 'NULL'));
        }
        
        $this->info("\n=== Environment Variables ===\n");
        
        $envVars = [
            'MAIL_MAILER' => env('MAIL_MAILER'),
            'MAIL_HOST' => env('MAIL_HOST'),
            'MAIL_PORT' => env('MAIL_PORT'),
            'MAIL_USERNAME' => env('MAIL_USERNAME'),
            'MAIL_PASSWORD' => env('MAIL_PASSWORD') ? '***SET***' : 'NOT SET',
            'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
            'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS'),
            'MAIL_FROM_NAME' => env('MAIL_FROM_NAME'),
        ];
        
        foreach ($envVars as $key => $value) {
            $this->line("{$key}: " . ($value ?? 'NULL'));
        }
        
        $this->info("\n=== Recommendations ===\n");
        
        // Check for common issues
        if (Config::get('mail.mailers.smtp.port') == 465 && Config::get('mail.mailers.smtp.encryption') != 'ssl') {
            $this->warn("⚠ Port 465 should use 'ssl' encryption");
        }
        
        if (Config::get('mail.mailers.smtp.port') == 587 && Config::get('mail.mailers.smtp.encryption') != 'tls') {
            $this->warn("⚠ Port 587 should use 'tls' encryption");
        }
        
        if (!Config::get('mail.mailers.smtp.password')) {
            $this->error("✗ MAIL_PASSWORD is not set!");
        } else {
            $this->info("✓ MAIL_PASSWORD is set");
        }
        
        if (!Config::get('mail.from.address')) {
            $this->error("✗ MAIL_FROM_ADDRESS is not set!");
        } else {
            $this->info("✓ MAIL_FROM_ADDRESS is set");
        }
        
        return 0;
    }
}
