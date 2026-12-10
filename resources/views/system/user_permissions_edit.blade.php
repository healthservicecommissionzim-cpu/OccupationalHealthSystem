<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $user->name }} · User Permissions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: Inter, 'Segoe UI', Arial, sans-serif; background: #f7f9fb; padding: 15px; min-height: 100vh; }
        .container { max-width: 1400px; margin: 0 auto; }
        
        /* Header */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 20px 24px; background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .head { display: flex; gap: 12px; align-items: center; }
        .icon { width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; display: grid; place-items: center; font-size: 20px; font-weight: 700; }
        .title-block { flex: 1; }
        .title { margin: 0; color: #1f2937; font-size: 20px; font-weight: 700; }
        .sub { margin-top: 2px; color: #6b7280; font-size: 12px; }
        .role-badge { display: inline-block; padding: 6px 12px; background: #ede9fe; color: #6366f1; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 6px; }
        .back { padding: 8px 14px; border: 1px solid #d1d5db; border-radius: 7px; background: white; color: #374151; font-weight: 600; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f9fafb; border-color: #9ca3af; }
        
        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: white; border-radius: 10px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .stat-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600; }
        .stat-value { font-size: 28px; font-weight: 800; color: #374151; }
        .stat-icon { float: right; width: 40px; height: 40px; border-radius: 10px; display: grid; place-items: center; font-size: 18px; }
        
        /* Permissions Grid */
        .permissions-container { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .permission-section { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
        .section-header { padding: 16px 20px; background: #f9fafb; border-bottom: 2px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
        .section-title { font-size: 13px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px; }
        .section-count { background: #6366f1; color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; }
        .permission-list { padding: 16px; max-height: 500px; overflow-y: auto; }
        .permission-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; margin-bottom: 8px; transition: all 0.2s; }
        .permission-item:hover { background: #f9fafb; }
        .permission-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #6366f1; }
        .permission-label { font-size: 12px; color: #374151; font-weight: 500; cursor: pointer; flex: 1; }
        .permission-source { font-size: 10px; padding: 3px 8px; border-radius: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .source-role { background: #dbeafe; color: #1e40af; }
        .source-direct { background: #d1fae5; color: #047857; }
        
        /* Save Button */
        .save-btn { position: fixed; bottom: 30px; right: 30px; padding: 14px 24px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4); transition: all 0.3s; display: flex; align-items: center; gap: 8px; z-index: 1000; }
        .save-btn:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(99, 102, 241, 0.5); }
        .save-btn:active { transform: translateY(0); }
        
        /* Loading */
        .loading-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); z-index: 9999; justify-content: center; align-items: center; }
        .loading-overlay.show { display: flex; }
        .spinner { width: 40px; height: 40px; border: 4px solid #e5e7eb; border-top-color: #6366f1; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Toast */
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
        
        /* Responsive */
        @media (max-width: 1024px) {
            .permissions-container { grid-template-columns: 1fr; }
        }
        @media (max-width: 650px) {
            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
            .stats-grid { grid-template-columns: 1fr; }
            .save-btn { bottom: 20px; right: 20px; left: 20px; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="head">
                <div class="icon">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="title-block">
                    <h1 class="title">{{ $user->name }}</h1>
                    <div class="sub">{{ $user->email }}</div>
                    @php
                        $primaryRole = $user->getPrimaryRole();
                    @endphp
                    <span class="role-badge">{{ $primaryRole ? ($primaryRole->display_name ?? $primaryRole->name) : 'No Role' }}</span>
                </div>
            </div>
            <a href="{{ route('system.user_permissions') }}" class="back">
                <i class="fa-solid fa-arrow-left"></i> Back to Users
            </a>
        </div>

        <!-- Stats -->
        @php
            $rolePermissionsCount = $primaryRole ? $primaryRole->permissions->count() : 0;
        @endphp
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #ede9fe; color: #6366f1;"><i class="fa-solid fa-shield"></i></div>
                <div class="stat-label">Role Permissions</div>
                <div class="stat-value" style="color: #6366f1;">{{ $rolePermissionsCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #d1fae5; color: #10b981;"><i class="fa-solid fa-user-check"></i></div>
                <div class="stat-label">Direct Permissions</div>
                <div class="stat-value" style="color: #10b981;">{{ $user->permissions->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #e0e7ff; color: #4f46e5;"><i class="fa-solid fa-check-double"></i></div>
                <div class="stat-label">Total Permissions</div>
                <div class="stat-value" style="color: #4f46e5;">{{ $user->getAllPermissions()->count() }}</div>
            </div>
        </div>

        <!-- Permissions Grid -->
        @php
            $rolePermissions = $primaryRole ? $primaryRole->permissions : collect();
        @endphp
        <div class="permissions-container">
            <!-- Role Permissions (Read-Only) -->
            <div class="permission-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fa-solid fa-shield-halved" style="color: #6366f1;"></i>
                        From Role
                    </div>
                    <span class="section-count">{{ $rolePermissions->count() }}</span>
                </div>
                <div class="permission-list">
                    @forelse($rolePermissions as $permission)
                        <div class="permission-item" style="opacity: 0.7;">
                            <i class="fa-solid fa-lock" style="color: #9ca3af; font-size: 12px;"></i>
                            <span class="permission-label">{{ $permission->name }}</span>
                            <span class="permission-source source-role">Role</span>
                        </div>
                    @empty
                        <p style="text-align: center; color: #9ca3af; font-size: 12px; padding: 20px;">No role permissions</p>
                    @endforelse
                </div>
            </div>

            <!-- Direct Permissions (Editable) -->
            <div class="permission-section">
                <div class="section-header">
                    <div class="section-title">
                        <i class="fa-solid fa-user-gear" style="color: #10b981;"></i>
                        Individual Overrides
                    </div>
                    <span class="section-count" id="directCount">{{ $user->permissions->count() }}</span>
                </div>
                <div class="permission-list">
                    @foreach($allPermissions as $permission)
                        @php
                            $hasFromRole = $rolePermissions->contains('id', $permission->id);
                            $hasDirect = $user->permissions->contains('id', $permission->id);
                        @endphp
                        
                        @if(!$hasFromRole)
                            <div class="permission-item">
                                <input 
                                    type="checkbox" 
                                    class="permission-checkbox direct-permission" 
                                    id="perm-{{ $permission->id }}"
                                    value="{{ $permission->id }}"
                                    {{ $hasDirect ? 'checked' : '' }}
                                    onchange="updateCount()"
                                />
                                <label for="perm-{{ $permission->id }}" class="permission-label">
                                    {{ $permission->name }}
                                </label>
                                @if($hasDirect)
                                    <span class="permission-source source-direct">Direct</span>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <button class="save-btn" onclick="savePermissions()">
        <i class="fa-solid fa-floppy-disk"></i>
        Save Changes
    </button>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <!-- Toast -->
    <div class="toast" id="toast">
        <i class="fa-solid fa-check-circle"></i>
        <div class="toast-content">
            <div class="toast-title" id="toastTitle">Success</div>
            <div class="toast-message" id="toastMessage">Changes saved successfully</div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const userId = {{ $user->id }};

        function updateCount() {
            const checkedBoxes = document.querySelectorAll('.direct-permission:checked');
            document.getElementById('directCount').textContent = checkedBoxes.length;
        }

        function savePermissions() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.classList.add('show');

            const checkedBoxes = document.querySelectorAll('.direct-permission:checked');
            const permissionIds = Array.from(checkedBoxes).map(cb => parseInt(cb.value));

            fetch(`/system/user-permissions/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    permission_ids: permissionIds
                })
            })
            .then(response => response.json())
            .then(data => {
                loadingOverlay.classList.remove('show');
                
                if (data.success) {
                    showToast('Success!', data.message, 'success');
                    
                    // Update the source badges
                    document.querySelectorAll('.direct-permission').forEach(cb => {
                        const item = cb.closest('.permission-item');
                        const existingBadge = item.querySelector('.permission-source');
                        
                        if (cb.checked && !existingBadge) {
                            const badge = document.createElement('span');
                            badge.className = 'permission-source source-direct';
                            badge.textContent = 'Direct';
                            item.appendChild(badge);
                        } else if (!cb.checked && existingBadge) {
                            existingBadge.remove();
                        }
                    });
                } else {
                    showToast('Error', data.message, 'error');
                }
            })
            .catch(error => {
                loadingOverlay.classList.remove('show');
                console.error('Error:', error);
                showToast('Error', 'Failed to save changes. Please try again.', 'error');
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
                toast.classList.remove('show');
            }, 4000);
        }
    </script>
</body>
</html>
