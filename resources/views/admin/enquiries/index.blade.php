@extends('layouts.admin')

@section('title', 'Contact Requests — Firmery Admin')
@section('page_title', 'Contact Requests')

@section('content')
    <div class="flex flex-col gap-6">
        <!-- FILTERS -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.enquiries.index', array_filter(['q' => $search])) }}"
                   class="px-3.5 py-2 rounded-DEFAULT font-body text-label-sm {{ $status === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-elevated border border-outline text-on-surface' }}">
                    All
                </a>
                @foreach ($statuses as $key => $label)
                    <a href="{{ route('admin.enquiries.index', array_filter(['status' => $key, 'q' => $search])) }}"
                       class="px-3.5 py-2 rounded-DEFAULT font-body text-label-sm {{ $status === $key ? 'bg-primary text-on-primary' : 'bg-surface-elevated border border-outline text-on-surface' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.enquiries.index') }}" class="flex items-center gap-2">
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, practice..." class="w-full sm:w-64 px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-sm text-on-surface focus:border-primary focus:ring-0">
                <button type="submit" class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary font-body text-label-sm cursor-pointer">Filter</button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-surface-elevated border border-outline rounded-lg overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px]">
                <thead>
                    <tr class="bg-surface-secondary border-b border-outline">
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Contact</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Practice</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Enquiry Type</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Team Size</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Status</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary">Submitted</th>
                        <th class="px-5 py-3.5 font-body text-label-sm uppercase text-on-surface-secondary text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($enquiries as $enquiry)
                        <tr class="hover:bg-surface/60">
                            <td class="px-5 py-4">
                                <div class="font-body text-title-md text-on-surface">{{ $enquiry->full_name }}</div>
                                <div class="font-body text-body-sm text-muted">{{ $enquiry->business_email }}</div>
                            </td>
                            <td class="px-5 py-4 font-body text-body-md text-on-surface">{{ $enquiry->company_name }}</td>
                            <td class="px-5 py-4 font-body text-body-sm text-on-surface">{{ $enquiry->enquiryTypeLabel() }}</td>
                            <td class="px-5 py-4 font-body text-body-sm text-muted tabular-nums">{{ $enquiry->team_size }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-sm bg-gold-tint text-on-surface font-body text-label-sm uppercase">{{ $enquiry->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-4 font-body text-body-sm text-muted tabular-nums">{{ $enquiry->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="font-body text-label-sm text-rust-action hover:underline">Manage →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center font-body text-body-md text-muted">No contact requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $enquiries->links() }}
        </div>
    </div>
@endsection
