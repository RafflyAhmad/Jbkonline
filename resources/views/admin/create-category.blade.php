@extends('layouts.admin-master')

@section('title', 'Create Kategori')

@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/addcategory.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <h3>Tambah Kategori</h3>

    <form action="{{ route('category.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nama Kategori</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('category') }}" class="btn btn-secondary">Kembali</a>
</form>

</div>
@endsection
