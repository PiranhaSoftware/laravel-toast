<?php

declare(strict_types=1);

namespace Piranha\Toast\Tests\Fixtures;

use Livewire\Attributes\Renderless;
use Livewire\Component;
use Piranha\Toast\Concerns\Toasty;

use function toast;

final class ToastyComponent extends Component
{
    use Toasty;

    public string $name = '';

    public function later(): void
    {
        toast('Deferred toast')->pushToNextPage();
    }

    #[Renderless]
    public function quiet(): void
    {
        toast('Quiet toast');
    }

    public function redirecting(): void
    {
        toast('Redirect toast');

        $this->redirect('/target');
    }

    public function render(): string
    {
        return '<div></div>';
    }

    public function save(): void
    {
        toast('Livewire toast');
    }

    public function updatedName(): void
    {
        toast('Updated toast');
    }
}
