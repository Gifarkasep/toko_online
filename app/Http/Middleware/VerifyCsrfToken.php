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
    // protected $except = [
    //     'payment/webhook', // ganti sesuai route webhook kamu
    // ];
    protected $except = [
        'midtrans/callback',   // ⬅️ biar notifikasi Midtrans tidak 419
    ];

}
