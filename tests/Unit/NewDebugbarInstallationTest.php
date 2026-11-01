<?php

namespace Tests\Unit;

use Composer\InstalledVersions;
use PHPUnit\Framework\TestCase;

class NewDebugbarInstallationTest extends TestCase
{
    public function test_new_debugbar_replaces_the_legacy_debugbar_package(): void
    {
        $this->assertTrue(InstalledVersions::isInstalled('newdebugbar/newdebugbar'));
        $this->assertFalse(InstalledVersions::isInstalled('fruitcake/laravel-debugbar'));
    }
}
