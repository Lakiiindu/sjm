# SJM Admin Module - Setup Complete

## Overview
A comprehensive admin module has been built for the Secure Jewellery Management system with luxury dark UI theme featuring Reports, Backup & Restore, System Logs, and Notifications.

## Features Implemented

### 1. Reports Dashboard
- Interactive report generation for:
  - Inventory Reports
  - Sales Reports
  - Valuation Reports
  - User Activity Reports
  - Security Reports
- Date range filtering
- Real-time Chart.js visualizations
- Export to PDF and CSV
- Glassmorphism UI with gold accents

### 2. Backup & Restore System
- Manual backup creation
- Scheduled daily backups (via artisan command)
- Backup history tracking
- Restore functionality with confirmation modal
- Download backup archives
- Automatic cleanup of old backups

### 3. System Logs Viewer
- Searchable log entries
- Filter by level (info, warning, error, critical)
- Filter by module
- Date range filtering
- Paginated results
- Detailed log view modal
- Real-time refresh capability

### 4. Notification System
- Bell icon with unread badge
- Dropdown notification list
- Mark as read functionality
- Mark all as read
- Real-time updates every 30 seconds
- Notification types: info, warning, critical

## Database Schema

### Tables Created
- `system_logs` - All system activity logs
- `notifications` - User notifications
- `backups` - Backup history and metadata
- `users` (updated) - Added `role` field for admin access

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Run Migrations
```bash
php artisan migrate
```

### 4. Seed Demo Data (Recommended)
Run the demo seeder to create admin users and sample data:
```bash
php artisan db:seed --class=AdminDemoSeeder
```

This creates:
- **Admin User**: admin@sjm.com / password
- **Manager User**: manager@sjm.com / password
- **Staff User**: staff@sjm.com / password
- Sample system logs
- Sample notifications

**OR** Create Admin User Manually:
```bash
php artisan tinker
```
```php
$user = \App\Models\User::find(1);
$user->role = 'admin';
$user->save();
```

### 5. Build Assets
```bash
npm run build
```

### 6. Schedule Backups (Optional)
Add to your crontab:
```
0 2 * * * cd /path/to/project && php artisan backup:database
0 3 * * * cd /path/to/project && php artisan backup:cleanup
```

## Access URLs

Once setup is complete:
- Reports Dashboard: `/admin/reports`
- Backup & Restore: `/admin/backup`
- System Logs: `/admin/logs`
- Notifications: `/admin/notifications`

## Design Theme

### Colors
- Primary Gold: `#d4af37`
- Background: `#050505` (deep black)
- Panel: `#121212` (dark glass)
- Text: `#ffffff` (main), `#a0a0a0` (muted)

### Typography
- Headings: Playfair Display (serif)
- UI Text: Inter
- System/Code: JetBrains Mono

### Effects
- Glassmorphism panels with backdrop blur
- Gold glow on hover
- Smooth cubic-bezier transitions
- Custom luxury scrollbars

## Security Features

✓ Admin-only access via middleware
✓ CSRF protection on all forms
✓ Audit logging for system actions
✓ Restore requires confirmation
✓ Role-based access control

## API Endpoints

### Reports
- `POST /admin/reports/generate` - Generate report
- `POST /admin/reports/export-pdf` - Export PDF
- `POST /admin/reports/export-csv` - Export CSV

### Backup
- `POST /admin/backup/create` - Create backup
- `POST /admin/backup/restore` - Restore from backup
- `GET /admin/backup/download/{id}` - Download backup

### Logs
- `GET /admin/logs/fetch` - Fetch logs with filters
- `GET /admin/logs/{id}` - Get log details

### Notifications
- `GET /admin/notifications/fetch` - Fetch notifications
- `POST /admin/notifications/{id}/read` - Mark as read
- `POST /admin/notifications/read-all` - Mark all as read

## Files Created

### Backend
- Models: `SystemLog`, `Notification`, `Backup`
- Controllers: `ReportController`, `BackupController`, `LogController`, `NotificationController`
- Services: `ReportService`, `BackupService`, `PdfService`
- Middleware: `AdminMiddleware`
- Commands: `BackupDatabase`, `CleanupOldBackups`

### Frontend
- Layout: `resources/views/layouts/admin.blade.php`
- Views: Reports, Backup, Logs, Notifications pages
- Styles: Custom Tailwind theme with luxury dark palette
- JavaScript: Chart.js integration, interactive components

### Migrations
- `create_system_logs_table`
- `create_notifications_table`
- `create_backups_table`
- `add_role_to_users_table`

### Seeders
- `AdminDemoSeeder` - Creates demo admin users and sample data

## Notes

- The PDF export currently generates HTML format. For production, integrate a library like DomPDF or wkhtmltopdf
- Backup system uses SQLite database and storage directory
- Notification bell automatically polls every 30 seconds
- All timestamps use the application timezone
- Chart.js is loaded from CDN for reports

## Next Steps

1. Run the setup commands listed above
2. Create an admin user
3. Navigate to `/admin/reports` to access the admin panel
4. Customize report queries in `ReportService` for your specific inventory/sales data
5. Configure backup schedule in production
6. Add additional notification triggers as needed

---

Built with Laravel 12, Tailwind CSS 4, and Chart.js
