@extends('layouts.admin-master')
@section('title', 'Product')
@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <h2>Daftar Produk</h2>

    <!-- Tombol manual untuk create product -->
    <a href="{{ route('create-product') }}" class="btn btn-success mb-3">Buat Produk</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle" style="background:#fff;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Transmisi</th>
                <th>ODO (km)</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr style="border-bottom:2px solid #eee;">
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->transmisi ?? '-' }}</td>
                    <td>{{ $product->odo ?? '-' }}</td>
                    <td>{{ $product->deskripsi ?? '-' }}</td>
                    <td>
                        @php $fotos = $product->fotos_array; @endphp
                        @if (!empty($fotos) && count($fotos))
                            <img src="{{ asset('storage/' . $fotos[0]) }}" alt="{{ $product->name }}" width="100" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}'">
                        @elseif (!empty($product->foto))
                            <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->name }}" width="100" onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}'">
                        @else
                            <span class="text-muted">No image</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
    