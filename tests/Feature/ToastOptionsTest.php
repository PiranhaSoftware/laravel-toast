<?php

declare(strict_types=1);

use Piranha\Toast\HotPlate;
use Piranha\Toast\ToastRack;

describe('params', function (): void {
    it('defaults to no params', function (): void {
        expect(toast('x')->toArray()['params'])->toBeEmpty();
    });

    it('takes params from the global config', function (): void {
        config()->set('piranha-toast.params', ['a' => 1]);

        expect(toast('x')->toArray()['params'])->toBe(['a' => 1]);
    });

    it('lets a type override the global config', function (): void {
        config()->set('piranha-toast.params', ['a' => 1, 'b' => 1]);
        config()->set('piranha-toast.types.success.params', ['b' => 2, 'c' => 2]);

        expect(toast()->success('x')->toArray()['params'])->toBe(['a' => 1, 'b' => 2, 'c' => 2]);
        expect(toast()->error('x')->toArray()['params'])->toBe(['a' => 1, 'b' => 1]);
    });

    it('lets the toaster override the config', function (): void {
        config()->set('piranha-toast.params', ['a' => 1, 'b' => 1]);

        expect(toast()->params(['b' => 2])->success('x')->toArray()['params'])->toBe(['a' => 1, 'b' => 2]);
    });

    it('lets a toast override the toaster', function (): void {
        $bread = toast()->params(['a' => 'toaster', 'b' => 'toaster'])->success('x')->params(['b' => 'toast']);

        expect($bread->toArray()['params'])->toBe(['a' => 'toaster', 'b' => 'toast']);
    });

    it('resolves every layer in order', function (): void {
        config()->set('piranha-toast.params', ['l' => 'global', 'x' => 'global']);
        config()->set('piranha-toast.types.info.params', ['l' => 'type', 'y' => 'type']);

        $params = toast()->param('l', 'toaster')->param('z', 'toaster')->info('x')->param('z', 'toast')->getParams();

        expect($params)->toBe(['l' => 'toaster', 'x' => 'global', 'y' => 'type', 'z' => 'toast']);
    });

    it('merges repeated calls rather than replacing', function (): void {
        $bread = toast('x')->params(['a' => 1])->params(['b' => 2])->param('c', 3);

        expect($bread->toArray()['params'])->toBe(['a' => 1, 'b' => 2, 'c' => 3]);
    });

    it('accepts any value', function (): void {
        $bread = toast('x')->params(['nested' => ['a' => [1, 2]], 'flag' => true, 'none' => null]);

        expect($bread->toArray()['params'])->toBe(['nested' => ['a' => [1, 2]], 'flag' => true, 'none' => null]);
    });

    it('applies toaster params to every toast it creates', function (): void {
        $toaster = toast()->params(['shared' => true]);

        $first = $toaster->success('one');
        $second = $toaster->error('two');

        expect($first->getParams())->toBe(['shared' => true])->and($second->getParams())->toBe(['shared' => true]);
    });

    it('does not leak toaster params into other toasters', function (): void {
        toast()->params(['leak' => true])->success('one');

        expect(toast()->success('two')->getParams())->toBeEmpty();
    });

    it('does not share params between toasts', function (): void {
        $toaster = toast();
        $first = $toaster->success('one')->param('only', 'first');
        $second = $toaster->success('two');

        expect($second->getParams())->toBeEmpty()->and($first->getParams())->toBe(['only' => 'first']);
    });
});

describe('dismissible', function (): void {
    it('is dismissible by default', function (): void {
        expect(toast('x')->isDismissible())->toBeTrue()->and(toast('x')->toArray()['dismissible'])->toBeTrue();
    });

    it('takes the global config', function (): void {
        config()->set('piranha-toast.dismissible', false);

        expect(toast('x')->isDismissible())->toBeFalse();
    });

    it('lets a type override the global config', function (): void {
        config()->set('piranha-toast.dismissible', false);
        config()->set('piranha-toast.types.error.dismissible', true);

        expect(toast()->error('x')->isDismissible())->toBeTrue()->and(toast()->info('x')->isDismissible())->toBeFalse();
    });

    it('lets a type turn it off', function (): void {
        config()->set('piranha-toast.types.warning.dismissible', false);

        expect(toast()->warning('x')->isDismissible())
            ->toBeFalse()
            ->and(toast()->success('x')->isDismissible())
            ->toBeTrue();
    });

    it('lets the toaster override the config', function (): void {
        expect(toast()->dismissible(false)->success('x')->isDismissible())->toBeFalse();
    });

    it('lets a toast override the toaster', function (): void {
        $toaster = toast()->dismissible(false);

        expect($toaster->success('x')->dismissible()->isDismissible())->toBeTrue();
        expect($toaster->success('y')->isDismissible())->toBeFalse();
    });

    it('lets a toast override the config', function (): void {
        config()->set('piranha-toast.dismissible', false);

        expect(toast('x')->dismissible()->isDismissible())->toBeTrue();
    });

    it('defaults the argument to true', function (): void {
        expect(toast()->dismissible(false)->dismissible()->success('x')->isDismissible())->toBeTrue();
    });

    it('does not leak between toasters', function (): void {
        toast()->dismissible(false)->success('one');

        expect(toast()->success('two')->isDismissible())->toBeTrue();
    });
});

describe('icons', function (): void {
    it('resolves the configured icon for each type', function (string $type): void {
        expect(toast()->{$type}('x')->toArray()['icon'])->toStartWith('<svg');
    })->with(['default', 'success', 'error', 'warning', 'info']);

    it('takes an emoji from the config', function (): void {
        config()->set('piranha-toast.types.success.icon', '🎉');

        expect(toast()->success('x')->toArray()['icon'])->toBe('<span aria-hidden="true">🎉</span>');
    });

    it('takes an svg from the config', function (): void {
        config()->set('piranha-toast.types.success.icon', '<svg id="configured"></svg>');

        expect(toast()->success('x')->toArray()['icon'])->toBe('<svg id="configured"></svg>');
    });

    it('lets a toast set its own icon', function (): void {
        expect(toast()->success('x')->icon('🔥')->toArray()['icon'])->toBe('<span aria-hidden="true">🔥</span>');
    });

    it('lets a toast pass an svg', function (): void {
        expect(toast('x')->icon('<svg id="mine"></svg>')->toArray()['icon'])->toBe('<svg id="mine"></svg>');
    });

    it('lets a toast pick a bundled icon', function (): void {
        expect(toast()->info('x')->icon('check-circle')->toArray()['icon'])->toContain('<svg');
    });

    it('lets a toast remove the icon with an empty string', function (): void {
        expect(toast()->success('x')->icon('')->toArray()['icon'])->toBeNull();
    });

    it('has no icon when the type has none', function (): void {
        config()->set('piranha-toast.types.info', []);

        expect(toast()->info('x')->toArray()['icon'])->toBeNull();
    });

    it('lets the toaster set a default icon', function (): void {
        $toaster = toast()->icon('🔒');

        expect($toaster->error('x')->toArray()['icon'])->toBe('<span aria-hidden="true">🔒</span>');
        expect($toaster->success('y')->toArray()['icon'])->toBe('<span aria-hidden="true">🔒</span>');
    });

    it('lets a toast override the toaster icon', function (): void {
        $bread = toast()->icon('🔒')->error('x')->icon('🔓');

        expect($bread->toArray()['icon'])->toBe('<span aria-hidden="true">🔓</span>');
    });

    it('exposes the unresolved icon', function (): void {
        expect(toast()->success('x')->iconName())->toBe('check-circle');
        expect(toast()->success('x')->icon('🎉')->iconName())->toBe('🎉');
    });
});

describe('deferral', function (): void {
    it('stores the resolved options when deferring', function (): void {
        toast()
            ->success('Later')
            ->icon('🎉')
            ->dismissible(false)
            ->params(['accent' => 'purple'])
            ->pushToNextPage();

        $toast = session()->get(HotPlate::SESSION_KEY)[0]['toast'];

        expect($toast['icon'])
            ->toBe('<span aria-hidden="true">🎉</span>')
            ->and($toast['dismissible'])
            ->toBeFalse()
            ->and($toast['params'])
            ->toBe(['accent' => 'purple']);
    });

    it('includes the options on the rack', function (): void {
        $rack = new ToastRack();

        toast('x', $rack)->dismissible(false)->param('a', 1);

        expect($rack->toArray()[0])->toMatchArray(['dismissible' => false, 'params' => ['a' => 1]]);
    });
});

it('renders the icon and dismiss control in the container', function (): void {
    toast()->success('Rendered')->icon('🎉');

    $this
        ->blade('<x-piranha-toast::toaster />')
        ->assertSee('x-html="toast.icon"', escape: false)
        ->assertSee('toast.dismissible', escape: false);
});
