<?php

declare(strict_types=1);

namespace Piranha\Toast\Icons;

use BladeUI\Icons\Exceptions\SvgNotFound;
use BladeUI\Icons\Factory;

use function app;
use function class_exists;
use function e;
use function preg_match;
use function trim;
use function view;

final class IconResolver
{
    /**
     * @var array<string, string>
     */
    private array $resolved = [];

    public function resolve(?string $icon): ?string
    {
        $icon = trim($icon ?? '');

        if ($icon === '') {
            return null;
        }

        return $this->resolved[$icon] ??= $this->render($icon);
    }

    private function bladeIcon(string $name): ?string
    {
        if (!class_exists(Factory::class) || !app()->bound(Factory::class)) {
            return null;
        }

        try {
            return trim(app(Factory::class)->svg($name)->toHtml());
        } catch (SvgNotFound) {
            return null;
        }
    }

    private function render(string $icon): string
    {
        if (preg_match('/^<svg[\s>]/i', $icon) === 1) {
            return $icon;
        }

        if (preg_match('/^[\w.:\/-]+$/', $icon) !== 1) {
            return $this->text($icon);
        }

        return (
            $this->view($icon)
            ?? $this->bladeIcon($icon)
            ?? $this->view('piranha-toast::icons.' . $icon)
            ?? $this->text($icon)
        );
    }

    private function text(string $text): string
    {
        return '<span aria-hidden="true">' . e($text) . '</span>';
    }

    private function view(string $name): ?string
    {
        if (!view()->exists($name)) {
            return null;
        }

        return trim(view($name)->render());
    }
}
