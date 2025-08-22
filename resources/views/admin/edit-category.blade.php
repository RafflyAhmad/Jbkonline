@extends('layouts.admin-master')
@extends('layouts.master')
@section('title', 'Edit Kategori')

@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/editcategory.css') }}">
<div class="container">
    <h3>Edit Kategori</h3>

    <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
        </div>

    <!-- Fitur upload foto dihapus, hanya edit nama kategori -->

        <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('category') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
