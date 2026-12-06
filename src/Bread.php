<?php

declare(strict_types=1);

namespace Piranha\Toast;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Piranha\Toast\Data\ToastType;
use Piranha\Toast\Icons\IconResolver;

use function __;
use function app;

final class Bread
{
    private ?bool $dismissible = null;

    private ?int $duration = null;

    private ?string $icon = null;

    private readonly string $id;

    /**
     * @var array<string, mixed>
     */
    private array $params = [];

    private ?string $title = null;

    public function __construct(
        private ToastRack $rack,
        private readonly ToastType $type,
        private ?string $message = null,
    ) {
        $this->id = self::newId();
    }

    private static function newId(): string
    {
        return Str::random(16);
    }

    public function canned(?string $name = null, mixed ...$params): self
    {
        $key = 'piranha-toast.canned.' . ($name ?? $this->type->name);

        if (!Config::has($key)) {
            throw new InvalidArgumentException("Can't find canned [{$key}], check the pantry.");
        }

        // @mago-expect analysis:invalid-property-assignment-value __ return array|string
        $this->title = __(Config::string($key . '.title'), $params);
        // @mago-expect analysis:invalid-property-assignment-value __ return array|string
        $this->message = __(Config::string($key . '.message'), $params);

        return $this;
    }

    public function dismissible(bool $dismissible = true): self
    {
        $this->dismissible = $dismissible;

        return $this;
    }

    public function duration(): ?int
    {
        return $this->duration;
    }

    public function for(int $seconds): self
    {
        $this->duration = $seconds;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * @return array<string, mixed>
     */
    public function getParams(): array
    {
        return [...$this->type->params, ...$this->params];
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getType(): ToastType
    {
        return $this->type;
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function iconName(): ?string
    {
        return $this->icon ?? $this->type->icon;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function isDismissible(): bool
    {
        return $this->dismissible ?? $this->type->dismissible;
    }

    public function message(string $message): self
    {
        $this->message = $message;

        return $this;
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

    public function push(?int $for = null, ?ToastRack $rack = null): self
    {
        if ($rack !== null && $rack !== $this->rack) {
            $this->rack->remove($this);
            $this->rack = $rack;
        }

        return $this->rack->push($this, $for);
    }

    /**
     * Defer toasting this bread for a number of requests.
     */
    public function pushTo(int $requests): self
    {
        if ($requests < 1) {
            throw new InvalidArgumentException(
                'Time travel is not possible, yet. For now ensure requests are at least 1.',
            );
        }

        return $this->defer($requests, null);
    }

    public function pushToNextPage(): self
    {
        return $this->pushTo(1);
    }

    /**
     * Defer toasting this bread until the route is requested.
     */
    public function pushToRoute(string $route): self
    {
        return $this->defer(1, $route);
    }

    public function pushToStart(?int $for = null, ?ToastRack $rack = null): self
    {
        if ($rack !== null && $rack !== $this->rack) {
            $this->rack->remove($this);
            $this->rack = $rack;
        }

        return $this->rack->pushToStart($this, $for);
    }

    public function title(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return array{
     *   id: string,
     *   type: string,
     *   icon: ?string,
     *   title: ?string,
     *   message: ?string,
     *   duration: ?int,
     *   dismissible: bool,
     *   params: array<string, mixed>,
     * }
     */
    public function toArray(?int $defaultDuration = null): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->name,
            'icon' => app(IconResolver::class)->resolve($this->iconName()),
            'title' => $this->title,
            'message' => $this->message,
            'duration' => $this->duration ?? $defaultDuration,
            'dismissible' => $this->isDismissible(),
            'params' => $this->getParams(),
        ];
    }

    public function withRack(ToastRack $rack): void
    {
        $this->rack = $rack;
    }

    private function defer(int $requests, ?string $route): self
    {
        $this->rack->remove($this);

        app(HotPlate::class)->add($this->toArray($this->rack->getDefaultDuration()), $requests, $route);

        return $this;
    }

    public function __clone(): void
    {
        $this->id = self::newId();
    }
}
