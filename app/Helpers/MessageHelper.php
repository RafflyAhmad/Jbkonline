<?php
use App\Models\Message;

if (!function_exists('getUnreadMessageCount')) {
    function getUnreadMessageCount() {
        // Pesan yang belum dibalas admin (reply null, bukan string kosong)
        return Message::whereNull('reply')->count();
    }
}
