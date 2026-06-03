<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Furniture;
use App\Models\FurnitureImage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalFurnitures' => Furniture::count(),
            'totalImages' => FurnitureImage::count(),
        ]);
    }
}