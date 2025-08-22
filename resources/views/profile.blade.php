@extends('layouts.master')
@section('title', 'Profil Saya')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4 text-center">Profil Saya</h3>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Nama:</strong> {{ $user->name }}</li>
                        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
                        <li class="list-group-item"><strong>Role:</strong> {{ $user->role_id == 1 ? 'User' : 'Admin' }}</li>
                    </ul>
                </div>
                <div class="mt-3 text-center">
                    <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
