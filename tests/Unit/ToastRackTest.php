<?php

declare(strict_types=1);

use Piranha\Toast\Bread;
use Piranha\Toast\Data\ToastType;
use Piranha\Toast\ToastRack;

function make_bread(?ToastRack $rack = null, string $message = 'Hello'): Bread
{
    return new Bread($rack ?? new ToastRack(), new ToastType('success', 'check-circle'), $message);
}

it('starts empty', function (): void {
    $rack = new ToastRack();

    expect($rack->isEmpty())->toBeTrue()->and($rack->all())->toBeEmpty();
});

it('pushes a toast', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);

    expect($rack->push($bread))->toBe($bread)->and($rack->all())->toBe([$bread]);
});

it('does not duplicate a toast pushed twice', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);

    $rack->push($bread);
    $rack->push($bread);

    expect($rack->all())->toHaveCount(1);
});

it('keeps push order', function (): void {
    $rack = new ToastRack();
    $first = make_bread($rack, message: 'first');
    $second = make_bread($rack, message: 'second');

    $rack->push($first);
    $rack->push($second);

    expect($rack->all())->toBe([$first, $second]);
});

it('pushes to the start', function (): void {
    $rack = new ToastRack();
    $first = make_bread($rack, message: 'first');
    $second = make_bread($rack, message: 'second');

    $rack->push($first);
    $rack->pushToStart($second);

    expect($rack->all())->toBe([$second, $first]);
});

it('moves an existing toast to the start', function (): void {
    $rack = new ToastRack();
    $first = make_bread($rack, message: 'first');
    $second = make_bread($rack, message: 'second');

    $rack->push($first);
    $rack->push($second);
    $rack->pushToStart($second);

    expect($rack->all())->toBe([$second, $first]);
});

it('removes a toast', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);

    $rack->push($bread);
    $rack->remove($bread);

    expect($rack->isEmpty())->toBeTrue();
});

it('flushes and returns all toasts', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);
    $rack->push($bread);

    expect($rack->flush())->toBe([$bread])->and($rack->isEmpty())->toBeTrue();
});

it('sets a per-toast duration when pushing', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);

    $rack->push($bread, 10);

    expect($bread->duration())->toBe(10);
});

it('resolves the default duration in toArray', function (): void {
    $rack = new ToastRack();
    $rack->push(make_bread($rack));

    expect($rack->toArray()[0]['duration'])->toBe(5);

    $rack->for(8);

    expect($rack->toArray()[0]['duration'])->toBe(8);
});

it('prefers the toast duration over the default', function (): void {
    $rack = new ToastRack();
    $rack->push(make_bread($rack)->for(2));

    expect($rack->toArray()[0]['duration'])->toBe(2);
});

it('fills from existing toasts as distinct clones', function (): void {
    $rack = new ToastRack();
    $bread = make_bread($rack);

    $rack->fill([$bread]);

    expect($rack->all())->toHaveCount(1)->and($rack->all()[0])->not->toBe($bread);
    expect($rack->all()[0]->id())->not->toBe($bread->id());
});

it('rejects non-bread slices', function (): void {
    new ToastRack()->fill(['nope']);
})->throws(InvalidArgumentException::class);
