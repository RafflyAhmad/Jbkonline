@extends('layouts.master')
@section('title', 'About Us')
@section('content')
@php
    $categories = \App\Models\Category::all();
@endphp
@include('layouts.navbar', ['categories' => $categories])
<style>
    .about-card {
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        background: #fff;
        padding: 32px 40px;
        margin: 0 auto;
        max-width: 700px;
        margin-top: 0;
    }
    .about-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 18px;
        color: #1e293b;
        text-align: left;
    }
    .about-list {
        margin-top: 18px;
        margin-bottom: 18px;
        padding-left: 0;
        list-style: none;
    }
    .about-list li {
        font-size: 1.1rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    .about-list li i {
        color: #22c55e;
        font-size: 1.3rem;
        margin-right: 10px;
    }
    .about-contact {
        font-size: 1.1rem;
        margin-top: 24px;
        color: #334155;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<div class="container py-5 d-flex justify-content-center align-items-start" style="min-height:70vh;">
    <div class="row w-100" style="max-width: 1100px;">
        <div class="col-md-6">
            <div class="about-card h-100">
                <div class="about-title mb-3"><i class="fas fa-info-circle me-2"></i> Tentang Kami</div>
                <p style="font-size:1.15rem; color:#475569;">JBK Online adalah website yang menyajikan unit-unit kendaraan berkualitas yang sesuai dengan harganya. Anda dapat membeli, menjual maupun konsultasi dengan admin. Anda juga dapat cek unit langsung di showroom.</p>
                <ul class="about-list">
                    <li><i class="fas fa-car"></i> Daftar stok kendaraan selalu update</li>
                    <li><i class="fas fa-map-marker-alt"></i> Informasi showroom dan lokasi kendaraan</li>
                    <li><i class="fas fa-user-check"></i> Admin showroom siap membantu Anda</li>
                    <li><i class="fas fa-eye"></i> Lihat detail kendaraan sebelum kunjungan</li>
                </ul>
                <div class="about-contact">
                    Mau jual kendaraan?<br>
                    Hubungi kami untuk pertanyaan lebih detail seputar penawaran unit dan kunjungan showroom dengan kontak dibawah ini
                    <div class="mt-2">
                        <i class="fas fa-envelope me-2"></i> <b>jbkonline@gmail.com</b>
                    </div>
                    <div class="mt-2">
                        <i class="fab fa-whatsapp me-2"></i> <b>+62 812 9094 4224</b>
                    </div>
                </div>
                <div class="mt-3" style="font-size:1.1rem; color:#334155;">
                    <b>Jam operasional:</b> 09.00 - 21.00
                </div>
            </div>
        </div>
        <div class="col-md-6 d-flex align-items-center">
            <div class="about-card h-100 w-100" style="max-width: 700px; margin: 0 auto;">
                <div class="about-title mb-3"><i class="fas fa-map-marker-alt me-2"></i> Lokasi Showroom</div>
                <a href="https://maps.app.goo.gl/CvJ7c342ZcbZegof7" target="_blank" rel="noopener">Lihat di Google Maps</a>
                <div class="mt-2" style="max-width:100%;overflow:hidden;border-radius:12px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d286.34805693896703!2d106.82187546174957!3d-6.327195424034658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69edd90bd10485%3A0x11a40aeecc6f234f!2sJl.%20Jagakarsa%20II%20No.66%2C%20RT.2%2FRW.7%2C%20Jagakarsa%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620!5e0!3m2!1sid!2sid!4v1754541078959!5m2!1sid!2sid" width="100%" height="300" style="border:0;border-radius:12px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')

@endsection