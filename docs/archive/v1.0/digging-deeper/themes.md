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

