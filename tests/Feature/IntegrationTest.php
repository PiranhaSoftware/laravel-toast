<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Piranha\Toast\Http\Middleware\ServeToast;

it('registers the middleware in the web group', function (): void {
    expect(app(Router::class)->getMiddlewareGroups()['web'])->toContain(ServeToast::class);
});

it('passes redirects through when the request has no session', function (): void {
    $request = Request::create('/x');

    $response = new ServeToast()->handle($request, fn () => redirect('/y'));

    expect($response->isRedirection())->toBeTrue();
});

it('does not touch the rack for non-redirect responses', function (): void {
    toast('Stay');

    new ServeToast()->handle(Request::create('/x'), fn () => response('ok'));

    expect(app(Piranha\Toast\ToastRack::class)->all())->toHaveCount(1);
});

it('renders the configured position class', function (): void {
    $this->blade('<x-piranha-toast::toaster position="bottom-left" />')->assertSee(
        'pt__bottom-left',
        escape: false,
    );
});

it('renders flashed toasts before rack toasts', function (): void {
    session()->put(Piranha\Toast\ToastRack::SESSION_KEY, [
        [
            'id' => 'flashed',
            'type' => 'info',
            'icon' => null,
            'title' => null,
            'message' => 'Flashed one',
            'duration' => 5,
        ],
    ]);

    toast('Rack one');

    $this->blade('<x-piranha-toast::toaster />')->assertSeeInOrder(['Flashed one', 'Rack one'], escape: false);
});

it('uses the configured theme', function (): void {
    config()->set('piranha-toast.theme', 'piranha-toast::theme.daisyui');

    $this->blade('<x-piranha-toast::toaster />')->assertSee('alert', escape: false);
});
