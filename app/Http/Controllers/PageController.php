<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function audit(): View
    {
        return view('pages.audit');
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function pricing(): View
    {
        return view('pages.pricing');
    }

    public function hoursAuditCalculator(): View
    {
        return view('pages.hours-audit-calculator');
    }

    public function discoveryCall(): View
    {
        return view('pages.discovery-call');
    }

    public function privacy(): View
    {
        return view('pages.legal.privacy');
    }

    public function terms(): View
    {
        return view('pages.legal.terms');
    }

    public function cookies(): View
    {
        return view('pages.legal.cookies');
    }
}
