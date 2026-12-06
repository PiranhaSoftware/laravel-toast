---
title: Icons
description:
  Add icons to your toasts, either globally or per toast, using inline SVG,
  Blade views, Blade Icons, or bundled icons.
---

# Toast Icons

Toasts can be configured to show an icon, either globally in the toaster config,
or per toast.

```php
toast()->success('Saved!')->icon('check-circle');
```

## Icon Resolution

The icon string is resolved in this order:

1. **Inline SVG**: a string starting with `<svg` is used as is.
2. **Text or emoji**: anything that is not a plain name (for example `🐟` or
   `Hello there`) is rendered as escaped text in a `<span aria-hidden="true">`.
3. **Blade view**: renders the blade view if it exists in the project, for
   example `icons.fish`.
4. **Blade Icons**: an icon from [Blade Icons](../integrations/blade-icons), if
   installed, for example `heroicon-o-check`.
5. **Bundled icon**: a view in PiranhaToast's `icons` namespace.
6. **Fallback**: the name is rendered as text.

Names may contain letters, numbers, `_`, `.`, `:`, `/` and `-`.

## Bundled Icons

| Name                 | Used by            |
| -------------------- | ------------------ |
| `check-circle`       | `success`          |
| `exclamation-circle` | `error`, `warning` |
| `info-circle`        | `default`, `info`  |

These are [Flowbite](https://flowbite.com/icons/) icons (MIT).

## Custom Icons

::: code-group

```php [Config]
'types' => [
    'success' => ['icon' => 'icons.toast-success'],
    'fish' => ['icon' => '🐟'],
],
```

```blade [resources/views/icons/toast-success.blade.php]
<svg class="size-6" viewBox="0 0 24 24" fill="currentColor">
  <!-- ... -->
</svg>
```

:::

## No icon

Icons can be disabled globally or per toast by setting the icon to `null`:

```php
'types' => [
    'success' => ['icon' => null],
],

//or

toast()->success('Saved!')->icon(null);
```

