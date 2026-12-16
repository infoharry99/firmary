@extends('layouts.admin')

@section('title', 'Contact Request #' . $enquiry->id . ' — Firmery Admin')
@section('page_title', 'Contact Request Details')

@section('content')
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('admin.enquiries.index') }}" class="font-body text-body-sm text-muted hover:text-on-surface">← Back to Contact Requests</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- DETAILS -->
            <div class="lg:col-span-7 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <div class="flex items-start justify-between gap-4 border-b border-outline pb-4">
                    <div>
                        <span class="font-mono text-mono-sm text-rust-action">REQUEST #{{ $enquiry->id }}</span>
                        <h2 class="font-headline text-headline-lg text-on-surface-elevated mt-1">{{ $enquiry->full_name }}</h2>
                        <p class="font-body text-body-sm text-muted">{{ $enquiry->company_name }} · Submitted {{ $enquiry->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-sm bg-gold-tint text-on-surface font-body text-label-sm uppercase">{{ $enquiry->statusLabel() }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Business Email</span>
                        <a href="mailto:{{ $enquiry->business_email }}" class="font-body text-body-md text-rust-action hover:underline">{{ $enquiry->business_email }}</a>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Phone Number</span>
                        <span class="font-body text-body-md text-on-surface tabular-nums">{{ $enquiry->phone_number }}</span>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Enquiry Type</span>
                        <span class="font-body text-body-md text-on-surface">{{ $enquiry->enquiryTypeLabel() }}</span>
                    </div>
                    <div class="bg-surface border border-outline rounded-md p-4">
                        <span class="font-body text-label-sm uppercase text-muted block">Team Size</span>
                        <span class="font-body text-body-md text-on-surface tabular-nums">{{ $enquiry->team_size }} staff</span>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <span class="font-body text-label-sm uppercase text-muted">Message</span>
                    <div class="bg-surface border border-outline rounded-md p-4 font-body text-body-md text-on-surface whitespace-pre-line">{{ $enquiry->message }}</div>
                </div>
            </div>

            <!-- STATUS & NOTES -->
            <div class="lg:col-span-5 bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8 flex flex-col gap-6">
                <h3 class="font-headline text-headline-sm text-on-surface-elevated border-b border-outline pb-3">Manage Request</h3>

                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="flex flex-col gap-4">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-1.5">
                        <label for="status" class="text-label-sm uppercase text-on-surface">Status</label>
                        <select id="status" name="status" class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $enquiry->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="admin_notes" class="text-label-sm uppercase text-on-surface">Internal Notes</label>
                        <textarea id="admin_notes" name="admin_notes" rows="5" placeholder="Add follow-up notes, invoice reference, or call date..." class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change font-body text-label-lg cursor-pointer">
                        Save Changes
                    </button>
                </form>

                <div class="border-t border-outline pt-4">
                    <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this contact request permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex w-full items-center justify-center px-5 py-2.5 rounded-DEFAULT bg-rust-tint border border-rust-action text-rust-action hover:bg-rust-action hover:text-on-rust-action transition-colors duration-state-change font-body text-label-lg cursor-pointer">
                            Delete Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
