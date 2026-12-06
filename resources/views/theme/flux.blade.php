<div
    class="flex items-start gap-3 rounded-lg border p-4 shadow-lg"
    :class="{
        'border-green-200 bg-green-50 text-green-900 dark:border-green-900 dark:bg-green-950 dark:text-green-100': toast
            .type === 'success',
        'border-red-200 bg-red-50 text-red-900 dark:border-red-900 dark:bg-red-950 dark:text-red-100': toast
            .type === 'error',
        'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-100': toast
            .type === 'warning',
        'border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-900 dark:bg-sky-950 dark:text-sky-100': toast
            .type === 'info',
        'border-zinc-200 bg-white text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100': !['success',
            'error', 'warning', 'info'
        ].includes(toast.type),
        [toast.params.class || '']: !!toast.params.class,
    }"
    :role="toast.type === 'error' ? 'alert' : 'status'"
>
    <span
        class="mt-0.5 shrink-0 [&>svg]:size-5"
        x-show="toast.icon"
        x-html="toast.icon"
    ></span>
    <div class="min-w-0 flex-1">
        <flux:heading
            class="!text-current"
            x-show="toast.title"
            x-text="toast.title"
        />
        <flux:text
            class="!text-current opacity-90"
            x-show="toast.message"
            x-text="toast.message"
        />
    </div>
    <flux:button
        aria-label="Dismiss"
        size="xs"
        variant="subtle"
        inset
        icon="x-mark"
        x-show="toast.dismissible"
        x-on:click="remove(toast.id)"
    />
</div>
