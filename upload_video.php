<?php
session_start();
include "connect.php";

// Kiểm tra quyền cán bộ/admin
if (!isset($_SESSION['vai_tro']) || ($_SESSION['vai_tro'] != 'canbo' && $_SESSION['vai_tro'] != 'admin')) {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location='demo.php';</script>";
    exit();
}

$loi = "";
if (isset($_POST['submit_video'])) {
    $tieu_de = $ketnoi->real_escape_string(trim($_POST['tieu_de']));
    
    // Xử lý upload file video
    if (isset($_FILES['file_video']) && $_FILES['file_video']['error'] == 0) {
        $ten_file = time() . "_" . basename($_FILES['file_video']['name']);
        $thu_muc_upload = "uploads/videos/";
        
        // Tạo thư mục nếu chưa có
        if (!is_dir($thu_muc_upload)) {
            mkdir($thu_muc_upload, 0777, true);
        }
        
        $duong_dan_dich = $thu_muc_upload . $ten_file;
        $file_extension = strtolower(pathinfo($duong_dan_dich, PATHINFO_EXTENSION));
        
        // Cho phép các định dạng video phổ biến
        $cho_phep = array("mp4", "webm", "ogg", "mov");
        if (in_array($file_extension, $cho_phep)) {
            if (move_uploaded_file($_FILES['file_video']['tmp_name'], $duong_dan_dich)) {
                // Lưu vào CSDL
                $sql = "INSERT INTO video_tuyen_truyen (tieu_de, duong_dan_file) VALUES ('$tieu_de', '$duong_dan_dich')";
                if ($ketnoi->query($sql)) {
                    echo "<script>alert('Tải video lên thành công!'); window.location='demo.php';</script>";
                    exit();
                } else {
                    $loi = "Lỗi cơ sở dữ liệu: " . $ketnoi->error;
                }
            } else {
                $loi = "Lỗi khi di chuyển file tải lên.";
            }
        } else {
            $loi = "Chỉ chấp nhận các định dạng file video (mp4, webm, ogg, mov).";
        }
    } else {
        $loi = "Vui lòng chọn một file video hợp lệ.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng video tuyên truyền</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 400px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #1e293b; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { background: #10b981; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2 style="margin-top: 0; color: #004a99;"><i class="fas fa-upload"></i> Đăng Video Mới</h2>
        <?php if (!empty($loi)) echo "<p style='color: red; font-size: 0.9rem;'>$loi</p>"; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tiêu đề video:</label>
                <input type="text" name="tieu_de" required placeholder="Nhập tiêu đề tuyên truyền...">
            </div>
            <div class="form-group">
                <label>Chọn file video (.mp4):</label>
                <input type="file" name="file_video" accept="video/*" required>
            </div>
            <button type="submit" name="submit_video" class="btn-submit">Tải lên ngay</button>
            <a href="demo.php" style="display: block; text-align: center; margin-top: 15px; color: #64748b; text-decoration: none; font-size: 0.9rem;">Quay lại trang chủ</a>
        </form>
    </div>
</body>
</html>