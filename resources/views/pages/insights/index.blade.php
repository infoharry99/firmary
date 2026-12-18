@extends('layouts.app')

@section('title', 'Insights — Firmery')
@section('meta_description', 'Practical guides and insights for UK accountancy practices on workflow optimisation, document chasing, client onboarding, and automation prioritisation.')

@push('schema')
@php
    $insightsSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                'name' => 'Insights for UK Accountancy Practices',
                'url' => route('insights.index'),
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => $articles->values()->map(fn ($article, $idx) => [
                        '@type' => 'ListItem',
                        'position' => $idx + 1,
                        'name' => $article->title,
                        'url' => route('insights.show', $article->slug),
                    ])->all(),
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => route('insights.index')],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($insightsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="bg-surface border-b border-outline py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface font-body text-body-sm">Home</a>
                <span class="font-body text-body-sm">/</span>
                <span class="font-body text-body-sm text-on-surface">Insights</span>
            </nav>
            <span class="font-body text-label-sm uppercase text-rust-action">Knowledge Centre</span>
            <h1 class="font-headline text-display-xl-mobile lg:text-display-xl text-on-surface">Insights for UK Accountancy Practices</h1>
            <p class="font-body text-body-md lg:text-body-lg text-muted max-w-prose">Practical guidance on workflow assessment, administrative efficiency, and prioritising automation opportunities.</p>

            <!-- SEARCH & CATEGORY FILTER -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-4">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-cat="all" class="cat-btn px-3.5 py-2 rounded-DEFAULT bg-primary text-on-primary font-body text-label-sm transition-colors duration-state-change">All Topics</button>
                    @foreach ($categories as $category)
                        <button type="button" data-cat="{{ $category }}" class="cat-btn px-3.5 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-on-surface font-body text-label-sm transition-colors duration-state-change">{{ $category }}</button>
                    @endforeach
                </div>
                <input id="insight-search" type="search" placeholder="Search articles..." aria-label="Search articles" class="w-full lg:w-64 px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-sm text-on-surface focus:border-primary focus:ring-0">
            </div>
        </div>
    </section>

    <!-- ARTICLES GRID -->
    <section class="bg-surface-secondary border-b border-outline py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-5 lg:px-6 flex flex-col gap-10">
            <div id="articles-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($articles as $article)
                    <a href="{{ route('insights.show', $article->slug) }}" data-category="{{ $article->category }}" class="article-card bg-surface-elevated border border-outline rounded-lg p-6 flex flex-col justify-between gap-4 hover:border-primary transition-colors duration-state-change">
                        <div class="flex flex-col gap-2">
                            <span class="font-body text-label-sm uppercase text-rust-action">{{ $article->category }}</span>
                            <h2 class="font-headline text-headline-sm text-on-surface-elevated">{{ $article->title }}</h2>
                            <p class="font-body text-body-sm text-muted">{{ $article->excerpt }}</p>
                        </div>
                        <span class="font-body text-label-sm text-primary">Read Article →</span>
                    </a>
                @endforeach
            </div>

            <div class="border-t border-outline pt-6 flex items-center justify-between">
                <span id="articles-count" class="font-body text-body-sm text-muted">Showing {{ count($articles) }} of {{ count($articles) }} articles</span>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btns = document.querySelectorAll('.cat-btn');
            var cards = document.querySelectorAll('.article-card');
            var search = document.getElementById('insight-search');
            var countEl = document.getElementById('articles-count');
            var total = cards.length;
            var activeCat = 'all';

            function updateButtonStyles() {
                btns.forEach(function (btn) {
                    var isActive = btn.getAttribute('data-cat') === activeCat;
                    btn.classList.toggle('bg-primary', isActive);
                    btn.classList.toggle('text-on-primary', isActive);
                    btn.classList.toggle('bg-surface-elevated', !isActive);
                    btn.classList.toggle('border', !isActive);
                    btn.classList.toggle('border-outline', !isActive);
                    btn.classList.toggle('text-on-surface', !isActive);
                });
            }

            function filter() {
                var q = (search && search.value || '').toLowerCase();
                var visible = 0;
                cards.forEach(function (card) {
                    var cat = card.getAttribute('data-category');
                    var text = card.textContent.toLowerCase();
                    var show = (activeCat === 'all' || cat === activeCat) && (!q || text.indexOf(q) !== -1);
                    if (show) {
                        card.removeAttribute('hidden');
                        visible++;
                    } else {
                        card.setAttribute('hidden', '');
                    }
                });
                if (countEl) {
                    countEl.textContent = 'Showing ' + visible + ' of ' + total + ' articles';
                }
            }

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeCat = btn.getAttribute('data-cat');
                    updateButtonStyles();
                    filter();
                });
            });
            if (search) search.addEventListener('input', filter);
        });
    </script>
@endsection
