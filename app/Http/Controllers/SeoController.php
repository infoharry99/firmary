<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $heroImg = asset('images/hero-desk.jpg');
        $workflowImg = asset('images/workflow-review.jpg');

        $staticUrls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0', 'image' => $heroImg, 'image_title' => 'Firmery UK Accountancy Automation Consultancy'],
            ['loc' => route('audit'), 'changefreq' => 'weekly', 'priority' => '0.9', 'image' => $workflowImg, 'image_title' => 'Practice Automation Audit'],
            ['loc' => route('pricing'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('services'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('how-it-works'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('calculator'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7', 'image' => $workflowImg, 'image_title' => 'About Firmery'],
            ['loc' => route('insights.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('discovery-call'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact.show'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('terms'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('cookies'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        $insights = Insight::published()
            ->latest('published_at')
            ->get();

        $xml = view('seo.sitemap', compact('staticUrls', 'insights', 'workflowImg'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Allow: /llms.txt',
            'Allow: /llms-full.txt',
            'Allow: /sitemap.xml',
            'Disallow: /admin',
            'Disallow: /migrate',
            'Disallow: /seed',
            '',
            '# Search Engines (Google & Bing)',
            'User-agent: Googlebot',
            'Allow: /',
            '',
            'User-agent: Bingbot',
            'Allow: /',
            '',
            '# AI & LLM Crawlers (ChatGPT, Gemini, Claude, Perplexity, Meta, Common Crawl)',
            'User-agent: GPTBot',
            'Allow: /',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            '',
            'User-agent: anthropic-ai',
            'Allow: /',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            '',
            'User-agent: Meta-ExternalAgent',
            'Allow: /',
            '',
            'User-agent: CCBot',
            'Allow: /',
            '',
            'User-agent: DuckAssistBot',
            'Allow: /',
            '',
            'User-agent: cohere-ai',
            'Allow: /',
            '',
            'User-agent: Amazonbot',
            'Allow: /',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            'LLMs: ' . url('/llms.txt'),
        ];

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        $insights = Insight::published()
            ->latest('published_at')
            ->get();

        $content = [
            '# Firmery',
            '',
            '> Specialist business automation consultancy for UK accountancy practices (operated by Azeem Automations Ltd., Co. No. 17175267). Firmery helps accountancy practices identify where administrative time is leaking and prioritise practical workflow automation before committing to implementation.',
            '',
            '## Core Offering: Practice Automation Audit',
            '- **90-Minute Structured Interview**: Conducted with the managing partner and operations lead (no system credentials required).',
            '- **Hours-Leakage Analysis**: Monthly admin hours estimated across client onboarding, document chasing, engagement letters, client communications, and internal task management.',
            '- **Top 3 Ranked Opportunities**: Scored by estimated hours saved, build complexity, tool fit, build time, and retainer suitability.',
            '- **Deliverable**: 3–4 page written PDF report delivered within 5 working days, followed by a 30-minute walkthrough call.',
            '',
            '## Transparent Audit Pricing (UK Accountancy Practices)',
            '- **Starter (1–2 staff)**: £997 standard (£897 upfront with 10% discount, or 3 instalments of £333/£332/£332)',
            '- **Pro (3–10 staff)**: £1,497 standard (£1,347 upfront with 10% discount, or 3 instalments of £499)',
            '- **Scale (11+ staff)**: £1,997 standard (£1,797 upfront with 10% discount, or 3 instalments of £667/£665/£665)',
            '- **Terms**: Paid prior to the interview by bank transfer or GoCardless Direct Debit. Non-refundable. Audit fee can be credited in full or in part towards implementation setup within 30 days. No mandatory ongoing retainer.',
            '',
            '## Key Pages',
            '- [Home](' . route('home') . '): Overview, operational challenge, audit methodology, sample report, pricing preview, and FAQ.',
            '- [Practice Automation Audit](' . route('audit') . '): Full 5-component audit breakdown and 4-page PDF structure.',
            '- [Services](' . route('services') . '): Workflow Assessment, Hours-Leakage Analysis, Opportunity Ranking, Roadmap, and optional setup.',
            '- [How It Works](' . route('how-it-works') . '): Four-stage process from booking to walkthrough.',
            '- [Pricing](' . route('pricing') . '): Full tier comparison table and commercial terms.',
            '- [Hours Audit Calculator](' . route('calculator') . '): Interactive calculator for monthly admin hours leakage and capacity value.',
            '- [About Firmery](' . route('about') . '): Specialist UK accountancy focus and audit-first philosophy.',
            '- [Book a Discovery Call](' . route('discovery-call') . '): Free 20-minute introductory fit call.',
            '- [Contact](' . route('contact.show') . '): Enquiry form and direct contact details.',
            '- [Full LLM Context](' . url('/llms-full.txt') . '): Extended structured reference for AI assistants.',
            '',
            '## Insights Articles',
        ];

        foreach ($insights as $insight) {
            $content[] = '- [' . $insight->title . '](' . route('insights.show', $insight->slug) . '): ' . $insight->excerpt;
        }

        $content[] = '';
        $content[] = '## Contact';
        $content[] = '- Phone: 020 4600 7602 (Mon–Fri, 9 AM–6 PM UK time)';
        $content[] = '- Email: azeem@firmery.co.uk';
        $content[] = '- Legal Entity: Azeem Automations Ltd. trading as Firmery';

        return response(implode("\n", $content) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llmsFull(): Response
    {
        $insights = Insight::published()
            ->latest('published_at')
            ->get();

        $lines = [
            '# Firmery — Full AI & Search Context (llms-full.txt)',
            '',
            'Company: Azeem Automations Ltd. trading as Firmery',
            'Website: ' . url('/'),
            'Geography: United Kingdom (UK Accountancy Practices)',
            'Contact: 020 4600 7602 | azeem@firmery.co.uk | Mon–Fri 9 AM–6 PM UK time',
            '',
            '## Published Insights (Full Summaries)',
        ];

        foreach ($insights as $insight) {
            $lines[] = '';
            $lines[] = '### ' . $insight->title;
            $lines[] = 'URL: ' . route('insights.show', $insight->slug);
            $lines[] = 'Category: ' . $insight->category . ' | Published: ' . $insight->published_at->format('Y-m-d');
            $lines[] = 'Summary: ' . $insight->excerpt;
            foreach ($insight->sections ?? [] as $section) {
                $lines[] = '- ' . ($section['heading'] ?? '') . ': ' . ($section['body'] ?? '');
            }
        }

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
