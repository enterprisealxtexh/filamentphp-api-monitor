<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiRequestLog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(config('filament-api-monitor.table_prefix').'request_logs');
    }

    /**
     * Get the API key associated with this request.
     */
    public function apiKey(): BelongsTo
    {
        return $this->belongsTo(config('filament-api-monitor.models.api_key', 'App\Models\ApiKey'));
    }

    /**
     * Get the user associated with this request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', 'App\Models\User'));
    }

    /**
     * Scope: Filter by status code.
     */
    public function scopeByStatusCode($query, int $statusCode)
    {
        return $query->where('status_code', $statusCode);
    }

    /**
     * Scope: Filter by endpoint.
     */
    public function scopeByEndpoint($query, string $endpoint)
    {
        return $query->where('endpoint', 'like', "%{$endpoint}%");
    }

    /**
     * Scope: Filter by API key.
     */
    public function scopeByApiKey($query, int $apiKeyId)
    {
        return $query->where('api_key_id', $apiKeyId);
    }

    /**
     * Scope: Filter by IP address.
     */
    public function scopeByIp($query, string $ip)
    {
        return $query->where('request_ip', $ip);
    }

    /**
     * Scope: Filter successful requests.
     */
    public function scopeSuccessful($query)
    {
        return $query->whereBetween('status_code', [200, 299]);
    }

    /**
     * Scope: Filter failed requests.
     */
    public function scopeFailed($query)
    {
        return $query->where('status_code', '>=', 400);
    }

    /**
     * Scope: Filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
