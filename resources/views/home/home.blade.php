@include('layouts.navbar', ['categories' => $categories])

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top: 20px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 20px;">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@extends('layouts.master')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f0ff 0%, #f8e8ff 100%);
        min-height: 100vh;
        overflow-x: hidden;
    }
    .carousel-fullwidth-wrapper {
        width: 100vw;
        padding: 0;
        margin: 0;
        overflow-x: hidden;
    }
</style>
        @if (!request()->has('category'))
        <div class="carousel-fullwidth-wrapper mb-5">
            <div id="welcomeCarousel" class="carousel slide mb-5" data-bs-ride="carousel" style="margin:0;padding:0;width:100vw;">
                <div class="carousel-inner" style="width:100vw;max-width:100vw;margin:0 auto;">
                    <div class="carousel-item active">
                        <img src="{{ asset('image/carikendaraan.png') }}" class="d-block" alt="Showroom Mobil" style="width:100vw;max-width:900px;height:320px;object-fit:cover;margin:24px auto 0 auto;padding:0;border-radius:20px;display:block;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('image/iklanpajero.png') }}" class="d-block" alt="Download" style="width:100vw;max-width:900px;height:320px;object-fit:cover;margin:24px auto 0 auto;padding:0;border-radius:20px;display:block;">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('image/screenshot.jpg') }}" class="d-block" alt="Screenshot" style="width:100vw;max-width:900px;height:320px;object-fit:cover;margin:24px auto 0 auto;padding:0;border-radius:20px;display:block;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="prev" style="left:0;">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="next" style="right:0;">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        @endif
<section>
    <style>
        .product-list-section {
            background: #f8fafc;
            padding: 32px 0;
        }
        .product-card {
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
            background: #fff;
            padding: 18px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            transition: box-shadow 0.2s;
        }
        .product-card:hover {
            box-shadow: 0 4px 24px rgba(0,0,0,0.16);
        }
        .product-image {
            width: 160px;
            height: 120px;
            object-fit: cover;
            border-radius: 14px;
            margin-right: 24px;
            box-shadow: 0 1px 8px rgba(0,0,0,0.12);
            background: #eee;
        }
        .product-info {
            flex: 1;
        }
        .product-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .product-category {
            font-size: 1rem;
            color: #888;
            margin-bottom: 8px;
        }
        .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e88e5;
        }
    </style>
        <!-- Galeri Produk Unggulan hanya di bagian atas -->
    <div class="product-list-section">
        <div class="container">
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-4 mb-4">
                        <div class="product-card h-100 d-flex flex-column align-items-center justify-content-start">
                            @php $fotos = $product->fotos_array; @endphp
                            @if ($product->foto)
                                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->name }}" class="product-image w-100 mb-3" style="width:100%;height:320px;object-fit:cover;">
                            @elseif (count($fotos))
                                <img src="{{ asset('storage/' . $fotos[0]) }}" alt="{{ $product->name }}" class="product-image w-100 mb-3" style="width:100%;height:320px;object-fit:cover;">
                            @else
                                <div class="product-image d-flex align-items-center justify-content-center text-muted w-100 mb-3" style="height:320px;width:100%;">No image</div>
                            @endif
                            <div class="product-info w-100 text-center mt-2">
                                <div class="product-title">{{ $product->name }}</div>
                                <div class="product-price mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                                <div class="product-category">
                                    <a href="{{ route('product.detail', $product->id) }}" class="btn btn-link p-0" style="font-size:1rem;">Detail Produk</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @include('layouts.footer')
</section>
@endsection

