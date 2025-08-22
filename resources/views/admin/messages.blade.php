@extends('layouts.admin-master')
@section('title', 'Pesan dari User')
@section('content-dashboard')
<div class="container py-5">
    <h3 class="mb-4">Pesan dari User</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Produk</th>
                <th>Pesan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($messages as $msg)
            <tr>
                <td>{{ $msg->name }}</td>
                <td>{{ $msg->email }}</td>
                <td>{{ $msg->product ? $msg->product->name : '-' }}</td>
                <td>{{ $msg->message }}</td>
                <td>{{ $msg->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
