---
title: Livewire
description:
  PiranhaToast integrates with Livewire 4. When Livewire is installed, the
  package registers a listener automatically.
---

# Livewire

PiranhaToast integrates with Livewire 4. When Livewire is installed, the package
registers a listener automatically.

## Wiring Up Livewire

Add the `Toasty` trait to any component that should toast:

```php
use Livewire\Component;
use Piranha\Toast\Concerns\Toasty;

final class Post extends Component
{
    use Toasty;

    public function save(): void
    {
        // save something...

        toast()->success('Your post has been saved successfully!');

        // or using a canned message:
        toast()->success()->canned(actioned: 'saved', resource: 'post');
    }
}
```

Without the `Toasty` trait, toasts will not be dispatched to the browser.

After each component action call or property update, the listener checks for
toasts pushed during the request:

- **No redirect**: toasts are dispatched to the browser as a `piranha-toast`
  event.
- **Redirect**: toasts are flashed to the session, so they show up on the
  redirect page.

```php
public function save(): void
{
    toast()->success('Saved!');

    $this->redirectRoute('posts.index', navigate: true);
}
```

## Deferred Toasts

`pushToNextPage()`, `pushTo()` and `pushToRoute()` work in components, but
toasts are not dispatched until the next full page request, or `wire:navigate`.

