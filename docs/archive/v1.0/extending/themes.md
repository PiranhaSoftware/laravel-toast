---
title: Theming PiranhaToast
description:
  Add your own theme to PiranhaToast to match your frontend framework.
---

# Extending Themes

A theme is simply a single Blade view that renders a single toast.

## Custom Theme

```blade
{{-- resources/views/toast/theme.blade.php --}}
<div class="toast" :class="`toast--${toast.type}`"
  :role="toast.type === 'error' ? 'alert' : 'status'">
  <span x-show="toast.icon" x-html="toast.icon"></span>

  <div>
    <strong x-show="toast.title" x-text="toast.title"></strong>
    <p x-show="toast.message" x-text="toast.message"></p>
  </div>

  <button type="button" aria-label="Dismiss" x-show="toast.dismissible"
    x-on:click="remove(toast.id)">✕</button>
</div>
```

Then point the config at it:

```php
'theme' => 'toast.theme',
```

## Parameters

Parameters allow a toast carry theme-specific options. Set them globally, per
type, or per toast:

```php
toast()->success('Saved!')->param('variant', 'outlined');
```

```blade
<div :class="{ 'is-outlined': toast.params.variant === 'outlined' }">
```

