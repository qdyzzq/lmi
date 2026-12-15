<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Content Security Policy (App\Support\Csp, sent by App\Http\Middleware\SecurityHeaders).
 *
 * Signed-out visitors and redirects get the strict nonce policy; signed-in
 * staff get the baseline policy. The public dashboards query MySQL-only views,
 * so they are checked in the browser rather than here; this covers the pages
 * that render on the SQLite test database.
 */
class ContentSecurityPolicyTest extends TestCase
{
    use RefreshDatabase;

    private const SIGNED_OUT_PAGES = ['/login', '/forgot-password'];

    /** The full migration set is MySQL-specific; only the auth tables are needed here. */
    protected function migrateFreshUsing()
    {
        return [
            '--drop-views' => false,
            '--path' => [
                'database/migrations/0001_01_01_000000_create_users_table.php',
                'database/migrations/0001_01_01_000001_create_cache_table.php',
                'database/migrations/2026_04_13_000001_add_role_to_users_table.php',
                'database/migrations/2026_04_13_000056_add_phone_number_to_user.php',
            ],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        config(['security.force_https' => false]);
    }

    private function nonceOf(string $policy): string
    {
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([A-Za-z0-9_-]+)'/", $policy);
        preg_match("/'nonce-([A-Za-z0-9_-]+)'/", $policy, $m);

        return $m[1];
    }

    public function test_signed_out_pages_get_the_strict_policy_and_no_inline_code(): void
    {
        foreach (self::SIGNED_OUT_PAGES as $url) {
            $response = $this->get($url)->assertOk();
            $policy = (string) $response->headers->get('Content-Security-Policy');
            $nonce = $this->nonceOf($policy);
            $html = $response->getContent();

            $this->assertStringNotContainsString('unsafe-inline', $policy, $url);
            $this->assertStringNotContainsString('unsafe-eval', $policy, $url);
            foreach (['frame-ancestors', 'form-action', 'object-src', 'base-uri'] as $directive) {
                $this->assertStringContainsString($directive, $policy, "$url: $directive");
            }

            // Every inline <script>/<style> carries this response's nonce.
            preg_match_all('/<(script|style)\b([^>]*)>/i', $html, $tags, PREG_SET_ORDER);
            foreach ($tags as [$tag, $name, $attrs]) {
                if (str_contains($attrs, 'src=') || str_contains($attrs, 'application/json')) {
                    continue;
                }
                $this->assertStringContainsString('nonce="'.$nonce.'"', $attrs, "$url: $tag");
            }

            $this->assertDoesNotMatchRegularExpression('/\son[a-z]+\s*=/i', $html, "$url: inline handler");
            $this->assertDoesNotMatchRegularExpression('/\sstyle\s*=\s*"/i', $html, "$url: style attribute");
            $this->assertStringNotContainsString('<!--', $html, "$url: HTML comment");
            $this->assertDoesNotMatchRegularExpression('#https?://(cdn\.|unpkg|fonts\.google)#i', $html, "$url: external file");
        }
    }

    public function test_no_xsrf_cookie_is_set(): void
    {
        $response = $this->get('/login')->assertOk();

        foreach ($response->headers->getCookies() as $cookie) {
            $this->assertNotSame('XSRF-TOKEN', $cookie->getName());
        }
    }

    public function test_redirects_are_strict_and_have_an_empty_body(): void
    {
        $response = $this->get('/account/password')->assertRedirect();

        $this->nonceOf((string) $response->headers->get('Content-Security-Policy'));
        $this->assertSame('', $response->getContent());
    }

    public function test_not_found_page_is_strict_and_its_styles_carry_the_nonce(): void
    {
        $response = $this->get('/sitemap.xml')->assertNotFound();
        $nonce = $this->nonceOf((string) $response->headers->get('Content-Security-Policy'));

        $this->assertStringContainsString('<style nonce="'.$nonce.'">', $response->getContent());
    }

    public function test_signed_in_staff_get_the_baseline_policy_and_no_store(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('Str0ng!Passw0rd#2026'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->withoutVite()->get('/account/password')->assertOk();
        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("frame-ancestors 'self'", $policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertStringContainsString("'unsafe-eval'", $policy); // staff screens use Alpine's standard build
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }
}
