<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Team;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->latest()
            ->get();

        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->latest()
            ->get();

        $galleries = Gallery::latest()->get();

        $teams = Team::latest()->get();

        return view('home', compact(
            'categories',
            'products',
            'featuredProducts',
            'galleries',
            'teams'
        ));
    }
}