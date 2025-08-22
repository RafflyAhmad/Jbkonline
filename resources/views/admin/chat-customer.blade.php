@extends('layouts.admin-master')
@section('title', 'Chat Customer')
@section('content-dashboard')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


<div class="container py-5">
    <h3 class="mb-4">Chat Customer</h3>
    <div class="row">
        <div class="col-md-4">
            <div class="list-group">
                @foreach($users as $user)
                    <a href="{{ route('admin.chat.room', $user->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <span class="text-muted" style="font-size:0.9em;">{{ $user->email }}</span>
                        </div>
                        @if(isset($unreadCounts[$user->id]) && $unreadCounts[$user->id] > 0 && (!isset($selectedUser) || $selectedUser->id != $user->id))
                            <span class="badge bg-danger">{{ $unreadCounts[$user->id] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-8">
            @if(isset($chatMessages))
                <div class="card shadow">
                    <div class="card-body" id="adminChatMessages" style="max-height:400px;overflow-y:auto;">
                        @foreach($chatMessages as $msg)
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
                    <script>
                      document.addEventListener('DOMContentLoaded', function() {
                        var chatBox = document.getElementById('adminChatMessages');
                        if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
                      });
                    </script>
                    <form action="{{ route('admin.chat.reply', $selectedUser->id) }}" method="POST" class="mt-2">
                        @csrf
                        <div class="mb-2">
                            <textarea name="reply" class="form-control" rows="2" placeholder="Balas pesan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Kirim Balasan</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
