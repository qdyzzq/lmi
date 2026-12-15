<?php

namespace App\Support;

/**
 * Content Security Policy for this request (sent by App\Http\Middleware\SecurityHeaders).
 *
 * Visitors who are not signed in (the public dashboards, login and password
 * pages, error pages) and every redirect get the strict policy: files from this
 * site only, and inline <script>/<style> blocks only with Csp::nonce(). The
 * public pages run Alpine's CSP build (@alpinejs/csp), so no eval is needed.
 *
 * Signed-in staff screens still use Alpine's standard build, inline handlers
 * and a few CDN libraries, so they get Csp::BASELINE: every directive is
 * defined, but inline code and eval stay allowed.
 */
class Csp
{
    public const BASELINE = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; "
        ."style-src 'self' 'unsafe-inline' https:; img-src 'self' data: blob: https:; font-src 'self' data: https:; "
        ."connect-src 'self' https:; media-src 'self' blob:; worker-src 'self' blob:; frame-src 'self' blob: https:; "
        ."object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    private static ?string $nonce = null;

    /**
     * The nonce for this request's inline <script> and <style> blocks.
     */
    public static function nonce(): string
    {
        if (self::$nonce === null) {
            self::$nonce = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');
        }

        return self::$nonce;
    }

    public static function strictPolicy(): string
    {
        $nonce = self::nonce();

        // Images may also come from Google Drive: the publications page shows Drive
        // thumbnails, which redirect to *.googleusercontent.com.
        return "default-src 'self'; script-src 'self' 'nonce-{$nonce}'; style-src 'self' 'nonce-{$nonce}'; "
            ."img-src 'self' data: blob: https://drive.google.com https://*.googleusercontent.com; "
            ."font-src 'self'; connect-src 'self'; frame-src 'none'; object-src 'none'; "
            ."base-uri 'self'; form-action 'self'; frame-ancestors 'self'";
    }

    /**
     * Starts a new request (tests run many requests in one process).
     */
    public static function reset(): void
    {
        self::$nonce = null;
    }
}
