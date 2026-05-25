<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CreditPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_id',
        'payment_date',
        'amount',
        'payment_method',
        'tenant_id', // ✅ tenant_id stays here
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }

    public function sale()
    {
        return $this->hasOneThrough(
            Sale::class,   // final model
            Credit::class, // intermediate model
            'id',          // Foreign key on credits table...
            'id',          // Foreign key on sales table...
            'credit_id',   // Local key on credit_payments table...
            'sale_id'      // Local key on credits table...
        );
    }

    // Calculate profit portion of this repayment
    public function profitPortion(): float
    {
        $sale = $this->sale()->first();

        if (!$sale) {
            return 0.0; // safety fallback
        }

        $repaymentFraction = $this->amount / $sale->total_amount;
        $proportionalCost  = $repaymentFraction * $sale->total_cost;

        return $this->amount - $proportionalCost;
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
