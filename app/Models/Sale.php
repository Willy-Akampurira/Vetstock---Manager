<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use App\Models\Drug;
use App\Models\User;
use App\Models\Receipt;
use App\Models\StockLot;
use App\Models\Credit;
use App\Models\CreditPayment;
use App\Models\Tenant;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug_id',
        'batch_no',
        'unit',
        'quantity',
        'cost_price',
        'selling_price',
        'discount',
        'tax',
        'sale_date',
        'total_amount',
        'total_cost',
        'entered_by',
        'receipt_id',
        'stock_lot_id',
        'tenant_id',
    ];

    protected $casts = [
        'sale_date'     => 'date',
        'total_amount'  => 'decimal:2',
        'total_cost'    => 'decimal:2',
        'cost_price'    => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount'      => 'decimal:2',
        'tax'           => 'decimal:2',
        'quantity'      => 'decimal:2',
    ];

    // Scope: today's sales
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('sale_date', Carbon::today());
    }

    // Accessors
    public function getFinalCostPriceAttribute(): float
    {
        return (float) ($this->cost_price ?? $this->drug->cost_price);
    }

    public function getFinalSellingPriceAttribute(): float
    {
        return (float) ($this->selling_price ?? $this->drug->selling_price);
    }

    public function getProfitAttribute(): float
    {
        return ($this->final_selling_price - $this->final_cost_price) * (float) $this->quantity;
    }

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
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function stockLot()
    {
        return $this->belongsTo(StockLot::class);
    }

    public function credit()
    {
        return $this->hasOne(Credit::class);
    }

    public function creditPayments()
    {
        return $this->hasManyThrough(
            CreditPayment::class,
            Credit::class,
            'sale_id',
            'credit_id',
            'id',
            'id'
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
