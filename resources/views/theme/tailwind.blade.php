<div
    class="flex items-start gap-3 rounded-lg border p-4 shadow-lg"
    :class="{
        'border-green-200 bg-green-50 text-green-800': toast.type === 'success',
        'border-red-200 bg-red-50 text-red-800': toast.type === 'error',
        'border-yellow-200 bg-yellow-50 text-yellow-800': toast.type === 'warning',
        'border-blue-200 bg-blue-50 text-blue-800': toast.type === 'info',
        'border-gray-200 bg-white text-gray-800': !['success', 'error', 'warning', 'info'].includes(toast.type),
        [toast.params.class || '']: !!toast.params.class,
    }"
    :role="toast.type === 'error' ? 'alert' : 'status'"
>
    <span
        class="mt-0.5 size-5 shrink-0 [&>svg]:size-5"
        x-show="toast.icon"
        x-html="toast.icon"
    ></span>
    <div class="min-w-0 flex-1">
        <h3
            class="text-sm font-semibold"
            x-show="toast.title"
            x-text="toast.title"
        ></h3>
        <div
            class="text-sm"
            x-show="toast.message"
            x-text="toast.message"
        ></div>
    </div>
    <button
        class="-m-1 shrink-0 rounded p-1 opacity-60 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-current"
        type="button"
        aria-label="Dismiss"
        x-show="toast.dismissible"
        x-on:click="remove(toast.id)"
    >
        <svg
            class="size-4"
            aria-hidden="true"
            viewBox="0 0 20 20"
            fill="currentColor"
        >
            <path
                d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"
            />
        </svg>
    </button>
</div>
