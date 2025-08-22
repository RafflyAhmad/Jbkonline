@extends('layouts.master')
@section('title', 'Edit Product')
@extends('layouts.admin-master')

@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/editproduct.css') }}">
<div class="container">
    <h2>Edit Produk</h2>

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Transmisi Kendaraan</label>
            <select name="transmisi" class="form-control" required>
                <option value="Matic" {{ (old('transmisi', $product->transmisi ?? '') == 'Matic') ? 'selected' : '' }}>Matic</option>
                <option value="Manual" {{ (old('transmisi', $product->transmisi ?? '') == 'Manual') ? 'selected' : '' }}>Manual</option>
            </select>
        </div>

        <div class="mb-3">
            <label>ODO Kilometer</label>
            <input type="number" name="odo" class="form-control" value="{{ old('odo', $product->odo ?? '') }}" required min="0">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi Kendaraan</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label">Gambar Produk (min 1, max 5)</label>
            <div id="image-inputs">
                <input type="file" name="images[]" class="form-control mb-2" accept="image/*">
            </div>
            <button type="button" class="btn btn-sm btn-success" onclick="addImageInput()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeImageInput()">-</button>
            <small class="text-muted d-block mt-1">Pilih minimal 1 dan maksimal 5 gambar.</small>
            <div class="mt-2 d-flex flex-wrap gap-2">
                @if($product->foto)
                    <input type="hidden" name="old_images[]" value="{{ $product->foto }}">
                    <div style="display:inline-block;position:relative;">
                        <img src="{{ asset('storage/' . $product->foto) }}" width="80" style="border-radius:8px;">
                        <a href="{{ route('product.edit', ['id' => $product->id, 'delete_foto' => 'utama']) }}" class="btn btn-sm btn-danger" style="position:absolute;top:0;right:0;" onclick="return confirm('Hapus foto utama?')">&times;</a>
                    </div>
                @endif
                @if($product->fotos_array)
                    @foreach($product->fotos_array as $idx => $f)
                        <input type="hidden" name="old_images[]" value="{{ $f }}">
                        <div style="display:inline-block;position:relative;">
                            <img src="{{ asset('storage/' . $f) }}" width="80" style="border-radius:8px;">
                            <a href="{{ route('product.edit', ['id' => $product->id, 'delete_foto' => $idx]) }}" class="btn btn-sm btn-danger" style="position:absolute;top:0;right:0;" onclick="return confirm('Hapus foto ini?')">&times;</a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <!--
        Catatan untuk controller:
        Saat update, gabungkan old_images[] dan hasil upload images[] tanpa duplikasi, lalu simpan ke field fotos (array/JSON).
        Contoh kode controller:
        
        $oldImages = $request->input('old_images', []);
        $newImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('products', 'public');
                    $newImages[] = $path;
                }
            }
        }
        $allImages = array_unique(array_merge($oldImages, $newImages));
        $product->fotos = json_encode($allImages);
        -->
<script>
function addImageInput() {
    var container = document.getElementById('image-inputs');
    var inputs = container.querySelectorAll('input[type=file]');
    if(inputs.length >= 5) {
        alert('Maksimal 5 gambar!');
        return;
    }
    var input = document.createElement('input');
    input.type = 'file';
    input.name = 'images[]';
    input.className = 'form-control mb-2';
    input.accept = 'image/*';
    container.appendChild(input);
}
function removeImageInput() {
    var container = document.getElementById('image-inputs');
    var inputs = container.querySelectorAll('input[type=file]');
    if(inputs.length > 1) {
        container.removeChild(inputs[inputs.length-1]);
    } else {
        alert('Minimal 1 gambar!');
    }
}
</script>
        <a href="{{ route('product') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
