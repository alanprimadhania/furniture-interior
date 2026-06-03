<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Furniture;
use App\Models\FurnitureImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FurnitureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $furnitures = Furniture::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.furnitures.index', compact('furnitures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.furnitures.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required|unique:furniture',
            'description' => 'required',

            'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $thumbnail = null;

        // Upload Thumbnail
        if ($request->hasFile('thumbnail')) {

            $thumbnail = $request->file('thumbnail')
                ->store('furnitures', 'public');
        }

        // Save Furniture
        $furniture = Furniture::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'thumbnail' => $thumbnail,
        ]);

        // Upload Gallery Images
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('furniture-gallery', 'public');

                FurnitureImage::create([
                    'furniture_id' => $furniture->id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()
            ->route('admin.furnitures.index')
            ->with('success', 'Furniture berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Furniture $furniture)
    {
        $categories = Category::all();

        $furniture->load('images');

        return view('admin.furnitures.edit', compact(
            'furniture',
            'categories'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Furniture $furniture)
    {
        $request->validate([
            'category_id' => 'required',

            'title' => 'required|unique:furniture,title,' . $furniture->id,

            'description' => 'required',

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $thumbnail = $furniture->thumbnail;

        // Update Thumbnail
        if ($request->hasFile('thumbnail')) {

            // Delete old thumbnail
            if ($furniture->thumbnail) {

                Storage::disk('public')
                    ->delete($furniture->thumbnail);
            }

            $thumbnail = $request->file('thumbnail')
                ->store('furnitures', 'public');
        }

        // Update Furniture
        $furniture->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'thumbnail' => $thumbnail,
        ]);

        // Upload New Gallery Images
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $image) {

                $path = $image->store('furniture-gallery', 'public');

                FurnitureImage::create([
                    'furniture_id' => $furniture->id,
                    'image' => $path,
                ]);
            }
        }

        return redirect()
            ->route('admin.furnitures.index')
            ->with('success', 'Furniture berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Furniture $furniture)
    {
        // Delete Thumbnail
        if ($furniture->thumbnail) {

            Storage::disk('public')
                ->delete($furniture->thumbnail);
        }

        // Delete Gallery Images
        foreach ($furniture->images as $image) {

            Storage::disk('public')
                ->delete($image->image);

            $image->delete();
        }

        // Delete Furniture
        $furniture->delete();

        return redirect()
            ->route('admin.furnitures.index')
            ->with('success', 'Furniture berhasil dihapus');
    }
}
