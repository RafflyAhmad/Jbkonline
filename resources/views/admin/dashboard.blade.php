@extends('layouts.admin-master')
@section('title', 'Dashboard')

@section('content-dashboard')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    body {
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
    }
    .dashboard-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        background: #fff;
        cursor: pointer;
        border: none;
    }
    .dashboard-card:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }
    .dashboard-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: #3b82f6;
    }
    .dashboard-icon-product {
        color: #22c55e;
    }
</style>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="dashboard-card h-100" onclick="window.location='{{ route('admin.user') }}'">
                <div class="card-body text-center">
                    <span class="dashboard-icon"><i class="fas fa-users"></i></span>
                    <h4 class="card-title mb-3">Manajemen Pengguna</h4>
                    <p class="card-text">Lihat dan kelola data pengguna yang terdaftar.</p>
                    <span class="badge bg-primary">{{ $users->count() }} Pengguna</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card h-100" onclick="window.location='{{ route('product') }}'">
                <div class="card-body text-center">
                    <span class="dashboard-icon dashboard-icon-product"><i class="fas fa-box"></i></span>
                    <h4 class="card-title mb-3">Manajemen Produk</h4>
                    <p class="card-text">Lihat dan kelola semua produk yang tersedia.</p>
                    <span class="badge bg-success">{{ $products->count() }} Produk</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card h-100" onclick="window.location='{{ route('admin.chat.customer') }}'">
                <div class="card-body text-center">
                    <span class="dashboard-icon" style="color:#f59e42"><i class="fas fa-comments"></i></span>
                    <h4 class="card-title mb-3">Chat Kostumer</h4>
                    <p class="card-text">Lihat dan balas pesan customer secara langsung.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
@endsection
