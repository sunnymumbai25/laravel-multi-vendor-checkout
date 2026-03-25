<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'admin' => \App\Http\Middleware\AdminMiddleware::class, // Admin middleware
        'vendor' => \App\Http\Middleware\VendorMiddleware::class, // Vendor middleware
        'normal.user' => \App\Http\Middleware\EnsureUserIsNormal::class,
    ];
}