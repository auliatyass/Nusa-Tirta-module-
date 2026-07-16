<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    protected $table = 'users';
    use HasRoles;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'NAME',
        'name',
        'username',
        'email',
        'password',
        'PASSWORD',
        'tenant_id',
        'role_id',
        'is_active',
        'id_warga',
    ];

    protected $hidden = [
        'password',
        'PASSWORD',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        $superAdminRoleId = 'ea24de80-4aff-11f1-98e6-d8d09008ad8a';
        $adminDesaRoleId  = 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a';
        $kasirRoleId      = '8e41623b-4c89-11f1-903d-d8d09008ad8a';
        $petugasRoleId    = '8e417333-4c89-11f1-903d-d8d09008ad8a';
        $pelangganRoleId  = '35d64369-5340-11f1-9a3a-d8d09008ad8a';

        if ($panel->getId() === 'admin') {
            return $this->role_id === $superAdminRoleId;
        }
        if ($panel->getId() === 'desa') {
            return $this->role_id === $adminDesaRoleId;
        }
        if ($panel->getId() === 'kasir') {
            return $this->role_id === $kasirRoleId;
        }
        if ($panel->getId() === 'petugas') {
            return $this->role_id === $petugasRoleId;
        }
        if ($panel->getId() === 'pelanggan') {
            return $this->role_id === $pelangganRoleId;
        }

        return false;
    }

    public function getTenants(Panel $panel): Collection
    {
        return Tenant::all();
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return true;
    }

    public function getNameAttribute($value): string
    {
        return $value ?? $this->attributes['NAME'] ?? 'User';
    }

    public function getFilamentName(): string
    {
        return $this->NAME ?? $this->name ?? 'User';
    }
}