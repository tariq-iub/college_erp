<?php
namespace App\Observers;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

class RoleObserver
{
    public function saved(Role $role): void { app(RbacCacheService::class)->forgetRole($role); }
    public function deleted(Role $role): void { app(RbacCacheService::class)->forgetRole($role); }
    public function restored(Role $role): void { app(RbacCacheService::class)->forgetRole($role); }
}
