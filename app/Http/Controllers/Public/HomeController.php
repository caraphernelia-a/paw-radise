<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch featured cats (Ready status) and some products for landing page teasers
        $featuredCats = Cat::where('status', 'Ready')->take(4)->get();
        $featuredProducts = Product::take(4)->get();

        return view('public.home', compact('featuredCats', 'featuredProducts'));
    }
}
