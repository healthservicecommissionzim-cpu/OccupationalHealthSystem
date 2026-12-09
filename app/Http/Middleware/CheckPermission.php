<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  The permission slug to check
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // Get authenticated user
        $user = auth()->user();

        // Redirect unauthenticated users to login
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'You must be logged in to access this resource.');
        }

        // Check if user has the required permission
        // NOTE: Removed super_admin bypass to enforce granular permission control
        // Even super admins must have specific permissions granted to their role
        if ($user->hasPermission($permission)) {
            return $next($request);
        }

        // User doesn't have permission - return 403 error with user-friendly message
        $permissionNames = [
            // User Management Permissions
            'view_users' => 'View Users (access user profiles and information)',
            'manage_users' => 'Manage Users (create, edit, and update user accounts)',
            'approve_users' => 'Approve Users (approve or reject user applications)',
            'assign_roles' => 'Assign Roles (grant roles to users)',
            
            // Incident Permissions
            'view_incidents' => 'View Incidents (access incident reports)',
            'create_incidents' => 'Create Incidents (submit new incident reports)',
            'edit_incidents' => 'Edit Incidents (modify incident reports)',
            'approve_incidents' => 'Approve Incidents (review and approve reports)',
            'delete_incidents' => 'Delete Incidents (remove incident reports)',
            'manage_incidents' => 'Manage Incidents (verify incidents and witness statements)',
            
            // First Aid Permissions
            'view_first_aid' => 'View First Aid Records (access first aid documentation)',
            'create_first_aid' => 'Create First Aid Records (submit first aid reports)',
            'manage_first_aid' => 'Manage First Aid Records (approve and manage first aid records)',
            
            // Report Permissions
            'view_reports' => 'View Reports (access system reports)',
            'export_reports' => 'Export Reports (download reports to file)',
            
            // Dashboard Permissions
            'view_dashboard' => 'View Dashboard (access user dashboard)',
            
            // CoS Dashboard Permissions
            'view_all_cases' => 'View All Cases (access all cases in CoS dashboard)',
            'view_timeline' => 'View Timeline (see case flow timeline)',
            'add_monitoring_note' => 'Add Monitoring Notes (add governance notes to cases)',
            'send_reminder' => 'Send Reminders (send nudge reminders to case holders)',
            'escalate_case' => 'Escalate Cases (escalate cases to next stage)',
            'run_compliance_checklist' => 'Run Compliance Checklists (evaluate compliance)',
            'generate_reports' => 'Generate Reports (create CoS reports and analytics)',
            'export_data' => 'Export Data (download data to CSV/PDF)',
            'view_audit_log' => 'View Audit Log (see case audit trails)',
            'broadcast_announcement' => 'Broadcast Announcements (create and manage announcements)',
            
            // System Permissions
            'manage_dashboard_mappings' => 'Manage Dashboard Mappings (configure role-to-dashboard mappings)',
        ];

        $friendlyName = $permissionNames[$permission] ?? "'{$permission}'";
        
        abort(403, "Your account does not have the required permission: {$friendlyName}. Please contact your system administrator if you believe this is an error.");
    }
}
