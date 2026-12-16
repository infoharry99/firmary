@extends('layouts.admin')

@section('title', 'Insights — Firmery Admin')
@section('page_title', 'Insights')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.insights.index') }}"
                   class="px-3.5 py-2 rounded-DEFAULT font-body text-label-sm {{ $category === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-elevated border border-outline text-on-surface' }}">
                    All Topics
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('admin.insights.index', ['category' => $cat]) }}"
                       class="px-3.5 py-2 rounded-DEFAULT font-body text-label-sm {{ $category === $cat ? 'bg-primary text-on-primary' : 'bg-surface-elevated border border-outline text-on-surface' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('admin.insights.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change font-body text-label-lg shrink-0">
                + New Insight
            </a>
        </div>

        <div class="bg-surface-elevated border border-outline rounded-lg overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-surface-secondary border-b border-outline">
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Title</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Category</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Status</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Published</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($insights as $insight)
                        <tr class="hover:bg-surface/60">
                            <td class="px-5 py-4">
                                <div class="font-body text-title-md text-on-surface">{{ $insight->title }}</div>
                                <div class="font-mono text-mono-sm text-muted">/insights/{{ $insight->slug }}</div>
                            </td>
                            <td class="px-5 py-4 font-body text-body-sm text-rust-action">{{ $insight->category }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-sm {{ $insight->is_published ? 'bg-surface-secondary text-success' : 'bg-rust-tint text-rust-action' }} font-body text-label-sm uppercase">
                                    {{ $insight->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-body text-body-sm text-muted tabular-nums">{{ $insight->published_at->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    @if ($insight->is_published)
                                        <a href="{{ route('insights.show', $insight->slug) }}" target="_blank" rel="noopener noreferrer" class="font-body text-label-sm text-muted hover:text-on-surface">View</a>
                                    @endif
                                    <a href="{{ route('admin.insights.edit', $insight) }}" class="font-body text-label-sm text-rust-action hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.insights.destroy', $insight) }}" onsubmit="return confirm('Delete this insight article?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-body text-label-sm text-muted hover:text-rust-action cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center font-body text-body-md text-muted">No insights found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $insights->links() }}
        </div>
    </div>
@endsection
