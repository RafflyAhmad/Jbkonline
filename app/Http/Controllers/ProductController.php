<?php


namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
        public function detail($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('home.product-detail', compact('product'));
    }

    public function create_product()
    {

        $categories = Category::all(); // ambil semua kategori
    return view('admin.create-product', compact('categories'));
    }

    public function product()
    {

        $products = Product::with('category')->get();
    return view('admin.product', compact('products'));
    }

    public function index()
    {
        $products = Product::with('category')->get();
        return response()->json($products);
    }

    public function show($id)
    {
        return response()->json(Product::with('category')->findOrFail($id));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:category,id',
        'price' => 'required|numeric',
        'transmisi' => 'required|string',
        'odo' => 'required|numeric',
        'deskripsi' => 'required|string',
        'images' => 'required',
        'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $product = new Product();
    $product->name = $validated['name'];
    $product->category_id = $validated['category_id'];
    $product->price = $validated['price'];
    $product->transmisi = $validated['transmisi'];
    $product->odo = $validated['odo'];
    $product->deskripsi = $validated['deskripsi'];

    // Simpan banyak gambar
    $fotoPaths = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $img) {
            $fotoPaths[] = $img->store('product_images', 'public');
        }
    }
    $product->fotos = json_encode($fotoPaths); // simpan array path sebagai json

    $product->save();

    return redirect()->route('product')->with('success', 'Produk berhasil disimpan!');
}

    public function edit($id, Request $request)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        // Hapus foto utama
        if ($request->has('delete_foto') && $request->get('delete_foto') === 'utama') {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
                $product->foto = null;
                $product->save();
            }
            return redirect()->route('product.edit', $product->id)->with('success', 'Foto utama dihapus');
        }
        // Hapus foto lain
        if ($request->has('delete_foto') && is_numeric($request->get('delete_foto'))) {
            $idx = (int)$request->get('delete_foto');
            $fotos = $product->fotos_array;
            if (isset($fotos[$idx])) {
                Storage::disk('public')->delete($fotos[$idx]);
                array_splice($fotos, $idx, 1);
                $product->fotos = json_encode($fotos);
                $product->save();
            }
            return redirect()->route('product.edit', $product->id)->with('success', 'Foto dihapus');
        }
        return view('admin.edit-product', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:category,id',
            'transmisi' => 'required|string',
            'odo' => 'required|numeric',
            'price' => 'required|numeric',
            'deskripsi' => 'required|string',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product->name = $validated['name'];
        $product->category_id = $validated['category_id'];
        $product->transmisi = $validated['transmisi'];
        $product->odo = $validated['odo'];
        $product->price = $validated['price'];
        $product->deskripsi = $validated['deskripsi'];

        // Gabungkan gambar lama dan baru, tanpa duplikasi, max 5
        $oldImages = $request->input('old_images', []);
        $newImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('product_images', 'public');
                    $newImages[] = $path;
                }
            }
        }
        $allImages = array_unique(array_merge($oldImages, $newImages));
        $allImages = array_slice($allImages, 0, 5);

        // Simpan gambar utama (foto) dan array (fotos)
        $product->foto = $allImages[0] ?? null;
        $product->fotos = json_encode(array_slice($allImages, 1));

        $product->save();

        return redirect()->route('product')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('product')->with('success', 'Produk berhasil dihapus!');
}

}
