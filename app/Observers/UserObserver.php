<?php
namespace App\Observers;
use App\Models\User;
use Modules\IdentityAccess\Services\RbacCacheService;

class UserObserver
{
    public function saved(User $user): void { app(RbacCacheService::class)->forgetUser($user); }
    public function deleted(User $user): void { app(RbacCacheService::class)->forgetUser($user); }
    public function restored(User $user): void { app(RbacCacheService::class)->forgetUser($user); }
}
