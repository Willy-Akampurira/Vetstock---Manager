<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'company',
        'contact_person',
        'contact',
        'email',
        'address',
        'category',
        'status',
        'supplier_code',
        'notes',
        'tenant_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function stockLots()
    {
        return $this->hasMany(StockLot::class);
    }

    public function drugs()
    {
        return $this->hasManyThrough(
            Drug::class,
            StockLot::class,
            'supplier_id',
            'id',
            'id',
            'drug_id'
        );
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    // Scope: search suppliers by name or company
    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', '%' . $term . '%')
              ->orWhere('company', 'like', '%' . $term . '%');
        });
    }

    // ✅ Ensure route model binding works even for trashed suppliers
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)
                    ->withTrashed()
                    ->firstOrFail();
    }

    // Balance Calculations
    public function getTotalCreditAttribute()
    {
        return $this->purchaseOrders()->sum('grand_total');
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getOutstandingBalanceAttribute()
    {
        return $this->total_credit - $this->total_paid;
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
