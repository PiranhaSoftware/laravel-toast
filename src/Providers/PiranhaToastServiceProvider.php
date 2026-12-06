<?php

declare(strict_types=1);

namespace Piranha\Toast\Providers;

use Illuminate\Routing\Router;
use Livewire\EventBus;
use Override;
use Piranha\Toast\Http\Middleware\ServeToast;
use Piranha\Toast\Icons\IconResolver;
use Piranha\Toast\Livewire\ToastListener;
use Piranha\Toast\ToastRack;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

use function class_exists;
use function dirname;

final class PiranhaToastServiceProvider extends PackageServiceProvider
{
    #[Override]
    public function configurePackage(Package $package): void
    {
        $package->name('piranha-toast')->setBasePath(dirname(__DIR__))->hasConfigFile()->hasViews();
    }

    #[Override]
    public function packageBooted(): void
    {
        $this->app->make(Router::class)->pushMiddlewareToGroup('web', ServeToast::class);

        if (class_exists(EventBus::class)) {
            $this->app->booted(function (): void {
                new ToastListener()->register($this->app->make(EventBus::class));
            });
        }
    }

    #[Override]
    public function packageRegistered(): void
    {
        $this->app->scoped(ToastRack::class);
        $this->app->scoped(IconResolver::class);
    }
}
