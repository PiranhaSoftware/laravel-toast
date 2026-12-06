---
layout: home
pageClass: home-page
title: PiranhaToast
description:
  It's toasts, but extra tasty. PiranhaToast is a Laravel package for displaying
  toast notifications in your Laravel application.

hero:
  name: PiranhaToast
  text: Tasty Notification Toasts for Laravel
  tagline:
    It's toasts, but extra tasty. PiranhaToast is a simple, but powerful,
    Laravel package that does all the toasty things and perfectly matches your
    frontend framework of choice.
  actions:
    - theme: brand
      text: Get Started
      link: /getting-started/install

features:
  - title: Fluent API
    details:
      Serve toasts from anywhere with a tiny, aggressively expressive API. Chain
      titles, durations, icons, and params.
    link: /digging-deeper/toasts
  - title: Livewire Supported
    details:
      Toast from anywhere, including Livewire components. PiranhaToast
      seamlessly integrates with Livewire 4.
    link: /digging-deeper/livewire
  - title: Themeable
    details:
      Themes for Tailwind 4, DaisyUI 5, Flux 2, Flowbite 4, and Bootstrap 6 are
      bundled. Or efforlessly roll your own.
    link: /digging-deeper/themes
---

## Toast a Slice!

Call `toast()` from anywhere, then render the toaster in your layout:

```php
// app/Http/Controllers/ProfileController.php
public function update(Request $request)
{
    // ...

    toast()
        ->success('Your profile was saved.')
        ->title('Toast served!')
        ->for(5);

}
```

```blade
{{-- resources/views/layouts/app.blade.php --}}
<x-piranha-toast::toaster position="top-right" />
```
