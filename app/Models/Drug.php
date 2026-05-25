<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\StockAdjustment;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Sale;
use App\Models\ReceiptItem;
use App\Models\StockLot;
use App\Models\Supplier;
use App\Models\PurchaseOrderItem;

class Drug extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category_id',
        'setting_id',
        'batch_no',
        'quantity',
        'sku',
        'stock',
        'low_stock_threshold',
        'expiry_date',
        'cost_price',
        'sell_price',
        'received_date',
        'is_active',
        'unit',
        'tenant_id',
    ];

    protected $casts = [
        'quantity'            => 'integer',
        'stock'               => 'integer',
        'low_stock_threshold' => 'integer',
        'expiry_date'         => 'date',
        'received_date'       => 'date',
        'cost_price'          => 'decimal:2',
        'sell_price'          => 'decimal:2',
        'is_active'           => 'boolean',
    ];

    // Tenant scoping + defaults
    protected static function booted()
    {
        // Auto-fill defaults when creating
        static::creating(function ($drug) {
            if (empty($drug->setting_id)) {
                $drug->setting_id = Setting::where('key', 'expiry_threshold')->value('id');
            }
            if (empty($drug->low_stock_threshold)) {
                $drug->low_stock_threshold = 5;
            }
            if (empty($drug->unit)) {
                $drug->unit = 'pcs';
            }

            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId && empty($drug->tenant_id)) {
                $drug->tenant_id = $tenantId;
            }
        });

        // Global scope for tenant isolation
        static::addGlobalScope('tenant', function (Builder $builder) {
            $tenantId = request()->attributes->get('tenant_id');
            if ($tenantId) {
                $builder->where('tenant_id', $tenantId);
            }
        });
    }

    //  Scopes
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'low_stock_threshold');
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereDate('expiry_date', '<=', Carbon::today());
    }

    //  Accessors
    public function getProfitMarginAttribute(): float
    {
        return (float) $this->sell_price - (float) $this->cost_price;
    }

    public function getIsNearingExpiryAttribute(): bool
    {
        $threshold = Setting::getValue('expiry_threshold', 30);

        return $this->expiry_date
            ? Carbon::today()->diffInDays($this->expiry_date, false) <= $threshold
            : false;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function getDaysSinceExpiryAttribute(): ?int
    {
        return $this->expiry_date && $this->expiry_date->isPast()
            ? Carbon::today()->diffInDays($this->expiry_date)
            : null;
    }

    public function getIsActiveAttribute($value): bool
    {
        return !$this->is_expired && (bool) $value;
    }

    public function getIsBackDatedAttribute(): bool
    {
        return $this->received_date && $this->received_date < $this->created_at;
    }

    //  Relationships
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function setting(): BelongsTo
    {
        return $this->belongsTo(Setting::class, 'setting_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function receiptItems(): HasMany
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function stockLots(): HasMany
    {
        return $this->hasMany(StockLot::class);
    }

    public function suppliers()
    {
        return $this->hasManyThrough(
            Supplier::class,
            StockLot::class,
            'drug_id',
            'id',
            'id',
            'supplier_id'
        );
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
