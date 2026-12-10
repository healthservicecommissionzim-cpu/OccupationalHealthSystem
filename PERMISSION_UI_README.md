# Permission-Based UI System

## 📚 Documentation Index

This system provides a complete solution for implementing permission-based UI elements in the HSC Occupational Health System.

---

## 📖 Available Documentation

### 1. **[PERMISSION_BASED_UI_GUIDE.md](./PERMISSION_BASED_UI_GUIDE.md)**
   - **Purpose:** Comprehensive guide with examples and best practices
   - **Use when:** You need detailed explanations and multiple examples
   - **Contains:**
     - How permissions work
     - Current implementation examples
     - Step-by-step tutorial for adding features
     - Best practices and common patterns
     - Troubleshooting guide

### 2. **[PERMISSION_UI_CHEATSHEET.md](./PERMISSION_UI_CHEATSHEET.md)**
   - **Purpose:** Quick reference for common tasks
   - **Use when:** You know what to do but need syntax reference
   - **Contains:**
     - Quick syntax examples
     - Component usage
     - Common patterns
     - Font Awesome icon reference
     - Testing checklist

---

## 🚀 Quick Start

### For Adding a New Permission-Based Feature:

1. **Create the permission:**
   ```php
   Permission::create(['name' => 'manage_witnesses']);
   ```

2. **Assign to role:**
   ```php
   $role = Role::findByName('supervisor');
   $role->givePermissionTo('manage_witnesses');
   ```

3. **Protect the route:**
   ```php
   Route::get('/supervisor/witnesses', [SupervisorController::class, 'witnesses'])
       ->middleware('permission:manage_witnesses');
   ```

4. **Add UI element:**
   ```blade
   @can('manage_witnesses')
   <a href="{{ route('supervisor.witnesses') }}">
       <i class="fa-solid fa-users-viewfinder"></i>
       Witness Management
   </a>
   @endcan
   ```

5. **Or use the component:**
   ```blade
   <x-permission-menu-item 
       permission="manage_witnesses"
       route="supervisor.witnesses"
       icon="fa-solid fa-users-viewfinder"
       label="Witness Management"
   />
   ```

---

## 🧩 Available Components

### 1. Permission Menu Item
**File:** `resources/views/components/permission-menu-item.blade.php`

Automatically shows/hides menu items based on permissions.

**Usage:**
```blade
<x-permission-menu-item 
    permission="view_incidents"
    route="incidents.index"
    icon="fa-solid fa-list"
    label="All Incidents"
    :badge="$pendingCount"
    badgeColor="danger"
/>
```

### 2. Permission Button
**File:** `resources/views/components/permission-button.blade.php`

Automatically shows/hides buttons based on permissions.

**Usage:**
```blade
<x-permission-button 
    permission="export_reports"
    route="reports.export"
    icon="fa-solid fa-file-export"
    label="Export Report"
    variant="primary"
    size="md"
/>
```

---

## 🎨 Blade Directives

### Standard Laravel Directives

```blade
@can('permission_name')
    <!-- Content -->
@endcan

@cannot('permission_name')
    <!-- Content -->
@endcannot

@canany(['perm1', 'perm2'])
    <!-- Content -->
@endcanany
```

### Custom Directives (Added)

```blade
@hasPermission('permission_name')
    <!-- Content -->
@endhasPermission

@hasAnyPermission('perm1', 'perm2', 'perm3')
    <!-- Content -->
@endhasAnyPermission

@hasAllPermissions('perm1', 'perm2')
    <!-- Content -->
@endhasAllPermissions
```

---

## 📂 File Structure

```
d:\OccupationalHealth System\
│
├── PERMISSION_BASED_UI_GUIDE.md      # Full documentation
├── PERMISSION_UI_CHEATSHEET.md       # Quick reference
├── PERMISSION_UI_README.md           # This file
│
├── app/
│   ├── Providers/
│   │   └── AppServiceProvider.php    # Custom Blade directives
│   └── Http/
│       └── Middleware/
│           └── CheckPermission.php   # Permission middleware
│
└── resources/
    └── views/
        ├── components/
        │   ├── permission-menu-item.blade.php
        │   └── permission-button.blade.php
        └── dashboards/
            ├── supervisor.blade.php  # Example implementation
            ├── hr.blade.php
            └── pmd.blade.php
```

---

## 🔍 Examples by Use Case

### Use Case 1: Add Menu Item to Sidebar
**Component Method:**
```blade
<x-permission-menu-item 
    permission="view_reports"
    route="reports.index"
    icon="fa-solid fa-chart-bar"
    label="Reports"
/>
```

**Manual Method:**
```blade
@can('view_reports')
<a href="{{ route('reports.index') }}" class="menu-link">
    <i class="fa-solid fa-chart-bar"></i>
    <span>Reports</span>
</a>
@endcan
```

### Use Case 2: Add Action Button
**Component Method:**
```blade
<x-permission-button 
    permission="export_reports"
    route="reports.export"
    icon="fa-solid fa-download"
    label="Export"
    variant="primary"
/>
```

**Manual Method:**
```blade
@can('export_reports')
<button onclick="exportReports()">
    <i class="fa-solid fa-download"></i>
    Export
</button>
@endcan
```

### Use Case 3: Conditional Dashboard Card
```blade
@can('view_analytics')
<div class="dashboard-card">
    <h3>Analytics</h3>
    <p>{{ $analyticsData }}</p>
    <a href="{{ route('analytics.view') }}">View Details</a>
</div>
@endcan
```

### Use Case 4: Table Row Actions
```blade
@foreach($incidents as $incident)
<tr>
    <td>{{ $incident->reference }}</td>
    <td>
        @can('view_incidents')
            <a href="{{ route('incidents.show', $incident) }}">View</a>
        @endcan
        
        @can('edit_incidents')
            <a href="{{ route('incidents.edit', $incident) }}">Edit</a>
        @endcan
    </td>
</tr>
@endforeach
```

---

## ✅ Testing Checklist

When you add a permission-based feature:

- [ ] Permission created in database
- [ ] Permission assigned to appropriate roles
- [ ] Route protected with middleware
- [ ] Controller has authorization check
- [ ] UI element wrapped in `@can` directive or uses component
- [ ] Tested with user who HAS permission (should see & access)
- [ ] Tested with user who DOESN'T have permission (should not see)
- [ ] Cache cleared: `php artisan permission:cache-reset`
- [ ] Mobile responsive (test on small viewport)
- [ ] Documentation updated

---

## 🔧 Useful Commands

```bash
# Clear permission cache
php artisan permission:cache-reset

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Check permissions via tinker
php artisan tinker
>>> $user = User::find(1);
>>> $user->getAllPermissions();
>>> $user->can('permission_name');

# Create permission
>>> Permission::create(['name' => 'new_permission']);

# Assign to role
>>> $role = Role::findByName('supervisor');
>>> $role->givePermissionTo('new_permission');
```

---

## 🎯 Common Permissions

### Supervisor
- `view_incidents`
- `manage_witnesses`
- `export_reports`

### HR
- `view_incidents`
- `manage_incidents`
- `assign_cases`
- `export_reports`

### PMD
- `review_medical_cases`
- `approve_medical_reports`
- `export_reports`

### Admin
- `manage_users`
- `assign_roles`
- `view_all_data`
- Full system access

---

## 🐛 Troubleshooting

### Problem: Link doesn't appear for user with permission

**Solutions:**
1. Clear cache: `php artisan permission:cache-reset`
2. Check permission name matches exactly (case-sensitive)
3. Verify user actually has the permission in database
4. Check `@can` directive is properly closed with `@endcan`

### Problem: User gets 403 error when accessing link

**Solutions:**
1. Add middleware to route: `->middleware('permission:permission_name')`
2. Check permission name in route matches UI
3. Verify controller has authorization check
4. Clear route cache: `php artisan route:clear`

### Problem: Component doesn't work

**Solutions:**
1. Check component file exists in `resources/views/components/`
2. Verify props are passed correctly
3. Clear view cache: `php artisan view:clear`
4. Check Laravel version supports components (8.x+)

---

## 📞 Support

### Need Help?
1. Check **[PERMISSION_BASED_UI_GUIDE.md](./PERMISSION_BASED_UI_GUIDE.md)** for detailed explanations
2. Check **[PERMISSION_UI_CHEATSHEET.md](./PERMISSION_UI_CHEATSHEET.md)** for quick syntax
3. Review existing dashboard implementations in `resources/views/dashboards/`
4. Check Laravel logs: `storage/logs/laravel.log`

### Contributing
When you add new permission-based features:
1. Follow the patterns in this documentation
2. Use the provided components when possible
3. Update documentation if you create new patterns
4. Test thoroughly with different user roles

---

## 📝 Version History

- **v1.0** (2024-12-10)
  - Initial permission-based UI system
  - Created permission-menu-item component
  - Created permission-button component
  - Added custom Blade directives
  - Created comprehensive documentation

---

## 🔗 Related Resources

- [Laravel Authorization Docs](https://laravel.com/docs/authorization)
- [Spatie Permission Package](https://spatie.be/docs/laravel-permission)
- [Blade Components](https://laravel.com/docs/blade#components)
- [Blade Directives](https://laravel.com/docs/blade#custom-if-statements)

