<?php
require __DIR__ . '/vendor/autoload.php';

function triggerPusherEvent($channel, $event, $data) {
    $options = array(
        'cluster' => 'ap1', // Thay đổi cluster của bạn (ví dụ: ap1, us2...)
        'useTLS' => true
    );
    
    // THAY THẾ THÔNG TIN APP_ID, KEY, SECRET CỦA BẠN TỪ PUSHER DASHBOARD
    $pusher = new Pusher\Pusher(
        '75402e0c772476a902d9', // YOUR_APP_KEY
        '93328abdb8b01119f193', // YOUR_APP_SECRET
        '2179364',             // YOUR_APP_ID
        $options
    );

    $pusher->trigger($channel, $event, $data);
}
?>