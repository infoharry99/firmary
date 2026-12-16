@extends('layouts.app')

@section('title', 'Practice Automation Audit — Firmery')
@section('meta_description', 'A paid, structured Practice Automation Audit for UK accountancy practices: 90-minute interview, hours-leakage analysis, top three ranked opportunities, and a 3–4 page written PDF report in 5 working days.')
@section('og_image', asset('images/workflow-review.jpg'))

@push('schema')
@php
    $auditSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'name' => 'Practice Automation Audit',
                'provider' => ['@id' => url('/') . '#organization'],
                'areaServed' => 'United Kingdom',
                'description' => 'Structured 90-minute workflow interview, monthly hours-leakage analysis, top three ranked automation opportunities, 3–4 page PDF report in 5 working days, and 30-minute walkthrough call.',
                'offers' => [
                    '@type' => 'AggregateOffer',
                    'priceCurrency' => 'GBP',
                    'lowPrice' => '897',
                    'highPrice' => '1997',
                    'offerCount' => '3',
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Practice Automation Audit', 'item' => route('audit')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($auditSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- HERO SECTION -->
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-8 lg:gap-10">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface transition-colors duration-state-change font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Practice Automation Audit</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 flex flex-col gap-6">
                    <span class="font-body text-label-sm uppercase text-rust-action">Primary Consulting Engagement</span>
                    <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">Your Practice Automation Audit.</h1>
                    <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose text-pretty">A paid, written analysis of where your admin time is leaking and which opportunities are worth pursuing.</p>

                    <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 lg:gap-4 pt-2">
                        <a href="{{ route('contact.show', ['enquiry' => 'audit']) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Book Your Practice Automation Audit</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ route('discovery-call') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-surface-elevated text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Book a Free 20-Minute Discovery Call</span>
                        </a>
                    </div>
                </div>

                <!-- 4 KEY HIGHLIGHTS CARD -->
                <div class="lg:col-span-5 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                    <div class="flex items-center justify-between border-b border-outline pb-4">
                        <span class="font-body text-label-sm uppercase text-rust-action">Audit At a Glance</span>
                        <span class="font-mono text-mono-sm text-muted">UK ACCOUNTANCY</span>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex flex-col gap-1">
                            <span class="font-headline text-headline-md text-on-surface-elevated tabular-nums">90 Minutes</span>
                            <span class="font-body text-body-sm text-muted">Structured video interview</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="font-headline text-headline-md text-on-surface-elevated tabular-nums">3–4 Pages</span>
                            <span class="font-body text-body-sm text-muted">Written PDF report</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="font-headline text-headline-md text-on-surface-elevated tabular-nums">5 Working Days</span>
                            <span class="font-body text-body-sm text-muted">Report delivery turnaround</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="font-headline text-headline-md text-rust-action tabular-nums">From £997</span>
                            <span class="font-body text-body-sm text-muted">Tier-priced by team size</span>
                        </div>
                    </div>

                    <div class="border-t border-outline pt-4">
                        <p class="font-body text-body-sm text-muted">Paid prior to the interview. No mandatory retainer or ongoing contract.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: WHAT IS INCLUDED? (5 AUDIT COMPONENTS) -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-end">
                <div class="lg:col-span-7 flex flex-col gap-3">
                    <span class="font-body text-label-sm uppercase text-rust-action">What Is Included</span>
                    <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary text-balance">Five Structured Components From Interview to Walkthrough</h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="font-body text-body-md text-muted text-pretty">Every engagement follows the same disciplined five-part structure so your partners receive clear, actionable documentation without guesswork.</p>
                </div>
            </div>

            <div class="flex flex-col gap-6">
                <!-- COMPONENT 01 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    <div class="lg:col-span-4 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-rust-action">COMPONENT 01</span>
                        <h3 class="font-headline text-headline-md text-on-surface-elevated">90-Minute Structured Interview</h3>
                    </div>
                    <div class="lg:col-span-8 flex flex-col gap-4">
                        <p class="font-body text-body-md text-muted">A focused video interview with your managing partner and operations lead to understand how work currently moves through the practice.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-1">
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Client onboarding</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Document chasing</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Deadline tracking</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Client communications</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Internal task assignments</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Administrative processes</span></div>
                        </div>
                    </div>
                </article>

                <!-- COMPONENT 02 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    <div class="lg:col-span-4 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-rust-action">COMPONENT 02</span>
                        <h3 class="font-headline text-headline-md text-on-surface-elevated">Hours-Leakage Analysis</h3>
                    </div>
                    <div class="lg:col-span-8 flex flex-col gap-3">
                        <p class="font-body text-body-md text-muted">We estimate monthly hours spent across each workflow category to identify which administrative processes consume the greatest share of team capacity.</p>
                        <p class="font-body text-body-sm text-on-surface bg-surface border border-outline rounded-md px-4 py-3">Note: Estimates are derived directly from the structured interview and are presented as directional planning figures, not time-tracked measurements.</p>
                    </div>
                </article>

                <!-- COMPONENT 03 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    <div class="lg:col-span-4 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-rust-action">COMPONENT 03</span>
                        <h3 class="font-headline text-headline-md text-on-surface-elevated">Top Three Ranked Opportunities</h3>
                    </div>
                    <div class="lg:col-span-8 flex flex-col gap-4">
                        <p class="font-body text-body-md text-muted">Rather than handing you an overwhelming wish list, we identify and rank the three highest-priority automation opportunities for your practice.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Proposed approach</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Estimated hours saved</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Build complexity</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Tool requirements</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Retainer suitability</span></div>
                            <div class="bg-surface border border-outline rounded-md px-4 py-2.5"><span class="font-body text-body-sm text-on-surface">Approximate build time</span></div>
                        </div>
                    </div>
                </article>

                <!-- COMPONENT 04 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    <div class="lg:col-span-4 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-rust-action">COMPONENT 04</span>
                        <h3 class="font-headline text-headline-md text-on-surface-elevated">Written Audit Report</h3>
                    </div>
                    <div class="lg:col-span-8 flex flex-col gap-3">
                        <p class="font-body text-body-md text-muted">A professionally designed 3–4 page PDF report delivered within five working days of your interview, containing your practice profile, interview details, headline statistics, hours-leakage analysis, ranked opportunities, tier recommendation, credit mechanism, and next steps.</p>
                    </div>
                </article>

                <!-- COMPONENT 05 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    <div class="lg:col-span-4 flex flex-col gap-2">
                        <span class="font-mono text-mono-sm text-rust-action">COMPONENT 05</span>
                        <h3 class="font-headline text-headline-md text-on-surface-elevated">30-Minute Walkthrough Call</h3>
                    </div>
                    <div class="lg:col-span-8 flex flex-col gap-3">
                        <p class="font-body text-body-md text-muted">After you have reviewed the report, we conduct a 30-minute video or phone call to walk through the findings, answer partner questions, and discuss practical next steps. If additional opportunities are uncovered during the discussion, the report is updated accordingly.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION: SAMPLE DELIVERABLE (4-PAGE PDF STRUCTURE) -->
    <section class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-end">
                <div class="lg:col-span-7 flex flex-col gap-3">
                    <span class="font-body text-label-sm uppercase text-rust-action">Sample Deliverable Structure</span>
                    <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Inside the 3–4 Page Written Report</h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="font-body text-body-sm text-muted">Illustrative figures below are taken from the Firmery Audit Brochure 2026 to demonstrate layout and structure—they are not guaranteed results or real client outcomes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                <!-- PAGE 01 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between border-b border-outline pb-3">
                            <span class="font-mono text-mono-sm text-rust-action">PAGE 01</span>
                            <span class="font-body text-label-sm uppercase text-muted">Summary</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Cover &amp; Headline Statistics</h3>
                        <p class="font-body text-body-sm text-muted">Practice profile, interview participants, date, and headline summary figures.</p>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4 flex flex-col gap-2">
                        <span class="font-body text-label-sm uppercase text-muted">Illustrative Sample</span>
                        <span class="font-body text-title-md text-on-surface tabular-nums">~47 hrs / mo leaking</span>
                        <span class="font-body text-body-sm text-rust-action tabular-nums">~45 hrs potential reclaim</span>
                    </div>
                </article>

                <!-- PAGE 02 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between border-b border-outline pb-3">
                            <span class="font-mono text-mono-sm text-rust-action">PAGE 02</span>
                            <span class="font-body text-label-sm uppercase text-muted">Diagnostics</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Hours-Leakage Analysis</h3>
                        <p class="font-body text-body-sm text-muted">Category-by-category breakdown of estimated monthly hours spent on manual tasks.</p>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4 flex flex-col gap-2">
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Document Chasing</span><span class="text-body-sm text-on-surface tabular-nums">~18 hrs</span></div>
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Onboarding</span><span class="text-body-sm text-on-surface tabular-nums">~14 hrs</span></div>
                        <div class="flex justify-between"><span class="text-body-sm text-muted">Task Handoffs</span><span class="text-body-sm text-on-surface tabular-nums">~15 hrs</span></div>
                    </div>
                </article>

                <!-- PAGE 03 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between border-b border-outline pb-3">
                            <span class="font-mono text-mono-sm text-rust-action">PAGE 03</span>
                            <span class="font-body text-label-sm uppercase text-muted">Priorities</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Top Three Ranked Opportunities</h3>
                        <p class="font-body text-body-sm text-muted">Detailed scoring of the three highest-impact workflow improvements.</p>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4 flex flex-col gap-1.5">
                        <span class="font-body text-body-sm text-on-surface">1. Automated Document Chasing</span>
                        <span class="font-body text-body-sm text-on-surface">2. Client Onboarding Intake</span>
                        <span class="font-body text-body-sm text-on-surface">3. Engagement Letter Renewals</span>
                    </div>
                </article>

                <!-- PAGE 04 -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between border-b border-outline pb-3">
                            <span class="font-mono text-mono-sm text-rust-action">PAGE 04</span>
                            <span class="font-body text-label-sm uppercase text-muted">Roadmap</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Recommendation, Credit &amp; Next Steps</h3>
                        <p class="font-body text-body-sm text-muted">Suggested implementation tier, 30-day audit credit mechanism, and walkthrough plan.</p>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4 flex flex-col gap-1.5">
                        <span class="font-body text-label-sm uppercase text-rust-action">No Obligation</span>
                        <span class="font-body text-body-sm text-muted">Implement internally or proceed with Firmery setup.</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION: WHO SHOULD BOOK & WHAT IS NOT REQUIRED -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6 h-full">
                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm uppercase text-rust-action">Who Should Book</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">Built for UK Accountancy Practices Ready for Clarity</h2>
                </div>
                <p class="font-body text-body-md text-muted">The audit is designed for UK accountancy practices that want to:</p>
                <ul class="flex flex-col gap-3">
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface-elevated">Understand where repetitive administration is absorbing partner and staff hours</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface-elevated">Identify practical automation opportunities suited to their existing software</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface-elevated">Evaluate workflow inefficiencies objectively before committing budget</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface-elevated">Make informed automation decisions backed by written documentation</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-6 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col justify-between gap-6 h-full">
                <div class="flex flex-col gap-4">
                    <span class="font-body text-label-sm uppercase text-rust-action">What Is Not Required</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-elevated">No System Credentials Required</h2>
                    <p class="font-body text-body-md text-muted">You do not need to hand over logins, passwords, or client data to complete the Practice Automation Audit.</p>
                    <p class="font-body text-body-md text-muted">While read-only access can occasionally be useful if a practice chooses to share it, Firmery does not require system credentials during the audit phase. Everything needed for the assessment is gathered during the 90-minute structured interview.</p>
                </div>

                <div class="bg-surface border border-outline rounded-md p-5 flex items-start gap-4">
                    <span class="material-symbols-outlined text-title-lg text-primary shrink-0" aria-hidden="true">verified_user</span>
                    <div class="flex flex-col gap-1">
                        <span class="font-body text-title-md text-on-surface">Low-Friction Preparation</span>
                        <span class="font-body text-body-sm text-muted">Simply bring your managing partner and operations lead to the 90-minute video call.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: AUDIT CREDIT & TERMS -->
    <section class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col gap-5">
                <span class="font-body text-label-sm uppercase text-rust-action">30-Day Audit Credit Mechanism</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Your Audit Fee Can Be Credited Towards Implementation</h2>
                <p class="font-body text-body-md text-muted text-pretty">If your practice decides to proceed with automation setup within 30 days of receiving the written audit report, the audit fee can be credited in full or in part towards implementation, depending on the applicable arrangement.</p>
                <p class="font-body text-body-md text-muted text-pretty">Audits are tier-priced by team size (from £997, with a 10% discount for upfront payment or three instalments), paid prior to the interview, and non-refundable. There is no minimum retainer and no mandatory ongoing contract.</p>
            </div>

            <div class="lg:col-span-5 bg-surface-elevated border-2 border-accent-gold rounded-lg p-6 lg:p-8 flex flex-col gap-5">
                <span class="font-body text-label-sm uppercase text-rust-action">Commercial Summary</span>
                <ul class="flex flex-col gap-3">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">payments</span>
                        <span class="font-body text-body-sm text-on-surface-elevated">Starter £997 (1–2 staff) · Pro £1,497 (3–10 staff) · Scale £1,997 (11+ staff)</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">percent</span>
                        <span class="font-body text-body-sm text-on-surface-elevated">10% upfront payment discount or 3-instalment schedule available</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">event_available</span>
                        <span class="font-body text-body-sm text-on-surface-elevated">30-day credit window towards follow-on setup</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0" aria-hidden="true">lock_open</span>
                        <span class="font-body text-body-sm text-on-surface-elevated">No minimum retainer or mandatory ongoing contract</span>
                    </li>
                </ul>
                <a href="{{ route('pricing') }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Compare Full Pricing Tiers</span>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION: FINAL CONVERSION CTA -->
    <section class="bg-primary text-on-primary py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 text-center flex flex-col items-center gap-6">
            <span class="font-body text-label-sm uppercase text-accent-gold">Get Started</span>
            <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">Book Your Practice Automation Audit</h2>
            <p class="font-body text-body-lg text-surface-secondary max-w-prose text-pretty">Ready to pinpoint where your practice is losing administrative hours? Book your audit tier directly or start with a free 20-minute Discovery Call.</p>
            <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-4 pt-2 w-full sm:w-auto">
                <a href="{{ route('contact.show', ['enquiry' => 'audit']) }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-rust-action text-on-rust-action hover:bg-accent-rust transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Book Your Practice Automation Audit</span>
                </a>
                <a href="{{ route('discovery-call') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-navy-tint text-on-primary border border-accent-gold hover:bg-primary transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Book a Free 20-Minute Discovery Call</span>
                </a>
            </div>
        </div>
    </section>
@endsection
