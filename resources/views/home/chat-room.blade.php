@extends('layouts.master')
@section('title', 'Chat dengan Admin')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4 text-center">Chat dengan Admin</h3>
                    <div class="mb-4" id="chatMessages" style="max-height:350px;overflow-y:auto;">
                        @foreach($messages as $msg)
                            <div class="mb-2">
                                <div class="fw-bold">{{ $msg->name }} <span class="text-muted" style="font-size:0.9em;">{{ $msg->created_at->format('d-m-Y H:i') }}</span></div>
                                <div>{{ $msg->message }}</div>
                                @if($msg->reply)
                                    <div class="mt-1 ms-3 p-2 bg-light border rounded">
                                        <span class="fw-bold text-primary">Admin</span>
                                        <span class="text-muted" style="font-size:0.9em;">{{ $msg->updated_at->format('d-m-Y H:i') }}</span><br>
                                        <span>{{ $msg->reply }}</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <form action="{{ route('user.chat.send') }}" method="POST">
                        @csrf
                        <input type="hidden" name="name" value="{{ $user ? $user->name : '' }}">
                        <input type="hidden" name="email" value="{{ $user ? $user->email : '' }}">
                        <div class="mb-2">
                            <textarea name="message" class="form-control" rows="2" placeholder="Tulis pesan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Kirim Pesan</button>
                    </form>
                    @if(isset($productId))
                        <a href="{{ route('product.detail', $productId) }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                    @endif
                </div>
                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    var chatBox = document.getElementById('chatMessages');
                    if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
                  });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection
