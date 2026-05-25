<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PurchaseOrderItem;
use App\Models\StockLot;
use App\Models\SupplierPayment;
use App\Models\Supplier;
use App\Models\User;

class PurchaseOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'supplier_id',
        'po_number',
        'status',
        'ordered_at',
        'expected_at',
        'currency',
        'subtotal',
        'tax_total',
        'discount_total',
        'grand_total',
        'notes',
        'created_by',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
        'received_by',
        'received_at',
        'cancelled_at',
        'attachments_json',
        'tenant_id',
    ];

    protected $casts = [
        'ordered_at'       => 'datetime',
        'expected_at'      => 'datetime',
        'approved_at'      => 'datetime',
        'rejected_at'      => 'datetime',
        'received_at'      => 'datetime',
        'cancelled_at'     => 'datetime',
        'deleted_at'       => 'datetime',
        'attachments_json' => 'array',
        'subtotal'         => 'decimal:2',
        'tax_total'        => 'decimal:2',
        'discount_total'   => 'decimal:2',
        'grand_total'      => 'decimal:2',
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

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class, 'purchase_order_id', 'id');
    }

    public function stockLots()
    {
        return $this->hasMany(StockLot::class, 'purchase_order_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class, 'purchase_order_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Scopes
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSupplier($query, int $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    // Attributes
    public function getIsReceivableAttribute(): bool
    {
        return $this->status === 'approved';
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getOutstandingBalanceAttribute()
    {
        return $this->grand_total - $this->total_paid;
    }

    // Totals Calculation
    public function recalcTotals()
    {
        $subtotal = $this->items->sum(fn($item) => $item->quantity * $item->unit_price);
        $tax = $this->items->sum(fn($item) => ($item->quantity * $item->unit_price) * ($item->tax_rate / 100));
        $discount = $this->items->sum(fn($item) => ($item->quantity * $item->unit_price) * ($item->discount_rate / 100));

        $this->subtotal = $subtotal;
        $this->tax_total = $tax;
        $this->discount_total = $discount;
        $this->grand_total = $subtotal + $tax - $discount;

        $this->save();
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
