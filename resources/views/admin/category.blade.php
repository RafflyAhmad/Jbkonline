@extends('layouts.admin-master')
@section('title', 'Category')

@section('content-dashboard')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <h3>Kategori</h3>

    <a href="{{('/create-category') }}" class="btn btn-success mb-2">Buat Kategori</a>
{{-- <a href="{{ route('category.create') }}" class="btn btn-primary mb-2">Tambah Kategori</a> --}}
    <table class="table table-bordered align-middle" style="background:#fff;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr style="border-bottom:2px solid #eee;">
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div> 
@endsection
