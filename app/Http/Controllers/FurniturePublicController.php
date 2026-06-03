<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Furniture;
use Illuminate\Http\Request;

class FurniturePublicController extends Controller
{
    /**
     * Home
     */
    public function home()
    {
        $furnitures = Furniture::latest()
            ->take(6)
            ->get();

        return view('public.home', compact('furnitures'));
    }

    // ABOUTT
    public function about()
    {
        return view('public.about');
    }

    /**
     * Catalog
     */
    public function index(Request $request)
    {
        $query = Furniture::with('category');

        // Search
        if ($request->search) {

            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter Category
        if ($request->category) {

            $query->where('category_id', $request->category);
        }

        $furnitures = $query->latest()->paginate(9);

        $categories = Category::all();

        return view('public.catalog', compact(
            'furnitures',
            'categories'
        ));
    }

    /**
     * Detail Furniture
     */
    public function show($slug)
    {
        $furniture = Furniture::with([
            'category',
            'images'
        ])->where('slug', $slug)->firstOrFail();

        return view('public.detail', compact('furniture'));
    }
}