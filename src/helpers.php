<?php

declare(strict_types=1);

use Piranha\Toast\Bread;
use Piranha\Toast\Toaster;
use Piranha\Toast\ToastRack;

/**
 * @return ($message is null ? Toaster : Bread)
 */
function toast(?string $message = null, ?ToastRack $rack = null): Toaster|Bread
{
    $toaster = app(Toaster::class, parameters: ['rack' => $rack]);

    if ($message !== null) {
        return $toaster->default($message);
    }

    return $toaster;
}
