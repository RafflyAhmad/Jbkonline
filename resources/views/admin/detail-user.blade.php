@extends('layouts.admin-master')
@section('title', 'Detail Pengguna')
@section('content-dashboard')
<div class="container mt-4">
    <h2>Detail Pengguna</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $user->name }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="card-text"><strong>Role:</strong> {{ $user->role_id == 2 ? 'Admin' : 'User' }}</p>
            <p class="card-text"><strong>ID:</strong> {{ $user->id }}</p>
            <a href="{{ route('admin.user') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
