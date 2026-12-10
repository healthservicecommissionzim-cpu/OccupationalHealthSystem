<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_approval_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('performed_at')->useCurrent();
            
            // Admin who performed the action
            $table->foreignId('performed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('performed_by_name'); // Store name in case user is deleted
            $table->string('performed_by_email');
            
            // Target user (applicant)
            $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('target_user_name');
            $table->string('target_user_email');
            
            // Action details
            $table->enum('action', ['APPROVED', 'REJECTED', 'SUSPENDED', 'REACTIVATED', 'ROLE_CHANGED', 'REGISTERED'])->index();
            $table->string('previous_status')->nullable();
            $table->string('new_status')->nullable();
            
            // Additional context
            $table->text('reason')->nullable(); // Rejection reason or notes
            $table->text('notes')->nullable(); // Additional remarks
            
            // Security metadata
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable(); // Browser/device info
            
            // Role change tracking
            $table->string('previous_role')->nullable();
            $table->string('new_role')->nullable();
            
            $table->timestamps();
            
            // Indexes for fast filtering
            $table->index('performed_at');
            $table->index('target_user_email');
            $table->index(['action', 'performed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_approval_audit_logs');
    }
};
