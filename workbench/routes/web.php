<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Workbench\App\Http\Controllers\DemoController;
use Workbench\App\Livewire\ToastDemo;

Route::get('/', [DemoController::class, 'index'])->name('demo.index');

Route::get('/demo/controller', [DemoController::class, 'controller'])->name('demo.controller');
Route::get('/demo/controller/now', [DemoController::class, 'now'])->name('demo.controller.now');
Route::post('/demo/controller/{kind}', [DemoController::class, 'trigger'])
    ->whereIn('kind', array_keys(DemoController::ACTIONS))
    ->name('demo.controller.trigger');

Route::get('/demo/deferred', [DemoController::class, 'deferred'])->name('demo.deferred');
Route::get('/demo/deferred/target', [DemoController::class, 'deferredTarget'])->name('demo.deferred.target');
Route::post('/demo/deferred/{kind}', [DemoController::class, 'defer'])
    ->whereIn('kind', array_keys(DemoController::DEFERRALS))
    ->name('demo.deferred.trigger');

Route::get('/demo/livewire', ToastDemo::class)->name('demo.livewire');

Route::get('/demo/theme/{theme}', [DemoController::class, 'theme'])
    ->whereIn('theme', array_keys(DemoController::THEMES))
    ->name('demo.theme');

