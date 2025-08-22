@extends('layouts.admin-master')
@section('title', 'Edit Pengguna')
@section('content-dashboard')
<div class="container mt-4">
    <h2>Edit Pengguna</h2>
    <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
        </div>
        <div class="mb-3">
            <label for="role_id" class="form-label">Role</label>
            <select class="form-control" id="role_id" name="role_id">
                <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Admin</option>
                <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.user') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
