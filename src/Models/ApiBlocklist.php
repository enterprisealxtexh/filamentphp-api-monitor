<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiBlocklist extends Model
{
    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(config('filament-api-monitor.table_prefix').'blocklist');
    }

    /**
     * Get the user who created this blocklist entry.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', 'App\Models\User'), 'created_by');
    }

    /**
     * Scope: Get active blocks.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('unblocked_at');
    }

    /**
     * Scope: Filter by IP address.
     */
    public function scopeByIp($query, string $ip)
    {
        return $query->where('ip_address', $ip);
    }

    /**
     * Scope: Filter by type (ip, key, both).
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('block_type', $type);
    }

    /**
     * Unblock this entry.
     */
    public function unblock(): bool
    {
        return $this->update(['unblocked_at' => now()]) === 1;
    }

    /**
     * Check if this entry is currently active (not unblocked).
     */
    public function isActive(): bool
    {
        return is_null($this->unblocked_at);
    }
}
