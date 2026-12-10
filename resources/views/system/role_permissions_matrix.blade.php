<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Permission Matrix · System Configuration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Inter, 'Segoe UI', Arial, sans-serif; background: #f7f9fb; padding: 15px; min-height: 100vh; }
        .container { max-width: 100%; margin: 0 auto; padding: 0 10px; }
        
        /* Header */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 20px 24px; background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .head { display: flex; gap: 12px; align-items: center; }
        .icon { width: 40px; height: 40px; border-radius: 10px; background: #e8f5f1; color: #10b981; display: grid; place-items: center; font-size: 18px; }
        .title { margin: 0; color: #1f2937; font-size: 20px; font-weight: 700; }
        .sub { margin-top: 2px; color: #6b7280; font-size: 12px; }
        .back { padding: 8px 14px; border: 1px solid #d1d5db; border-radius: 7px; background: white; color: #374151; font-weight: 600; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f9fafb; border-color: #9ca3af; }
        
        /* Info Banner */
        .info-banner { background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%); border: 1px solid #fdba74; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px; }
        .info-banner i { color: #ea580c; font-size: 16px; margin-top: 2px; }
        .info-banner p { margin: 0; font-size: 12px; color: #9a3412; line-height: 1.6; }
        
        /* Matrix Card */
        .matrix-card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
        .matrix-header { padding: 18px 24px; border-bottom: 2px solid #e5e7eb; background: #f9fafb; display: flex; justify-content: space-between; align-items: center; }
        .matrix-title { display: flex; align-items: center; gap: 10px; color: #111827; font-size: 14px; font-weight: 700; }
        .save-all-btn { padding: 9px 16px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; font-size: 12px; font-weight: 650; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 7px; }
        .save-all-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4); }
        .save-all-btn:active { transform: translateY(0); }
        
        /* Matrix Table */
        .matrix-wrapper { overflow-x: auto; }
        .matrix-table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .matrix-table thead { background: #f9fafb; position: sticky; top: 0; z-index: 10; }
        .matrix-table th { padding: 8px 10px; font-size: 10px; font-weight: 700; color: #6b7280; text-transform: uppercase; border-bottom: 2px solid #e5e7eb; white-space: nowrap; letter-spacing: 0.03em; }
        .matrix-table th:first-child { text-align: left; padding-left: 20px; min-width: 200px; }
        .matrix-table th.role-col { text-align: center; background: white; border-left: 1px solid #e5e7eb; min-width: 85px; padding: 8px 6px; }
        
        .matrix-table tbody tr { transition: background-color 0.15s ease; }
        .matrix-table tbody tr:hover { background: #f9fafb; }
        .matrix-table tbody tr:nth-child(even) { background: #fafbfc; }
        .matrix-table tbody tr:nth-child(even):hover { background: #f3f4f6; }
        
        .matrix-table td { padding: 8px 10px; border-bottom: 1px solid #f3f4f6; }
        .matrix-table td:first-child { padding-left: 20px; font-size: 12px; color: #374151; font-weight: 500; }
        .matrix-table td.checkbox-cell { text-align: center; border-left: 1px solid #f3f4f6; padding: 8px 6px; }
        
        .matrix-table td i.fa-check { color: #10b981; font-size: 11px; opacity: 0.5; }
        
        /* Checkbox Styling */
        .perm-checkbox { width: 16px; height: 16px; cursor: pointer; accent-color: #10b981; border: 2px solid #d1d5db; border-radius: 4px; }
        .perm-checkbox:checked { background: #10b981; border-color: #10b981; }
        .perm-checkbox:hover { border-color: #10b981; }
        
        /* Loading State */
        .loading-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); z-index: 9999; justify-content: center; align-items: center; }
        .loading-overlay.show { display: flex; }
        .spinner { width: 40px; height: 40px; border: 4px solid #e5e7eb; border-top-color: #10b981; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Success Toast */
        .toast { position: fixed; top: 20px; right: 20px; background: white; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); padding: 16px 20px; display: none; align-items: center; gap: 12px; z-index: 10000; min-width: 300px; border-left: 4px solid #10b981; animation: slideIn 0.3s ease; }
        .toast.show { display: flex; }
        .toast.success { border-left-color: #10b981; }
        .toast.error { border-left-color: #ef4444; }
        .toast i { font-size: 18px; }
        .toast.success i { color: #10b981; }
        .toast.error i { color: #ef4444; }
        .toast-content { flex: 1; }
        .toast-title { font-size: 13px; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .toast-message { font-size: 12px; color: #6b7280; }
        
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
        
        /* Responsive */
        @media (max-width: 900px) {
            body { padding: 15px 10px; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; padding: 16px; }
            .matrix-header { flex-direction: column; align-items: flex-start; gap: 10px; }
            .save-all-btn { width: 100%; justify-content: center; }
        }
        
        /* Column highlights on hover */
        .matrix-table th.role-col:hover,
        .matrix-table td.checkbox-cell:hover { background: #f0fdf4; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-table-cells"></i></div>
                <div>
                    <h1 class="title">Permission Matrix</h1>
                    <div class="sub">Manage permissions across all roles in one view</div>
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="{{ route('system.user_permissions') }}" class="back" style="background: #6366f1; color: white; border-color: #6366f1;">
                    <i class="fa-solid fa-user-gear"></i> Manage Individual Users
                </a>
                <a href="{{ route('system.roles') }}" class="back">
                    <i class="fa-solid fa-arrow-left"></i> Back to Roles
                </a>
            </div>
        </div>

        <!-- Info Banner -->
        <div class="info-banner">
            <i class="fa-solid fa-circle-info"></i>
            <p>
                Check or uncheck permissions for each role. Click <strong>"Save All Changes"</strong> to apply updates. 
                Changes are saved in real-time for immediate effect across the system.
            </p>
        </div>

        <!-- Matrix Table -->
        <div class="matrix-card">
            <div class="matrix-header">
                <div class="matrix-title">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Permissions × Roles Matrix</span>
                    <span style="background: #e5e7eb; color: #6b7280; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                        {{ count($permissions) }} permissions • {{ count($roles) }} roles
                    </span>
                </div>
                <button class="save-all-btn" onclick="saveAllChanges()">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save All Changes</span>
                </button>
            </div>

            <div class="matrix-wrapper">
                <table class="matrix-table">
                    <thead>
                        <tr>
                            <th>Permission</th>
                            @foreach($roles as $role)
                                <th class="role-col" title="{{ $role->description ?? $role->name }}">
                                    {{ $role->display_name ?? $role->name }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $permission)
                            <tr>
                                <td>
                                    <i class="fa-check"></i>
                                    {{ $permission->name }}
                                </td>
                                @foreach($roles as $role)
                                    @php
                                        $hasPermission = in_array($permission->id, $rolePermissions[$role->id]['permissions'] ?? []);
                                    @endphp
                                    <td class="checkbox-cell">
                                        <input 
                                            type="checkbox" 
                                            class="perm-checkbox"
                                            data-role-id="{{ $role->id }}"
                                            data-permission-id="{{ $permission->id }}"
                                            data-role-name="{{ $role->name }}"
                                            data-permission-name="{{ $permission->name }}"
                                            {{ $hasPermission ? 'checked' : '' }}
                                            onchange="trackChange(this)"
                                        />
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Info Text -->
        <div style="text-align: center; padding: 20px 0; color: #6b7280; font-size: 13px; font-weight: 500;">
            <i class="fa-solid fa-shield-halved" style="color: #10b981; margin-right: 8px;"></i>
            Managing <strong style="color: #374151;">{{ $permissions->count() }}</strong> permissions across <strong style="color: #374151;">{{ $roles->count() }}</strong> roles — Changes apply instantly to all users in the system
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fa-solid fa-check-circle"></i>
        <div class="toast-content">
            <div class="toast-title" id="toastTitle">Success</div>
            <div class="toast-message" id="toastMessage">Changes saved successfully</div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const changes = new Map(); // Track pending changes

        function trackChange(checkbox) {
            const roleId = checkbox.getAttribute('data-role-id');
            const permissionId = checkbox.getAttribute('data-permission-id');
            const key = `${roleId}-${permissionId}`;
            
            changes.set(key, {
                roleId: roleId,
                permissionId: permissionId,
                checked: checkbox.checked,
                roleName: checkbox.getAttribute('data-role-name'),
                permissionName: checkbox.getAttribute('data-permission-name')
            });
        }

        function saveAllChanges() {
            if (changes.size === 0) {
                showToast('No Changes', 'No changes to save', 'error');
                return;
            }

            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.classList.add('show');

            // Build permissions map for each role
            const rolePermissionsMap = {};
            
            // Get all checkboxes and group by role
            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                const roleId = cb.getAttribute('data-role-id');
                if (!rolePermissionsMap[roleId]) {
                    rolePermissionsMap[roleId] = [];
                }
                if (cb.checked) {
                    rolePermissionsMap[roleId].push(parseInt(cb.getAttribute('data-permission-id')));
                }
            });

            // Send update requests for affected roles
            const affectedRoles = new Set();
            changes.forEach(change => affectedRoles.add(change.roleId));

            const updatePromises = Array.from(affectedRoles).map(roleId => {
                return fetch('/system/role-permissions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        role_id: parseInt(roleId),
                        permission_ids: rolePermissionsMap[roleId] || []
                    })
                });
            });

            Promise.all(updatePromises)
                .then(responses => Promise.all(responses.map(r => r.json())))
                .then(results => {
                    loadingOverlay.classList.remove('show');
                    
                    const allSuccess = results.every(r => r.success);
                    if (allSuccess) {
                        changes.clear();
                        showToast(
                            'Success!', 
                            `Updated permissions for ${affectedRoles.size} role(s)`,
                            'success'
                        );
                    } else {
                        showToast(
                            'Error',
                            'Some updates failed. Please try again.',
                            'error'
                        );
                    }
                })
                .catch(error => {
                    loadingOverlay.classList.remove('show');
                    console.error('Error:', error);
                    showToast(
                        'Error',
                        'Failed to save changes. Please try again.',
                        'error'
                    );
                });
        }

        function showToast(title, message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');
            const icon = toast.querySelector('i');

            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            toast.className = 'toast ' + type;
            if (type === 'success') {
                icon.className = 'fa-solid fa-check-circle';
            } else {
                icon.className = 'fa-solid fa-exclamation-circle';
            }
            
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    toast.classList.remove('show');
                    toast.style.animation = '';
                }, 300);
            }, 3000);
        }

        // Auto-save on Ctrl+S
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (changes.size > 0) {
                    saveAllChanges();
                }
            }
        });

        // Warn before leaving if there are unsaved changes
        window.addEventListener('beforeunload', function(e) {
            if (changes.size > 0) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                return e.returnValue;
            }
        });
    </script>
</body>
</html>
