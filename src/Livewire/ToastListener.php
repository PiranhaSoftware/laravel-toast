<?php

declare(strict_types=1);

namespace Piranha\Toast\Livewire;

use Closure;
use Livewire\Component;
use Livewire\EventBus;
use Piranha\Toast\Concerns\Toasty;
use Piranha\Toast\ToastRack;

use function app;
use function class_uses_recursive;
use function in_array;
use function Livewire\store;

/**
 * Auto pushes toasts for components that opt in to Toasty.
 */
final class ToastListener
{
    public function register(EventBus $bus): void
    {
        $bus->after('call', $this->finisher(...));
        $bus->after('update', $this->finisher(...));
    }

    private function finisher(Component $component): ?Closure
    {
        if (!in_array(Toasty::class, class_uses_recursive($component), strict: true)) {
            return null;
        }

        return function () use ($component): void {
            $this->popEm($component);
        };
    }

    private function popEm(Component $component): void
    {
        $rack = app(ToastRack::class);

        if ($rack->isEmpty()) {
            return;
        }

        // @mago-expect analysis:mixed-method-access
        if (store($component)->has('redirect')) {
            $rack->flashToSession();

            return;
        }

        $component->dispatch('piranha-toast', toasts: $rack->pull());
    }
}
