<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminCreatedAccountNotification extends Notification
{
    use Queueable;

    protected $user;
    protected $role;
    protected $temporaryPassword;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, Role $role, string $temporaryPassword)
    {
        $this->user = $user;
        $this->role = $role;
        $this->temporaryPassword = $temporaryPassword;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to HSC-OHS System - Account Created')
            ->greeting('Hello ' . $this->user->name . '!')
            ->line('Your account has been created by the system administrator.')
            ->line('**Login Credentials:**')
            ->line('Email: **' . $this->user->email . '**')
            ->line('Temporary Password: **' . $this->temporaryPassword . '**')
            ->line('Role Assigned: **' . ($this->role->display_name ?? $this->role->name) . '**')
            ->line('')
            ->line('🔒 **Important Security Notice:**')
            ->line('For security reasons, you will be required to change your password on your first login.')
            ->line('Please keep this password secure and change it immediately after logging in.')
            ->line('')
            ->action('Login Now', url('/login'))
            ->line('')
            ->line('**What to do next:**')
            ->line('1. Click the "Login Now" button above')
            ->line('2. Enter your email and temporary password')
            ->line('3. You will be prompted to create a new secure password')
            ->line('4. After changing your password, you can access the system')
            ->line('')
            ->line('If you did not expect this account or have any questions, please contact the HSC-OHS support team.')
            ->salutation('Best regards, HSC-OHS Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Account created by administrator. Please login and change your password.',
            'user_id' => $this->user->id,
            'role' => $this->role->display_name ?? $this->role->name,
            'action_url' => url('/login'),
        ];
    }
}
