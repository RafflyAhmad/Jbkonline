@extends('layouts.admin-master')
@section('title', 'Profil Admin')
@section('content-dashboard')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4 text-center">Profil Admin</h3>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Nama:</strong> {{ $user->name }}</li>
                        <li class="list-group-item"><strong>Email:</strong> {{ $user->email }}</li>
                        <li class="list-group-item"><strong>Role:</strong> Admin</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
