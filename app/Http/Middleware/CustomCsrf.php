<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken as BaseVerify;

class CustomCsrf extends BaseVerify
{
    protected $except = [
        'api/*',
        'ajax/*',
        'favorite/*',
        'upload/*',
        'download/*',
        'play/*',
        'hook/*',
        'search',
        'search/',
        'search/*',
    ];
}
