<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;
use Livewire\Component;
use Piranha\Toast\Concerns\Toasty;

use function toast;
use function view;

#[Layout('components.layouts.demo')]
#[Title('Livewire toasts')]
final class ToastDemo extends Component
{
    use Toasty;

    public string $name = '';

    public function later(): void
    {
        toast()->info('Deferred from Livewire to the next page.')->pushToNextPage();
    }

    public function leave(): void
    {
        toast()->success('Carried across a Livewire redirect.');

        $this->redirectRoute('demo.deferred.target');
    }

    public function many(): void
    {
        toast()->success('One');
        toast()->warning('Two');
        toast()->error('Three');
    }

    #[Renderless]
    public function quiet(): void
    {
        toast()->info('Sent without re-rendering the component.');
    }

    public function render(): View
    {
        return view('livewire.toast-demo');
    }

    public function save(): void
    {
        toast()->success()->canned(actioned: 'saved', resource: 'post');
    }

    public function updatedName(): void
    {
        if ($this->name !== '') {
            toast()->info("Hello, {$this->name}!");
        }
    }
}
