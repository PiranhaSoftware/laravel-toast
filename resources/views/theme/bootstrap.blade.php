<div
    class="alert d-flex align-items-start mb-0 gap-2"
    :class="{
        'theme-success': toast.type === 'success',
        'theme-danger': toast.type === 'error',
        'theme-warning': toast.type === 'warning',
        'theme-info': toast.type === 'info',
        'theme-secondary': !['success', 'error', 'warning', 'info'].includes(toast.type),
        [toast.params.class || '']: !!toast.params.class,
    }"
    :role="toast.type === 'error' ? 'alert' : 'status'"
>
    <span
        class="me-2 flex-shrink-0"
        x-show="toast.icon"
        x-html="toast.icon"
    ></span>
    <div class="flex-grow-1">
        <div
            class="fw-bold"
            x-show="toast.title"
            x-text="toast.title"
        ></div>
        <div
            x-show="toast.message"
            x-text="toast.message"
        ></div>
    </div>
    <button
        class="btn-close ms-auto"
        type="button"
        aria-label="Dismiss"
        x-show="toast.dismissible"
        x-on:click="remove(toast.id)"
    ></button>
</div>
