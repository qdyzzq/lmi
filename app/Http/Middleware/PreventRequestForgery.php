<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery as Middleware;

/**
 * CSRF protection without the XSRF-TOKEN cookie.
 *
 * Forms send a _token field and every fetch() write sends an X-CSRF-TOKEN
 * header read from the csrf-token meta tag, so nothing reads the cookie.
 * Leaving it out removes a cookie that scripts could read (it cannot be
 * HttpOnly by design).
 */
class PreventRequestForgery extends Middleware
{
    protected $addHttpCookie = false;
}
