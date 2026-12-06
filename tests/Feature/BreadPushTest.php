<?php

declare(strict_types=1);

use Piranha\Toast\HotPlate;
use Piranha\Toast\ToastRack;

it('pushes to the start of its rack', function (): void {
    $rack = new ToastRack();
    $first = toast('first', $rack);
    $second = toast('second', $rack);

    $first->pushToStart();

    expect($rack->all())->toBe([$first, $second]);
});

it('moves to the start of another rack', function (): void {
    $original = new ToastRack();
    $other = new ToastRack();
    toast('existing', $other);
    $bread = toast('moving', $original);

    $bread->pushToStart(rack: $other);

    expect($original->isEmpty())->toBeTrue()->and($other->all()[0])->toBe($bread);
});

it('sets a duration when pushing', function (): void {
    expect(toast('x')->push(7)->duration())->toBe(7);
});

it('uses a per-toast duration when deferring', function (): void {
    toast('Later')->for(12)->pushToNextPage();

    expect(session()->get(HotPlate::SESSION_KEY)[0]['toast']['duration'])->toBe(12);
});

it('keeps title and message when deferring', function (): void {
    toast()->success()->title('Saved')->message('All done')->pushToNextPage();

    $toast = session()->get(HotPlate::SESSION_KEY)[0]['toast'];

    expect($toast['title'])
        ->toBe('Saved')
        ->and($toast['message'])
        ->toBe('All done')
        ->and($toast['type'])
        ->toBe('success');
});

it('stores the request count for pushTo', function (): void {
    toast('Later')->pushTo(4);

    expect(session()->get(HotPlate::SESSION_KEY)[0]['requests'])->toBe(4);
});

it('stores the route for pushToRoute', function (): void {
    toast('Later')->pushToRoute('posts.*');

    expect(session()->get(HotPlate::SESSION_KEY)[0])->toMatchArray(['route' => 'posts.*']);
});

it('removes a deferred toast from the rack', function (): void {
    toast('Later')->pushToNextPage();

    expect(app(ToastRack::class)->isEmpty())->toBeTrue();
});

it('returns itself from deferral methods', function (): void {
    $bread = toast('Later');

    expect($bread->pushTo(2))->toBe($bread)->and($bread->pushToRoute('x'))->toBe($bread);
});

it('rejects pushTo below one', function (int $requests): void {
    toast('Later')->pushTo($requests);
})->with([0, -1])->throws(InvalidArgumentException::class);
