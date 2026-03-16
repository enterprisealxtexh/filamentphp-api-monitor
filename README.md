# Filament API Monitor

A powerful, production-ready Filament v5 plugin for comprehensive API monitoring, rate limiting, request logging, and IP blocking.

## Features

✨ **Comprehensive API Monitoring**
- Real-time API request logging with detailed metrics
- Response time tracking and analysis
- Status code distribution insights
- HTTP method breakdown

📊 **Beautiful Dashboard**
- Stats cards: Total requests (24h), avg response time, error rate
- Line chart: 7-day request trends
- Bar chart: Top 10 endpoints by request volume
- Fully responsive and dark mode compatible

🚫 **Rate Limiting & IP Blocking**
- Configurable rate limits per API key
- IP address blocking with reason tracking
- Unblock functionality with audit logs
- Auto-blocking after excessive failures

📋 **Request Logging**
- Lightweight async logging (optional)
- Filterable by endpoint, status, IP, date range
- Copy IP addresses and endpoints
- Optional request/response body logging

🔧 **Easy Integration**
- Drop-in Filament plugin (no breaking changes)
- Auto-discovery of migrations
- Publishable configuration
- Works with existing API auth (Sanctum, custom keys)

## Installation

### 1. Add to CommGrid (Local Package)

```bash
composer require enterprisealxtexh/filament-api-monitor --no-update
```

### 2. Run Migrations

```bash
php artisan migrate
# Or publish & customize first:
php artisan vendor:publish --tag=filament-api-monitor-migrations
php artisan migrate
```

### 3. Register Plugin in SuperAdminPanelProvider

Edit `app/Providers/Filament/SuperAdminPanelProvider.php`:

```php
use EnterpriseAlxTech\FilamentApiMonitor\FilamentApiMonitorPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... other config ...
        ->plugins([
            FilamentApiMonitorPlugin::make(),
            // ... other plugins ...
        ]);
}
```

### 4. Add Middleware to API Routes

Edit `routes/api.php`:

```php
use EnterpriseAlxTech\FilamentApiMonitor\Http\Middleware\LogApiRequest;
use EnterpriseAlxTech\FilamentApiMonitor\Http\Middleware\CheckApiBlocklist;

Route::middleware([
    'api',
    LogApiRequest::class,        // Log all requests
    CheckApiBlocklist::class,    // Check IP blocklist
    'throttle:100,1',            // Rate limiting
])->group(function () {
    Route::get('/user', [ApiController::class, 'user']);
    Route::post('/sms/send', [SmsController::class, 'send']);
    // ... other routes ...
});
```

### 5. Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=filament-api-monitor-config
```

Edit `.env`:

```env
# Logging
API_MONITOR_LOGGING_ENABLED=true
API_MONITOR_LOG_RETENTION_DAYS=90

# Rate Limiting
API_MONITOR_RATE_LIMITING_ENABLED=true
API_MONITOR_REQUESTS_PER_MINUTE=100

# IP Blocking
API_MONITOR_IP_BLOCKING_ENABLED=true
API_MONITOR_AUTO_BLOCK_AFTER_FAILURES=10

# Exclude paths from logging
API_MONITOR_EXCLUDE_PATHS=/health,/status
```

## Usage

### Access the Monitoring Dashboard

Navigate to `/super_admin/api-monitoring` in your Filament admin panel.

### What Gets Monitored?

The plugin monitors **all external API calls** made to your endpoints via the LogApiRequest middleware:

1. **SMS API** (`/api/sms/send`, `/api/sms/balance`, `/api/sms/status`)
2. **Custom module APIs** — Any endpoint you add with the middleware
3. **Third-party integrations** — Mpesa, payment gateways, etc.
4. **Future module APIs** — Automatically tracked when added

**Not monitored** (if in exclude list):
- Health checks (`/health`)
- Status endpoints (`/status`)
- Metrics (`/metrics`)
- Custom excluded paths (configurable)

### How It Works: Middleware Flow

When an external request comes in:

```
Request → LogApiRequest Middleware ↓
         (Logs: endpoint, method, status, IP, response_time)
         ↓
         CheckApiBlocklist Middleware ↓
         (Returns 403 if IP is blocked)
         ↓
         API Route Handler
         ↓
         Response → Logged to database
```

This means **every external API call is automatically tracked** without code changes.

### Dashboard Sections

1. **Stats Cards**
   - Total Requests (24h)
   - Average Response Time
   - Error Rate (%)

2. **Charts**
   - 7-day request timeline
   - Top 10 endpoints by volume

3. **Tables** (via sidebar)
   - **Request Logs**: All API calls with filters
   - **Blocked IPs/Keys**: Manage IP blocklist

### Block an IP Address

1. Go to `/super_admin/api-monitor/api-blocklists`
2. Click "Create"
3. Select block type (IP, API Key, or Both)
4. Enter IP address or select API key
5. Add reason (optional)
6. Save

To unblock, click the "Unblock" action in the table.

### Configure Rate Limits

Edit `.env`:

```env
API_MONITOR_REQUESTS_PER_MINUTE=100
```

Or modify in `config/filament-api-monitor.php` after publishing.

## Configuration

### Full Config

```php
// config/filament-api-monitor.php
return [
    'table_prefix' => 'api_',                    // Table prefix
    'rate_limiting' => [
        'enabled' => true,
        'requests_per_minute' => 100,
        'cache_driver' => 'cache',
    ],
    'logging' => [
        'enabled' => true,
        'log_request_headers' => false,          // Don't log sensitive headers
        'log_response_body' => false,            // Don't log response bodies
        'retention_days' => 90,                  // Auto-delete logs after 90 days
    ],
    'exclude_paths' => [
        '/health',
        '/status',
    ],
    'filament' => [
        'navigation_icon' => 'heroicon-o-signal-slot',
        'navigation_sort' => 50,
        'navigation_group' => 'Monitoring',
    ],
    'ip_blocking' => [
        'enabled' => true,
        'auto_block_after_failures' => 10,
    ],
];
```

## Database Schema

### `api_request_logs` Table

| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary key |
| api_key_id | bigint FK | Nullable |
| user_id | bigint FK | Nullable |
| endpoint | string | e.g., `/api/sms/send` |
| method | string | GET, POST, PUT, DELETE, PATCH |
| status_code | int | HTTP status (200, 400, 500, etc.) |
| response_time_ms | decimal | Latency in milliseconds |
| request_ip | ipAddress | Client IP |
| request_headers | longtext | Optional request headers (if enabled) |
| response_body | longtext | Optional response body (if enabled) |
| created_at | timestamp | |
| updated_at | timestamp | |

### `api_blocklist` Table

| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary key |
| block_type | enum | `ip`, `key`, or `both` |
| ip_address | string | IP to block (nullable if key only) |
| api_key_id | bigint FK | API key to block (nullable if IP only) |
| reason | text | Why it's blocked |
| created_by | bigint FK | User who blocked it |
| unblocked_at | timestamp | NULL if still active |
| created_at | timestamp | |
| updated_at | timestamp | |

## API Examples

### Getting Request Logs (via Eloquent)

```php
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;

// Last 24 hours
$logs = ApiRequestLog::where('created_at', '>=', now()->subHours(24))->get();

// By status
$errors = ApiRequestLog::failed()->get();
$success = ApiRequestLog::successful()->get();

// By endpoint
$smsRequests = ApiRequestLog::byEndpoint('/sms/send')->get();

// By IP
$ipLogs = ApiRequestLog::byIp('192.168.1.1')->get();

// Average response time for an endpoint
$avgTime = ApiRequestLog::byEndpoint('/api/sms/send')
    ->avg('response_time_ms');
```

### Blocking IPs Programmatically

```php
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiBlocklist;

// Block an IP
ApiBlocklist::create([
    'block_type' => 'ip',
    'ip_address' => '192.168.1.1',
    'reason' => 'Suspicious activity detected',
    'created_by' => auth()->id(),
]);

// Block an API key
ApiBlocklist::create([
    'block_type' => 'key',
    'api_key_id' => $apiKey->id,
    'reason' => 'Rate limit exceeded',
    'created_by' => auth()->id(),
]);

// Unblock
$block = ApiBlocklist::find($id);
$block->unblock();
```

## Events & Hooks

Listen for API monitoring events:

```php
// In your EventServiceProvider
protected $listen = [
    // Add custom events here
];
```

## Performance Considerations

### For 100K+ Users

1. **Disable response body logging** in production (saves space)
   ```env
   API_MONITOR_LOG_RESPONSE_BODY=false
   ```

2. **Use database caching** for rate limiting
   ```env
   API_MONITOR_CACHE_DRIVER=database
   ```

3. **Set short log retention** (30-60 days)
   ```env
   API_MONITOR_LOG_RETENTION_DAYS=60
   ```

4. **Add database indexes** (included in migration)
   - `endpoint`, `status_code`, `request_ip`
   - Composite: `(user_id, status_code)`, `(created_at, status_code)`

5. **Auto-cleanup old logs**
   - Runs daily at 2:00 AM via scheduler
   - Delete logs older than `API_MONITOR_LOG_RETENTION_DAYS`
   - Configure the scheduler in your app (cron/queue)-based setup

### Log Cleanup & Retention

The plugin **automatically cleans up old logs** to prevent database bloat:

```bash
# Manual cleanup (deletes logs older than retention days)
php artisan api-monitor:cleanup

# Configure retention in .env
API_MONITOR_LOG_RETENTION_DAYS=90
```

**Automated Cleanup**: Add to your Laravel scheduler (already configured in `routes/console.php`):

```php
// Runs daily at 2:00 AM
Schedule::command('api-monitor:cleanup')
    ->dailyAt('02:00')
    ->withoutOverlapping();
```

**Enable the scheduler** by setting up one of these:

1. **Linux/Unix cron**:
   ```bash
   * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
   ```

2. **Docker** (in your docker setup):
   - Add a separate scheduler service that runs `php artisan schedule:work`

3. **Cloud Platforms** (Laravel Forge, Vapor, etc.):
   - These handle scheduling automatically

## Troubleshooting

### Logs not appearing

1. Check logging is enabled: `API_MONITOR_LOGGING_ENABLED=true`
2. Verify middleware is in `routes/api.php`
3. Check database: `php artisan tinker`
   ```php
   > ApiRequestLog::count()
   ```

### IP blocking not working

1. Check IP blocking is enabled: `API_MONITOR_IP_BLOCKING_ENABLED=true`
2. Verify middleware is registered
3. Check blocklist: `ApiBlocklist::active()->get()`

### High database usage

1. Reduce retention days: `API_MONITOR_LOG_RETENTION_DAYS=30`
2. Disable response body logging: `API_MONITOR_LOG_RESPONSE_BODY=false`
3. Run cleanup manually: `php artisan api-monitor:cleanup`
4. Disable logging entirely if not needed: `API_MONITOR_LOGGING_ENABLED=false`

### Scheduler not running (logs not auto-deleting)

1. Ensure Laravel scheduler is running:
   ```bash
   # Check if it's active
   ps aux | grep "schedule:run"
   
   # Or start it
   php artisan schedule:work
   ```

2. Check logs for errors:
   ```bash
   tail -f storage/logs/laravel.log | grep "api-monitor"
   ```

3. Run manual cleanup in the meantime:
   ```bash
   php artisan api-monitor:cleanup
   ```

## Development

### Building from Source

```bash
# Clone the repo
git clone https://github.com/enterprisealxtexh/filament-api-monitor.git

# Install dependencies
composer install

# Run tests
php artisan test

# Format code
vendor/bin/pint
```

### Publishing to Packagist

```bash
# Tag release
git tag v1.0.0
git push origin v1.0.0

# It auto-publishes to Packagist
```

## License

MIT License - See LICENSE.md for details

## Support

For issues, feature requests, or contributions:
- GitHub Issues: https://github.com/enterprisealxtexh/filament-api-monitor/issues
- Email: dev@enterprise-alxtech.com

---

**Made with ❤️ by Enterprise AlxTech**  
Built for CommGrid - Production-ready API monitoring for 100K+ users
# filamentphp-api-monitor
