<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>User Approval Audit Logs · HSC-OHS</title>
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
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 20px 24px; background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); flex-wrap: wrap; gap: 12px; }
        .head { display: flex; gap: 12px; align-items: center; }
        .icon { width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; display: grid; place-items: center; font-size: 20px; }
        .title { margin: 0; color: #1f2937; font-size: 20px; font-weight: 700; }
        .sub { margin-top: 2px; color: #6b7280; font-size: 12px; }
        .back { padding: 8px 14px; border: 1px solid #d1d5db; border-radius: 7px; background: white; color: #374151; font-weight: 600; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f9fafb; border-color: #9ca3af; }
        
        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: white; border-radius: 10px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); display: flex; justify-content: space-between; align-items: center; }
        .stat-info { flex: 1; }
        .stat-label { font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; font-weight: 600; }
        .stat-value { font-size: 28px; font-weight: 800; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: grid; place-items: center; font-size: 20px; }
        
        /* Filters */
        .filters-card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 14px; }
        .filter-group label { display: block; font-size: 11px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .filter-input { width: 100%; padding: 9px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 12px; transition: all 0.2s; }
        .filter-input:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
        .filter-actions { display: flex; gap: 10px; }
        .btn { padding: 10px 18px; border: none; border-radius: 8px; font-size: 12px; font-weight: 650; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary { background: #f59e0b; color: white; }
        .btn-primary:hover { background: #d97706; }
        .btn-secondary { background: #e5e7eb; color: #374151; }
        .btn-secondary:hover { background: #d1d5db; }
        .btn-success { background: #10b981; color: white; }
        .btn-success:hover { background: #059669; }
        
        /* Table */
        .table-card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
        .table-header { padding: 16px 20px; border-bottom: 2px solid #e5e7eb; background: #f9fafb; display: flex; justify-content: space-between; align-items: center; }
        .table-title { font-size: 13px; font-weight: 700; color: #374151; text-transform: uppercase; letter-spacing: 0.5px; }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 1200px; }
        thead { background: #f9fafb; position: sticky; top: 0; z-index: 10; }
        th { padding: 10px 12px; font-size: 10px; font-weight: 700; color: #6b7280; text-transform: uppercase; border-bottom: 2px solid #e5e7eb; white-space: nowrap; letter-spacing: 0.03em; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #f3f4f6; font-size: 12px; color: #374151; }
        tbody tr { transition: background-color 0.15s ease; }
        tbody tr:hover { background: #f9fafb; }
        
        /* Action Badges */
        .badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-approved { background: #d1fae5; color: #047857; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .badge-registered { background: #dbeafe; color: #1e40af; }
        .badge-suspended { background: #fef3c7; color: #92400e; }
        .badge-role-changed { background: #ede9fe; color: #6b21a8; }
        
        /* Pagination */
        .pagination { display: flex; justify-content: center; align-items: center; gap: 8px; padding: 20px; }
        .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; color: #374151; transition: all 0.2s; }
        .pagination a:hover { background: #f9fafb; border-color: #f59e0b; }
        .pagination .active { background: #f59e0b; color: white; border-color: #f59e0b; }
        .pagination .disabled { opacity: 0.5; pointer-events: none; }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 64px; color: #e5e7eb; margin-bottom: 16px; }
        .empty-state h3 { font-size: 16px; color: #374151; margin-bottom: 8px; }
        .empty-state p { font-size: 12px; color: #6b7280; }
        
        /* Tooltip */
        .tooltip { position: relative; cursor: help; }
        .tooltip-text { visibility: hidden; position: absolute; z-index: 1000; bottom: 125%; left: 50%; transform: translateX(-50%); background: #1f2937; color: white; padding: 6px 10px; border-radius: 6px; font-size: 11px; white-space: nowrap; opacity: 0; transition: opacity 0.3s; }
        .tooltip:hover .tooltip-text { visibility: visible; opacity: 1; }
        
        /* Responsive */
        @media (max-width: 900px) {
            .page-header { flex-direction: column; align-items: flex-start; }
            .filters-grid { grid-template-columns: 1fr; }
            .filter-actions { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div>
                    <h1 class="title">User Approval Audit Logs</h1>
                    <div class="sub">Chronological activity trail of all user registrations and approvals</div>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="back">
                <i class="fa-solid fa-home"></i> Dashboard
            </a>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Total Registrations</div>
                    <div class="stat-value" style="color: #3b82f6;">{{ $stats['total_registrations'] }}</div>
                </div>
                <div class="stat-icon" style="background: #dbeafe; color: #1e40af;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Total Approvals</div>
                    <div class="stat-value" style="color: #10b981;">{{ $stats['total_approvals'] }}</div>
                </div>
                <div class="stat-icon" style="background: #d1fae5; color: #047857;">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Total Rejections</div>
                    <div class="stat-value" style="color: #ef4444;">{{ $stats['total_rejections'] }}</div>
                </div>
                <div class="stat-icon" style="background: #fee2e2; color: #991b1b;">
                    <i class="fa-solid fa-times-circle"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Today's Actions</div>
                    <div class="stat-value" style="color: #f59e0b;">{{ $stats['today_actions'] }}</div>
                </div>
                <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-card">
            <form method="GET" action="{{ route('user-approval.audit-logs') }}">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label for="date_from">Date From</label>
                        <input type="date" id="date_from" name="date_from" class="filter-input" value="{{ request('date_from') }}">
                    </div>
                    <div class="filter-group">
                        <label for="date_to">Date To</label>
                        <input type="date" id="date_to" name="date_to" class="filter-input" value="{{ request('date_to') }}">
                    </div>
                    <div class="filter-group">
                        <label for="action">Action Type</label>
                        <select id="action" name="action" class="filter-input">
                            <option value="">All Actions</option>
                            <option value="REGISTERED" {{ request('action') == 'REGISTERED' ? 'selected' : '' }}>Registered</option>
                            <option value="APPROVED" {{ request('action') == 'APPROVED' ? 'selected' : '' }}>Approved</option>
                            <option value="REJECTED" {{ request('action') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                            <option value="SUSPENDED" {{ request('action') == 'SUSPENDED' ? 'selected' : '' }}>Suspended</option>
                            <option value="ROLE_CHANGED" {{ request('action') == 'ROLE_CHANGED' ? 'selected' : '' }}>Role Changed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" name="search" class="filter-input" placeholder="Name, email, or reason..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter"></i> Apply Filters
                    </button>
                    <a href="{{ route('user-approval.audit-logs') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </a>
                    <a href="{{ route('user-approval.audit-logs.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                        <i class="fa-solid fa-file-export"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>

        <!-- Audit Logs Table -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-title">
                    <i class="fa-solid fa-list"></i> Audit Log Records [{{ $logs->total() }}]
                </div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Performed By</th>
                            <th>Target User</th>
                            <th>Action</th>
                            <th>Status Change</th>
                            <th>Reason / Notes</th>
                            <th>IP Address</th>
                            <th>Role Change</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td style="white-space: nowrap; font-weight: 600;">
                                    {{ $log->performed_at->format('Y-m-d H:i:s') }}
                                    <div style="font-size: 10px; color: #9ca3af; font-weight: 400;">
                                        {{ $log->performed_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $log->performed_by_name }}</div>
                                    <div style="font-size: 10px; color: #6b7280;">{{ $log->performed_by_email }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $log->target_user_name }}</div>
                                    <div style="font-size: 10px; color: #6b7280;">{{ $log->target_user_email }}</div>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($log->action) {
                                            'APPROVED' => 'badge-approved',
                                            'REJECTED' => 'badge-rejected',
                                            'REGISTERED' => 'badge-registered',
                                            'SUSPENDED' => 'badge-suspended',
                                            'ROLE_CHANGED' => 'badge-role-changed',
                                            default => 'badge-registered'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $log->action }}</span>
                                </td>
                                <td>
                                    @if($log->previous_status || $log->new_status)
                                        <div style="font-size: 11px;">
                                            @if($log->previous_status)
                                                <span style="color: #9ca3af;">{{ ucfirst($log->previous_status) }}</span>
                                            @endif
                                            @if($log->previous_status && $log->new_status)
                                                <i class="fa-solid fa-arrow-right" style="color: #9ca3af; margin: 0 4px;"></i>
                                            @endif
                                            @if($log->new_status)
                                                <span style="color: #10b981; font-weight: 600;">{{ ucfirst($log->new_status) }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #9ca3af;">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->reason)
                                        <div class="tooltip" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                            {{ Str::limit($log->reason, 50) }}
                                            @if(strlen($log->reason) > 50)
                                                <span class="tooltip-text">{{ $log->reason }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if($log->notes)
                                        <div style="font-size: 10px; color: #6b7280; margin-top: 4px;">
                                            {{ Str::limit($log->notes, 50) }}
                                        </div>
                                    @endif
                                    @if(!$log->reason && !$log->notes)
                                        <span style="color: #9ca3af;">-</span>
                                    @endif
                                </td>
                                <td style="font-size: 11px; font-family: monospace; color: #6b7280;">
                                    {{ $log->ip_address ?? '-' }}
                                </td>
                                <td>
                                    @if($log->previous_role || $log->new_role)
                                        <div style="font-size: 11px;">
                                            @if($log->previous_role)
                                                <span style="color: #9ca3af;">{{ $log->previous_role }}</span>
                                            @endif
                                            @if($log->previous_role && $log->new_role)
                                                <i class="fa-solid fa-arrow-right" style="color: #9ca3af; margin: 0 4px;"></i>
                                            @endif
                                            @if($log->new_role)
                                                <span style="color: #6366f1; font-weight: 600;">{{ $log->new_role }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #9ca3af;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-inbox"></i>
                                        <h3>No Audit Logs Found</h3>
                                        <p>No user approval actions match your search criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($logs->hasPages())
                <div class="pagination">
                    @if ($logs->onFirstPage())
                        <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $logs->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @foreach ($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                        @if ($page == $logs->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</body>
</html>
