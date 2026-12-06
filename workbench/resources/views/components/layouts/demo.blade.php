<!doctype html>
@php
    $themes = \Workbench\App\Http\Controllers\DemoController::THEMES;
    $current = session(
        \Workbench\App\Http\Controllers\DemoController::THEME_SESSION_KEY,
        \Workbench\App\Http\Controllers\DemoController::DEFAULT_THEME,
    );
    $current = array_key_exists($current, $themes)
        ? $current
        : \Workbench\App\Http\Controllers\DemoController::DEFAULT_THEME;

    config(['piranha-toast.theme' => $themes[$current]['view']]);
@endphp
<html
    data-theme="light"
    lang="en"
>

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    />
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    />

    <title>{{ $title ?? 'Demo' }} · PiranhaToast</title>

    {{ $current }}

    @if ($current === 'bootstrap')
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    @if ($current === 'daisyui')
        <link
            type="text/css"
            href="https://cdn.jsdelivr.net/npm/daisyui@5"
            rel="stylesheet"
        />
    @endif

    @if ($current === 'flux')
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        @fluxAppearance
    @endif

    @livewireStyles
</head>

<body class="bg-base-200 min-h-screen">
    <div class="navbar bg-base-100 shadow-sm">
        <div class="mx-auto flex w-full max-w-5xl items-center gap-2 px-6">
            <ul class="menu menu-horizontal ml-auto">
                <li><a href="{{ route('demo.controller') }}">Controller</a></li>
                <li><a href="{{ route('demo.deferred') }}">Deferred</a></li>
                <li><a href="{{ route('demo.livewire') }}">Livewire</a></li>
            </ul>
            <label class="flex items-center gap-2 text-sm">
                <span>Theme</span>
                <select
                    class="select select-sm form-select form-select-sm"
                    aria-label="Toast theme"
                    onchange="window.location.href = this.value"
                >
                    @foreach ($themes as $key => $theme)
                        <option
                            value="{{ route('demo.theme', $key) }}"
                            @selected($key === $current)
                        >{{ $theme['label'] }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </div>

    <main class="mx-auto w-full max-w-5xl space-y-6 p-6">
        {{ $slot }}
    </main>

    <x-piranha-toast::toaster />

    @livewireScripts

    @if ($current === 'flux')
        @fluxScripts
    @endif
</body>

</html>
