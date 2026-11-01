<?php
namespace App\Observers;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

class MenuObserver
{
    public function saved(Menu $menu): void { app(RbacCacheService::class)->forgetAll(); }
    public function deleted(Menu $menu): void { app(RbacCacheService::class)->forgetAll(); }
    public function restored(Menu $menu): void { app(RbacCacheService::class)->forgetAll(); }
}
