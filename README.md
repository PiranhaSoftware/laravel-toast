<h1>
  <img alt="PiranhaToast" src="./docs/public/logo.svg#gh-dark-mode-only" width="420">
  <img alt="PiranhaToast" src="./docs/public/logo-light.svg#gh-light-mode-only" width="420">
</h1>

![Static Badge](https://img.shields.io/badge/tests-passing-green)
![GitHub License](https://img.shields.io/github/license/PiranhaSoftware/laravel-toast)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/piranha-software/laravel-toast)](https://packagist.org/packages/piranha-software/laravel-toast)
![Packagist Dependency Version](https://img.shields.io/packagist/dependency-v/piranha-software/laravel-toast/php)
[![Static Badge](https://img.shields.io/badge/PiranhaSoftware-ff4b0f)](https://toast.piranha.software)

## Extra Tasty Toasts for Laravel

It's toasts, but extra tasty. PiranhaToast is a simple, but powerful, Laravel
package that does all the toasty things and perfectly matches your frontend
framework of choice.

## Full Documentation

Full documentation can be found at
[https://toast.piranha.software](https://toast.piranha.software).

## Quick Start

### Installation

Install PiranhaToast using Composer:

```shell
composer require piranha-software/laravel-toast
```

Publish the configuration file with:

```shell
php artisan vendor:publish --tag=piranha-toast-config
```

Choose your theme in the `config/piranha-toast.php` config:

```php
reutrn [
    //...

    'theme' => 'daisyui',

    //...
];
```

### Push

Push a toast notification using the `toast()` helper:

```php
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

    //...
}
```

## Changelog

A list of changes can be found in the [CHANGELOG.md](CHANGELOG.md) file.

## License

[MIT](LICENSE.md) © George Palmer - [Piranha Software](https://piranha.software)

### Vendor Licenses

Flowbite Icons (check-circle, exclamation-circle, info-circle):
[MIT](./VENDOR-LICENSES.md) © 2024 Themesberg

Flowbite Theme (CSS class configurations): [MIT](./VENDOR-LICENSES.md) © 2023
Bergside Inc.
