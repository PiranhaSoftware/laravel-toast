---
title: Integrating with PiranhaGrid
description:
  PiranhaToast can be configured to work with PiranhaGrid in a single line of
  config.
---

# PiranhaGrid Integration

[PiranhaGrid](https://grid.piranha.software) is fully compatible with
PiranhaToast, like any other Livewire component. In addition, PiranhaGrid can be
configured to replace all validation errors with toasts, instead of the default
error messages.

Just add the following to your `config/piranha-grid.php` configuration file:

```php
'toast_errors' => true,
```

Checkout the [PiranhaGrid documentation](https://grid.piranha.software) for more
information.
