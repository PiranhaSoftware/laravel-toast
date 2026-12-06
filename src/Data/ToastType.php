<?php

declare(strict_types=1);

namespace Piranha\Toast\Data;

final readonly class ToastType
{
    /**
     * @param array<string, mixed> $params
     */
    public function __construct(
        public string $name,
        public ?string $icon,
        public array $params = [],
        public bool $dismissible = true,
    ) {}

    /**
     * @param array{
     *   name: string,
     *   icon?: ?string,
     *   params?: array<string, mixed>,
     *   dismissible?: bool,
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            icon: $data['icon'] ?? null,
            params: $data['params'] ?? [],
            dismissible: $data['dismissible'] ?? true,
        );
    }

    public function is(string $name): bool
    {
        return $this->name === $name;
    }
}
