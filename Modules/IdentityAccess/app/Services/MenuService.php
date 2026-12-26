<?php

namespace Modules\IdentityAccess\Services;

use Modules\IdentityAccess\Models\Menu;
use App\Contracts\HomePage;
use App\Models\User;
use Illuminate\Routing\Exceptions\UrlGenerationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class MenuService implements HomePage
{
    public function __construct(
        private readonly AuthorizationService $authorization,
        private readonly RbacCacheService $cache,
    ) {}

    public function forUser(User $user): Collection
    {
        return collect($this->cache->remember($user->id, 'menu_tree', function () use ($user) {
            $student = $user->hasRole('student');
            $authorizedIds = $student ? Menu::query()->where('slug', 'like', 'student-portal-%')->pluck('id')->all() : ($this->authorization->isSuperAdmin($user)
                ? Menu::query()->where('is_active', true)->pluck('id')->all()
                : $this->authorization->getEffectiveMenuIds($user));

            $menus = Menu::query()
                ->where('is_active', true)
                ->where('is_visible', true)
                ->whereIn('id', $authorizedIds)
                ->when(! $student, fn ($query) => $query->where('slug', 'not like', 'student-portal-%'))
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

    public function homeUrl(User $user): ?string
    {
        return $this->searchableForUser($user)[0]['url'] ?? null;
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

    public function fullTree(string $search = '', bool $withTrashed = false): Collection
    {
        $tree = $this->buildTree(Menu::query()->when($withTrashed, fn ($query) => $query->withTrashed())->orderBy('sort_order')->orderBy('name')->get());
        $search = trim($search);

        if ($search === '') {
            return $tree;
        }

        $filter = function (Collection $nodes) use (&$filter, $search): Collection {
            return $nodes->map(function (array $node) use (&$filter, $search) {
                $node['children'] = $filter(collect($node['children']))->all();
                $matches = collect(['name', 'slug', 'route_name', 'route_pattern'])
                    ->contains(fn ($field) => mb_stripos((string) ($node[$field] ?? ''), $search) !== false);

                return $matches || $node['children'] ? $node : null;
            })->filter()->values();
        };

        return $filter($tree);
    }

    public function searchableForUser(User $user): array
    {
        $results = [];
        $walk = function (iterable $nodes, array $parents = []) use (&$walk, &$results, $user): void {
            foreach ($nodes as $node) {
                $routeName = $node['route_name'] ?? null;
                $route = $routeName ? Route::getRoutes()->getByName($routeName) : null;
                if ($route && in_array('GET', $route->methods(), true) && $this->authorization->canAccessRoute($user, $routeName)) {
                    try {
                        $results[] = [
                            'name' => $node['name'],
                            'path' => implode(' / ', $parents),
                            'url' => route($routeName, $node['route_parameters'] ?? []),
                        ];
                    } catch (UrlGenerationException) {
                        // A menu with missing route parameters has no usable destination.
                    }
                }
                $walk($node['children'] ?? [], [...$parents, $node['name']]);
            }
        };
        $walk($this->forUser($user));

        return $results;
    }
}
