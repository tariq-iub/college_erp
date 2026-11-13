<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Tests\TestCase;

class StudentsRoutesTest extends TestCase
{
    public function test_student_wizard_route_uses_web_middleware(): void
    {
        $route = app('router')->getRoutes()->getByName('students.wizard.create');
        $middleware = app('router')->gatherRouteMiddleware($route);

        $this->assertContains(StartSession::class, $middleware);
        $this->assertContains(ValidateCsrfToken::class, $middleware);
    }
}
