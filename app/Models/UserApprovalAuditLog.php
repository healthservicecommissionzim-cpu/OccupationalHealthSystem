<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserApprovalAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'performed_at',
        'performed_by',
        'performed_by_name',
        'performed_by_email',
        'target_user_id',
        'target_user_name',
        'target_user_email',
        'action',
        'previous_status',
        'new_status',
        'reason',
        'notes',
        'ip_address',
        'user_agent',
        'previous_role',
        'new_role',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    /**
     * Get the admin who performed the action.
     */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    /**
     * Get the target user (applicant).
     */
    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    /**
     * Log a user approval action.
     */
    public static function logAction(
        User $admin,
        User $targetUser,
        string $action,
        ?string $reason = null,
        ?string $notes = null,
        ?string $previousStatus = null,
        ?string $newStatus = null,
        ?string $previousRole = null,
        ?string $newRole = null
    ): self {
        return self::create([
            'performed_at' => now(),
            'performed_by' => $admin->id,
            'performed_by_name' => $admin->name,
            'performed_by_email' => $admin->email,
            'target_user_id' => $targetUser->id,
            'target_user_name' => $targetUser->name,
            'target_user_email' => $targetUser->email,
            'action' => $action,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'reason' => $reason,
            'notes' => $notes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'previous_role' => $previousRole,
            'new_role' => $newRole,
        ]);
    }

    /**
     * Log user registration.
     */
    public static function logRegistration(User $user): self
    {
        return self::create([
            'performed_at' => now(),
            'performed_by' => null,
            'performed_by_name' => 'System',
            'performed_by_email' => 'system@hsc.org.zw',
            'target_user_id' => $user->id,
            'target_user_name' => $user->name,
            'target_user_email' => $user->email,
            'action' => 'REGISTERED',
            'previous_status' => null,
            'new_status' => 'pending',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
