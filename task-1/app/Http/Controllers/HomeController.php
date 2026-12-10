<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\HeroDashboard;

class HomeController extends Controller
{
    public function index()
    {
        $plans = Plan::with('translations')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $faqs = Faq::with('translations')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $hero = HeroSection::with('translations')
            ->firstOrFail();

        $heroDashboard = HeroDashboard::with('translations')
            ->firstOrFail();

        return view('pages.home', compact(
            'plans',
            'faqs',
            'hero',
            'heroDashboard'
        ));
    }
}
