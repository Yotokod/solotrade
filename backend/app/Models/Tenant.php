<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasFactory, HasDatabase, HasDomains, SoftDeletes;

    protected $fillable = [
        'name',
        'subdomain',
        'domain',
        'email',
        'phone',
        'logo',
        'primary_color',
        'secondary_color',
        'default_language',
        'available_languages',
        'address',
        'city',
        'country',
        'currency',
        'timezone',
        'status',
        'plan',
        'trial_ends_at',
        'config',
        'meta',
    ];

    protected $casts = [
        'available_languages' => 'array',
        'config' => 'array',
        'meta' => 'array',
        'trial_ends_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the name of the "id" column.
     */
    public function getCustomColumns(): array
    {
        return [
            'id',
            'subdomain',
        ];
    }

    /**
     * Users belonging to this tenant
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if tenant is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if tenant is on trial
     */
    public function isOnTrial(): bool
    {
        return $this->status === 'trial' && 
               $this->trial_ends_at && 
               $this->trial_ends_at->isFuture();
    }
}
