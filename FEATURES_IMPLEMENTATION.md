# New Features Implementation

## 1. Reports Page with Exportable Charts

### Location
- **Route**: `/admin/reports`
- **Controller**: `App\Http\Controllers\Admin\ReportController`
- **View**: `resources/views/admin/reports/index.blade.php`

### Features
- **Appointments Overview**: Line chart showing appointments over time by status (confirmed, pending, cancelled)
- **Patient Demographics**: 
  - Gender distribution (doughnut chart)
  - Age group distribution (bar chart)
- **Vaccinations**: Bar chart showing most administered vaccines
- **Inventory**: 
  - Pie chart of inventory by category
  - Low stock items table
- **Visits Over Time**: Line chart tracking patient visits

### Export Functionality
- Individual chart export (PNG format)
- Export all charts at once
- Charts are generated using Chart.js library
- Data is fetched dynamically via AJAX

### API Endpoints
- `GET /admin/reports/appointments-data`
- `GET /admin/reports/patients-data`
- `GET /admin/reports/vaccinations-data`
- `GET /admin/reports/inventory-data`
- `GET /admin/reports/visits-data`

---

## 2. Audit Logs

### Location
- **Routes**: 
  - `/admin/audit-logs` (list)
  - `/admin/audit-logs/{id}` (details)
- **Controller**: `App\Http\Controllers\Admin\AuditLogController`
- **Views**: 
  - `resources/views/admin/audit-logs/index.blade.php`
  - `resources/views/admin/audit-logs/show.blade.php`

### Features
- **Automatic Logging**: All changes to important models are automatically logged
- **Tracked Models**: Patient, Appointment, Vaccination, Prescription, InventoryItem, User, NfcTag
- **Filtering**: Filter by action, model type, user, date range, or search
- **Detailed View**: Shows old values and new values for updates
- **Captured Information**:
  - User who performed the action
  - Action type (created, updated, deleted)
  - Model type and ID
  - Description
  - Old and new values (JSON)
  - IP address
  - User agent
  - Timestamp

### Implementation
- **Observer**: `App\Observers\AuditLogObserver`
- **Model**: `App\Models\AuditLog`
- Registered in `App\Providers\AppServiceProvider`

---

## 3. Notification System with Email Integration

### Location
- **Admin Routes**: `/admin/notifications`
- **Parent Routes**: `/parent/notifications`
- **Controllers**: 
  - `App\Http\Controllers\Admin\NotificationController`
  - `App\Http\Controllers\Parent\NotificationController`
- **Service**: `App\Services\NotificationService`

### Features

#### In-App Notifications
- View all notifications
- Filter by type and read status
- Mark individual or all notifications as read
- Delete notifications
- Real-time unread count

#### Email Notifications
Three types of email notifications:

1. **Appointment Reminders**
   - Sent 1 day before appointment
   - Includes patient details, date, time, purpose
   - Sent to all linked parents/guardians
   - Template: `emails.appointment-reminder`

2. **Low Stock Alerts**
   - Sent to all admins
   - Lists items below threshold
   - Shows current quantity vs. threshold
   - Template: `emails.low-stock-notification`

3. **Immediate Action Notifications**
   - Configurable urgent notifications
   - Sent to specific users or all admins
   - Template: `emails.immediate-action-notification`

#### Automated Checks
- **Command**: `php artisan notifications:send-scheduled`
- **Schedule**: 
  - Daily at 9:00 AM (appointment reminders & inventory check)
  - Daily at 2:00 PM (inventory check)
- Configured in `routes/console.php`

### Mail Configuration
Make sure to configure mail settings in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Notification Types
- `appointment_reminder` - Upcoming appointments
- `low_stock` - Inventory below threshold
- `immediate_action` - Urgent actions required
- Custom types can be added as needed

### API Endpoints
- `GET /admin/notifications/unread-count`
- `GET /parent/notifications/unread-count`

---

## 4. Profile Settings

### Location
- **Route**: `/profile` (available to all authenticated users)
- **Controller**: `App\Http\Controllers\ProfileController`
- **View**: `resources/views/profile/edit.blade.php`

### Features

#### Profile Information
- Update full name
- Update email address
- Update phone number
- Update address
- View role (read-only)

#### Password Management
- Change password with current password verification
- Password confirmation required
- Minimum 8 characters enforced
- Uses Laravel's password validation rules

#### Security
- Email uniqueness validation (excluding current user)
- Current password verification for password changes
- CSRF protection
- Form validation with error messages

### Routes
- `GET /profile` - Show profile edit form
- `PATCH /profile` - Update profile information
- `PATCH /profile/password` - Update password

---

## Setup Instructions

### 1. Run Database Migrations
```bash
php artisan migrate
```

### 2. Configure Mail Settings
Edit your `.env` file with appropriate mail credentials (see Mail Configuration section above).

### 3. Set Up Task Scheduling
For automated notifications, add this to your crontab (Linux/Mac) or Task Scheduler (Windows):

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Or manually run the notification command:
```bash
php artisan notifications:send-scheduled
```

### 4. Test Email Sending
```bash
php artisan tinker
>>> \Illuminate\Support\Facades\Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });
```

---

## Usage Examples

### Sending a Custom Notification

```php
use App\Services\NotificationService;
use App\Models\User;

$notificationService = app(NotificationService::class);
$admin = User::where('role', 'admin')->first();

$notificationService->sendImmediateActionNotification(
    $admin,
    'Critical System Alert',
    'Database backup failed. Immediate attention required.',
    ['server' => 'prod-01', 'time' => now()->toDateTimeString()]
);
```

### Manually Check Appointments
```php
use App\Services\NotificationService;

$notificationService = app(NotificationService::class);
$notificationService->checkUpcomingAppointments();
```

### Manually Check Inventory
```php
use App\Services\NotificationService;

$notificationService = app(NotificationService::class);
$notificationService->checkInventoryLevels();
```

---

## Testing

### Test Audit Logs
1. Create, update, or delete any tracked model
2. Navigate to `/admin/audit-logs`
3. Verify the action was logged with correct details

### Test Notifications
1. Create an appointment for tomorrow
2. Run: `php artisan notifications:send-scheduled`
3. Check email and in-app notifications

### Test Reports
1. Navigate to `/admin/reports`
2. Verify all charts load with data
3. Click "Export" on any chart to download PNG
4. Click "Export All Charts" to download all

### Test Profile Settings
1. Navigate to `/profile`
2. Update your name and email
3. Change your password
4. Verify changes are saved correctly

---

## Notes

- All email notifications are queued for better performance
- Audit logs are automatically created for model changes
- Charts use Chart.js v4 and are fully responsive
- Notifications support dark mode
- Profile settings are available to all authenticated users regardless of role
