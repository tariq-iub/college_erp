<?php

namespace App\Services\Dashboards;

final class EmployeeDashboardService extends DashboardService
{
    public const VIEW = 'employee';

    protected function data(): array
    {
        $shortcuts = [];
        foreach ($this->user->accessibleMenus() as $menu) {
            $route = $menu->route_name;
            if (! $menu->is_visible || ! $route || $route === 'dashboard' || str_starts_with($route, 'student.') || ! $this->can($route)) {
                continue;
            }
            $target = app('router')->getRoutes()->getByName($route);
            if (in_array('GET', $target->methods(), true) && ! $target->parameterNames()) {
                $shortcuts[$menu->name] = route($route);
            }
        }
        $data = $this->read('FacultyHR') + $this->notices() + compact('shortcuts');
        if ($this->can('students.index')) {
            $data += $this->read('Admissions', 'active');
        }
        if ($this->can('session-programs.index')) {
            $data += $this->read('Academics');
        }

        return $data;
    }
}
