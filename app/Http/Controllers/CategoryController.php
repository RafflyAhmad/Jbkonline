<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Hapus kategori
    public function destroy($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->delete();
        return redirect()->route('category')->with('success', 'Kategori berhasil dihapus');
    }

    public function category()
    {

       $categories = Category::all();
    return view('admin.category', compact('categories'));
    }

    public function create_category()
    {

        return view('admin.create-category');
    }

    public function index()
    {
        return response()->json(Category::with('products')->get());
    }

    public function show($id)
    {
        return response()->json(Category::with('products')->findOrFail($id));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    Category::create([
        'name' => $request->name
    ]);

    return redirect()->route('category')->with('success', 'Kategori berhasil ditambahkan!');
}


    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit-category', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $category = Category::findOrFail($id);
        $category->name = $request->name;
        // Jika ada upload foto baru
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('category', 'public');
            $category->photo = $photoPath;
        }
        $category->save();
        return redirect()->route('category')->with('success', 'Kategori berhasil diupdate!');
    }

    // Method destroy untuk route web
}
