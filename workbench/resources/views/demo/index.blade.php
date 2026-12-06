<x-layouts.demo title="Demos">
    <h1 class="text-3xl font-bold">PiranhaToast Demos</h1>
    <p class="opacity-80">
        Each demo exercises a different way of delivering toasts. Run it with
        <code class="kbd kbd-sm">composer serve</code>
        .
    </p>

    <div class="grid gap-4 sm:grid-cols-3">
        <a
            class="card bg-base-100 shadow-sm transition hover:shadow-md"
            href="{{ route('demo.controller') }}"
        >
            <div class="card-body">
                <h2 class="card-title">Controllers</h2>
                <p>Every toast type, canned messages, durations and redirects.</p>
            </div>
        </a>
        <a
            class="card bg-base-100 shadow-sm transition hover:shadow-md"
            href="{{ route('demo.deferred') }}"
        >
            <div class="card-body">
                <h2 class="card-title">Deferred</h2>
                <p>Show toasts on the next page, after N requests, or on a route.</p>
            </div>
        </a>
        <a
            class="card bg-base-100 shadow-sm transition hover:shadow-md"
            href="{{ route('demo.livewire') }}"
        >
            <div class="card-body">
                <h2 class="card-title">Livewire</h2>
                <p>Actions, renderless actions, property updates and redirects.</p>
            </div>
        </a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Client Side</h2>
            <p>
                The container listens for a
                <code>piranha-toast</code>
                window event, so toasts can also come from JavaScript.
            </p>
            <div class="card-actions">
                <button
                    class="btn btn-primary"
                    type="button"
                    x-data
                    x-on:click="
                        window.dispatchEvent(
                            new CustomEvent('piranha-toast', {
                                detail: {
                                    id: crypto.randomUUID(),
                                    type: 'info',
                                    title: 'From JavaScript',
                                    message: 'Dispatched in the browser.',
                                    duration: 5,
                                },
                            }),
                        )
                    "
                >
                    Dispatch from JavaScript
                </button>
            </div>
        </div>
    </div>
</x-layouts.demo>
