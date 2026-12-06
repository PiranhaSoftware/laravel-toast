@props(['position' => config('piranha-toast.position', 'top-right'), 'nonce' => null])

@php
    $initial = [
        ...session()->get(\Piranha\Toast\ToastRack::SESSION_KEY, []),
        ...app(\Piranha\Toast\ToastRack::class)->toArray(),
    ];
@endphp

<div
    aria-live="polite"
    x-data="{
        toasts: [],
        add(toast) {
            if (this.toasts.some((t) => t.id === toast.id)) return
            toast = { dismissible: true, params: {}, ...toast }
            this.toasts.push(toast)
            if (toast.duration) {
                setTimeout(() => this.remove(toast.id), toast.duration * 1000)
            }
        },
        remove(id) {
            this.toasts = this.toasts.filter((t) => t.id !== id)
        },
    }"
    x-init="@js($initial).forEach((t) => add(t))"
    x-on:piranha-toast.window="(($event.detail?.toasts ?? (Array.isArray($event.detail) ? $event.detail : [$event.detail]))).forEach((t) => add(t))"
    {{ $attributes->class(['piranha-toast', 'pt__' . $position]) }}
>
    <template
        x-for="toast in toasts"
        :key="toast.id"
    >
        @include(config('piranha-toast.theme'))
    </template>
</div>

<style {{ $nonce ? 'nonce"' . $nonce . '"' : '' }}>
    .piranha-toast {
        position: fixed;
        z-index: 50;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        width: min(26rem, 100vw);
        padding: 1rem;
        pointer-events: none;
    }

    .piranha-toast>* {
        pointer-events: auto;
    }

    .piranha-toast.pt__top-right {
        top: 0;
        right: 0;
    }

    .piranha-toast.pt__top-left {
        top: 0;
        left: 0;
    }

    .piranha-toast.pt__bottom-right {
        right: 0;
        bottom: 0;
    }

    .piranha-toast.pt__bottom-left {
        bottom: 0;
        left: 0;
    }
</style>
