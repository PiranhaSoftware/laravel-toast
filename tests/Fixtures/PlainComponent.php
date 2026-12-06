<?php

declare(strict_types=1);

namespace Piranha\Toast\Tests\Fixtures;

use Livewire\Component;

use function toast;

final class PlainComponent extends Component
{
    public function render(): string
    {
        return '<div></div>';
    }

    public function save(): void
    {
        toast('Plain toast');
    }
}
