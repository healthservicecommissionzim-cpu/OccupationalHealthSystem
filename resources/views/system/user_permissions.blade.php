<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>User Permissions · System Configuration</title>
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
        .icon { width: 40px; height: 40px; border-radius: 10px; background: #ede9fe; color: #6366f1; display: grid; place-items: center; font-size: 18px; }
        .title { margin: 0; color: #1f2937; font-size: 20px; font-weight: 700; }
        .sub { margin-top: 2px; color: #6b7280; font-size: 12px; }
        .back { padding: 8px 14px; border: 1px solid #d1d5db; border-radius: 7px; background: white; color: #374151; font-weight: 600; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f9fafb; border-color: #9ca3af; }
        
        /* Info Banner */
        .info-banner { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 1px solid #fbbf24; border-radius: 10px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px; }
        .info-banner i { color: #d97706; font-size: 16px; margin-top: 2px; }
        .info-banner p { margin: 0; font-size: 12px; color: #78350f; line-height: 1.6; }
        
        /* Search Card */
        .search-card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 24px; margin-bottom: 20px; }
        .search-box { display: flex; gap: 10px; align-items: center; }
        .search-input { flex: 1; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 13px; transition: all 0.2s; }
        .search-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }
        .search-btn { padding: 10px 20px; background: #6366f1; color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 6px; }
        .search-btn:hover { background: #4f46e5; transform: translateY(-1px); }
        
        /* Users Grid */
        .users-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
        .user-card { background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; cursor: pointer; transition: all 0.2s; }
        .user-card:hover { border-color: #6366f1; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15); transform: translateY(-2px); }
        .user-header { display: flex; gap: 12px; align-items: center; margin-bottom: 12px; }
        .user-avatar { width: 48px; height: 48px; border-radius: 10px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; display: grid; place-items: center; font-size: 18px; font-weight: 700; }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: 14px; font-weight: 700; color: #1f2937; margin-bottom: 2px; }
        .user-email { font-size: 11px; color: #6b7280; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .user-role { display: inline-block; padding: 4px 10px; background: #ede9fe; color: #6366f1; border-radius: 6px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .user-stats { display: flex; gap: 16px; margin-top: 12px; padding-top: 12px; border-top: 1px solid #f3f4f6; }
        .user-stat { flex: 1; }
        .user-stat-label { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .user-stat-value { font-size: 16px; font-weight: 700; color: #374151; }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 12px; }
        .empty-state i { font-size: 64px; color: #e5e7eb; margin-bottom: 16px; }
        .empty-state h3 { font-size: 18px; color: #374151; margin-bottom: 8px; }
        .empty-state p { font-size: 13px; color: #6b7280; }
        
        /* Loading */
        .loading { display: none; text-align: center; padding: 40px; }
        .loading.show { display: block; }
        .spinner { display: inline-block; width: 40px; height: 40px; border: 4px solid #e5e7eb; border-top-color: #6366f1; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        /* Responsive */
        @media (max-width: 900px) {
            .users-grid { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }
        }
        @media (max-width: 650px) {
            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
            .users-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-user-gear"></i></div>
                <div>
                    <h1 class="title">Individual User Permissions</h1>
                    <div class="sub">Grant or revoke permissions for specific users</div>
                </div>
            </div>
            <a href="{{ route('system.role_permissions') }}" class="back">
                <i class="fa-solid fa-arrow-left"></i> Back to Matrix
            </a>
        </div>

        <!-- Info Banner -->
        <div class="info-banner">
            <i class="fa-solid fa-lightbulb"></i>
            <p>
                <strong>Individual permissions override role permissions.</strong> Use this page to grant special permissions to specific users without affecting their entire role. 
                For example, give one District HR user the ability to manage facilities while others in the same role cannot.
            </p>
        </div>

        <!-- Search Card -->
        <div class="search-card">
            <div class="search-box">
                <input 
                    type="text" 
                    id="userSearch" 
                    class="search-input" 
                    placeholder="Search by name, email, or role..."
                    autocomplete="off"
                />
                <button class="search-btn" onclick="searchUsers()">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search Users
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div class="loading" id="loadingState">
            <div class="spinner"></div>
            <p style="margin-top: 12px; color: #6b7280; font-size: 13px;">Loading users...</p>
        </div>

        <!-- Users Grid -->
        <div class="users-grid" id="usersGrid">
            @forelse($users as $user)
                @php
                    $primaryRole = $user->getPrimaryRole();
                    $rolePermissionsCount = $primaryRole ? $primaryRole->permissions->count() : 0;
                @endphp
                <div class="user-card" onclick="window.location.href='{{ route('system.user_permissions.edit', $user->id) }}'">
                    <div class="user-header">
                        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="user-info">
                            <div class="user-name">{{ $user->name }}</div>
                            <div class="user-email">{{ $user->email }}</div>
                        </div>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <span class="user-role">{{ $primaryRole ? ($primaryRole->display_name ?? $primaryRole->name) : 'No Role' }}</span>
                    </div>
                    <div class="user-stats">
                        <div class="user-stat">
                            <div class="user-stat-label">Role Perms</div>
                            <div class="user-stat-value" style="color: #6366f1;">{{ $rolePermissionsCount }}</div>
                        </div>
                        <div class="user-stat">
                            <div class="user-stat-label">Direct Perms</div>
                            <div class="user-stat-value" style="color: #10b981;">{{ $user->permissions->count() }}</div>
                        </div>
                        <div class="user-stat">
                            <div class="user-stat-label">Total</div>
                            <div class="user-stat-value" style="color: #374151;">{{ $user->getAllPermissions()->count() }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fa-solid fa-users-slash"></i>
                    <h3>No Users Found</h3>
                    <p>No users match your search criteria. Try a different search term.</p>
                </div>
            @endforelse
        </div>

        <!-- Summary Text -->
        <div style="text-align: center; padding: 20px 0; color: #6b7280; font-size: 13px; font-weight: 500; margin-top: 20px;">
            <i class="fa-solid fa-users" style="color: #6366f1; margin-right: 8px;"></i>
            Managing <strong style="color: #374151;">{{ $users->count() }}</strong> users — Click on a user to customize their individual permissions
        </div>
    </div>

    <script>
        // Real-time search
        document.getElementById('userSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const userCards = document.querySelectorAll('.user-card');
            let visibleCount = 0;

            userCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide empty state
            const emptyState = document.querySelector('.empty-state');
            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });

        function searchUsers() {
            document.getElementById('userSearch').focus();
        }

        // Enter key to search
        document.getElementById('userSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchUsers();
            }
        });
    </script>
</body>
</html>
