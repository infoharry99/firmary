@extends('layouts.admin')

@section('title', 'Dashboard — Firmery Admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-8">
        <!-- STATS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-1">
                <span class="font-body text-label-sm uppercase text-muted">Total Contact Requests</span>
                <span class="font-headline text-display-lg text-on-surface tabular-nums">{{ $stats['total_enquiries'] }}</span>
            </div>
            <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-1">
                <span class="font-body text-label-sm uppercase text-rust-action">New Requests</span>
                <span class="font-headline text-display-lg text-rust-action tabular-nums">{{ $stats['new_enquiries'] }}</span>
            </div>
            <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-1">
                <span class="font-body text-label-sm uppercase text-muted">Total Insights</span>
                <span class="font-headline text-display-lg text-on-surface tabular-nums">{{ $stats['total_insights'] }}</span>
            </div>
            <div class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-1">
                <span class="font-body text-label-sm uppercase text-success">Published Insights</span>
                <span class="font-headline text-display-lg text-success tabular-nums">{{ $stats['published_insights'] }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- RECENT ENQUIRIES -->
            <section class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-outline pb-3">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">Recent Contact Requests</h2>
                    <a href="{{ route('admin.enquiries.index') }}" class="font-body text-label-sm text-rust-action hover:underline">View All →</a>
                </div>
                @if ($recentEnquiries->isEmpty())
                    <p class="font-body text-body-sm text-muted">No contact requests submitted yet.</p>
                @else
                    <div class="divide-y divide-outline">
                        @foreach ($recentEnquiries as $enquiry)
                            <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="py-3 flex items-center justify-between gap-4 hover:bg-surface/60 px-2 rounded-sm transition-colors">
                                <div class="flex flex-col">
                                    <span class="font-body text-title-md text-on-surface">{{ $enquiry->full_name }} · {{ $enquiry->company_name }}</span>
                                    <span class="font-body text-body-sm text-muted">{{ $enquiry->enquiryTypeLabel() }} ({{ $enquiry->team_size }} staff)</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-sm bg-gold-tint text-on-surface font-body text-label-sm uppercase shrink-0">{{ $enquiry->statusLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- RECENT INSIGHTS -->
            <section class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-outline pb-3">
                    <h2 class="font-headline text-headline-sm text-on-surface-elevated">Recent Insights</h2>
                    <a href="{{ route('admin.insights.create') }}" class="font-body text-label-sm text-rust-action hover:underline">+ New Article</a>
                </div>
                <div class="divide-y divide-outline">
                    @foreach ($recentInsights as $insight)
                        <a href="{{ route('admin.insights.edit', $insight) }}" class="py-3 flex items-center justify-between gap-4 hover:bg-surface/60 px-2 rounded-sm transition-colors">
                            <div class="flex flex-col">
                                <span class="font-body text-title-md text-on-surface">{{ $insight->title }}</span>
                                <span class="font-body text-body-sm text-muted">{{ $insight->category }} · {{ $insight->published_at->format('d M Y') }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-sm {{ $insight->is_published ? 'bg-surface-secondary text-success' : 'bg-rust-tint text-rust-action' }} font-body text-label-sm uppercase shrink-0">
                                {{ $insight->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
