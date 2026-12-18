@extends('layouts.app')

@section('title', $article->title . ' — Firmery Insights')
@section('meta_description', $article->excerpt)
@section('og_type', 'article')
@section('og_image', asset('images/workflow-review.jpg'))

@push('schema')
@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Article',
                'headline' => $article->title,
                'description' => $article->excerpt,
                'articleSection' => $article->category,
                'datePublished' => $article->published_at->toIso8601String(),
                'dateModified' => $article->updated_at->toIso8601String(),
                'image' => asset('images/workflow-review.jpg'),
                'author' => ['@type' => 'Organization', 'name' => 'Firmery Editorial'],
                'publisher' => ['@id' => url('/') . '#organization'],
                'mainEntityOfPage' => url()->current(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => url()->current()],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <article class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-5 lg:px-6 flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <a href="{{ route('insights.index') }}" class="hover:text-on-surface font-body text-body-sm">Insights</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">{{ $article->category }}</span>
            </nav>

            <header class="flex flex-col gap-4">
                <span class="font-body text-label-sm uppercase text-rust-action">{{ $article->category }}</span>
                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">{{ $article->title }}</h1>
                <p class="font-body text-body-md lg:text-body-lg text-muted text-pretty">{{ $article->excerpt }}</p>
                <div class="flex flex-wrap items-center gap-6 pt-2 border-t border-outline">
                    <span class="font-body text-body-sm text-on-surface">By Firmery Editorial</span>
                    <span class="font-body text-body-sm text-muted">Published {{ $article->published_at->format('d F Y') }}</span>
                </div>
            </header>

            <img src="{{ asset('images/workflow-review.jpg') }}" alt="Consultants reviewing accountancy practice workflows" width="1200" height="800" loading="eager" decoding="async" class="w-full h-64 lg:h-80 object-cover rounded-lg border border-outline">

            <div class="flex flex-col gap-6 max-w-prose">
                @foreach ($article->sections as $section)
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $section['heading'] }}</h2>
                    <p class="font-body text-body-md text-muted">{{ $section['body'] }}</p>
                @endforeach
            </div>
        </div>
    </article>

    <!-- RELATED CONTENT & CTA -->
    <section class="bg-surface-secondary py-14 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-8 lg:gap-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface-secondary">Related Articles</h2>
                <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change"><span class="font-body text-label-lg">Explore the Practice Automation Audit</span></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($related as $item)
                    <a href="{{ route('insights.show', $item->slug) }}" class="bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col gap-2 hover:border-primary transition-colors duration-state-change">
                        <span class="text-label-sm uppercase text-rust-action">{{ $item->category }}</span>
                        <h3 class="font-headline text-headline-sm text-on-surface-elevated">{{ $item->title }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
