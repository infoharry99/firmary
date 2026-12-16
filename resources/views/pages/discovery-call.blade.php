@extends('layouts.app')

@section('title', 'Book a Free 20-Minute Discovery Call — Firmery')
@section('meta_description', 'Book a free 20-minute Discovery Call with Firmery to discuss your UK accountancy practice workflows and confirm whether the Practice Automation Audit is right for you.')

@section('content')
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                    <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                    <span class="font-body text-body-sm">/</span>
                    <span class="font-body text-body-sm text-on-surface">Book a Discovery Call</span>
                </nav>
                <span class="font-body text-label-sm uppercase text-rust-action">Free 20-Minute Introductory Call</span>
                <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface text-balance">Book a Free 20-Minute Discovery Call.</h1>
                <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose">An introductory conversation to discuss your accountancy practice, answer questions about the Practice Automation Audit, and confirm whether an audit is the right fit before paying.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4">
                    <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-2">
                        <h2 class="font-body text-title-md text-on-surface-elevated">Who Should Book</h2>
                        <p class="font-body text-body-sm text-muted">Managing partners and operations leads at UK accountancy practices considering an audit.</p>
                    </div>
                    <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-2">
                        <h2 class="font-body text-title-md text-on-surface-elevated">What Will Be Discussed</h2>
                        <p class="font-body text-body-sm text-muted">Your team size, current workflow bottlenecks, audit tier suitability, and timeline.</p>
                    </div>
                </div>

                <div class="bg-surface-secondary border border-outline rounded-lg p-6 flex flex-col gap-2">
                    <h2 class="font-body text-title-md text-on-surface-secondary">How It Differs From the Paid 90-Minute Audit Interview</h2>
                    <p class="font-body text-body-sm text-muted">The 20-minute Discovery Call is an introductory fit conversation—it is not a free audit, does not include hours-leakage analysis, and does not produce a written PDF report. Detailed workflow mapping takes place in the paid 90-minute Audit Interview.</p>
                </div>
            </div>

            <!-- REQUEST CALL PANEL (NO FAKE AVAILABILITY) -->
            <div class="lg:col-span-5 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-5">
                <span class="font-body text-label-sm uppercase text-rust-action">Request Your Call</span>
                <h2 class="font-headline text-headline-md text-on-surface-elevated">Arrange a Time Directly</h2>
                <p class="font-body text-body-sm text-muted">Contact Firmery during UK business hours (Monday–Friday, 9 AM–6 PM) or submit your details on the Contact page to receive a direct calendar invitation.</p>
                <div class="bg-surface border border-outline rounded-md p-4 flex flex-col gap-2">
                    <span class="font-body text-body-sm text-on-surface tabular-nums">Phone: 020 4600 7602</span>
                    <a href="mailto:azeem@firmery.co.uk" class="font-body text-body-sm text-rust-action hover:underline">Email: azeem@firmery.co.uk</a>
                </div>
                <a href="{{ route('contact.show', ['enquiry' => 'discovery']) }}" class="inline-flex w-full items-center justify-center px-6 py-3.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change">
                    <span class="font-body text-label-lg">Request Discovery Call via Contact Form</span>
                </a>
            </div>
        </div>
    </section>
@endsection
