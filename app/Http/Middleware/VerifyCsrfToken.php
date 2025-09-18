<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // [FIX] Mengecualikan rute dari web dan api untuk memastikan.
        'kehadiran-scan',
        'api/kehadiran-scan',
    ];
}

