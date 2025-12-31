<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Models\Product;
use App\Models\Category;

class LandingController extends Controller
{
    public function index()
    {
        $outlets = Outlet::all();
        $categories = Category::with(['products' => function($query) {
            $query->where('status', 'available')->limit(8);
        }])->get();
        
        $featuredProducts = Product::where('status', 'available')
            ->inRandomOrder()
            ->limit(8)
            ->get();

        return view('landing', compact('outlets', 'categories', 'featuredProducts'));
    }
}
