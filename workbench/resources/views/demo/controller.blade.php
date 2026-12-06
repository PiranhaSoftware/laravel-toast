<x-layouts.demo title="Controller toasts">
    <h1 class="text-2xl font-bold">Controller Toasts</h1>
    <p class="opacity-80">
        Each button posts to a controller that calls
        <code>toast()</code>
        and redirects back. The middleware flashes the toasts across the redirect.
    </p>

    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($actions as $kind => $action)
            <form
                class="space-y-1"
                method="POST"
                action="{{ route('demo.controller.trigger', $kind) }}"
            >
                @csrf
                <button
                    class="btn btn-block {{ $action['class'] }}"
                    type="submit"
                >{{ $action['label'] }}</button>
                <pre class="bg-base-100 overflow-x-auto rounded p-2 text-xs"><code>{{ $action['code'] }}</code></pre>
            </form>
        @endforeach
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">No Redirect</h2>
            <p>A toast created while the page renders appears on that same response.</p>
            <div class="card-actions">
                <a
                    class="btn btn-outline"
                    href="{{ route('demo.controller.now') }}"
                >Toast on this response</a>
            </div>
        </div>
    </div>
</x-layouts.demo>
