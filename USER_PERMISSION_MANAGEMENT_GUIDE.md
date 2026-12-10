# Individual User Permission Management Guide

## Overview

This guide explains how to grant or revoke permissions for **specific individual users** without affecting their entire role.

---

## 🎯 Understanding Permission Levels

### Level 1: Role-Based (Group)
```
supervisor role → has "export_reports"
    ├── John (supervisor) → ✅ has export_reports (from role)
    ├── Jane (supervisor) → ✅ has export_reports (from role)
    └── Peter (supervisor) → ✅ has export_reports (from role)
```
**When you remove from role:** ALL supervisors lose it

### Level 2: User-Based (Individual)
```
John (supervisor) → ✅ direct permission "manage_sensitive_data"
Jane (supervisor) → ❌ no direct permission
Peter (supervisor) → ❌ no direct permission
```
**When you remove from John:** Only John loses it, others unaffected

---

## 🔄 Permission Resolution

The system checks permissions in this order:

```
1. Check user's DIRECT permissions
   ↓ (if not found)
2. Check user's ROLE permissions
   ↓ (if not found)
3. Permission denied
```

**Example:**
```
User: John
Role: supervisor (has "view_incidents")
Direct: "export_sensitive_data"

Can John view incidents? ✅ Yes (from role)
Can John export sensitive data? ✅ Yes (direct permission)
Can Jane export sensitive data? ❌ No (doesn't have direct permission)
```

---

## 💻 Methods to Manage Individual Permissions

### Method 1: Using Tinker (Quick & Direct)

```bash
php artisan tinker
```

#### Give Permission to Specific User
```php
// Find the user
$user = User::where('email', 'john@hsc.org.zw')->first();
// Or by ID
$user = User::find(123);

// Give permission
$user->givePermissionTo('permission_name');

// Give multiple permissions
$user->givePermissionTo(['permission1', 'permission2', 'permission3']);
```

#### Remove Permission from Specific User
```php
$user = User::where('email', 'john@hsc.org.zw')->first();

// Remove one permission
$user->revokePermissionTo('permission_name');

// Remove all direct permissions (keeps role permissions)
$user->permissions()->detach();
```

#### Check User's Permissions
```php
$user = User::find(123);

// All permissions (role + direct)
$user->getAllPermissions();

// Only direct permissions
$user->permissions; // or $user->getDirectPermissions()

// Check specific permission
$user->hasPermissionTo('permission_name'); // boolean
```

### Method 2: Using Database (Advanced)

```sql
-- Give permission to user
INSERT INTO model_has_permissions (permission_id, model_type, model_id)
VALUES (
    (SELECT id FROM permissions WHERE name = 'permission_name'),
    'App\\Models\\User',
    123  -- user_id
);

-- Remove permission from user
DELETE FROM model_has_permissions
WHERE model_id = 123
  AND model_type = 'App\\Models\\User'
  AND permission_id = (SELECT id FROM permissions WHERE name = 'permission_name');

-- View user's direct permissions
SELECT p.name, p.guard_name
FROM permissions p
INNER JOIN model_has_permissions mp ON p.id = mp.permission_id
WHERE mp.model_id = 123
  AND mp.model_type = 'App\\Models\\User';
```

### Method 3: Admin UI (Recommended - To Be Built)

Create a user permission management interface in your admin panel.

---

## 🎨 UI Components Already Support This!

The components we built **automatically work** with individual permissions:

```blade
{{-- This checks BOTH role AND direct permissions --}}
<x-permission-menu-item 
    permission="special_feature"
    route="special.route"
    icon="fa-solid fa-star"
    label="Special Feature"
/>
```

**Result:**
- User has permission via role → Shows ✅
- User has permission directly → Shows ✅
- User has permission via BOTH → Shows ✅ (no duplicate)
- User has NO permission → Hidden ❌

---

## 📋 Real-World Use Cases

### Use Case 1: Temporary Access

**Scenario:** Give John temporary access to delete incidents for data cleanup.

```php
// Give access
$john = User::where('email', 'john@hsc.org.zw')->first();
$john->givePermissionTo('delete_incidents');

// John can now see delete buttons
// After cleanup is done...

// Remove access
$john->revokePermissionTo('delete_incidents');
```

### Use Case 2: Acting Head of Department

**Scenario:** Jane (supervisor) temporarily acts as HOD while HOD is on leave.

```php
$jane = User::where('email', 'jane@hsc.org.zw')->first();

// Give HOD permissions without changing role
$jane->givePermissionTo([
    'approve_hod_reports',
    'escalate_to_hr',
    'view_department_analytics'
]);

// When HOD returns...
$jane->revokePermissionTo([
    'approve_hod_reports',
    'escalate_to_hr',
    'view_department_analytics'
]);
```

### Use Case 3: Regional Super-User

**Scenario:** Peter (supervisor) is the go-to person for Harare region.

```php
$peter = User::where('email', 'peter@hsc.org.zw')->first();

// Give additional permissions
$peter->givePermissionTo([
    'view_regional_dashboard',
    'export_regional_reports',
    'manage_regional_witnesses'
]);

// Other supervisors don't get these
```

### Use Case 4: Restricted Supervisor

**Scenario:** New supervisor Sarah should NOT export reports yet (training period).

```php
$sarah = User::where('email', 'sarah@hsc.org.zw')->first();

// Even though supervisor role has "export_reports",
// we can explicitly deny it for Sarah
$sarah->revokePermissionTo('export_reports');

// Note: This requires checking if she inherited it from role first
```

---

## ⚠️ Important Considerations

### 1. Role Permissions Take Precedence

If a user has a permission from their **role**, you **cannot remove** it via direct permission removal.

```php
// supervisor role has "view_incidents"
$user->revokePermissionTo('view_incidents'); // This won't work!

// User still has permission because it's from their role
$user->hasPermissionTo('view_incidents'); // Still TRUE
```

**Solution:** Either:
- Remove the role from the user
- Remove permission from the entire role
- Use Laravel Policy with explicit deny logic

### 2. Clear Cache After Changes

```bash
php artisan permission:cache-reset
```

Always clear cache after modifying permissions!

### 3. Audit Trail

Consider logging individual permission changes:

```php
// When granting
$user->givePermissionTo('permission_name');
Log::info("Permission granted", [
    'user_id' => $user->id,
    'permission' => 'permission_name',
    'granted_by' => auth()->id(),
    'timestamp' => now()
]);

// When revoking
$user->revokePermissionTo('permission_name');
Log::info("Permission revoked", [
    'user_id' => $user->id,
    'permission' => 'permission_name',
    'revoked_by' => auth()->id(),
    'timestamp' => now()
]);
```

---

## 🔧 Recommended Admin Interface

### Feature: User Permission Manager

**Location:** Super Admin Dashboard

**Features:**
1. Search for user
2. View their current permissions (role + direct)
3. Add direct permissions
4. Remove direct permissions
5. View permission history

**UI Mockup:**
```
┌─────────────────────────────────────────────────┐
│ User Permission Manager                         │
├─────────────────────────────────────────────────┤
│                                                 │
│ User: John Doe (john@hsc.org.zw)               │
│ Role: Supervisor                                │
│                                                 │
│ Permissions from Role:                          │
│ ✅ view_incidents                               │
│ ✅ manage_witnesses                             │
│ ✅ export_reports                               │
│                                                 │
│ Direct Permissions (Individual):                │
│ ⭐ export_sensitive_data [Remove]              │
│ ⭐ delete_old_records [Remove]                 │
│                                                 │
│ [+ Add Permission] [Save Changes]               │
└─────────────────────────────────────────────────┘
```

---

## 📊 Database Schema

### Tables Involved

```sql
-- User's direct permissions
model_has_permissions
├── permission_id (FK to permissions)
├── model_type (App\Models\User)
└── model_id (user_id)

-- Role's permissions (inherited by all users with that role)
role_has_permissions
├── permission_id (FK to permissions)
└── role_id (FK to roles)

-- User's roles
model_has_roles
├── role_id (FK to roles)
├── model_type (App\Models\User)
└── model_id (user_id)
```

### Query Examples

```sql
-- Get user's direct permissions only
SELECT p.name
FROM permissions p
INNER JOIN model_has_permissions mp ON p.id = mp.permission_id
WHERE mp.model_id = 123  -- user_id
  AND mp.model_type = 'App\\Models\\User';

-- Get user's role permissions
SELECT DISTINCT p.name
FROM permissions p
INNER JOIN role_has_permissions rp ON p.id = rp.permission_id
INNER JOIN model_has_roles mr ON rp.role_id = mr.role_id
WHERE mr.model_id = 123  -- user_id
  AND mr.model_type = 'App\\Models\\User';

-- Get ALL permissions (role + direct)
SELECT DISTINCT p.name
FROM permissions p
LEFT JOIN model_has_permissions mp ON p.id = mp.permission_id AND mp.model_id = 123
LEFT JOIN role_has_permissions rp ON p.id = rp.permission_id
LEFT JOIN model_has_roles mr ON rp.role_id = mr.role_id AND mr.model_id = 123
WHERE (mp.model_id IS NOT NULL) OR (mr.model_id IS NOT NULL);
```

---

## 🚀 Quick Reference Commands

```bash
# Give permission to user
php artisan tinker
>>> User::find(123)->givePermissionTo('permission_name');

# Remove permission from user
>>> User::find(123)->revokePermissionTo('permission_name');

# Check user permissions
>>> User::find(123)->getAllPermissions()->pluck('name');

# Clear cache
>>> Artisan::call('permission:cache-reset');
```

---

## ✅ Best Practices

### 1. Use Role Permissions for Common Access
```php
// GOOD: Most supervisors need this
$supervisorRole->givePermissionTo('view_incidents');
```

### 2. Use Direct Permissions for Exceptions
```php
// GOOD: Only some supervisors need this
$specificUser->givePermissionTo('export_sensitive_data');
```

### 3. Document Individual Permissions
```php
// GOOD: Keep track
$user->givePermissionTo('special_access');
// Add note in user profile or separate tracking table
UserNote::create([
    'user_id' => $user->id,
    'note' => 'Given special_access for regional coordination',
    'expires_at' => now()->addMonths(3)
]);
```

### 4. Regular Audits
```php
// Find users with direct permissions
$usersWithDirectPermissions = User::whereHas('permissions')->get();

// Review quarterly
foreach($usersWithDirectPermissions as $user) {
    Log::info("User has direct permissions", [
        'user' => $user->email,
        'permissions' => $user->getDirectPermissions()->pluck('name')
    ]);
}
```

---

## 🎯 Summary

**Yes, the system supports individual user permissions!**

✅ **What works automatically:**
- UI components check both role AND direct permissions
- No code changes needed
- All existing features work

✅ **What you can do:**
- Grant permission to specific users
- Revoke permission from specific users
- Temporary access grants
- Role-independent permissions

✅ **What you should build:**
- Admin UI for managing individual permissions
- Audit trail for permission changes
- Expiry dates for temporary permissions

---

## 📞 Need Help?

**Examples:**
- Want to give John "export_sensitive_data"? Use tinker command above
- Want to build admin UI? Let me know, I can help create it
- Want to audit who has what? Query the database as shown

The foundation is there, you just need to use it! 🚀
