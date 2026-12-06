<?php

declare(strict_types=1);

namespace Piranha\Toast;

use Illuminate\Support\Facades\Config;
use Piranha\Toast\Data\ToastType;

use function app;
use function is_array;
use function is_bool;
use function is_string;

final class Toaster
{
    private ?bool $dismissible = null;

    private ?string $icon = null;

    /**
     * @var array<string, mixed>
     */
    private array $params = [];

    public function __construct(
        private ?ToastRack $rack = null,
    ) {}

    public function default(?string $message = null): Bread
    {
        return $this->make('default', $message);
    }

    public function dismissible(bool $dismissible = true): self
    {
        $this->dismissible = $dismissible;

        return $this;
    }

    public function error(?string $message = null): Bread
    {
        return $this->make('error', $message);
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function info(?string $message = null): Bread
    {
        return $this->make('info', $message);
    }

    public function param(string $key, mixed $value): self
    {
        $this->params[$key] = $value;

        return $this;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function params(array $params): self
    {
        $this->params = [...$this->params, ...$params];

        return $this;
    }

    public function rack(): ToastRack
    {
        $this->rack ??= app(ToastRack::class);

        return $this->rack;
    }

    public function success(?string $message = null): Bread
    {
        return $this->make('success', $message);
    }

    public function type(string $type, ?string $message = null): Bread
    {
        return $this->make($type, $message);
    }

    public function warning(?string $message = null): Bread
    {
        return $this->make('warning', $message);
    }

    private function getType(string $name): ToastType
    {
        $type = Config::array('piranha-toast.types.' . $name);

        $params = [
            ...Config::array('piranha-toast.params', []),
            ...(is_array($type['params'] ?? null) ? $type['params'] : []),
        ];

        // @mago-expect analysis:possibly-invalid-argument
        return ToastType::fromArray([
            'name' => $name,
            'icon' => is_string($type['icon'] ?? null) ? $type['icon'] : null,
            'params' => $params,
            'dismissible' => is_bool($type['dismissible'] ?? null)
                ? $type['dismissible']
                : Config::boolean('piranha-toast.dismissible', true),
        ]);
    }

    private function make(string $type, ?string $message): Bread
    {
        $bread = new Bread($this->rack(), $this->getType($type), $message)->params($this->params);

        if ($this->dismissible !== null) {
            $bread->dismissible($this->dismissible);
        }

        if ($this->icon !== null) {
            $bread->icon($this->icon);
        }

        return $this->rack()->push($bread);
    }
}
