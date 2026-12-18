<?php

namespace Tests\Feature;

use App\Models\Insight;
use Database\Seeders\InsightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_contains_seo_og_favicon_and_schema_tags(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('name="description"', false);
        $response->assertSee('name="googlebot"', false);
        $response->assertSee('name="bingbot"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:image:width"', false);
        $response->assertSee('favicon.svg', false);
        $response->assertSee('"@type":"ProfessionalService"', false);
        $response->assertSee('"knowsAbout"', false);
        $response->assertSee('"@type":"FAQPage"', false);
    }

    public function test_secondary_pages_include_structured_schema_graphs(): void
    {
        $this->seed(InsightSeeder::class);

        $this->get('/about')->assertStatus(200)->assertSee('"@type":"AboutPage"', false)->assertSee('"@type":"BreadcrumbList"', false);
        $this->get('/services')->assertStatus(200)->assertSee('"@type":"Service"', false)->assertSee('"@type":"BreadcrumbList"', false);
        $this->get('/how-it-works')->assertStatus(200)->assertSee('"@type":"HowTo"', false)->assertSee('"@type":"BreadcrumbList"', false);
        $this->get('/contact')->assertStatus(200)->assertSee('"@type":"ContactPage"', false)->assertSee('"@type":"BreadcrumbList"', false);
        $this->get('/insights')->assertStatus(200)->assertSee('"@type":"CollectionPage"', false)->assertSee('"@type":"ItemList"', false);
        $this->get('/hours-audit-calculator')->assertStatus(200)->assertSee('"@type":"WebApplication"', false);
    }

    public function test_sitemap_xml_lists_public_routes_and_published_insights(): void
    {
        $this->seed(InsightSeeder::class);

        Insight::create([
            'slug' => 'internal-draft-article',
            'category' => 'Practice Management',
            'title' => 'Internal Draft Article',
            'excerpt' => 'Should not appear in sitemap.',
            'published_at' => '2026-12-01',
            'is_published' => false,
            'sections' => [['heading' => 'Draft', 'body' => 'Draft body.']],
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $response->assertSee('/practice-automation-audit', false);
        $response->assertSee('/hours-audit-calculator', false);
        $response->assertSee('<image:image>', false);
        $response->assertSee('/insights/five-administrative-workflows-accountancy-practices-should-review', false);
        $response->assertDontSee('internal-draft-article', false);
    }

    public function test_robots_txt_allows_ai_crawlers_and_disallows_admin(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/plain', $response->headers->get('Content-Type'));
        $response->assertSee('Disallow: /admin', false);
        $response->assertSee('User-agent: Googlebot', false);
        $response->assertSee('User-agent: Bingbot', false);
        $response->assertSee('User-agent: GPTBot', false);
        $response->assertSee('User-agent: ClaudeBot', false);
        $response->assertSee('User-agent: PerplexityBot', false);
        $response->assertSee('User-agent: Google-Extended', false);
        $response->assertSee('User-agent: CCBot', false);
        $response->assertSee('User-agent: Meta-ExternalAgent', false);
        $response->assertSee('Sitemap:', false);
        $response->assertSee('LLMs:', false);
    }

    public function test_llms_txt_and_llms_full_txt_render_structured_context(): void
    {
        $this->seed(InsightSeeder::class);

        $this->get('/llms.txt')
            ->assertStatus(200)
            ->assertSee('# Firmery', false)
            ->assertSee('Practice Automation Audit', false)
            ->assertSee('£997', false);

        $this->get('/.well-known/llms.txt')
            ->assertStatus(200)
            ->assertSee('# Firmery', false);

        $this->get('/llms-full.txt')
            ->assertStatus(200)
            ->assertSee('Firmery — Full AI & Search Context', false)
            ->assertSee('Five Administrative Workflows Accountancy Practices Should Review', false);
    }
}
