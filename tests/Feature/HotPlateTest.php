<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Piranha\Toast\HotPlate;
use Piranha\Toast\ToastRack;

function deferred_entry(?int $requests = 1, ?string $route = null, string $message = 'Later'): array
{
    return [
        'toast' => [
            'id' => 'deferred-' . $message,
            'type' => 'info',
            'icon' => null,
            'title' => null,
            'message' => $message,
            'duration' => 5,
        ],
        'requests' => $requests ?? 1,
        'route' => $route,
    ];
}

beforeEach(function (): void {
    Route::middleware('web')->group(function (): void {
        Route::get('/defer-next', function () {
            toast('Later')->pushToNextPage();

            return redirect('/page');
        });

        Route::get('/defer-three', function () {
            toast('Later')->pushTo(3);

            return 'ok';
        });

        Route::get('/defer-route', function () {
            toast('Later')->pushToRoute('dashboard');

            return 'ok';
        });

        Route::get('/defer-zero', function () {
            toast('Later')->pushTo(0);

            return 'ok';
        });

        Route::get('/old', fn () => redirect('/page'));

        Route::get('/page', fn () => Blade::render('<x-piranha-toast::toaster />'))->name('page');
        Route::get('/dashboard', fn () => Blade::render('<x-piranha-toast::toaster />'))->name('dashboard');
    });
});

it('stores a toast for the next page and removes it from the rack', function (): void {
    $this->get('/defer-next')->assertSessionHas(
        HotPlate::SESSION_KEY,
        fn (array $entries): bool => (
            count($entries) === 1
            && $entries[0]['requests'] === 1
            && $entries[0]['route'] === null
            && $entries[0]['toast']['message'] === 'Later'
        ),
    );

    expect(app(ToastRack::class)->isEmpty())->toBeTrue();
});

it('resolves the default duration when deferring', function (): void {
    $this->get('/defer-next')->assertSessionHas(
        HotPlate::SESSION_KEY,
        fn (array $entries): bool => $entries[0]['toast']['duration'] === 5,
    );
});

it('stores the number of requests to wait', function (): void {
    $this->get('/defer-three')->assertSessionHas(
        HotPlate::SESSION_KEY,
        fn (array $entries): bool => $entries[0]['requests'] === 3,
    );
});

it('stores the route to wait for', function (): void {
    $this->get('/defer-route')->assertSessionHas(
        HotPlate::SESSION_KEY,
        fn (array $entries): bool => $entries[0]['route'] === 'dashboard',
    );
});

it('rejects fewer than one request', function (): void {
    $this->withoutExceptionHandling()->get('/defer-zero');
})->throws(InvalidArgumentException::class);

it('shows a next-page toast on the next page and clears it', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry()]])
        ->get('/page')
        ->assertSee('Later', escape: false)
        ->assertSessionMissing(HotPlate::SESSION_KEY);
});

it('counts down a multi-request toast', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry(requests: 2)]])
        ->get('/page')
        ->assertDontSee('Later', escape: false)
        ->assertSessionHas(HotPlate::SESSION_KEY, fn (array $entries): bool => $entries[0]['requests'] === 1);
});

it('waits for a matching route', function (): void {
    $session = [HotPlate::SESSION_KEY => [deferred_entry(route: 'dashboard')]];

    $this
        ->withSession($session)
        ->get('/page')
        ->assertDontSee('Later', escape: false)
        ->assertSessionHas(HotPlate::SESSION_KEY);

    $this->withSession($session)->get('/dashboard')->assertSee('Later', escape: false);
});

it('matches route wildcards', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry(route: 'dash*')]])
        ->get('/dashboard')
        ->assertSee('Later', escape: false);
});

it('does not count livewire requests as a page', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry()]])
        ->withHeader('X-Livewire', 'true')
        ->get('/page')
        ->assertDontSee('Later', escape: false)
        ->assertSessionHas(HotPlate::SESSION_KEY);
});

it('does not count ajax requests as a page', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry()]])
        ->withHeader('X-Requested-With', 'XMLHttpRequest')
        ->get('/page')
        ->assertDontSee('Later', escape: false)
        ->assertSessionHas(HotPlate::SESSION_KEY);
});

it('does not count non-safe methods as a page', function (): void {
    Route::middleware('web')->post('/submit', fn () => 'ok');

    $this
        ->withoutMiddleware(Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry()]])
        ->post('/submit')
        ->assertSessionHas(HotPlate::SESSION_KEY);
});

it('carries a due toast through a redirect', function (): void {
    $this
        ->withSession([HotPlate::SESSION_KEY => [deferred_entry()]])
        ->get('/old')
        ->assertRedirect('/page')
        ->assertSessionHas(ToastRack::SESSION_KEY, fn (array $toasts): bool => $toasts[0]['message'] === 'Later');
});

it('releases several due toasts in order', function (): void {
    $this
        ->withSession([
            HotPlate::SESSION_KEY => [deferred_entry(message: 'First'), deferred_entry(message: 'Second')],
        ])
        ->get('/page')
        ->assertSeeInOrder(['First', 'Second'], escape: false);
});
