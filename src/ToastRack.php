<?php

declare(strict_types=1);

namespace Piranha\Toast;

use Illuminate\Support\Facades\Config;
use InvalidArgumentException;

use function array_map;
use function array_values;
use function session;

final class ToastRack
{
    public const string SESSION_KEY = 'piranha-toast';

    private ?int $defaultDuration = null;

    /**
     * @var array<string, Bread>
     */
    private array $slices = [];

    /**
     * @return list<Bread>
     */
    public function all(): array
    {
        return array_values($this->slices);
    }

    /**
     * @param list<Bread> $slices
     */
    public function fill(array $slices): self
    {
        foreach ($slices as $slice) {
            // @mago-expect analysis:impossible-condition trust issues
            if (!$slice instanceof Bread) {
                throw new InvalidArgumentException('You can only toast Bread.');
            }

            $this->push(clone $slice);
        }

        return $this;
    }

    public function flashToSession(): void
    {
        $toasts = [
            // @mago-expect analysis:invalid-array-element
            ...session()->get(self::SESSION_KEY, []),
            ...$this->pull(),
        ];

        if ($toasts === []) {
            return;
        }

        session()->flash(self::SESSION_KEY, $toasts);
    }

    /**
     * @return list<Bread>
     */
    public function flush(): array
    {
        $slices = $this->all();

        $this->slices = [];

        return $slices;
    }

    public function for(int $seconds): self
    {
        $this->defaultDuration = $seconds;

        return $this;
    }

    public function getDefaultDuration(): int
    {
        if ($this->defaultDuration === null) {
            $this->defaultDuration = Config::integer('piranha-toast.duration', 5);
        }

        return $this->defaultDuration;
    }

    public function isEmpty(): bool
    {
        return $this->slices === [];
    }

    /**
     * @return list<array{
     *   id: string,
     *   type: string,
     *   icon: ?string,
     *   title: ?string,
     *   message: ?string,
     *   duration: ?int,
     *   dismissible: bool,
     *   params: array<string, mixed>,
     * }>
     */
    public function pull(): array
    {
        $toasts = $this->toArray();

        $this->slices = [];

        return $toasts;
    }

    public function push(Bread $bread, ?int $for = null): Bread
    {
        if ($for !== null) {
            $bread->for($for);
        }

        $bread->withRack($this);

        $this->slices[$bread->id()] = $bread;

        return $bread;
    }

    public function pushToStart(Bread $bread, ?int $for = null): Bread
    {
        unset($this->slices[$bread->id()]);

        $this->push($bread, $for);

        $this->slices = [$bread->id() => $bread] + $this->slices;

        return $bread;
    }

    public function remove(Bread $bread): self
    {
        unset($this->slices[$bread->id()]);

        return $this;
    }

    /**
     * @return list<array{
     *   id: string,
     *   type: string,
     *   icon: ?string,
     *   title: ?string,
     *   message: ?string,
     *   duration: ?int,
     *   dismissible: bool,
     *   params: array<string, mixed>,
     * }>
     */
    public function toArray(): array
    {
        return array_map(fn (Bread $bread): array => $bread->toArray($this->getDefaultDuration()), $this->all());
    }
}
