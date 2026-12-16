<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Enquiry::latest();

        if ($status !== 'all' && array_key_exists($status, Enquiry::STATUSES)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('business_email', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        $enquiries = $query->paginate(15)->withQueryString();
        $statuses = Enquiry::STATUSES;

        return view('admin.enquiries.index', compact('enquiries', 'statuses', 'status', 'search'));
    }

    public function show(Enquiry $enquiry): View
    {
        $statuses = Enquiry::STATUSES;

        return view('admin.enquiries.show', compact('enquiry', 'statuses'));
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Enquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $enquiry->update($validated);

        return redirect()
            ->route('admin.enquiries.show', $enquiry)
            ->with('status', 'Contact request updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', 'Contact request deleted.');
    }
}
