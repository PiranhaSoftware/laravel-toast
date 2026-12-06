<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Piranha\Toast\ToastRack;

beforeEach(function (): void {
    Route::middleware('web')->group(function (): void {
        Route::get('/flash-redirect', function () {
            toast('Saved!');

            return redirect('/page');
        });

        Route::get('/no-redirect', function () {
            toast('Not flashed');

            return 'ok';
        });

        Route::get('/page', fn () => Blade::render('<x-piranha-toast::toaster />'));
    });
});

it('flashes toasts to the session on redirect', function (): void {
    $this->get('/flash-redirect')->assertRedirect('/page')->assertSessionHas(
        ToastRack::SESSION_KEY,
        fn (array $toasts): bool => count($toasts) === 1 && $toasts[0]['message'] === 'Saved!',
    );
});

it('empties the rack once flashed', function (): void {
    $this->get('/flash-redirect');

    expect(app(ToastRack::class)->isEmpty())->toBeTrue();
});

it('does not flash on a non-redirect response', function (): void {
    $this->get('/no-redirect')->assertOk()->assertSessionMissing(ToastRack::SESSION_KEY);
});

it('ignores livewire requests', function (): void {
    $this->withHeader('X-Livewire', 'true')->get('/flash-redirect')->assertSessionMissing(ToastRack::SESSION_KEY);
});

it('renders flashed toasts on the next page', function (): void {
    $toast = [
        'id' => 'abc',
        'type' => 'success',
        'icon' => null,
        'title' => null,
        'message' => 'From last request',
        'duration' => 5,
    ];

    $this->withSession([ToastRack::SESSION_KEY => [$toast]])->get('/page')->assertSee(
        'From last request',
        escape: false,
    );
});

it('keeps flashed toasts across a redirect chain', function (): void {
    Route::middleware('web')->get('/chain', function () {
        toast('Second');

        return redirect('/page');
    });

    $first = ['id' => 'one', 'type' => 'info', 'icon' => null, 'title' => null, 'message' => 'First', 'duration' => 5];

    $this->withSession([ToastRack::SESSION_KEY => [$first]])->get('/chain')->assertSessionHas(
        ToastRack::SESSION_KEY,
        fn (array $toasts): bool => count($toasts) === 2,
    );
});
