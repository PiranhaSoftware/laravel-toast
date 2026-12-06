<?php

declare(strict_types=1);

use Piranha\Toast\Data\ToastType;

it('builds from an array', function (): void {
    $type = ToastType::fromArray([
        'name' => 'success',
        'icon' => 'check-circle',
        'params' => ['a' => 1],
        'dismissible' => false,
    ]);

    expect($type->name)
        ->toBe('success')
        ->and($type->icon)
        ->toBe('check-circle')
        ->and($type->params)
        ->toBe(['a' => 1])
        ->and($type->dismissible)
        ->toBeFalse();
});

it('defaults the icon, params and dismissible when omitted', function (): void {
    $type = ToastType::fromArray(['name' => 'info']);

    expect($type->icon)->toBeNull()->and($type->params)->toBeEmpty()->and($type->dismissible)->toBeTrue();
});

it('knows its own name', function (): void {
    $type = new ToastType('error', null);

    expect($type->is('error'))->toBeTrue()->and($type->is('success'))->toBeFalse();
});
