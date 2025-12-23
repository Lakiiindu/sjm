# SJM Admin Module - Quick Start Guide

## Installation (5 Minutes)

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Run migrations
php artisan migrate

# 4. Seed demo data
php artisan db:seed --class=AdminDemoSeeder

# 5. Build assets
npm run build

# 6. Start server (in separate terminal)
php artisan serve
```

## Login Credentials

After seeding:
- **Admin**: admin@sjm.com / password
- **Manager**: manager@sjm.com / password
- **Staff**: staff@sjm.com / password

## Quick Feature Tour

### 1. Reports Dashboard (`/admin/reports`)
- Select report type from dropdown
- Choose date range
- Click "Generate Report"
- View interactive charts and metrics
- Export to PDF or CSV

### 2. Backup & Restore (`/admin/backup`)
- Click "Create Manual Backup"
- View backup history in table
- Download backup files
- Restore from backup (with confirmation)

### 3. System Logs (`/admin/logs`)
- Search logs by keyword
- Filter by level (info, warning, error, critical)
- Filter by module (authentication, backup, reports, etc.)
- Click "View" to see full log details

### 4. Notifications (Bell Icon - Top Right)
- Click bell icon to view notifications
- Red badge shows unread count
- Click checkmark to mark as read
- Click "Mark all read" to clear all

## Using System Logging

In your code:
```php
use App\Models\SystemLog;

SystemLog::log(
    'info',              // level: info, warning, error, critical
    'inventory',         // module name
    'item_created',      // action
    'New item added',    // message
    ['item_id' => 123]   // optional metadata
);
```

## Sending Notifications

```php
use App\Models\Notification;

Notification::notify(
    $userId,                    // user ID
    'Backup Complete',          // title
    'Backup created at 2AM',    // message
    'info'                      // type: info, warning, critical
);
```

## Running Scheduled Backups

### For Development (Manual)
```bash
php artisan backup:database
```

### For Production (Cron)
Add to crontab:
```
0 2 * * * cd /path/to/sjm && php artisan backup:database
0 3 * * * cd /path/to/sjm && php artisan backup:cleanup --days=30
```

## Customizing Reports

Edit `app/Services/ReportService.php` to customize report queries:

```php
public function generateInventoryReport(string $startDate, string $endDate): array
{
    // Add your inventory queries here
    $items = Inventory::whereBetween('created_at', [$startDate, $endDate])->get();

    return [
        'total_items' => $items->count(),
        'total_value' => $items->sum('value'),
        'items_by_category' => $items->groupBy('category'),
        'period' => ['start' => $startDate, 'end' => $endDate],
    ];
}
```

## Design Customization

### Colors
Edit `resources/css/app.css`:
```css
@theme {
    --color-gold: #d4af37;        /* Change primary color */
    --color-black: #050505;       /* Change background */
    --color-panel: #121212;       /* Change panel color */
}
```

### Fonts
Replace in `resources/css/app.css`:
```css
@import url('https://fonts.googleapis.com/css2?family=YourFont:wght@400;700&display=swap');

@theme {
    --font-sans: 'YourFont', sans-serif;
}
```

## Troubleshooting

### Can't access admin pages
- Make sure your user has `role = 'admin'`
- Check: `php artisan tinker` → `User::find(1)->role`

### Charts not showing
- Check browser console for errors
- Ensure Chart.js CDN is accessible
- Clear browser cache

### Backups failing
- Check storage permissions: `chmod -R 775 storage`
- Ensure `storage/app/backups` directory exists
- Check error in `backups` table

### Notifications not updating
- Check browser console for AJAX errors
- Verify CSRF token is present in page
- Check route: `php artisan route:list | grep notifications`

## Performance Tips

1. **Logs**: Add index on frequently queried columns
2. **Backups**: Run cleanup command weekly
3. **Notifications**: Mark old notifications as read
4. **Reports**: Cache report data for large datasets

## Security Checklist

- [ ] Change default admin password
- [ ] Enable HTTPS in production
- [ ] Set `APP_DEBUG=false` in production
- [ ] Configure proper file permissions
- [ ] Set up regular backups schedule
- [ ] Enable Laravel's rate limiting
- [ ] Review and audit system logs regularly

## Support

For issues or questions:
1. Check `storage/logs/laravel.log`
2. Review system logs at `/admin/logs`
3. Check database table structures
4. Verify all migrations ran successfully

---

Happy Managing! ✨
