<?php

namespace Modules\IdentityAccess\Services;

use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class RbacCacheService
{
    public function key(int $userId, string $suffix): string
    {
        return config('rbac.cache.prefix').''.$userId.':'.$suffix;
    }

    public function remember(int $userId, string $suffix, \Closure $callback): mixed
    {
        return Cache::store(config('rbac.cache.store'))
            ->remember($this->key($userId, $suffix), config('rbac.cache.ttl'), $callback);
    }

    public function forgetUser(User|int $user): void
    {
        $id = $user instanceof User ? $user->getKey() : $user;
        foreach (['role_slugs', 'menu_ids', 'route_patterns', 'menu_tree'] as $suffix) {
            Cache::store(config('rbac.cache.store'))->forget($this->key($id, $suffix));
        }
    }

    public function forgetRole(Role|int $role): void
    {
        $id = $role instanceof Role ? $role->getKey() : $role;
        User::query()
            ->whereHas('roles', fn ($q) => $q->whereKey($id))
            ->pluck('users.id')
            ->each(fn ($userId) => $this->forgetUser((int) $userId));
    }

    public function forgetAll(): void
    {
        User::query()->pluck('id')->each(fn ($id) => $this->forgetUser((int) $id));
    }
}
