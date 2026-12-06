<div
    class="alert shadow-lg"
    :class="{
        'alert-success': toast.type === 'success',
        'alert-error': toast.type === 'error',
        'alert-warning': toast.type === 'warning',
        'alert-info': toast.type === 'info',
        [toast.params.class || '']: !!toast.params.class,
    }"
    :role="toast.type === 'error' ? 'alert' : 'status'"
>
    <span
        class="shrink-0"
        x-show="toast.icon"
        x-html="toast.icon"
    ></span>
    <div>
        <h3
            class="font-bold"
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
        class="btn btn-sm btn-square ml-auto border-none"
        type="button"
        aria-label="Dismiss"
        x-show="toast.dismissible"
        :class="{
            'btn-success': toast.type === 'success',
            'btn-error': toast.type === 'error',
            'btn-warning': toast.type === 'warning',
            'btn-info': toast.type === 'info',
        }"
        x-on:click="remove(toast.id)"
    >✕</button>
</div>
