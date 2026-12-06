<x-layouts.demo title="Deferred toasts">
    <h1 class="text-2xl font-bold">Deferred Toasts</h1>
    <p class="opacity-80">
        Deferred toasts are stored in the session and released on a later page request. Livewire updates, AJAX and
        prefetch requests do not count as a page.
    </p>

    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($deferrals as $kind => $deferral)
            <form
                class="space-y-1"
                method="POST"
                action="{{ route('demo.deferred.trigger', $kind) }}"
            >
                @csrf
                <button
                    class="btn btn-block {{ $deferral['class'] }}"
                    type="submit"
                >{{ $deferral['label'] }}</button>
                <pre class="bg-base-100 overflow-x-auto rounded p-2 text-xs"><code>{{ $deferral['code'] }}</code></pre>
                <p class="text-xs opacity-70">{{ $deferral['hint'] }}</p>
            </form>
        @endforeach
    </div>

    <div class="flex gap-2">
        <a
            class="btn btn-outline"
            href="{{ route('demo.deferred.target') }}"
        >Open the target page</a>
        <a
            class="btn btn-ghost"
            href="{{ route('demo.deferred') }}"
        >Reload this page</a>
    </div>
</x-layouts.demo>
