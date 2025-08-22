@extends('layouts.master')

<nav class="navbar navbar-expand-lg bg-dark sticky-top" >
  <div class="container-fluid">
    <h2 class="navbar-brand text-white">JBK Online</h2>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent" >
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('home') }}">
            <i class="bi bi-house-door me-2"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('tentang-kami') }}">
            <i class="bi bi-info-circle me-2"></i> Tentang Kami
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-tags me-2"></i> Kategori
          </a>
          <ul class="dropdown-menu">
            @if(isset($categories))
              @foreach($categories as $cat)
                <li><a class="dropdown-item" href="{{ route('home', ['category' => $cat->id]) }}"><i class="bi bi-tag me-2"></i>{{ $cat->name }}</a></li>
              @endforeach
            @else
              <li><a class="dropdown-item" href="#"><i class="bi bi-tag me-2"></i>No Category</a></li>
            @endif
          </ul>
        </li>
      </ul>
      @php
        $user = null;
        $notifCount = 0;
        if(session('user_id')) {
          $user = \App\Models\User::find(session('user_id'));
          $notifCount = \App\Models\Message::where('user_id', $user->id)
            ->whereNotNull('reply')
            ->where('is_read', false)
            ->count();
        }
      @endphp
      @if($user && $user->role_id == 2)
        <a href="{{ route('dashboard') }}" class="btn btn-outline-warning me-2">Dashboard</a>
      @endif
      @if($user)
        <a href="{{ route('user.chat.room') }}" class="btn btn-outline-info position-relative me-2">
          <i class="bi bi-bell" style="font-size:1.3rem;"></i>
          @if($notifCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notifCount }}</span>
          @endif
        </a>
      @endif
      <a href="{{ route('profile') }}" class="btn btn-outline-light me-2">Profil</a>
      @if(session('user_id'))
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-outline-danger">Log Out</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
      @endif
    </div>
  </div>
</nav>

<!-- <nav class="navbar navbar-expand-lg bg-body-tertiary"> -->
  <!-- <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pricing</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
    </div>
  </div> -->
<!-- </nav> -->