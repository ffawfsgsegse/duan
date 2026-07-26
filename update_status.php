<?php
session_start();
include "connect.php";
require_once "pusher_helper.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $trang_thai = $_POST['trang_thai'] ?? '';

    // Kiểm tra dữ liệu đầu vào cơ bản
    if ($id <= 0 || empty($trang_thai)) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ!']);
        exit;
    }

    $stmt = $ketnoi->prepare("UPDATE phan_anh_hien_truong SET trang_thai = ? WHERE id = ?");
    $stmt->bind_param("si", $trang_thai, $id);

    if ($stmt->execute()) {
        try {
            // Phát sự kiện realtime lên Pusher
            triggerPusherEvent('phan-anh-channel', 'status-updated', [
                'id' => (int)$id,
                'trang_thai' => $trang_thai
            ]);

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi Pusher: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    
    $stmt->close();
}
else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>