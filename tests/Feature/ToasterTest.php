<?php

declare(strict_types=1);

use Piranha\Toast\Bread;
use Piranha\Toast\Toaster;
use Piranha\Toast\ToastRack;

it('shares one rack per request', function (): void {
    expect(app(ToastRack::class))->toBe(app(ToastRack::class));
});

it('auto-pushes toasts created through the helper', function (): void {
    $bread = toast('Saved!');

    expect($bread)->toBeInstanceOf(Bread::class)->and(app(ToastRack::class)->all())->toBe([$bread]);
});

it('returns a toaster when no message is given', function (): void {
    expect(toast())->toBeInstanceOf(Toaster::class);
});

it('creates each toast type with its configured icon', function (string $type, string $icon): void {
    $bread = toast()->{$type}('Message');

    expect($bread->getType()->name)->toBe($type)->and($bread->getType()->icon)->toBe($icon);
})->with([
    ['default', 'info-circle'],
    ['success', 'check-circle'],
    ['error',   'exclamation-circle'],
    ['warning', 'exclamation-circle'],
    ['info',    'info-circle'],
]);

it('pushes to a custom rack', function (): void {
    $rack = new ToastRack();

    $bread = toast('Custom', $rack);

    expect($rack->all())->toBe([$bread])->and(app(ToastRack::class)->isEmpty())->toBeTrue();
});

it('supports canned messages on the fluent api', function (): void {
    toast()->success()->canned(actioned: 'saved', resource: 'post');

    $toast = app(ToastRack::class)->toArray()[0];

    expect($toast['title'])
        ->toBe('Successfully Saved')
        ->and($toast['message'])
        ->toBe('The post was successfully saved.');
});

it('renders pushed toasts in the container', function (): void {
    toast()->success('Rendered message');

    $this->blade('<x-piranha-toast::toaster />')->assertSee('Rendered message', escape: false);
});
