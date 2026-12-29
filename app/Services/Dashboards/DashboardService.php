<?php

namespace App\Services\Dashboards;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class DashboardService
{
    public const VIEW = 'default';

    protected const ACTIONS = [];

    protected User $user;

    protected DashboardAnalyticsService $analytics;

    private array $allowed = [];

    /** @param  array<string, mixed>  $view  Months chosen on the page, keyed by widget. */
    public function build(User $user, array $view = []): array
    {
        $this->user = $user;
        $this->analytics = app(DashboardAnalyticsService::class)->for($user, $view);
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
        return $this->analytics->read($source, $panel, $context);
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

    /** The noticeboard and the calendar, which every role has. */
    protected function board(array $calendar, ?object $student = null): array
    {
        return [
            'noticeboard' => $this->analytics->noticeboard($this->link(...), $student),
            'calendar' => $this->analytics->calendar(['Academics' => []] + $calendar),
            'period' => $this->analytics->session()['name'],
        ];
    }

    /** Calendar sources for office roles, limited to the modules they can open. */
    protected function officeCalendar(): array
    {
        return array_filter([
            'FinanceAccounting' => $this->can('challans.index') ? [] : null,
            'Examinations' => $this->can('examinations.exams.index') ? [] : null,
            'FacultyHR' => [],
        ], fn ($context) => $context !== null);
    }

    /** Institution-wide charts, each limited to roles that can open the records behind it. */
    protected function overview(): array
    {
        $data = [];
        if ($this->can('finance.ledgers.index') && $this->can('challans.index')) {
            $data += $this->read('FinanceAccounting', 'trend', ['ledger' => true, 'challans' => true]) + ['revenue' => $this->analytics->revenue()];
        }
        if ($this->can('registrations.index')) {
            $data['growth'] = $this->analytics->growth();
        }
        if ($this->can('students.index')) {
            $data['demographics'] = $this->analytics->demographics();
        }
        if ($this->can('attendance.index')) {
            $data['staffAttendance'] = $this->analytics->staffAttendance(false);
        }
        if ($this->can('teaching.classes.index')) {
            $data['studentAttendance'] = $this->analytics->studentAttendance('all');
        }

        return $data;
    }
}
