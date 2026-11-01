<?php

namespace Modules\IdentityAccess\Services;

use Modules\IdentityAccess\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;

class AuthorizationService
{
    public function __construct(private readonly RbacCacheService $cache) {}

    public function isSuperAdmin(User $user): bool
    {
        return $this->hasRole($user, config('rbac.super_admin_slug'));
    }

    public function getEffectiveRoleSlugs(User $user): array
    {
        if (!$user->is_active) {
            return [];
        }

        return $this->cache->remember($user->id, 'role_slugs', fn () =>
            $user->roles()
                ->where('roles.is_active', true)
                ->pluck('roles.slug')
                ->unique()
                ->values()
                ->all()
        );
    }

    public function hasRole(User $user, string $slug): bool
    {
        return in_array($slug, $this->getEffectiveRoleSlugs($user), true);
    }

    public function hasAnyRole(User $user, array $slugs): bool
    {
        return count(array_intersect($this->getEffectiveRoleSlugs($user), $slugs)) > 0;
    }

    public function hasAllRoles(User $user, array $slugs): bool
    {
        return empty(array_diff($slugs, $this->getEffectiveRoleSlugs($user)));
    }

    public function getEffectiveMenuIds(User $user): array
    {
        if (!$user->is_active) {
            return [];
        }

        return $this->cache->remember($user->id, 'menu_ids', function () use ($user) {
            return Menu::query()
                ->where('menus.is_active', true)
                ->whereHas('roles', function ($query) use ($user) {
                    $query->where('roles.is_active', true)
                        ->whereHas('users', fn ($u) => $u->where('users.id', $user->id));
                })
                ->pluck('menus.id')
                ->unique()
                ->values()
                ->all();
        });
    }

    public function getEffectiveMenus(User $user): Collection
    {
        $ids = $this->getEffectiveMenuIds($user);
        return empty($ids)
            ? collect()
            : Menu::query()->whereIn('id', $ids)->orderBy('sort_order')->orderBy('name')->get();
    }

    public function getRoutePatterns(User $user): array
    {
        if (!$user->is_active) {
            return [];
        }

        if ($this->isSuperAdmin($user)) {
            return ['*'];
        }

        return $this->cache->remember($user->id, 'route_patterns', fn () =>
            $this->getEffectiveMenus($user)
                ->map(fn (Menu $menu) => $menu->route_pattern ?: $menu->route_name)
                ->filter()
                ->unique()
                ->values()
                ->all()
        );
    }

    public function canAccessMenu(User $user, string $slug): bool
    {
        if (!$user->is_active) return false;
        if ($this->isSuperAdmin($user)) return true;

        return $this->getEffectiveMenus($user)->contains(fn (Menu $menu) => $menu->slug === $slug);
    }

    public function canAccessRoute(User $user, string $routeName): bool
    {
        if (!$user->is_active) return false;
        if ($this->isSuperAdmin($user)) return true;

        foreach ($this->getRoutePatterns($user) as $pattern) {
            if (str($routeName)->is($pattern)) {
                return true;
            }
        }
        return false;
    }
}
