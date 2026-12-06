<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Routing\Route as RoutingRoute;
use Piranha\Toast\HotPlate;

function stored_toast(string $message = 'Later'): array
{
    return [
        'id' => 'id-' . $message,
        'type' => 'info',
        'icon' => null,
        'title' => null,
        'message' => $message,
        'duration' => 5,
    ];
}

function request_for_route(string $name): Request
{
    $route = new RoutingRoute('GET', '/x', fn () => 'ok')->name($name);

    $request = Request::create('/x');
    $request->setRouteResolver(fn () => $route);

    return $request;
}

it('stores an entry with its rule', function (): void {
    new HotPlate()->add(stored_toast(), requests: 2, route: null);

    expect(session()->get(HotPlate::SESSION_KEY))->toBe([
        ['toast' => stored_toast(), 'requests' => 2, 'route' => null],
    ]);
});

it('appends entries', function (): void {
    $store = new HotPlate();

    $store->add(stored_toast('One'));
    $store->add(stored_toast('Two'));

    expect(session()->get(HotPlate::SESSION_KEY))->toHaveCount(2);
});

it('releases nothing when empty', function (): void {
    expect(new HotPlate()->release(Request::create('/x')))->toBeEmpty();
    expect(session()->has(HotPlate::SESSION_KEY))->toBeFalse();
});

it('releases a next-page toast and forgets it', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast());

    expect($store->release(Request::create('/x')))->toBe([stored_toast()]);
    expect(session()->has(HotPlate::SESSION_KEY))->toBeFalse();
});

it('counts down until due', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast(), requests: 2);

    expect($store->release(Request::create('/x')))->toBeEmpty();
    expect(session()->get(HotPlate::SESSION_KEY)[0]['requests'])->toBe(1);

    expect($store->release(Request::create('/x')))->toBe([stored_toast()]);
});

it('does not count down route entries', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast(), route: 'dashboard');

    expect($store->release(request_for_route('page')))->toBeEmpty();
    expect(session()->get(HotPlate::SESSION_KEY)[0]['requests'])->toBe(1);

    expect($store->release(request_for_route('dashboard')))->toBe([stored_toast()]);
});

it('matches route wildcards', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast(), route: 'posts.*');

    expect($store->release(request_for_route('posts.show')))->toBe([stored_toast()]);
});

it('never releases a route entry for a request without a route', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast(), route: 'dashboard');

    expect($store->release(Request::create('/x')))->toBeEmpty();
});

it('releases due entries and keeps the rest', function (): void {
    $store = new HotPlate();
    $store->add(stored_toast('Now'), requests: 1);
    $store->add(stored_toast('Later'), requests: 3);

    expect($store->release(Request::create('/x')))->toBe([stored_toast('Now')]);

    $remaining = session()->get(HotPlate::SESSION_KEY);

    expect($remaining)
        ->toHaveCount(1)
        ->and($remaining[0]['toast']['message'])
        ->toBe('Later')
        ->and($remaining[0]['requests'])
        ->toBe(2);
});
