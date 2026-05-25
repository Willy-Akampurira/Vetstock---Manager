<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class StockAdjustment extends Model
{
    protected $fillable = [
        'drug_id',
        'adjustment_type', // e.g. 'increase', 'decrease', 'damage', 'loss'
        'quantity',
        'reason',
        'user_id',
        'tenant_id',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function drug()
    {
        return $this->belongsTo(Drug::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
