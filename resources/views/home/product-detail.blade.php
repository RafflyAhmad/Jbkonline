@include('layouts.navbar', ['categories' => $categories ?? \App\Models\Category::all()])
@extends('layouts.master')

@section('content')
<section>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                @php $fotos = $product->fotos_array; @endphp
                @if ($product->foto || count($fotos))
                <style>
                .carousel-control-prev-icon, .carousel-control-next-icon {
                    background-color: #222 !important;
                    border-radius: 50%;
                    width: 3rem;
                    height: 3rem;
                    background-size: 60% 60%;
                }
                .carousel-control-prev, .carousel-control-next {
                    width: 6rem;
                }
                </style>
                <div id="productCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                  <div class="carousel-inner">
                    @if($product->foto)
                      <div class="carousel-item active">
                        <img src="{{ asset('storage/' . $product->foto) }}" alt="Gambar Utama" class="img-fluid rounded-3" style="max-width:100%;max-height:400px;object-fit:cover;">
                      </div>
                    @endif
                    @foreach($fotos as $i => $foto)
                      <div class="carousel-item {{ !$product->foto && $i == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $foto) }}" alt="Gambar {{ $i+2 }}" class="img-fluid rounded-3" style="max-width:100%;max-height:400px;object-fit:cover;">
                      </div>
                    @endforeach
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                  </button>
                </div>
                @elseif ($product->foto)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->name }}" class="img-fluid rounded-3" style="max-width:100%;max-height:400px;object-fit:cover;">
                    </div>
                @else
                    <div class="bg-light text-muted d-flex align-items-center justify-content-center rounded-3 mb-4" style="height:260px;width:100%">No image</div>
                @endif
                <h2 class="mb-2">{{ $product->name }}</h2>
                <div class="mb-2 text-secondary">{{ $product->category->name ?? '-' }}</div>
                <div class="mb-3 fw-bold fs-4 text-primary">Rp{{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="mb-3">Transmisi: {{ $product->transmisi ?? '-' }}</div>
                <div class="mb-3">ODO Kilometer: {{ $product->odo ?? '-' }}</div>
                <div class="mb-3 text-center">
                    <strong>Deskripsi:</strong>
                </div>
                <div class="mb-3 mx-auto text-start" style="max-width:600px;">
                    {!! nl2br(e($product->deskripsi ?? '-')) !!}
                </div>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali</a>
                    <form action="{{ route('user.chat.room') }}" method="GET" style="display:inline;">
                        @php session(['product_id' => $product->id]); @endphp
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-envelope"></i> Kirim Pesan ke Admin
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
