<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use Illuminate\View\View;

class InsightsController extends Controller
{
    public function index(): View
    {
        $articles = Insight::published()
            ->latest('published_at')
            ->get();

        $categories = Insight::CATEGORIES;

        return view('pages.insights.index', compact('articles', 'categories'));
    }

    public function show(string $slug): View
    {
        $article = Insight::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Insight::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.insights.show', compact('article', 'related'));
    }
}
