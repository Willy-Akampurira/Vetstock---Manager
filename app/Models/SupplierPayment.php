<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class SupplierPayment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'purchase_order_id',
        'amount',
        'payment_date',
        'method',
        'reference',
        'notes',
        'tenant_id',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount'       => 'decimal:2',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
        'deleted_at'   => 'datetime',
    ];

    // 🔗 Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class)->withTrashed();
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class)->withTrashed();
    }

    // Helper: Update linked Purchase Order balance
    public function updatePurchaseOrderBalance()
    {
        if ($this->purchaseOrder) {
            $this->purchaseOrder->recalcTotals();
        }
    }

    //  Boot method: hook into model events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId && empty($model->tenant_id)) {
                $model->tenant_id = $tenantId;
            }
        });

        static::created(function ($payment) {
            $payment->updatePurchaseOrderBalance();
        });

        static::updated(function ($payment) {
            $payment->updatePurchaseOrderBalance();
        });

        static::restored(function ($payment) {
            $payment->updatePurchaseOrderBalance();
        });

        static::deleted(function ($payment) {
            if ($payment->purchaseOrder) {
                $payment->purchaseOrder->recalcTotals();
            }
        });

        static::forceDeleted(function ($payment) {
            if ($payment->purchaseOrder) {
                $payment->purchaseOrder->recalcTotals();
            }
        });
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
}
