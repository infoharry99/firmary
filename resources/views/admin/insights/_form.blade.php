@if ($errors->any())
    <div role="alert" class="mb-6 p-4 rounded-DEFAULT border border-rust-action bg-rust-tint text-rust-action text-body-sm">
        <p class="font-semibold mb-1">Please fix the following errors:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="flex flex-col gap-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="flex flex-col gap-1.5">
            <label for="title" class="text-label-sm uppercase text-on-surface">Title *</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $insight->title) }}" class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="slug" class="text-label-sm uppercase text-on-surface">Slug (auto-generated if blank)</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $insight->slug) }}" placeholder="e.g. five-administrative-workflows" class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md font-mono text-on-surface focus:border-primary focus:ring-0">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="flex flex-col gap-1.5">
            <label for="category" class="text-label-sm uppercase text-on-surface">Category *</label>
            <select id="category" name="category" required class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $insight->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="published_at" class="text-label-sm uppercase text-on-surface">Publish Date *</label>
            <input id="published_at" name="published_at" type="date" required value="{{ old('published_at', optional($insight->published_at)->format('Y-m-d')) }}" class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
        </div>

        <div class="flex flex-col justify-end pb-2">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $insight->is_published)) class="rounded-sm border-outline text-primary focus:ring-0">
                <span class="font-body text-body-md text-on-surface">Published on public site</span>
            </label>
        </div>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="excerpt" class="text-label-sm uppercase text-on-surface">Excerpt *</label>
        <textarea id="excerpt" name="excerpt" rows="2" required class="px-4 py-2.5 rounded-DEFAULT bg-surface border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">{{ old('excerpt', $insight->excerpt) }}</textarea>
    </div>

    @php
        $sections = old('sections', $insight->sections ?? [['heading' => '', 'body' => '']]);
    @endphp

    <div class="border-t border-outline pt-5 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <span class="text-label-sm uppercase text-on-surface">Article Sections *</span>
            <button type="button" id="add-section-btn" class="px-3.5 py-1.5 rounded-DEFAULT bg-surface border border-primary text-on-surface hover:bg-surface-secondary font-body text-label-sm cursor-pointer">
                + Add Section
            </button>
        </div>

        <div id="sections-container" class="flex flex-col gap-4">
            @foreach ($sections as $index => $section)
                <div class="section-row bg-surface border border-outline rounded-md p-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-4">
                        <span class="font-mono text-mono-sm text-rust-action">SECTION {{ $index + 1 }}</span>
                        <button type="button" class="remove-section-btn font-body text-label-sm text-muted hover:text-rust-action cursor-pointer">Remove</button>
                    </div>
                    <input type="text" name="sections[{{ $index }}][heading]" required value="{{ $section['heading'] ?? '' }}" placeholder="Section Heading" class="px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
                    <textarea name="sections[{{ $index }}][body]" rows="3" required placeholder="Section body copy..." class="px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">{{ $section['body'] ?? '' }}</textarea>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 rounded-DEFAULT bg-primary text-on-primary hover:bg-navy-tint transition-colors duration-state-change font-body text-label-lg cursor-pointer">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.insights.index') }}" class="font-body text-label-lg text-muted hover:text-on-surface">Cancel</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('sections-container');
        const addBtn = document.getElementById('add-section-btn');

        function reindex() {
            const rows = container.querySelectorAll('.section-row');
            rows.forEach((row, idx) => {
                row.querySelector('span').textContent = 'SECTION ' + (idx + 1);
                row.querySelector('input').setAttribute('name', `sections[${idx}][heading]`);
                row.querySelector('textarea').setAttribute('name', `sections[${idx}][body]`);
            });
        }

        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-section-btn')) {
                if (container.querySelectorAll('.section-row').length > 1) {
                    e.target.closest('.section-row').remove();
                    reindex();
                }
            }
        });

        addBtn.addEventListener('click', function () {
            const idx = container.querySelectorAll('.section-row').length;
            const div = document.createElement('div');
            div.className = 'section-row bg-surface border border-outline rounded-md p-4 flex flex-col gap-3';
            div.innerHTML = `
                <div class="flex items-center justify-between gap-4">
                    <span class="font-mono text-mono-sm text-rust-action">SECTION ${idx + 1}</span>
                    <button type="button" class="remove-section-btn font-body text-label-sm text-muted hover:text-rust-action cursor-pointer">Remove</button>
                </div>
                <input type="text" name="sections[${idx}][heading]" required placeholder="Section Heading" class="px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0">
                <textarea name="sections[${idx}][body]" rows="3" required placeholder="Section body copy..." class="px-4 py-2 rounded-DEFAULT bg-surface-elevated border border-outline text-body-md text-on-surface focus:border-primary focus:ring-0"></textarea>
            `;
            container.appendChild(div);
        });
    });
</script>
