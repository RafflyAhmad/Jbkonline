@extends('layouts.master')
@section('title', 'Login')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4 text-center">
                        @if($errors->first() == 'Hanya admin yang bisa mengakses dashboard')
                            Login Admin
                        @else
                            Login
                        @endif
                    </h3>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <div class="text-center mb-3">
                            <a href="{{ route('register') }}" class="text-decoration-none">Belum punya akun? Register</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-2">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
