---
title: Extending PiranhaToast
description:
  Add custom toast types, canned toasts, and racks to extend the functionality
  of PiranhaToast.
---

# Extending Toasts

## Custom Types

Add an entry to `types` in `config/piranha-toast.php`:

```php
'types' => [
    // ...
    'fish' => [
        'icon' => '🐟',
        'params' => ['class' => 'bg-orange-500'],
        'dismissible' => false,
    ],
],
```

Then toast it by name:

```php
toast()->type('fish', 'Gotcha!');
```

Type `params` are merged over the global `params`, and params set on a toast are
merged over both. Your [theme](./themes) decides how the type is styled.

## Custom Canned Toasts

Add entries to `canned`, keyed by type name or any name of your choosing:

```php
'canned' => [
    'fish' => [
        'title' => ':Fish caught!',
        'message' => 'You caught a :fish.',
    ],
    'deleted' => [
        'title' => ':Resource deleted',
        'message' => 'The :resource was deleted.',
    ],
],
```

```php
toast()->type('fish')->canned(fish: 'piranha');
toast()->success()->canned('deleted', resource: 'post');
```

Titles and messages go through `__()`, so they can be translation keys.

## Custom Racks

A `ToastRack` holds the toasts for a request. Create your own to keep toasts
separate from the default one:

```php
use Piranha\Toast\ToastRack;

$rack = new ToastRack();

toast('Collected separately', rack: $rack);

$rack->toArray(); // plain arrays, ready to send as JSON
```

A toast serialises to this shape, which is also what the theme receives as
`toast`:

```php
[
    'id' => 'Qx3...',
    'type' => 'success',
    'icon' => '<svg ...>',   // already resolved HTML
    'title' => 'Toast served!',
    'message' => 'Saved.',
    'duration' => 5,
    'dismissible' => true,
    'params' => [],
]
```
