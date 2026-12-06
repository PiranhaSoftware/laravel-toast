<?php

declare(strict_types=1);

use BladeUI\Icons\Factory;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Piranha\Toast\Icons\IconResolver;

function icon_resolver(): IconResolver
{
    return new IconResolver();
}

function icon_temp_dir(): string
{
    $dir = sys_get_temp_dir() . '/piranha-toast-icons-' . uniqid();

    File::makeDirectory($dir, recursive: true);

    return $dir;
}

afterEach(function (): void {
    foreach (glob(sys_get_temp_dir() . '/piranha-toast-icons-*') ?: [] as $dir) {
        File::deleteDirectory($dir);
    }
});

it('resolves nothing for empty icons', function (?string $icon): void {
    expect(icon_resolver()->resolve($icon))->toBeNull();
})->with([null, '', '   ']);

it('passes an inline svg through untouched', function (): void {
    $svg = '<svg viewBox="0 0 1 1"><path d="M0 0"/></svg>';

    expect(icon_resolver()->resolve($svg))->toBe($svg);
});

it('trims surrounding whitespace', function (): void {
    expect(icon_resolver()->resolve("  <svg></svg>\n"))->toBe('<svg></svg>');
});

it('escapes markup that is not an svg', function (): void {
    expect(icon_resolver()->resolve('<b>bold</b>'))->toBe('<span aria-hidden="true">&lt;b&gt;bold&lt;/b&gt;</span>');
});

it('treats emoji as text', function (string $emoji): void {
    expect(icon_resolver()->resolve($emoji))->toBe('<span aria-hidden="true">' . $emoji . '</span>');
})->with(['🔥', '🎉', '✅', '⚠️', 'ℹ️']);

it('treats emoticons as text', function (string $emoticon): void {
    expect(icon_resolver()->resolve($emoticon))->toBe('<span aria-hidden="true">' . e($emoticon) . '</span>');
})->with([':)', ':-(', '¯\_(ツ)_/¯', '<3']);

it('resolves the bundled icons by name', function (string $name): void {
    expect(icon_resolver()->resolve($name))->toStartWith('<svg')->toContain('currentColor');
})->with(['info-circle', 'check-circle', 'exclamation-circle']);

it('resolves a blade view by name', function (): void {
    $dir = icon_temp_dir();
    File::put($dir . '/my-icon.blade.php', '<svg id="from-view"></svg>');
    View::addLocation($dir);

    expect(icon_resolver()->resolve('my-icon'))->toBe('<svg id="from-view"></svg>');
});

it('resolves a namespaced blade view', function (): void {
    $dir = icon_temp_dir();
    File::put($dir . '/star.blade.php', '<svg id="namespaced"></svg>');
    View::addNamespace('my-icons', $dir);

    expect(icon_resolver()->resolve('my-icons::star'))->toBe('<svg id="namespaced"></svg>');
});

it('resolves a dotted blade view name', function (): void {
    $dir = icon_temp_dir();
    File::makeDirectory($dir . '/icons');
    File::put($dir . '/icons/heart.blade.php', '<svg id="dotted"></svg>');
    View::addLocation($dir);

    expect(icon_resolver()->resolve('icons.heart'))->toBe('<svg id="dotted"></svg>');
});

it('lets an app view override a bundled icon', function (): void {
    $dir = icon_temp_dir();
    File::put($dir . '/check-circle.blade.php', '<svg id="overridden"></svg>');
    View::prependLocation($dir);

    expect(icon_resolver()->resolve('check-circle'))->toBe('<svg id="overridden"></svg>');
});

it('falls back to text for an unknown name', function (): void {
    expect(icon_resolver()->resolve('no-such-icon'))->toBe('<span aria-hidden="true">no-such-icon</span>');
});

it('resolves a blade-icons icon by name', function (): void {
    $dir = icon_temp_dir();
    File::put($dir . '/dot.svg', '<svg id="blade-icon" viewBox="0 0 1 1"></svg>');
    app(Factory::class)->add('piranha-test', ['path' => $dir, 'prefix' => 'pt']);

    expect(icon_resolver()->resolve('pt-dot'))->toContain('id="blade-icon"');
})->skip(!class_exists(Factory::class), 'blade-ui-kit/blade-icons is not installed');

it('prefers a blade view over a blade-icons icon of the same name', function (): void {
    $viewDir = icon_temp_dir();
    $iconDir = icon_temp_dir();
    File::put($viewDir . '/pt-dot.blade.php', '<svg id="view-wins"></svg>');
    File::put($iconDir . '/dot.svg', '<svg id="icon-loses"></svg>');
    View::addLocation($viewDir);
    app(Factory::class)->add('piranha-test', ['path' => $iconDir, 'prefix' => 'pt']);

    expect(icon_resolver()->resolve('pt-dot'))->toContain('view-wins');
})->skip(!class_exists(Factory::class), 'blade-ui-kit/blade-icons is not installed');

it('memoises resolved icons', function (): void {
    $dir = icon_temp_dir();
    File::put($dir . '/once.blade.php', '<svg id="first"></svg>');
    View::addLocation($dir);

    $resolver = icon_resolver();
    $first = $resolver->resolve('once');

    File::put($dir . '/once.blade.php', '<svg id="second"></svg>');

    expect($resolver->resolve('once'))->toBe($first);
});

it('is shared as a scoped service', function (): void {
    expect(app(IconResolver::class))->toBe(app(IconResolver::class));
});
