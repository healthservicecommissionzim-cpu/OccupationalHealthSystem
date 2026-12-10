# Permission-Based UI Cheat Sheet

## Quick Reference for Adding Permission-Based Features

---

## 1. Basic Syntax

### Show element if user has permission
```blade
@can('permission_name')
    <a href="#">Link</a>
@endcan
```

### Show element if user has ANY of multiple permissions
```blade
@canany(['permission1', 'permission2'])
    <div>Content</div>
@endcanany
```

### Show different content based on permission
```blade
@can('edit_items')
    <button>Edit</button>
@else
    <button disabled>View Only</button>
@endcan
```

### Check if user does NOT have permission
```blade
@cannot('delete_items')
    <p class="warning">You cannot delete items</p>
@endcannot
```

---

## 2. Using Components

### Menu Item
```blade
<x-permission-menu-item 
    permission="manage_witnesses"
    route="supervisor.witnesses"
    icon="fa-solid fa-users-viewfinder"
    label="Witness Management"
/>
```

### Button
```blade
<x-permission-button 
    permission="export_reports"
    route="reports.export"
    icon="fa-solid fa-file-export"
    label="Export Report"
    variant="primary"
/>
```

---

## 3. Common Patterns

### Sidebar Menu
```blade
@can('view_incidents')
<a href="{{ route('incidents.index') }}" 
   class="menu-link">
    <i class="fa-solid fa-list"></i>
    <span>All Incidents</span>
</a>
@endcan
```

### Dashboard Card
```blade
@can('view_reports')
<div class="dashboard-card">
    <h3>Reports</h3>
    <p>{{ $reportCount }}</p>
    <a href="{{ route('reports.index') }}">View All</a>
</div>
@endcan
```

### Table Actions
```blade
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
```

---

## 4. Step-by-Step: Adding New Feature

### Step 1: Create Permission (Database/Seeder)
```php
Permission::create(['name' => 'manage_witnesses', 'guard_name' => 'web']);
```

### Step 2: Assign to Role
```php
$role = Role::findByName('supervisor');
$role->givePermissionTo('manage_witnesses');
```

### Step 3: Protect Route
```php
Route::get('/supervisor/witnesses', [SupervisorController::class, 'witnesses'])
    ->name('supervisor.witnesses')
    ->middleware('permission:manage_witnesses');
```

### Step 4: Add to Dashboard
```blade
@can('manage_witnesses')
<a href="{{ route('supervisor.witnesses') }}" class="menu-link">
    <i class="fa-solid fa-users-viewfinder"></i>
    <span>Witness Management</span>
</a>
@endcan
```

### Step 5: Protect Controller
```php
public function witnesses()
{
    $this->authorize('manage_witnesses');
    // Your code here
}
```

---

## 5. Available Permissions in System

### Supervisor Permissions
- `view_incidents`
- `manage_witnesses`
- `export_reports`

### HR Permissions
- `view_incidents`
- `manage_incidents`
- `assign_cases`
- `export_reports`

### PMD Permissions
- `review_medical_cases`
- `approve_medical_reports`
- `export_reports`

### Admin Permissions
- Full access via `*` wildcard or individual permissions

---

## 6. Font Awesome Icons Reference

Common icons for dashboard features:

```blade
<i class="fa-solid fa-chart-pie"></i>          <!-- Dashboard -->
<i class="fa-solid fa-triangle-exclamation"></i> <!-- Incidents -->
<i class="fa-solid fa-users-viewfinder"></i>    <!-- Witnesses -->
<i class="fa-solid fa-file-export"></i>         <!-- Export -->
<i class="fa-solid fa-clipboard-check"></i>     <!-- Reports -->
<i class="fa-solid fa-person-hiking"></i>       <!-- Return to Work -->
<i class="fa-solid fa-calendar"></i>            <!-- Monthly/Date -->
<i class="fa-solid fa-headset"></i>             <!-- Support -->
<i class="fa-solid fa-gear"></i>                <!-- Settings -->
<i class="fa-solid fa-user-tie"></i>            <!-- Management -->
<i class="fa-solid fa-stethoscope"></i>         <!-- Medical -->
<i class="fa-solid fa-shield"></i>              <!-- Safety -->
```

---

## 7. Tailwind CSS Classes for Menu Items

### Standard Menu Item
```blade
class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg 
       text-ink-soft hover:bg-brand-soft 
       border-l-[3px] border-transparent hover:border-brand 
       transition-all font-medium text-[13px]"
```

### Active Menu Item
```blade
class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg 
       text-ink-soft bg-brand-soft 
       border-l-[3px] border-brand 
       transition-all font-medium text-[13px]"
```

### Button (Primary)
```blade
class="flex items-center justify-center gap-2 
       px-3 md:px-4 py-2 md:py-2.5 
       bg-brand text-surface rounded-lg 
       text-xs md:text-sm font-medium 
       hover:bg-brand-deep transition-colors shadow-sm 
       w-full sm:w-auto"
```

---

## 8. Testing Checklist

After adding a permission-based feature:

- [ ] User WITH permission can see the UI element
- [ ] User WITH permission can access the route
- [ ] User WITHOUT permission cannot see the UI element
- [ ] User WITHOUT permission gets 403 if they access route directly
- [ ] Clear cache: `php artisan cache:clear`
- [ ] Test on mobile viewport (responsive)

---

## 9. Troubleshooting

### Link doesn't appear
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan permission:cache-reset

# Check permission exists in database
SELECT * FROM permissions WHERE name = 'your_permission_name';

# Check role has permission
SELECT * FROM role_has_permissions WHERE permission_id = X;
```

### Gets 403 when clicking link
1. Check route middleware matches permission name
2. Check controller authorization
3. Verify permission spelling (case-sensitive)

---

## 10. Related Commands

```bash
# Clear permission cache
php artisan permission:cache-reset

# Create permission via tinker
php artisan tinker
Permission::create(['name' => 'new_permission']);

# Assign permission to role
$role = Role::findByName('supervisor');
$role->givePermissionTo('new_permission');

# Check user permissions
$user = User::find(1);
$user->getAllPermissions();
$user->can('permission_name');
```

---

## Need More Help?

📖 Full Guide: `PERMISSION_BASED_UI_GUIDE.md`  
📂 Examples: Check existing dashboards in `resources/views/dashboards/`  
🔧 Components: `resources/views/components/permission-*.blade.php`

