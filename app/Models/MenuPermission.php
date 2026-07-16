<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuPermission extends Model
{
    protected $table = 'menu_permissions';
    public $timestamps = false;
    protected $fillable = [
        'tenant_id',
        'role_id',
        'menu_key',
        'is_active',
    ];

    public static function isAllowed(string $roleId, string $menuKey, string $tenantId): bool
{
    $permission = self::where('tenant_id', $tenantId)
        ->where('role_id', $roleId)
        ->where('menu_key', $menuKey)
        ->first();

    // Kalau belum ada record, default TIDAK BOLEH akses
    if (!$permission) return false;

    return (bool) $permission->is_active;
}
}