# Permission-Based UI Guide

## Overview

This guide explains how to implement permission-based UI elements in the HSC Occupational Health System. When you add a new permission to a role, you need to update the dashboard views to show the corresponding UI elements.

---

## Table of Contents

1. [How Permissions Work](#how-permissions-work)
2. [Current Implementation Examples](#current-implementation-examples)
3. [Adding New Features](#adding-new-features)
4. [Using Components](#using-components)
5. [Best Practices](#best-practices)
6. [Common Patterns](#common-patterns)

---

## How Permissions Work

### The Problem

When you add a new permission to a role **without updating the UI**:

- ✅ **Permission is granted** - User has access
- ❌ **No UI element** - No button/link to access it
- 🔒 **Hidden functionality** - User can't discover the feature

### The Solution

Use Blade's `@can` directive to conditionally show UI elements based on permissions:

```blade
@can('permission_name')
    <!-- This element only shows if user has the permission -->
    <a href="{{ route('some.route') }}">Feature Link</a>
@endcan
```

---

## Current Implementation Examples

### 1. Sidebar Menu Items (Supervisor Dashboard)

**File:** `resources/views/dashboards/supervisor.blade.php`

```blade
@can('view_incidents')
<a href="{{ route('supervisor.all_incidents') }}" 
   class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-ink-soft hover:bg-brand-soft border-l-[3px] border-transparent hover:border-brand transition-all font-medium text-[13px]">
    <i class="fa-solid fa-triangle-exclamation w-5 text-center text-ink text-sm"></i>
    <span>All Incidents</span>
</a>
@endcan
```

**Result:**
- If user has `view_incidents` permission → Link appears
- If user doesn't have permission → Link hidden

### 2. Action Buttons (Export Reports)

**File:** Multiple dashboards (supervisor, hr, pmd, etc.)

```blade
@can('export_reports')
<button class="flex items-center justify-center gap-2 px-3 md:px-4 py-2 md:py-2.5 bg-brand text-surface rounded-lg text-xs md:text-sm font-medium hover:bg-brand-deep transition-colors shadow-sm w-full sm:w-auto">
    <i class="fa-solid fa-file-export text-xs md:text-sm"></i>
    <span class="hidden sm:inline">Export Report</span>
    <span class="sm:hidden">Export</span>
</button>
@endcan
```

**Result:**
- Export button only appears for users with `export_reports` permission

### 3. Multiple Permissions (OR Logic)

```blade
@canany(['edit_incidents', 'delete_incidents'])
    <!-- Show if user has EITHER permission -->
    <div class="admin-actions">
        @can('edit_incidents')
            <button>Edit</button>
        @endcan
        
        @can('delete_incidents')
            <button>Delete</button>
        @endcan
    </div>
@endcanany
```

### 4. Role-Based UI (Alternative)

```blade
@role('supervisor')
    <!-- Show only to supervisors -->
    <a href="{{ route('supervisor.dashboard') }}">Supervisor Tools</a>
@endrole

@hasanyrole('supervisor|hod')
    <!-- Show to supervisors OR HODs -->
    <a href="{{ route('reports.view') }}">View Reports</a>
@endhasanyrole
```

---

## Adding New Features

### Step-by-Step Process

#### Step 1: Create the Permission

**File:** Database seeder or permission management

```php
Permission::create(['name' => 'manage_witnesses', 'guard_name' => 'web']);
```

#### Step 2: Assign to Role

```php
$supervisorRole = Role::findByName('supervisor');
$supervisorRole->givePermissionTo('manage_witnesses');
```

#### Step 3: Protect the Route

**File:** `routes/web.php`

```php
Route::get('/supervisor/witnesses', [SupervisorController::class, 'witnesses'])
    ->name('supervisor.witnesses')
    ->middleware(['auth', 'role:supervisor', 'permission:manage_witnesses']);
```

#### Step 4: Add UI Element to Dashboard

**File:** `resources/views/dashboards/supervisor.blade.php`

```blade
@can('manage_witnesses')
<a href="{{ route('supervisor.witnesses') }}" 
   class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-ink-soft hover:bg-brand-soft border-l-[3px] border-transparent hover:border-brand transition-all font-medium text-[13px]">
    <i class="fa-solid fa-users-viewfinder w-5 text-center text-ink text-sm"></i>
    <span>Witness Management</span>
</a>
@endcan
```

#### Step 5: Test

1. Log in as supervisor
2. Check if "Witness Management" link appears
3. Click link - should load successfully
4. Remove permission - link should disappear

---

## Using Components

### 1. Permission Menu Item Component

**File:** `resources/views/components/permission-menu-item.blade.php`

#### Usage:

```blade
<x-permission-menu-item 
    permission="manage_witnesses"
    route="supervisor.witnesses"
    icon="fa-solid fa-users-viewfinder"
    label="Witness Management"
/>
```

#### With Badge:

```blade
<x-permission-menu-item 
    permission="view_incidents"
    route="supervisor.all_incidents"
    icon="fa-solid fa-triangle-exclamation"
    label="All Incidents"
    :badge="$pendingCount"
    badgeColor="danger"
/>
```

#### Props:

- `permission` - Permission name (null = always show)
- `route` - Route name or URL
- `icon` - Font Awesome icon class
- `label` - Display text
- `active` - Force active state (optional)
- `badge` - Badge text/number (optional)
- `badgeColor` - brand|danger|warning|success (optional)

### 2. Permission Button Component

**File:** `resources/views/components/permission-button.blade.php`

#### Usage:

```blade
{{-- Link Button --}}
<x-permission-button 
    permission="export_reports"
    route="reports.export"
    icon="fa-solid fa-file-export"
    label="Export Report"
    variant="primary"
/>

{{-- Action Button --}}
<x-permission-button 
    permission="delete_incidents"
    icon="fa-solid fa-trash"
    label="Delete"
    variant="danger"
    onClick="confirmDelete()"
/>
```

#### Props:

- `permission` - Permission name (null = always show)
- `route` - Route name (optional, creates link)
- `icon` - Font Awesome icon class
- `label` - Button text
- `type` - button|submit (default: button)
- `variant` - primary|secondary|danger|success
- `size` - sm|md|lg
- `onClick` - JavaScript function (optional)

---

## Best Practices

### 1. ✅ Always Protect Both UI and Backend

```blade
{{-- Frontend --}}
@can('delete_incidents')
    <button onclick="deleteIncident()">Delete</button>
@endcan
```

```php
// Backend
public function destroy(Incident $incident)
{
    $this->authorize('delete_incidents'); // Laravel policy check
    $incident->delete();
}
```

### 2. ✅ Use Descriptive Permission Names

**Good:**
- `view_incidents`
- `manage_witnesses`
- `export_reports`

**Bad:**
- `permission1`
- `can_do_stuff`
- `access`

### 3. ✅ Group Related Permissions

**Example: Incident Management**
- `view_incidents`
- `create_incidents`
- `edit_incidents`
- `delete_incidents`
- `export_incidents`

### 4. ✅ Provide Fallback UI

```blade
@can('view_detailed_reports')
    <a href="{{ route('reports.detailed') }}">Detailed Reports</a>
@else
    <a href="{{ route('reports.summary') }}">Summary Reports</a>
@endcan
```

### 5. ✅ Cache Permission Checks in Loops

```blade
@php
    $canEdit = auth()->user()->can('edit_incidents');
    $canDelete = auth()->user()->can('delete_incidents');
@endphp

@foreach($incidents as $incident)
    @if($canEdit)
        <button>Edit</button>
    @endif
    @if($canDelete)
        <button>Delete</button>
    @endif
@endforeach
```

### 6. ❌ Don't Use Permissions for UI Styling Only

**Bad:**
```blade
@can('is_premium_user')
    <div class="premium-badge">Premium</div>
@endcan
```

**Good:**
```blade
@if(auth()->user()->isPremium())
    <div class="premium-badge">Premium</div>
@endif
```

---

## Common Patterns

### Pattern 1: Dashboard Cards with Permissions

```blade
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @can('view_incidents')
    <div class="dashboard-card">
        <h3>Total Incidents</h3>
        <p>{{ $totalIncidents }}</p>
        <a href="{{ route('incidents.index') }}">View All</a>
    </div>
    @endcan
    
    @can('view_reports')
    <div class="dashboard-card">
        <h3>Reports</h3>
        <p>{{ $totalReports }}</p>
        <a href="{{ route('reports.index') }}">View Reports</a>
    </div>
    @endcan
</div>
```

### Pattern 2: Conditional Table Actions

```blade
<table>
    @foreach($incidents as $incident)
    <tr>
        <td>{{ $incident->reference_number }}</td>
        <td>
            @can('view_incidents')
                <a href="{{ route('incidents.show', $incident) }}">View</a>
            @endcan
            
            @can('edit_incidents')
                <a href="{{ route('incidents.edit', $incident) }}">Edit</a>
            @endcan
            
            @can('delete_incidents')
                <button onclick="deleteIncident({{ $incident->id }})">Delete</button>
            @endcan
        </td>
    </tr>
    @endforeach
</table>
```

### Pattern 3: Progressive Enhancement

```blade
{{-- Everyone sees basic info --}}
<div class="incident-summary">
    <h2>{{ $incident->reference_number }}</h2>
    <p>{{ $incident->description }}</p>
</div>

{{-- Only supervisors see management options --}}
@can('manage_incidents')
<div class="management-actions">
    <button>Assign</button>
    <button>Escalate</button>
</div>
@endcan

{{-- Only admins see sensitive data --}}
@can('view_sensitive_data')
<div class="sensitive-info">
    <p>Employee ID: {{ $incident->employee_id }}</p>
    <p>Salary: {{ $incident->salary }}</p>
</div>
@endcan
```

### Pattern 4: Dynamic Menu Sections

```blade
<nav class="sidebar">
    <!-- Always visible -->
    <a href="{{ route('dashboard') }}">Dashboard</a>
    
    @canany(['view_incidents', 'create_incidents', 'manage_incidents'])
    <div class="menu-section">
        <h4>Incident Management</h4>
        
        @can('view_incidents')
            <a href="{{ route('incidents.index') }}">All Incidents</a>
        @endcan
        
        @can('create_incidents')
            <a href="{{ route('incidents.create') }}">Report Incident</a>
        @endcan
        
        @can('manage_incidents')
            <a href="{{ route('incidents.manage') }}">Manage</a>
        @endcan
    </div>
    @endcanany
    
    @can('view_reports')
    <div class="menu-section">
        <h4>Reports</h4>
        <a href="{{ route('reports.index') }}">View Reports</a>
    </div>
    @endcan
</nav>
```

---

## Checklist for Adding New Features

When adding a new feature with permissions:

- [ ] Create the permission in database
- [ ] Assign permission to appropriate roles
- [ ] Protect the route with middleware
- [ ] Add authorization check in controller
- [ ] Add UI element with `@can` directive
- [ ] Test with user who HAS permission
- [ ] Test with user who DOESN'T have permission
- [ ] Update this documentation
- [ ] Inform team of new permission

---

## Troubleshooting

### Issue: Permission granted but link doesn't appear

**Causes:**
1. Forgot to add `@can` directive in view
2. Permission name mismatch
3. Cache not cleared

**Solutions:**
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan permission:cache-reset
```

### Issue: Link appears but user gets 403 error

**Causes:**
1. UI shows link but route/controller not protected
2. Permission name mismatch between UI and backend

**Solutions:**
1. Add middleware to route
2. Check permission spelling matches exactly

### Issue: Link shows for wrong users

**Causes:**
1. No `@can` directive
2. Wrong permission name
3. Role inheritance issues

**Solutions:**
1. Wrap element in `@can` directive
2. Verify permission name
3. Check role hierarchy

---

## Examples by Dashboard

### Supervisor Dashboard
- `view_incidents` - All Incidents link
- `export_reports` - Export button
- `manage_witnesses` - Witness Management

### HR Dashboard
- `view_incidents` - View cases
- `manage_incidents` - Manage/assign cases
- `export_reports` - Export button

### PMD Dashboard
- `review_medical_cases` - Review cases
- `approve_medical_reports` - Approve reports
- `export_reports` - Export button

### Super Admin Dashboard
- Full access to all features
- User management
- System configuration

---

## Related Files

- **Permissions Seeder:** `database/seeders/PermissionsSeeder.php`
- **Routes:** `routes/web.php`
- **Middleware:** `app/Http/Middleware/CheckPermission.php`
- **Components:** `resources/views/components/permission-*.blade.php`
- **Dashboards:** `resources/views/dashboards/*.blade.php`

---

## Support

For questions or issues with permission-based UI:

1. Check this guide
2. Review existing dashboard implementations
3. Test in browser dev tools
4. Check Laravel logs: `storage/logs/laravel.log`
5. Verify database: `role_has_permissions` and `model_has_permissions` tables

---

## Version History

- **v1.0** (2024-12-10) - Initial documentation
- Added permission-menu-item component
- Added permission-button component
- Added comprehensive examples and patterns

