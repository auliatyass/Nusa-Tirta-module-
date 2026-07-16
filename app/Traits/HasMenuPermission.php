<?php
namespace App\Traits;

use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

trait HasMenuPermission
{
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;

        $menuKey = static::$menuKey ?? null;
        if (!$menuKey) return true;

        return MenuPermission::isAllowed(
            $user->role_id,
            $menuKey,
            $user->tenant_id
        );
    }

    public function mount(): void
    {
        $user = Auth::user();
        if (!$user) {
            redirect('/admin/login');
            return;
        }

        $menuKey = static::$menuKey ?? null;
        if ($menuKey && !MenuPermission::isAllowed($user->role_id, $menuKey, $user->tenant_id)) {
            redirect()->route('filament.'. static::getPanel()->getId() .'.pages.dashboard');
            return;
        }

        if (method_exists(parent::class, 'mount')) {
            parent::mount();
        }
    }
}