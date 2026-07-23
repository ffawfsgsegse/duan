<?php
include "connect.php"; // Kết nối cơ sở dữ liệu[cite: 3]

// Thiết lập header trả về dạng JSON
header('Content-Type: application/json; charset=utf-8');

if (isset($_POST['id']) && isset($_POST['trang_thai'])) {
    $id = intval($_POST['id']);
    $trang_thai = trim($_POST['trang_thai']);

    // Câu lệnh cập nhật trạng thái trong cơ sở dữ liệu
    $sql = "UPDATE phan_anh_hien_truong SET trang_thai = ? WHERE id = ?";
    $stmt = $ketnoi->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("si", $trang_thai, $id);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Cập nhật thành công!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Không thể thực thi câu lệnh SQL!"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Lỗi chuẩn bị câu lệnh kết nối!"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Thiếu dữ liệu truyền lên!"]);
}
?>