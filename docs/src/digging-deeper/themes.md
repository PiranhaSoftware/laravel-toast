---
title: Themes
description:
  PiranhaToast comes with a number of bundled themes, or you can also create
  your own custom themes.
---

# Themes

A theme is a single Blade view that renders one toast. The toaster renders it
inside an Alpine.js `x-for` loop, once per toast.

Set the theme in `config/piranha-toast.php`:

```php
'theme' => 'piranha-toast::theme.daisyui',
```

See [Extending Themes](../extending/themes) to create custom themes.

## Tailwind

For Tailwind-based themes, make sure source the package views:

```css
@source "../../vendor/piranha-software/laravel-toast/resources/views";
```

## Extra Classes

The `class` param is appended to the toast element:

```php
toast()->success('Saved!')->param('class', 'w-96');
```

## Bundled themes

| Theme        | View                             | Requires                  |
| ------------ | -------------------------------- | ------------------------- |
| daisyUI      | `piranha-toast::theme.daisyui`   | Tailwind CSS 4, daisyUI 5 |
| Tailwind CSS | `piranha-toast::theme.tailwind`  | Tailwind CSS 4            |
| Flux         | `piranha-toast::theme.flux`      | Tailwind CSS 4, Flux      |
| Bootstrap    | `piranha-toast::theme.bootstrap` | Bootstrap 6               |

