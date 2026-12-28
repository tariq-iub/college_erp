<?php

namespace App\Contracts;

interface DemoEmployeeProfile
{
    public function ensure(int $userId, array $attributes): void;
}
