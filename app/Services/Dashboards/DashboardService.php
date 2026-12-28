<?php

namespace App\Services\Dashboards;

use App\Contracts\DashboardSource;
use App\Models\User;
use Illuminate\Support\Facades\Route;

class DashboardService
{
    public const VIEW = 'default';

    protected const ACTIONS = [];

    protected User $user;

    private array $allowed = [];

    public function build(User $user): array
    {
        $this->user = $user;
        $this->allowed = [];
        $actions = [];
        foreach (static::ACTIONS + ['my-account.show' => 'My Account'] as $route => $label) {
            if ($url = $this->link($route)) {
                $actions[$label] = $url;
            }
        }

        return $this->data() + $this->read('Settings') + [
            'actions' => $actions, 'user' => $user, 'link' => $this->link(...),
        ];
    }

    protected function data(): array
    {
        return [];
    }

    protected function read(string $source, string $panel = 'summary', array $context = []): array
    {
        /** @var DashboardSource $reader */
        $reader = app('dashboard.'.$source);

        return $reader->read($panel, $this->user->id, $context);
    }

    protected function can(string $route): bool
    {
        return $this->allowed[$route] ??= Route::has($route) && ($route === 'my-account.show'
            || (! $this->user->hasRole('student') && $this->user->canAccessRoute($route)));
    }

    public function link(string $route, mixed $parameters = []): ?string
    {
        return $this->can($route) ? route($route, $parameters) : null;
    }

    protected function intake(bool $recent = false): array
    {
        return $this->can('registrations.index')
            ? $this->read('Academics') + $this->read('FinanceAccounting', 'intake', compact('recent')) : [];
    }

    protected function notices(): array
    {
        return $this->can('official-correspondence.index') ? $this->read('Correspondence', 'notices') : [];
    }
}
