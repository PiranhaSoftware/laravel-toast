---
title: Integrating Blade Icons
description: Use Blade Icons in your toasts.
---

# Blade Icons

PiranhaToast works with [Blade Icons](https://blade-ui-kit.com/blade-icons), if
it is installed.

## Install

```shell
composer require blade-ui-kit/blade-icons
```

Then install an icon set, for example Heroicons:

```shell
composer require blade-ui-kit/blade-heroicons
```

## Apply

Set the icon to a type, or directly on a toast:

```php
'types' => [
    'success' => ['icon' => 'heroicon-o-check-circle'],
],
```

```php
toast()->info('Heads up!')->icon('heroicon-o-bell');
```

If the name is not found in Blade Icons, PiranhaToast falls back to its bundled
icons, then to rendering the name as text. See [Icons](../digging-deeper/icons)
for the full resolution order.

