@extends('layouts.app')

@section('title', 'Terms & Conditions — Firmery')
@section('meta_description', 'Terms & Conditions for Firmery Practice Automation Audits: scope, invoicing, non-refundability, 30-day audit credit, and estimates.')

@section('content')
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Terms &amp; Conditions</span>
            </nav>
            <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface">Terms &amp; Conditions</h1>
            <p class="font-body text-body-sm text-muted">Azeem Automations Ltd. trading as Firmery</p>

            <div class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">1. Practice Automation Audit Scope</h2>
                    <p class="font-body text-body-md text-muted">The Practice Automation Audit comprises a 90-minute structured interview, hours-leakage analysis, top three ranked opportunities, a 3–4 page written PDF report delivered within five working days, and a 30-minute walkthrough call. Implementation setup and ongoing retainers are separate engagements.</p>
                </section>
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">2. Payment &amp; Non-Refundability</h2>
                    <p class="font-body text-body-md text-muted">Audit fees are tier-priced by practice size, invoiced in advance, payable by bank transfer or GoCardless Direct Debit prior to scheduling the interview, and are non-refundable.</p>
                </section>
                <section class="flex flex-col gap-2">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">3. 30-Day Audit Credit &amp; Estimates</h2>
                    <p class="font-body text-body-md text-muted">The audit fee may be credited in full or in part towards setup if you proceed within 30 days of receiving the report, subject to the applicable arrangement. Hours-leakage figures are interview-derived estimates and do not constitute guaranteed savings.</p>
                </section>
            </div>
        </div>
    </section>
@endsection
