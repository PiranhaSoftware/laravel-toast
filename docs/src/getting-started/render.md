---
title: Rendering a PiranhaToast
description: Render the toaster in your layout and dispatch toasts.
---

# Render PiranhaToast

## Blade Component

Toasts are rendered by the `toaster` Blade component. Place it once in your
layout, ideally just before `</body>`:

```blade
<x-piranha-toast::toaster />
```

## Position

Pass a `position` to override `config('piranha-toast.position')`:

```blade
<x-piranha-toast::toaster position="bottom-left" />
```

## Content Security Policy

The toaster includes some basic styles for compatibility across themes. If you
use a nonce-based Content Security Policy, you will need to add your nonce to
the toaster:

```blade
<x-piranha-toast::toaster :nonce="$cspNonce" />
```

