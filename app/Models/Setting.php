<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'tenant_id',
    ];

    public $timestamps = true;

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function drugs(): HasMany
    {
        return $this->hasMany(Drug::class, 'setting_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class, 'setting_id');
    }

    public function receiptsPivot(): BelongsToMany
    {
        return $this->belongsToMany(Receipt::class, 'receipt_setting', 'setting_id', 'receipt_id')
                    ->withTimestamps();
    }

    // Helpers
    public static function getValue(string $key, $default = null)
    {
        $value = optional(self::where('key', $key)->first())->value ?? $default;
        return is_numeric($value) ? (int) $value : $value;
    }

    public static function setValue(string $key, $value): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    // Global scope: restrict queries to current tenant
    protected static function booted()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId) {
                $builder->where('tenant_id', $tenantId);
            }
        });
    }

    //  Auto-assign tenant_id when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId && empty($model->tenant_id)) {
                $model->tenant_id = $tenantId;
            }
        });
    }
}
