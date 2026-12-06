<?php

declare(strict_types=1);

use Piranha\Toast\ToastRack;

it('flashes rack toasts to the session and empties the rack', function (): void {
    $rack = new ToastRack();
    toast('Flash me', $rack);

    $rack->flashToSession();

    expect(session()->get(ToastRack::SESSION_KEY))
        ->toHaveCount(1)
        ->and(session()->get(ToastRack::SESSION_KEY)[0]['message'])
        ->toBe('Flash me')
        ->and($rack->isEmpty())
        ->toBeTrue();
});

it('marks the flash for the next request only', function (): void {
    $rack = new ToastRack();
    toast('Flash me', $rack);

    $rack->flashToSession();

    expect(session()->get('_flash.new'))->toContain(ToastRack::SESSION_KEY);
});

it('appends to toasts already in the session', function (): void {
    session()->put(ToastRack::SESSION_KEY, [['id' => 'old', 'message' => 'Old']]);

    $rack = new ToastRack();
    toast('New', $rack);

    $rack->flashToSession();

    expect(array_column(session()->get(ToastRack::SESSION_KEY), 'message'))->toBe(['Old', 'New']);
});

it('re-flashes existing session toasts when the rack is empty', function (): void {
    session()->put(ToastRack::SESSION_KEY, [['id' => 'old', 'message' => 'Old']]);

    new ToastRack()->flashToSession();

    expect(session()->get('_flash.new'))->toContain(ToastRack::SESSION_KEY);
});

it('does nothing when there is nothing to flash', function (): void {
    new ToastRack()->flashToSession();

    expect(session()->has(ToastRack::SESSION_KEY))->toBeFalse();
});

it('pulls toasts as arrays and empties the rack', function (): void {
    $rack = new ToastRack();
    toast('Pull me', $rack);

    $pulled = $rack->pull();

    expect($pulled)->toHaveCount(1)->and($pulled[0]['message'])->toBe('Pull me')->and($rack->isEmpty())->toBeTrue();
});

it('exposes the default duration', function (): void {
    $rack = new ToastRack();

    expect($rack->getDefaultDuration())->toBe(5)->and($rack->for(9)->getDefaultDuration())->toBe(9);
});

it('resets the scoped rack between scopes', function (): void {
    $first = app(ToastRack::class);

    app()->forgetScopedInstances();

    expect(app(ToastRack::class))->not->toBe($first);
});
