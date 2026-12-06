<?php

declare(strict_types=1);

return [
    /*
     |--------------------------------------------------------------------------
     | Toast Types
     |--------------------------------------------------------------------------
     |
     | Built-in and custom toast types can be configured here. Each type can
     | have an icon, params, and a dismissible setting.
     |
     | Icons can be Blade Icons (if installed), Blade views, SVGs, or emojis.
     |
     */

    'types' => [
        'default' => ['icon' => 'info-circle'],
        'success' => ['icon' => 'check-circle'],
        'error' => ['icon' => 'exclamation-circle'],
        'warning' => ['icon' => 'exclamation-circle'],
        'info' => ['icon' => 'info-circle'],
        // 'custom' => ['icon' => '🐟', 'params' => ['foo' => 'bar'], 'dismissible' => false],
    ],

    /*
     |--------------------------------------------------------------------------
     | Canned Toasts
     |--------------------------------------------------------------------------
     |
     | Canned toasts are pre-configured messages that can be used for common
     | actions like saving or deleting a resource.
     |
     */

    'canned' => [
        'success' => [
            'title' => 'Successfully :Actioned',
            'message' => 'The :resource was successfully :actioned.',
        ],
        'error' => [
            'title' => 'Failed :Actioning :Resource',
            'message' => 'There was an error :actioning the :resource.',
        ],
    ],

    /*
     |--------------------------------------------------------------------------
     | PiranhaToast Themes
     |--------------------------------------------------------------------------
     |
     | Choose a built-in theme or create your own. Themes are a single Blade
     | that renders a toast.
     |
     | Bundled themes:
     | * tailwind - a Tailwind CSS 4 theme
     | * daisyui - a DaisyUI 5 (Tailwind CSS 4) theme
     | * flux - a Flux 2 (Tailwind CSS 4) theme
     | * bootstrap - a Bootstrap 6 theme
     |
     */

    'theme' => 'piranha-toast::theme.daisyui',

    /*
     |--------------------------------------------------------------------------
     | General Settings
     |--------------------------------------------------------------------------
     |
     | Global settings applied to all toast. Most are overridable per toast or
     | per toaster.
     |
     */

    'position' => 'top-right',

    'duration' => 5, // in seconds

    'dismissible' => true,

    // extra parameters are passed to the toast view
    // they are useful for custom themes
    'params' => [],
];

