<?php

namespace App\Http\Controllers;

use App\Models\Plan;

class HomeController extends Controller
{
    public function index()
    {
        // هينا راح يجيب الخطة من الداتا بيز
        $plans = Plan::with('translations')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        //هينا حيروح يرسل الخطة للصفحة الرئيسية
        return view('pages.home', compact('plans'));
    }
}
