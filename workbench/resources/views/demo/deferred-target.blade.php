<x-layouts.demo title="Deferred target">
    <h1 class="text-2xl font-bold">Target Page</h1>
    <p class="opacity-80">
        This route is named
        <code>demo.deferred.target</code>
        . Toasts deferred with
        <code>pushToRoute('demo.deferred.target')</code>
        appear here.
    </p>

    <a
        class="btn btn-outline"
        href="{{ route('demo.deferred') }}"
    >Back to the deferred demos</a>
</x-layouts.demo>
