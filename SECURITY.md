# LifeTag Security Implementation Guide

## 🔒 Security Layers Implemented

### 1. Database-Level Security

**Files Available:**
- `database/secure_database.sql` - Full security setup (changes root password)
- `database/secure_database_no_root.sql` - Recommended (keeps root password unchanged)

**Actions Required:**

**Option 1: Keep Root Password (RECOMMENDED)**
```bash
# Run this in phpMyAdmin SQL tab:
# Copy contents of: database/secure_database_no_root.sql
# 1. Creates dedicated 'lifetag_user' with limited privileges
# 2. Grants only SELECT, INSERT, UPDATE, DELETE permissions
# 3. Does NOT grant DROP, ALTER, CREATE, or other dangerous permissions
# 4. Root password remains unchanged
```

**Option 2: Change Root Password (Production)**
```bash
# Run this in phpMyAdmin SQL tab:
# Copy contents of: database/secure_database.sql
# Does everything in Option 1, PLUS:
# 5. Changes root password to: YourStrongRootPassword2025!
```

**After running either SQL script, update `.env`:**
```env
DB_USERNAME=lifetag_user
DB_PASSWORD=LifeTag@SecurePass2025!
```

**Verify Setup:**
```sql
-- Check user was created
SELECT user, host FROM mysql.user WHERE user = 'lifetag_user';

-- Verify limited privileges (should only show SELECT, INSERT, UPDATE, DELETE)
SHOW GRANTS FOR 'lifetag_user'@'localhost';
```

---

### 2. Application-Level Security (Laravel Policies)

**Implemented Policies:**
- `app/Policies/PatientPolicy.php` - Controls patient data access
- `app/Policies/MedicalRecordPolicy.php` - Controls medical record access
- `app/Policies/AppointmentPolicy.php` - Controls appointment access

**Helper Trait:**
- `app/Traits/HasRolePermissions.php` - Reusable permission methods

---

## 👥 Role-Based Access Control

### Admin (Pediatrician/Clinic Staff)
✅ Full system access
✅ View/edit/delete all patients
✅ Create/edit/delete medical records, prescriptions, diagnoses, vaccinations
✅ Manage all appointments (approve, complete, cancel)
✅ Manage NFC tags (create, assign, unassign, delete)
✅ Delete/restore records (soft delete system)
✅ View audit logs
✅ Manage support tickets
✅ Access verification workflows

### Parent (Guardian/Family Member)
✅ View ONLY their own children's data (linked via patient_parent_links)
✅ Book appointments for their linked children
✅ View medical records (read-only)
✅ View vaccination history
✅ View prescriptions and diagnoses
✅ Cancel ONLY pending appointments
✅ Create support tickets
✅ Receive notifications
❌ Cannot edit medical information
❌ Cannot see other children's data
❌ Cannot approve appointments
❌ Cannot delete or restore records
❌ Cannot manage NFC tags
❌ Cannot access admin features

---

## 🛡️ How to Use Policies in Controllers

### Example 1: Check before viewing a patient
```php
public function show(Patient $patient)
{
    // Automatically checks policy
    $this->authorize('view', $patient);
    
    return view('patients.show', compact('patient'));
}
```

### Example 2: Filter patients for parents
```php
public function index()
{
    $patients = Patient::query();
    
    // Parents only see their children
    if (auth()->user()->isParent()) {
        $patientIds = auth()->user()->getAccessiblePatientIds();
        $patients->whereIn('id', $patientIds);
    }
    
    return view('patients.index', [
        'patients' => $patients->get()
    ]);
}
```

### Example 3: Check permissions in Blade
```blade
@can('update', $patient)
    <a href="{{ route('patients.edit', $patient) }}">Edit Patient</a>
@endcan

@can('create', App\Models\MedicalRecord::class)
    <a href="{{ route('medical-records.create') }}">Add Medical Record</a>
@endcan
```

---

## 🔑 Helper Methods Available

**On User model (via HasRolePermissions trait):**

```php
$user->isAdmin()                    // true if role === 'admin'
$user->isStaff()                    // true if role === 'staff'
$user->isParent()                   // true if role === 'parent'
$user->hasClinicalAccess()          // true if admin or staff
$user->canAccessPatient($patientId) // true if user can access this patient
$user->getAccessiblePatientIds()    // array of patient IDs user can access
```

---

## 📋 Security Checklist

### Database Security
- [ ] Run `database/secure_database.sql` in MySQL
- [ ] Update `.env` with new database credentials
- [ ] Test application still connects to database
- [ ] Verify root password is changed
- [ ] Verify lifetag_user cannot DROP tables

### Application Security
- [x] Policies created for Patient, MedicalRecord, Appointment
- [x] HasRolePermissions trait implemented
- [x] User model updated with trait
- [x] Authorization applied in Patient, Appointment, MedicalRecord controllers
- [x] `@can` directives added in admin views
- [x] Parent-child access restrictions enforced
- [ ] Extend authorization to Vaccination, Prescription, Diagnosis controllers
- [ ] Add `@can` directives in parent portal views
- [ ] Test parent cannot access other children's data
- [ ] Test admin can see all patients

### Testing Security
```bash
# Test as parent user
php artisan tinker
$parent = User::where('email', 'parent@lifetag.com')->first();
$this->actingAs($parent);

# Try to access another child's patient record (should fail)
$patient = Patient::first();
Gate::allows('view', $patient); // Should return false if not their child

# Test as admin
$admin = User::where('email', 'admin@lifetag.com')->first();
$this->actingAs($admin);
Gate::allows('view', $patient); // Should return true
```

---

## 🚨 Common Security Patterns

### Pattern 1: Scope queries by user permissions
```php
public function index()
{
    $query = Patient::query();
    
    // Auto-filter for parents
    if (auth()->user()->isParent()) {
        $query->whereHas('patientParentLinks', function($q) {
            $q->where('parent_user_id', auth()->id());
        });
    }
    
    return $query->get();
}
```

### Pattern 2: Check before any action
```php
public function update(Request $request, Patient $patient)
{
    $this->authorize('update', $patient);
    
    // Safe to proceed - user has permission
    $patient->update($request->validated());
}
```

### Pattern 3: Different views for different roles
```php
@if(auth()->user()->hasClinicalAccess())
    {{-- Show edit buttons, delete options --}}
@else
    {{-- Read-only view for parents --}}
@endif
```

---

## 📊 What's Protected

| Resource | Admin/Staff | Parents |
|----------|-------------|---------|
| View all patients | ✅ | ❌ Only their children |
| Edit patient info | ✅ | ⚠️ Limited (contact info only) |
| Create medical records | ✅ | ❌ |
| View medical records | ✅ All | ✅ Their children only |
| Edit medical records | ✅ | ❌ |
| Delete records | ⚠️ Admin only | ❌ |
| Create appointments | ✅ | ✅ For their children |
| Cancel appointments | ✅ | ⚠️ Only pending ones |
| Create prescriptions | ✅ | ❌ |
| View audit logs | ✅ | ❌ |

---

## 🔐 Next Steps

1. **Run the database security script**
2. **Update `.env` file**
3. **Add authorization to all controllers**
4. **Add `@can` directives to all views**
5. **Test with different user roles**
6. **Enable audit logging for sensitive actions**

---

## 💡 Tips

- Always use `$this->authorize()` before sensitive actions
- Filter queries based on user role automatically
- Never trust client-side data - always verify permissions server-side
- Log all access to medical records in audit_logs table
- Use `@can` directives to hide UI elements users shouldn't access
