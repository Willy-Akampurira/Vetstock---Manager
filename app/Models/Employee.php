<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'position',
        'hire_date',
        'status',
        'tenant_id',
    ];

    protected $casts = [
        'hire_date' => 'date',
    ];

    // Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function salaryStructure()
    {
        return $this->hasOne(SalaryStructure::class);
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
