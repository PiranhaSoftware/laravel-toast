<?php

declare(strict_types=1);

use Livewire\Livewire;
use Piranha\Toast\HotPlate;
use Piranha\Toast\Tests\Fixtures\PlainComponent;
use Piranha\Toast\Tests\Fixtures\ToastyComponent;
use Piranha\Toast\ToastRack;

it('dispatches pending toasts to the browser', function (): void {
    Livewire::test(ToastyComponent::class)
        ->call('save')
        ->assertDispatched(
            'piranha-toast',
            fn (string $event, array $params): bool => $params['toasts'][0]['message'] === 'Livewire toast',
        );
});

it('dispatches toasts even when rendering is skipped', function (): void {
    Livewire::test(ToastyComponent::class)->call('quiet')->assertDispatched('piranha-toast');
});

it('dispatches toasts created in an updated hook', function (): void {
    Livewire::test(ToastyComponent::class)
        ->set('name', 'George')
        ->assertDispatched(
            'piranha-toast',
            fn (string $event, array $params): bool => $params['toasts'][0]['message'] === 'Updated toast',
        );
});

it('empties the rack after dispatching', function (): void {
    Livewire::test(ToastyComponent::class)->call('save');

    expect(app(ToastRack::class)->isEmpty())->toBeTrue();
});

it('dispatches nothing when there are no toasts', function (): void {
    Livewire::test(ToastyComponent::class)->assertNotDispatched('piranha-toast');
});

it('flashes to the session instead of dispatching when redirecting', function (): void {
    Livewire::test(ToastyComponent::class)
        ->call('redirecting')
        ->assertNotDispatched('piranha-toast')
        ->assertRedirect('/target');

    expect(session()->get(ToastRack::SESSION_KEY))->toHaveCount(1);
});

it('stores deferred toasts instead of dispatching them', function (): void {
    Livewire::test(ToastyComponent::class)->call('later')->assertNotDispatched('piranha-toast');

    expect(session()->get(HotPlate::SESSION_KEY))
        ->toHaveCount(1)
        ->and(app(ToastRack::class)->isEmpty())
        ->toBeTrue();
});

it('ignores components that do not use the trait', function (): void {
    Livewire::test(PlainComponent::class)->call('save')->assertNotDispatched('piranha-toast');

    expect(app(ToastRack::class)->all())->toHaveCount(1);
});
