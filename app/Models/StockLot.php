<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class StockLot extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'drug_id',
        'supplier_id',
        'purchase_order_id',
        'batch_no',
        'expiry_date',
        'received_date',
        'quantity',
        'unit',
        'cost_price',
        'sell_price',
        'stock_flag',
        'tenant_id',
    ];

    protected $casts = [
        'expiry_date'   => 'date',
        'received_date' => 'date',
        'deleted_at'    => 'datetime',
        'stock_flag'    => 'string',
        'quantity'      => 'decimal:2',
        'cost_price'    => 'decimal:2',
        'sell_price'    => 'decimal:2',
    ];

    // Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class, 'stock_lot_id');
    }

    // Helpers
    public function isNewStock(): bool
    {
        return $this->stock_flag === 'new';
    }

    public function isOldStock(): bool
    {
        return $this->stock_flag === 'old';
    }

    public function getDisplayQuantityAttribute(): string
    {
        return $this->quantity . ' ' . ($this->unit ?? '');
    }

    // Global scope + auto-delete logic
    protected static function booted()
    {
        static::updated(function ($stockLot) {
            if ($stockLot->quantity <= 0) {
                $stockLot->delete();
            }
        });

        static::created(function ($stockLot) {
            if ($stockLot->quantity <= 0) {
                $stockLot->delete();
            }
        });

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
