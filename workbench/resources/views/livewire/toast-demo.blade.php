<div class="space-y-6">
    <h1 class="text-2xl font-bold">Livewire Toasts</h1>
    <p class="opacity-80">
        This component uses the
        <code>Toasty</code>
        trait, so pending toasts are sent to the browser after every action or property update.
    </p>

    <p class="text-sm opacity-70">
        Last rendered at
        <span class="font-mono">{{ now()->format('H:i:s') }}</span>
        . Renderless actions leave this time unchanged.
    </p>

    <div class="grid gap-2 sm:grid-cols-2">
        <button
            class="btn btn-success"
            type="button"
            wire:click="save"
        >Canned success (re-renders)</button>
        <button
            class="btn btn-info"
            type="button"
            wire:click="quiet"
        >Renderless action</button>
        <button
            class="btn btn-neutral btn-outline"
            type="button"
            wire:click="many"
        >Several at once</button>
        <button
            class="btn btn-primary"
            type="button"
            wire:click="later"
        >Defer to the next page</button>
        <button
            class="btn btn-secondary"
            type="button"
            wire:click="leave"
        >Toast, then redirect</button>
        <button
            class="btn btn-accent"
            type="button"
            x-on:click="
                window.dispatchEvent(
                    new CustomEvent('piranha-toast', {
                        detail: {
                            id: crypto.randomUUID(),
                            type: 'info',
                            message: 'Dispatched in the browser, no request made.',
                            duration: 5,
                        },
                    }),
                )
            "
        >
            Dispatch from JavaScript
        </button>
    </div>

    <label class="form-control w-full">
        <span class="label-text mb-1">Name (toasts when the value updates on blur)</span>
        <input
            class="input input-bordered w-full"
            type="text"
            wire:model.blur="name"
        />
    </label>
</div>
