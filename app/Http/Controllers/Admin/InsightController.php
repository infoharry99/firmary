<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category', 'all');
        $query = Insight::latest('published_at');

        if ($category !== 'all' && in_array($category, Insight::CATEGORIES, true)) {
            $query->where('category', $category);
        }

        $insights = $query->paginate(15)->withQueryString();
        $categories = Insight::CATEGORIES;

        return view('admin.insights.index', compact('insights', 'categories', 'category'));
    }

    public function create(): View
    {
        $insight = new Insight([
            'published_at' => now()->toDateString(),
            'is_published' => true,
            'sections' => [
                ['heading' => '', 'body' => ''],
            ],
        ]);
        $categories = Insight::CATEGORIES;

        return view('admin.insights.create', compact('insight', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayload($request);

        Insight::create($data);

        return redirect()
            ->route('admin.insights.index')
            ->with('status', 'Insight article created.');
    }

    public function edit(Insight $insight): View
    {
        $categories = Insight::CATEGORIES;

        return view('admin.insights.edit', compact('insight', 'categories'));
    }

    public function update(Request $request, Insight $insight): RedirectResponse
    {
        $data = $this->validatePayload($request, $insight);

        $insight->update($data);

        return redirect()
            ->route('admin.insights.index')
            ->with('status', 'Insight article updated.');
    }

    public function destroy(Insight $insight): RedirectResponse
    {
        $insight->delete();

        return redirect()
            ->route('admin.insights.index')
            ->with('status', 'Insight article deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, ?Insight $insight = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        if ($slugInput === '' && $request->filled('title')) {
            $request->merge(['slug' => Str::slug((string) $request->input('title'))]);
        } else {
            $request->merge(['slug' => Str::slug($slugInput)]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:220',
                Rule::unique('insights', 'slug')->ignore($insight?->id),
            ],
            'category' => ['required', Rule::in(Insight::CATEGORIES)],
            'excerpt' => ['required', 'string', 'max:500'],
            'published_at' => ['required', 'date'],
            'sections' => ['required', 'array', 'min:1'],
            'sections.*.heading' => ['required', 'string', 'max:200'],
            'sections.*.body' => ['required', 'string', 'max:5000'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['sections'] = array_values($validated['sections']);

        return $validated;
    }
}
