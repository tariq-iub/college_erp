<?php

namespace Modules\IdentityAccess\Services;

use Modules\IdentityAccess\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;

class MenuService
{
    public function __construct(
        private readonly AuthorizationService $authorization,
        private readonly RbacCacheService $cache,
    ) {}

    public function forUser(User $user): Collection
    {
        return collect($this->cache->remember($user->id, 'menu_tree', function () use ($user) {
            $authorizedIds = $this->authorization->isSuperAdmin($user)
                ? Menu::query()->where('is_active', true)->pluck('id')->all()
                : $this->authorization->getEffectiveMenuIds($user);

            $menus = Menu::query()
                ->where('is_active', true)
                ->where('is_visible', true)
                ->whereIn('id', $authorizedIds)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            // Include visual-only ancestors so an authorized child is not orphaned.
            $ancestorIds = [];
            foreach ($menus as $menu) {
                $parentId = $menu->parent_id;
                $guard = 0;
                while ($parentId && $guard++ < 20) {
                    $parent = Menu::query()->whereKey($parentId)
                        ->where('is_active', true)->where('is_visible', true)->first();
                    if (!$parent) break;
                    $ancestorIds[] = $parent->id;
                    $parentId = $parent->parent_id;
                }
            }
            if ($ancestorIds) {
                $menus = $menus->merge(Menu::query()->whereIn('id', array_unique($ancestorIds))
                    ->where('is_active', true)->where('is_visible', true)->get())->unique('id');
            }

            return $this->buildTree($menus)->toArray();
        }));
    }

    private function buildTree(Collection $menus, ?int $parentId = null, array $path = []): Collection
    {
        return $menus->filter(fn (Menu $m) => $m->parent_id === $parentId)
            ->sortBy([['sort_order', 'asc'], ['name', 'asc']])
            ->map(function (Menu $menu) use ($menus, $path) {
                if (in_array($menu->id, $path, true)) return null;

                $data = $menu->toArray();
                $children = $this->buildTree($menus, $menu->id, [...$path, $menu->id])
                    ->filter()->values()->all();

                $data['children'] = $children;
                return $data;
            })->filter()->values();
    }

    public function fullTree(): Collection
    {
        return $this->buildTree(Menu::query()->orderBy('sort_order')->orderBy('name')->get());
    }
}
