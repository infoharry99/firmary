@extends('layouts.app')

@section('title', 'Services — Firmery')
@section('meta_description', 'Firmery consulting services for UK accountancy practices: Workflow Assessment, Hours-Leakage Analysis, Automation Opportunity Ranking, and Automation Roadmaps.')

@push('schema')
@php
    $servicesSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'name' => 'Accountancy Workflow Assessment & Automation Consulting',
                'provider' => ['@id' => url('/') . '#organization'],
                'areaServed' => 'United Kingdom',
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Firmery Consulting Services',
                    'itemListElement' => [
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Workflow Assessment']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Hours-Leakage Analysis']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Automation Opportunity Ranking']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Automation Roadmap']],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Automation Setup & Ongoing Support']],
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => route('services')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($servicesSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- HERO -->
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Services</span>
            </nav>
            <span class="font-body text-label-sm uppercase text-rust-action">Consulting Services</span>
            <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface max-w-4xl text-balance">Practical Automation Recommendations for Accountancy Practices.</h1>
            <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose">Every engagement begins with structured workflow diagnosis before any implementation is proposed.</p>
        </div>
    </section>

    <!-- SERVICES 01 - 05 -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <!-- SERVICE 01 -->
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SERVICE 01</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Workflow Assessment</h2>
                    <p class="font-body text-body-md text-muted">Understand existing workflows and operational processes across client onboarding, document chasing, deadline tracking, client communications, and internal task handoffs.</p>
                    <ul class="flex flex-col gap-2">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-rust-action" aria-hidden="true">check_circle</span><span class="font-body text-body-sm text-on-surface">Structured 90-minute partner and operations interview</span></li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-rust-action" aria-hidden="true">check_circle</span><span class="font-body text-body-sm text-on-surface">Clear map of recurring manual touchpoints</span></li>
                    </ul>
                    <div class="pt-2"><a href="{{ route('audit') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">Explore the Audit</span></a></div>
                </div>
                <div class="lg:col-span-5 bg-surface border border-outline rounded-lg p-6 flex flex-col gap-3">
                    <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">account_tree</span>
                    <span class="font-body text-title-md text-on-surface">Included in Audit Phase</span>
                    <span class="font-body text-body-sm text-muted">Core diagnostic foundation of the Practice Automation Audit.</span>
                </div>
            </article>

            <!-- SERVICE 02 -->
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SERVICE 02</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Hours-Leakage Analysis</h2>
                    <p class="font-body text-body-md text-muted">Identify time-consuming activities and estimate monthly hours spent per workflow category, based on interview findings rather than invasive time-tracking software.</p>
                    <ul class="flex flex-col gap-2">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-rust-action" aria-hidden="true">check_circle</span><span class="font-body text-body-sm text-on-surface">Category-level monthly hour estimates</span></li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-title-md text-rust-action" aria-hidden="true">check_circle</span><span class="font-body text-body-sm text-on-surface">Visibility into where fee-earning capacity is lost</span></li>
                    </ul>
                    <div class="pt-2"><a href="{{ route('audit') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">View Sample Report</span></a></div>
                </div>
                <div class="lg:col-span-5 bg-surface border border-outline rounded-lg p-6 flex flex-col gap-3">
                    <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">hourglass_bottom</span>
                    <span class="font-body text-title-md text-on-surface">Included in Audit Phase</span>
                    <span class="font-body text-body-sm text-muted">Directional monthly estimates derived from your structured interview.</span>
                </div>
            </article>

            <!-- SERVICE 03 -->
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SERVICE 03</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Automation Opportunity Ranking</h2>
                    <p class="font-body text-body-md text-muted">Identify and rank the three highest-priority opportunities based on time-saving potential, build complexity, approximate build time, tool fit, and retainer suitability.</p>
                    <div class="pt-2"><a href="{{ route('audit') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">See Ranking Criteria</span></a></div>
                </div>
                <div class="lg:col-span-5 bg-surface border border-outline rounded-lg p-6 flex flex-col gap-3">
                    <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">format_list_numbered</span>
                    <span class="font-body text-title-md text-on-surface">Top 3 Priorities</span>
                    <span class="font-body text-body-sm text-muted">Focused scoring so your team tackles high-leverage workflows first.</span>
                </div>
            </article>

            <!-- SERVICE 04 -->
            <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SERVICE 04</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Automation Roadmap</h2>
                    <p class="font-body text-body-md text-muted">A practical recommended approach for implementation, complete with tier recommendation, 30-day audit credit mechanism, and clear next steps.</p>
                    <div class="pt-2"><a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">View Audit Tiers</span></a></div>
                </div>
                <div class="lg:col-span-5 bg-surface border border-outline rounded-lg p-6 flex flex-col gap-3">
                    <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">map</span>
                    <span class="font-body text-title-md text-on-surface">3–4 Page PDF Deliverable</span>
                    <span class="font-body text-body-sm text-muted">Delivered within five working days and reviewed in a 30-minute walkthrough.</span>
                </div>
            </article>

            <!-- SERVICE 05 -->
            <article class="bg-surface-elevated border-2 border-accent-gold rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SERVICE 05 · OPTIONAL FOLLOW-ON</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Automation Setup &amp; Ongoing Support</h2>
                    <p class="font-body text-body-md text-muted">Following your audit and walkthrough, you may optionally engage Firmery for implementation setup or ongoing support. These follow-on engagements are separate from—and not automatically included in—the Practice Automation Audit.</p>
                    <div class="pt-2"><a href="{{ route('discovery-call') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change"><span class="font-body text-label-lg">Book a Discovery Call</span></a></div>
                </div>
                <div class="lg:col-span-5 bg-gold-tint border border-outline rounded-lg p-6 flex flex-col gap-3">
                    <span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">build_circle</span>
                    <span class="font-body text-title-md text-on-surface">Separate Follow-On Engagement</span>
                    <span class="font-body text-body-sm text-on-surface">Audit fee can be credited in full or in part towards setup within 30 days. No mandatory retainer.</span>
                </div>
            </article>
        </div>
    </section>
@endsection
