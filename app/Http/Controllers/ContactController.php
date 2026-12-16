<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'business_email' => ['required', 'email', 'max:160'],
            'company_name' => ['required', 'string', 'max:160'],
            'phone_number' => ['required', 'string', 'max:40'],
            'team_size' => ['required', 'in:1-2,3-10,11+'],
            'enquiry_type' => ['required', 'in:audit,discovery,general'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Enquiry::create($validated);

        return redirect()
            ->route('contact.show')
            ->with('status', 'Thank you. Your enquiry has been received by Firmery and we will respond within one working day (Mon–Fri, 9 AM–6 PM UK time).');
    }
}
