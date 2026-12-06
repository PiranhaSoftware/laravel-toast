<?php

declare(strict_types=1);

use Piranha\Toast\Bread;
use Piranha\Toast\Data\ToastType;
use Piranha\Toast\ToastRack;

function bread_for(ToastRack $rack, string $type = 'success'): Bread
{
    return new Bread($rack, new ToastType($type, 'icon'), 'Message');
}

it('generates unique ids', function (): void {
    $rack = new ToastRack();

    expect(bread_for($rack)->id())->not->toBe(bread_for($rack)->id());
});

it('gives a clone a new id', function (): void {
    $bread = bread_for(new ToastRack());

    expect((clone $bread)->id())->not->toBe($bread->id());
});

it('exposes fluent setters', function (): void {
    $bread = bread_for(new ToastRack())->title('Title')->message('Body')->for(3);

    expect($bread->getTitle())
        ->toBe('Title')
        ->and($bread->getMessage())
        ->toBe('Body')
        ->and($bread->duration())
        ->toBe(3);
});

it('converts to an array', function (): void {
    $bread = bread_for(new ToastRack(), type: 'error')->title('Oops');

    expect($bread->toArray(5))->toBe([
        'id' => $bread->id(),
        'type' => 'error',
        'icon' => '<span aria-hidden="true">icon</span>',
        'title' => 'Oops',
        'message' => 'Message',
        'duration' => 5,
        'dismissible' => true,
        'params' => [],
    ]);
});

it('pushes itself onto its rack', function (): void {
    $rack = new ToastRack();
    $bread = bread_for($rack);

    expect($bread->push(4))->toBe($bread)->and($rack->all())->toBe([$bread])->and($bread->duration())->toBe(4);
});

it('moves to another rack when pushed to it', function (): void {
    $original = new ToastRack();
    $other = new ToastRack();
    $bread = bread_for($original);

    $original->push($bread);
    $bread->push(rack: $other);

    expect($original->isEmpty())->toBeTrue()->and($other->all())->toBe([$bread]);
});

it('builds a canned toast from config', function (): void {
    $bread = bread_for(new ToastRack())->canned('success', actioned: 'saved', resource: 'post');

    expect($bread->getTitle())
        ->toBe('Successfully Saved')
        ->and($bread->getMessage())
        ->toBe('The post was successfully saved.');
});

it('defaults the canned name to the toast type', function (): void {
    $bread = bread_for(new ToastRack(), type: 'error')->canned(actioning: 'saving', resource: 'post');

    expect($bread->getTitle())->toBe('Failed Saving Post');
});

it('throws for an unknown canned toast', function (): void {
    bread_for(new ToastRack())->canned('missing');
})->throws(InvalidArgumentException::class);
