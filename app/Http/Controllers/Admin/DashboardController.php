<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Insight;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'total_insights' => Insight::count(),
            'published_insights' => Insight::where('is_published', true)->count(),
        ];

        $recentEnquiries = Enquiry::latest()->take(5)->get();
        $recentInsights = Insight::latest('published_at')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries', 'recentInsights'));
    }
}
