<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PurchaseOrder;
use App\Models\Drug;
use App\Models\Tenant;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'drug_id',
        'description',
        'unit',
        'quantity',
        'unit_price',
        'tax_rate',
        'discount_rate',
        'tenant_id',
    ];

    protected $casts = [
        'quantity'      => 'decimal:2',
        'unit_price'    => 'decimal:2',
        'tax_rate'      => 'decimal:2',
        'discount_rate' => 'decimal:2',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function drug()
    {
        return $this->belongsTo(Drug::class, 'drug_id');
    }

    // Helper: calculate line total
    public function getLineTotalAttribute(): float
    {
        $base = (float) $this->quantity * (float) $this->unit_price;
        $discount = $base * ((float) $this->discount_rate / 100);
        $tax = $base * ((float) $this->tax_rate / 100);

        return $base - $discount + $tax;
    }

    //  Boot method: hook into model events to recalc PO totals
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId && empty($item->tenant_id)) {
                $item->tenant_id = $tenantId;
            }
        });

        static::created(function ($item) {
            if ($item->purchaseOrder) {
                $item->purchaseOrder->recalcTotals();
            }
        });

        static::updated(function ($item) {
            if ($item->purchaseOrder) {
                $item->purchaseOrder->recalcTotals();
            }
        });

        static::deleted(function ($item) {
            if ($item->purchaseOrder) {
                $item->purchaseOrder->recalcTotals();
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
