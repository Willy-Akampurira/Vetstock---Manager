<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tenant_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }

    //  Relationships
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'entered_by');
    }

    public function expenditures(): HasMany
    {
        return $this->hasMany(Expenditure::class, 'created_by');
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
