---
title: Installing PiranhaToast
description: Get up and running with PiranhaToast in your Laravel application.
---

# Install PiranhaToast

## Requirements

- PHP 8.5+
- Laravel 12+
- Alpine.js 3+

## Installation

Install the PiranhaToast package using Composer:

```shell
composer require piranha-software/laravel-toast
```

Publish the configuration file with:

```shell
php artisan vendor:publish --tag=piranha-toast-config
```

Which creates the `config/piranha-toast.php` configuration file.

