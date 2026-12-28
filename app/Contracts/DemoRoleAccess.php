<?php

namespace App\Contracts;

interface DemoRoleAccess
{
    public function clearCache(): void;

    public function assign(int $userId, string $slug, string $name): void;
}
