<?php

declare(strict_types=1);

namespace Piranha\Toast\Tests;

use BladeUI\Icons\BladeIconsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Piranha\Toast\Providers\PiranhaToastServiceProvider;

class TestCase extends Orchestra
{
    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', times: 32)));

        $app['config']->set('session.driver', 'array');
        $app['config']->set('cache.default', 'array');
        $app['config']->set('queue.default', 'sync');
    }

    /**
     * @return array<int, class-string<ServiceProvider>>
     */
    protected function getPackageProviders($app): array
    {
        return [
            ...(class_exists(BladeIconsServiceProvider::class) ? [BladeIconsServiceProvider::class] : []),
            LivewireServiceProvider::class,
            PiranhaToastServiceProvider::class,
        ];
    }
}
