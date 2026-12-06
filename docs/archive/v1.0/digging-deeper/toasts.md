---
title: Toasts
description:
  Use the `toast()` helper to create and display toast notifications in your
  Laravel application.
---

# Toasts

Toasts are created with the global `toast()` helper.

```php
toast('Plain default toast.'); // default type
toast()->success('Saved!'); // success type
```

## Types

```php
toast()->default('Default');
toast()->success('Success');
toast()->info('Info');
toast()->warning('Warning');
toast()->error('Error');
toast()->type('custom', 'Any type defined in config');
```

See [Extending Toasts](../extending/toasts) to create your own types.

## Fluent API

```php
toast()
    ->success()
    ->title('Toast served!')
    ->message('Your profile was saved.')
    ->for(10) // seconds
    ->icon('🍞')
    ->dismissible(false)
    ->param('class', 'my-toast');
```

| Method                 | Description                                                         |
| ---------------------- | ------------------------------------------------------------------- |
| `title(string)`        | Set the title.                                                      |
| `message(string)`      | Set the message.                                                    |
| `for(int $seconds)`    | Seconds before auto-dismiss. Defaults to the configured `duration`. |
| `icon(string)`         | Override the icon. See [Icons](./icons).                            |
| `dismissible(bool)`    | Show or hide the dismiss button. Defaults to `true`.                |
| `param(string, mixed)` | Add a single param for the theme.                                   |
| `params(array)`        | Add several params at once.                                         |
| `canned(?string, ...)` | Use a [canned toast](#canned-toasts).                               |

## Toaster Defaults

`icon`, `dismissible`, `param`, and `params` can also be set on the toaster,
meaning they are applied to all toasts created afterwards:

```php
toast()->icon('🐟')->dismissible(false)->success('No close button.');
```

## Canned Toasts

Canned toasts are pre-defined entries in `config('piranha-toast.canned')` that
can be used to quickly create a toast with placeholders. Under the hood, they
use Laravel's `__` translation function.

```php
'canned' => [
    'success' => [
        'title' => 'Successfully :Actioned',
        'message' => 'The :resource was successfully :actioned.',
    ],
],
```

```php
toast()->success()->canned(actioned: 'saved', resource: 'post');
// Title:   Successfully Saved
// Message: The post was successfully saved.
```

By default `canned()` uses the entry matching the toast type, but you can
override it:

```php
toast()->success()->canned('alt_success', actioned: 'archived', resource: 'post');
```

## Delivering Toasts

By default toasts are shown on the current page, but you can also defer them:

```php
toast()->success('Saved!')->pushToNextPage();
toast()->info('Welcome back!')->pushTo(3);
toast()->warning('Check your billing.')->pushToRoute('billing.*');
```

| Method                  | Description                                                   |
| ----------------------- | ------------------------------------------------------------- |
| `pushToNextPage()`      | Show on the next page request.                                |
| `pushTo(int $requests)` | Show after that many page requests. Must be at least `1`.     |
| `pushToRoute(string)`   | Show when a matching route is requested. Wildcards supported. |

### Redirects

Toasts pushed in a request that ends in a redirect are flashed to the session
automatically, so this just works:

```php
toast()->success('Your profile was saved.');

return redirect()->route('profile.show');
```

### Priority Toasts

You can push a toast to the front of the queue with `pushToStart()`:

```php
toast()->error('Urgent!')->pushToStart();
```

## Toast Racks

Toasts queue in a `ToastRack`, scoped to the request. You don't normally need to
interact with a rack directly, but you can if you want to:

```php
toast()->rack()->all();     // list of Bread
toast()->rack()->isEmpty();
toast()->rack()->flush();   // remove and return all
toast()->rack()->for(10);   // default duration for this request
```

Use `pushToStart()` to put a toast at the front of the queue, and pass `rack:`
to `toast()` or `push()` to use a different rack:

```php
toast()->error('Urgent!')->pushToStart();

$rack = new \Piranha\Toast\ToastRack();
toast('Elsewhere', rack: $rack);
```

## Dispatching from JavaScript

Dispatch a `piranha-toast` event on the window with a toast object, or an object
with a `toasts` array:

```js
window.dispatchEvent(
  new CustomEvent("piranha-toast", {
    detail: {
      id: crypto.randomUUID(),
      type: "info",
      title: "Hello",
      message: "From JavaScript.",
      duration: 5,
    },
  }),
);
```
