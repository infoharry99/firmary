@extends('layouts.app')

@section('title', 'Firmery — Business Automation Consultancy for UK Accountancy Practices')
@section('meta_description', 'Firmery helps UK accountancy practices identify administrative hours leakage and prioritise practical workflow automation. Book a Practice Automation Audit from £997.')

@push('schema')
@php
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            ['@type' => 'Question', 'name' => 'What is a Practice Automation Audit?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'It is a paid, structured assessment of your accountancy practice\'s workflows, producing a 3–4 page written report that identifies time leakage and ranks your top three automation opportunities.']],
            ['@type' => 'Question', 'name' => 'Who is the audit for?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'UK accountancy practices—from sole practitioners to multi-department firms—that want an objective, documented view of repetitive admin before investing in automation.']],
            ['@type' => 'Question', 'name' => 'How long is the interview?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'The structured video interview lasts 90 minutes and is conducted with the managing partner and operations lead.']],
            ['@type' => 'Question', 'name' => 'What information do you need?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'An overview of your current tools, team structure, and how key workflows—such as onboarding, document chasing, and deadline tracking—are handled day to day.']],
            ['@type' => 'Question', 'name' => 'Do we need to provide system credentials?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Read-only access can be helpful if you wish to share it, but Firmery does not require system credentials during the audit phase.']],
            ['@type' => 'Question', 'name' => 'How quickly will we receive the report?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Within five working days of completing the 90-minute structured interview.']],
            ['@type' => 'Question', 'name' => 'What does the report include?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Practice profile, interview details, headline statistics, hours-leakage analysis, top three ranked opportunities, tier recommendation, credit mechanism, and next steps.']],
            ['@type' => 'Question', 'name' => 'Is the audit refundable?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Practice Automation Audits are paid prior to the interview and are non-refundable.']],
            ['@type' => 'Question', 'name' => 'Can the audit fee be credited towards setup?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. The audit fee can be credited in full or in part towards implementation setup if you proceed within 30 days of receiving the report, subject to the applicable arrangement.']],
            ['@type' => 'Question', 'name' => 'Do we need to sign a retainer?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. There is no minimum retainer and no mandatory ongoing contract.']],
            ['@type' => 'Question', 'name' => 'Can we book a discovery call before paying?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. You can book a free 20-minute Discovery Call first to discuss your practice and confirm whether the audit is the right fit.']],
            ['@type' => 'Question', 'name' => 'What happens after the walkthrough?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'If additional opportunities emerge during the 30-minute walkthrough, the report can be updated. From there, you decide whether to implement internally or engage Firmery for setup.']],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- SECTION 01: HERO -->
    <section class="bg-surface border-b border-outline py-12 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col gap-6 lg:gap-8">
                <div class="flex flex-col gap-3 lg:gap-4">
                    <span class="font-body text-label-sm uppercase text-rust-action">Specialist Automation Consultancy · UK Accountancy Practices</span>
                    <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">Find the Time Your Practice Is Losing.</h1>
                    <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose text-pretty">Your accountancy team spends valuable hours managing repetitive workflows. Firmery helps identify where that time goes and which automation opportunities are worth pursuing.</p>
                </div>

                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 lg:gap-4">
                    <a href="{{ route('discovery-call') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                        <span class="font-body text-label-lg">Book a Discovery Call</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('audit') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-surface-elevated text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change">
                        <span class="font-body text-label-lg">Explore the Practice Automation Audit</span>
                    </a>
                </div>

                <!-- THREE KEY FACTS -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6 pt-6 border-t border-outline">
                    <div class="flex flex-col gap-1">
                        <span class="font-mono text-mono-sm text-rust-action tabular-nums">90 MINUTES</span>
                        <span class="font-body text-body-sm text-on-surface">Structured workflow interview.</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-mono text-mono-sm text-rust-action tabular-nums">5 WORKING DAYS</span>
                        <span class="font-body text-body-sm text-on-surface">Written audit report delivery.</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="font-mono text-mono-sm text-rust-action tabular-nums">FROM £997</span>
                        <span class="font-body text-body-sm text-on-surface">Tier-priced Practice Automation Audit.</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: EDITORIAL IMAGE + AUDIT REPORT PREVIEW -->
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div class="bg-surface-elevated border border-outline rounded-lg overflow-hidden">
                    <img src="{{ asset('images/hero-desk.jpg') }}" alt="Sunlit UK accountancy consultancy desk with bound audit report" width="1200" height="800" loading="eager" fetchpriority="high" decoding="async" class="w-full h-56 lg:h-64 object-cover">
                    <div class="p-6 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-2 border-b border-outline pb-3">
                            <span class="font-body text-label-sm uppercase text-rust-action">Deliverable Preview</span>
                            <span class="font-mono text-mono-sm text-muted">3–4 PAGE PDF</span>
                        </div>
                        <h2 class="font-headline text-headline-sm text-on-surface-elevated">Practice Automation Audit Report</h2>
                        <p class="font-body text-body-sm text-muted">Documented hours-leakage analysis, top three ranked opportunities, build complexity, and clear next steps.</p>
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="bg-surface border border-outline rounded-md p-3">
                                <span class="font-body text-label-sm uppercase text-muted block">Illustrative Leakage</span>
                                <span class="font-body text-title-lg text-on-surface tabular-nums">~47 hrs / mo</span>
                            </div>
                            <div class="bg-surface border border-outline rounded-md p-3">
                                <span class="font-body text-label-sm uppercase text-muted block">Ranked Priorities</span>
                                <span class="font-body text-title-lg text-rust-action tabular-nums">Top 3</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: THE BUSINESS CHALLENGE -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-end">
                <div class="lg:col-span-7 flex flex-col gap-3">
                    <span class="font-body text-label-sm uppercase text-rust-action">The Operational Reality</span>
                    <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary text-balance">Your Team Shouldn't Spend Its Best Hours on Repetitive Work.</h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="font-body text-body-md text-muted text-pretty">Skilled accountants and practice administrators often lose hours each week to manual coordination across disconnected tools and recurring client cycles.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 items-stretch">
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">folder_open</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Repeated Document Chasing</h3>
                    <p class="font-body text-body-sm text-muted">Following up manually for VAT records, bank statements, and year-end accounts paperwork.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">person_add</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Manual Onboarding</h3>
                    <p class="font-body text-body-sm text-muted">Re-keying new client details across practice management, AML checks, and billing systems.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">description</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Engagement Letter Admin</h3>
                    <p class="font-body text-body-sm text-muted">Drafting, sending, tracking, and filing letters of engagement and annual fee renewals.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">mail</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Repetitive Client Comms</h3>
                    <p class="font-body text-body-sm text-muted">Sending routine status updates, tax payment reminders, and standard onboarding replies.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">event_upcoming</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Deadline Tracking</h3>
                    <p class="font-body text-body-sm text-muted">Manually monitoring statutory filing dates across spreadsheets and calendar reminders.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">assignment_ind</span>
                    <h3 class="font-body text-title-md text-on-surface-elevated">Internal Task Assignments</h3>
                    <p class="font-body text-body-sm text-muted">Handing work between partners, managers, and bookkeepers via ad-hoc emails or messages.</p>
                </article>

                <article class="sm:col-span-2 bg-surface-elevated border border-outline rounded-lg p-6 flex items-center justify-between gap-6 h-full">
                    <div class="flex flex-col gap-2">
                        <span class="material-symbols-outlined text-title-lg text-rust-action" aria-hidden="true">hub</span>
                        <h3 class="font-body text-title-md text-on-surface-elevated">Disconnected Operational Workflows</h3>
                        <p class="font-body text-body-sm text-muted">Practice software, email inboxes, and document portals operating in silos—creating friction at every handover.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 03: INTRODUCING THE AUDIT -->
    <section id="audit" class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-6">
                <span class="font-body text-label-sm uppercase text-rust-action">Audit-First Methodology</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Understand Your Workflows Before Investing in Automation.</h2>
                <p class="font-body text-body-md text-muted text-pretty">Superficial free recommendations often push tools before understanding how your practice actually operates. Firmery begins with a paid, structured assessment so you know where time is leaking and which workflows merit automation first.</p>

                <ul class="flex flex-col gap-3 pt-2">
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface">Structured 90-minute interview with managing partner and operations lead</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface">Workflow analysis and monthly hours-leakage estimate</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface">Top three ranked automation opportunities with build complexity</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface">3–4 page written recommendations delivered in five working days</span>
                    </li>
                    <li class="flex items-start sm:items-center gap-3">
                        <span class="material-symbols-outlined text-title-md text-rust-action shrink-0 mt-0.5 sm:mt-0" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md text-on-surface">30-minute walkthrough discussion to review findings</span>
                    </li>
                </ul>

                <div class="pt-2">
                    <a href="{{ route('audit') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                        <span class="font-body text-label-lg">Discover the Audit</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-surface-elevated border border-outline rounded-lg overflow-hidden">
                    <img src="{{ asset('images/workflow-review.jpg') }}" alt="Consultants reviewing accountancy practice workflow documentation" width="1200" height="800" loading="lazy" decoding="async" class="w-full h-64 lg:h-80 object-cover">
                    <div class="p-5 lg:p-6 border-t border-outline flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4">
                        <span class="font-body text-body-sm text-muted">No system credentials required during the audit phase.</span>
                        <span class="font-mono text-mono-sm text-rust-action shrink-0">NO RETAINER REQUIRED</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 04: AUDIT HIGHLIGHTS -->
    <section class="bg-primary text-on-primary py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            <div class="flex flex-col gap-1 lg:border-r lg:border-navy-tint lg:pr-6">
                <span class="font-headline text-display-lg-mobile lg:text-display-lg text-accent-gold tabular-nums">90 Min</span>
                <span class="font-body text-body-md text-on-primary">Structured Interview</span>
            </div>
            <div class="flex flex-col gap-1 lg:border-r lg:border-navy-tint lg:pr-6">
                <span class="font-headline text-display-lg-mobile lg:text-display-lg text-accent-gold tabular-nums">3 Ranked</span>
                <span class="font-body text-body-md text-on-primary">Automation Opportunities</span>
            </div>
            <div class="flex flex-col gap-1 lg:border-r lg:border-navy-tint lg:pr-6">
                <span class="font-headline text-display-lg-mobile lg:text-display-lg text-accent-gold tabular-nums">3–4 Pages</span>
                <span class="font-body text-body-md text-on-primary">Written Audit Report</span>
            </div>
            <div class="flex flex-col gap-1">
                <span class="font-headline text-display-lg-mobile lg:text-display-lg text-accent-gold tabular-nums">5 Days</span>
                <span class="font-body text-body-md text-on-primary">Working Day Delivery</span>
            </div>
        </div>
    </section>

    <!-- SECTION 05: WHAT THE AUDIT UNCOVERS -->
    <section id="services" class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="flex flex-col gap-3 max-w-2xl">
                <span class="font-body text-label-sm uppercase text-rust-action">Scope of Assessment</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">What the Practice Automation Audit Uncovers</h2>
                <p class="font-body text-body-md text-muted">We examine five core operational workflows across your practice to assess where manual effort is concentrated and where automation may be practical.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="font-mono text-mono-sm text-rust-action">01 · ONBOARDING</span>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Client Onboarding</h3>
                    <p class="font-body text-body-md text-muted">How new clients move from initial enquiry to active practice records, AML verification, and software setup.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="font-mono text-mono-sm text-rust-action">02 · RECORDS</span>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Document Chasing</h3>
                    <p class="font-body text-body-md text-muted">Recurring reminders, missing-document follow-ups, and intake routing for VAT, payroll, and year-end accounts.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="font-mono text-mono-sm text-rust-action">03 · COMPLIANCE</span>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Engagement Letters</h3>
                    <p class="font-body text-body-md text-muted">Template preparation, scope updates, signature chasing, and filing across annual renewal cycles.</p>
                </article>

                <article class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-3 h-full">
                    <span class="font-mono text-mono-sm text-rust-action">04 · CLIENT CARE</span>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Client Communication</h3>
                    <p class="font-body text-body-md text-muted">Routine milestone updates, deadline notices, and inbound query triage that interrupt fee-earning work.</p>
                </article>

                <article class="md:col-span-2 bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-3 h-full">
                    <div class="flex flex-col gap-3">
                        <span class="font-mono text-mono-sm text-rust-action">05 · OPERATIONS</span>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Internal Task Management</h3>
                        <p class="font-body text-body-md text-muted max-w-prose">Task allocation, review handoffs, and deadline visibility across partners, managers, and administrative staff—identifying where structured triggers can reduce manual coordination.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 06: HOW IT WORKS -->
    <section id="how-it-works" class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div class="flex flex-col gap-3 max-w-xl">
                    <span class="font-body text-label-sm uppercase text-rust-action">Four-Stage Process</span>
                    <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary">How the Audit Works</h2>
                </div>
                <a href="{{ route('how-it-works') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-surface-elevated text-on-surface border border-primary hover:bg-surface transition-colors duration-state-change shrink-0">
                    <span class="font-body text-label-lg">See the Complete Process</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4 h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-mono-sm text-rust-action">01</span>
                        <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">receipt_long</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Book &amp; Pay</h3>
                    <p class="font-body text-body-sm text-muted">Select your practice size tier, receive an invoice, and pay by bank transfer or GoCardless Direct Debit.</p>
                </div>

                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4 h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-mono-sm text-rust-action">02</span>
                        <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">videocam</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Interview</h3>
                    <p class="font-body text-body-sm text-muted">A 90-minute structured video interview with your managing partner and operations lead to map workflows.</p>
                </div>

                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4 h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-mono-sm text-rust-action">03</span>
                        <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">article</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Written Deliverable</h3>
                    <p class="font-body text-body-sm text-muted">Receive your 3–4 page PDF audit report within five working days with ranked opportunities.</p>
                </div>

                <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4 h-full">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-mono-sm text-rust-action">04</span>
                        <span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">forum</span>
                    </div>
                    <h3 class="font-headline text-headline-sm text-on-surface-elevated">Walkthrough</h3>
                    <p class="font-body text-body-sm text-muted">A 30-minute call to explain the findings, answer questions, and discuss practical next steps.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 07: SAMPLE REPORT PREVIEW -->
    <section id="sample-report" class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5 flex flex-col gap-6">
                <span class="font-body text-label-sm uppercase text-rust-action">Sample Deliverable</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Practice Automation Audit Findings</h2>
                <p class="font-body text-body-md text-muted text-pretty">Every audit concludes with a structured 3–4 page PDF report tailored to your practice. The figures shown alongside are illustrative sample figures from the Firmery brochure—not guaranteed savings or real client outcomes.</p>
                <div class="pt-2">
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                        <span class="font-body text-label-lg">Understand Your Deliverable</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline pb-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-mono text-mono-sm text-rust-action">ILLUSTRATIVE BROCHURE SAMPLE</span>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">Audit Summary &amp; Opportunity Ranking</h3>
                    </div>
                    <span class="font-body text-label-sm uppercase px-3 py-1 rounded-sm bg-gold-tint text-on-surface self-start sm:self-auto">Sample Only</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Est. Monthly Leakage</span>
                        <span class="font-headline text-headline-md text-on-surface tabular-nums">~47 hrs</span>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Ranked Opportunities</span>
                        <span class="font-headline text-headline-md text-on-surface tabular-nums">3 Priorities</span>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Potential Reclaim</span>
                        <span class="font-headline text-headline-md text-rust-action tabular-nums">~45 hrs / mo</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="border border-outline rounded-md p-4 flex flex-col gap-1">
                        <span class="font-body text-title-md text-on-surface-elevated">Hours-Leakage Analysis</span>
                        <span class="font-body text-body-sm text-muted">Interview-derived monthly estimate across core workflow categories.</span>
                    </div>
                    <div class="border border-outline rounded-md p-4 flex flex-col gap-1">
                        <span class="font-body text-title-md text-on-surface-elevated">Opportunity Ranking</span>
                        <span class="font-body text-body-sm text-muted">Proposed approach, complexity, tool fit, build time, and retainer suitability.</span>
                    </div>
                    <div class="border border-outline rounded-md p-4 flex flex-col gap-1">
                        <span class="font-body text-title-md text-on-surface-elevated">Tier Recommendation</span>
                        <span class="font-body text-body-sm text-muted">Practical implementation guidance aligned to your practice capacity.</span>
                    </div>
                    <div class="border border-outline rounded-md p-4 flex flex-col gap-1">
                        <span class="font-body text-title-md text-on-surface-elevated">Credit &amp; Next Steps</span>
                        <span class="font-body text-body-sm text-muted">30-day audit credit eligibility and optional walkthrough agenda.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 08: PRICING PREVIEW -->
    <section id="pricing" class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div class="flex flex-col gap-3 max-w-2xl">
                    <span class="font-body text-label-sm uppercase text-rust-action">Transparent Tier Pricing</span>
                    <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary">Priced by Practice Size</h2>
                    <p class="font-body text-body-md text-muted">Paid prior to the interview by bank transfer or GoCardless Direct Debit. Save 10% when paying upfront, or spread across three instalments. No mandatory retainer.</p>
                </div>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-surface-elevated text-on-surface border border-primary hover:bg-surface transition-colors duration-state-change shrink-0">
                    <span class="font-body text-label-lg">View Full Pricing</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
                <!-- STARTER -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-8 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-4">
                        <header class="flex flex-col gap-2 border-b border-outline pb-5">
                            <span class="font-body text-label-sm uppercase text-rust-action">Starter</span>
                            <div class="flex items-baseline gap-2">
                                <h3 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£997</h3>
                            </div>
                            <p class="font-body text-body-sm text-muted">1–2 staff · £897 upfront · 3 × £333/£332/£332</p>
                        </header>
                        <p class="font-body text-body-md text-muted">Ideal for sole practitioners and two-person firms seeking clarity on document chasing and client onboarding.</p>
                    </div>
                    <footer>
                        <a href="{{ route('contact.show', ['tier' => '1-2', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Book Starter Audit</span>
                        </a>
                    </footer>
                </article>

                <!-- PRO (POPULAR) -->
                <article class="bg-surface-elevated border-2 border-accent-gold rounded-lg p-8 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-4">
                        <header class="flex flex-col gap-2 border-b border-outline pb-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-body text-label-sm uppercase text-rust-action">Pro</span>
                                <span class="font-body text-label-sm uppercase px-2.5 py-1 rounded-sm bg-gold-tint text-on-surface">Popular</span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <h3 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£1,497</h3>
                            </div>
                            <p class="font-body text-body-sm text-muted">3–10 staff · £1,347 upfront · 3 × £499</p>
                        </header>
                        <p class="font-body text-body-md text-on-surface-elevated">Built for established practices managing multi-person handoffs, recurring deadlines, and growing client volume.</p>
                    </div>
                    <footer>
                        <a href="{{ route('contact.show', ['tier' => '3-10', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Book Pro Audit</span>
                        </a>
                    </footer>
                </article>

                <!-- SCALE -->
                <article class="bg-surface-elevated border border-outline rounded-lg p-8 flex flex-col justify-between gap-6 h-full">
                    <div class="flex flex-col gap-4">
                        <header class="flex flex-col gap-2 border-b border-outline pb-5">
                            <span class="font-body text-label-sm uppercase text-rust-action">Scale</span>
                            <div class="flex items-baseline gap-2">
                                <h3 class="font-headline text-display-lg text-on-surface-elevated tabular-nums">£1,997</h3>
                            </div>
                            <p class="font-body text-body-sm text-muted">11+ staff · £1,797 upfront · 3 × £667/£665/£665</p>
                        </header>
                        <p class="font-body text-body-md text-muted">Comprehensive operational review for larger multi-department practices with complex internal task routing.</p>
                    </div>
                    <footer>
                        <a href="{{ route('contact.show', ['tier' => '11+', 'enquiry' => 'audit']) }}" class="inline-flex w-full items-center justify-center px-6 py-3 rounded-DEFAULT bg-surface text-on-surface border border-primary hover:bg-surface-secondary transition-colors duration-state-change">
                            <span class="font-body text-label-lg">Book Scale Audit</span>
                        </a>
                    </footer>
                </article>
            </div>
        </div>
    </section>

    <!-- SECTION 09: WHY FIRMERY -->
    <section id="about" class="bg-surface border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10 lg:gap-12">
            <div class="flex flex-col gap-3 max-w-2xl">
                <span class="font-body text-label-sm uppercase text-rust-action">Why Firmery</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface">Specialist Consulting, Not Generic Software Sales</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="border-t-2 border-primary pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">Structured Paid Assessment</h3>
                    <p class="font-body text-body-sm text-muted">Dedicated 90-minute discovery focused on your actual processes rather than a disguised sales pitch.</p>
                </div>
                <div class="border-t-2 border-primary pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">Written Recommendations</h3>
                    <p class="font-body text-body-sm text-muted">A documented 3–4 page PDF report you own and can review with your partners at your own pace.</p>
                </div>
                <div class="border-t-2 border-primary pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">Transparent Tier-Based Pricing</h3>
                    <p class="font-body text-body-sm text-muted">Published fees matched to your practice headcount, with upfront discount and instalment options.</p>
                </div>
                <div class="border-t-2 border-outline pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">Practical Opportunity Ranking</h3>
                    <p class="font-body text-body-sm text-muted">Top three priorities scored by estimated hours saved, build complexity, tool fit, and build time.</p>
                </div>
                <div class="border-t-2 border-outline pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">No Mandatory Long-Term Retainer</h3>
                    <p class="font-body text-body-sm text-muted">Zero obligation to proceed with implementation or sign an ongoing contract after the walkthrough.</p>
                </div>
                <div class="border-t-2 border-outline pt-5 flex flex-col gap-2">
                    <h3 class="font-body text-title-md text-on-surface">Clear Next Steps</h3>
                    <p class="font-body text-body-sm text-muted">Audit fee can be credited in full or in part towards setup if you proceed within 30 days.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 10: FAQ -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 flex flex-col gap-8 lg:gap-10">
            <div class="flex flex-col gap-3 text-center items-center">
                <span class="font-body text-label-sm uppercase text-rust-action">Frequently Asked Questions</span>
                <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface-secondary">Questions About the Audit</h2>
            </div>

            <div class="bg-surface-elevated border border-outline rounded-lg divide-y divide-outline">
                <details class="group" open>
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">What is a Practice Automation Audit?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">It is a paid, structured assessment of your accountancy practice's workflows, producing a 3–4 page written report that identifies time leakage and ranks your top three automation opportunities.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Who is the audit for?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">UK accountancy practices—from sole practitioners to multi-department firms—that want an objective, documented view of repetitive admin before investing in automation.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">How long is the interview?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">The structured video interview lasts 90 minutes and is conducted with the managing partner and operations lead.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">What information do you need?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">An overview of your current tools, team structure, and how key workflows—such as onboarding, document chasing, and deadline tracking—are handled day to day.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Do we need to provide system credentials?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">No. Read-only access can be helpful if you wish to share it, but Firmery does not require system credentials during the audit phase.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">How quickly will we receive the report?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">Within five working days of completing the 90-minute structured interview.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">What does the report include?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">Practice profile, interview details, headline statistics, hours-leakage analysis, top three ranked opportunities, tier recommendation, credit mechanism, and next steps.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Is the audit refundable?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">No. Practice Automation Audits are paid prior to the interview and are non-refundable.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Can the audit fee be credited towards setup?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">Yes. The audit fee can be credited in full or in part towards implementation setup if you proceed within 30 days of receiving the report, subject to the applicable arrangement.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Do we need to sign a retainer?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">No. There is no minimum retainer and no mandatory ongoing contract.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">Can we book a discovery call before paying?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">Yes. You can book a free 20-minute Discovery Call first to discuss your practice and confirm whether the audit is the right fit.</p></div>
                </details>
                <details class="group">
                    <summary class="flex items-center justify-between gap-4 px-5 lg:px-6 py-4 lg:py-5 cursor-pointer list-none">
                        <span class="font-body text-title-md text-on-surface-elevated">What happens after the walkthrough?</span>
                        <span class="material-symbols-outlined text-title-lg text-rust-action transition-transform duration-state-change group-open:rotate-180 shrink-0" aria-hidden="true">expand_more</span>
                    </summary>
                    <div class="px-5 lg:px-6 pb-5"><p class="font-body text-body-md text-muted">If additional opportunities emerge during the 30-minute walkthrough, the report can be updated. From there, you decide whether to implement internally or engage Firmery for setup.</p></div>
                </details>
            </div>
        </div>
    </section>

    <!-- SECTION 11: FINAL CTA -->
    <section class="bg-primary text-on-primary py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 text-center flex flex-col items-center gap-6">
            <span class="font-body text-label-sm uppercase text-accent-gold">Next Step</span>
            <h2 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">Ready to Know Exactly What You Could Save?</h2>
            <p class="font-body text-body-lg text-surface-secondary max-w-prose text-pretty">Start with a structured assessment of your practice workflows and discover which opportunities deserve attention.</p>
            <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-4 pt-2 w-full sm:w-auto">
                <a href="{{ route('pricing') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-rust-action text-on-rust-action hover:bg-accent-rust transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Book Your Audit</span>
                </a>
                <a href="{{ route('discovery-call') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-navy-tint text-on-primary border border-accent-gold hover:bg-primary transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Book a Free 20-Minute Discovery Call</span>
                </a>
            </div>
        </div>
    </section>
@endsection
