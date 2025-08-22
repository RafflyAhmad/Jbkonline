@extends('layouts.admin-master')
@section('title', 'Create Product')

@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/addproduct.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <h2>Tambahkan Produk</h2>

    <!-- Tombol manual untuk create product -->
    <a href="{{ route('create-product') }}" class="btn btn-success mb-3">Buat Produk</a>

    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
    <!-- ...existing code... -->

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ isset($product) && $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Transmisi Kendaraan</label>
            <select name="transmisi" class="form-control" required>
                <option value="" disabled selected>Pilih Transmisi</option>
                <option value="Matic" {{ old('transmisi') == 'Matic' ? 'selected' : '' }}>Matic</option>
                <option value="Manual" {{ old('transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
            </select>
        </div>

        <div class="mb-3">
            <label>ODO Kilometer</label>
            <input type="number" name="odo" class="form-control" value="{{ old('odo') }}" required min="0">
        </div>

        <div class="mb-3">
            <label>Deskripsi Kendaraan</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label">Gambar Produk (min 1, max 5)</label>
            <div id="image-inputs">
                <input type="file" name="images[]" class="form-control mb-2" required accept="image/*">
            </div>
            <button type="button" class="btn btn-sm btn-success" onclick="addImageInput()">+</button>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeImageInput()">-</button>
            <small class="text-muted d-block mt-1">Pilih minimal 1 dan maksimal 5 gambar.</small>
        </div>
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

        <button type="submit" class="btn btn-primary">Simpan Produk</button>
        <a href="{{ route('product') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection