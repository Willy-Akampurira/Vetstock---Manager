<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_no',
        'issued_at',
        'total_amount',
        'total_discount',
        'total_tax',
        'units_sold',
        'setting_id',
        'tenant_id',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    //  Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function items()
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function setting()
    {
        return $this->belongsTo(Setting::class, 'setting_id');
    }

    public function settings()
    {
        return $this->belongsToMany(Setting::class, 'receipt_setting', 'receipt_id', 'setting_id')
                    ->withTimestamps();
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
