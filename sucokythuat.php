<?php
// 1. Khởi động session quản lý đăng nhập
session_start();
include "connect.php"; // Kết nối CSDL[cite: 3, 7]

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập trước khi gửi phản ánh!'); window.location='login.php';</script>";
    exit();
}

if (isset($_POST['btn-sucokythuat'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov', 'avi'];
    $allowed_mime = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/quicktime', 'video/x-msvideo'];

    $file_name = basename($_FILES['hinh_anh']['name'] ?? '');
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $file_mime = isset($_FILES['hinh_anh']['type']) ? $_FILES['hinh_anh']['type'] : '';

    if ($file_name === '' || !in_array($file_ext, $allowed_ext) || (!empty($file_mime) && !in_array($file_mime, $allowed_mime))) {
        echo "<script>alert('Vui lòng chọn file ảnh/video hợp lệ.');</script>";
    } else {
        $safe_name = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file_name);
        $target_file = $target_dir . $safe_name;

        if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file)) {
            // Đảm bảo dữ liệu lĩnh vực và danh mục có sẵn
            mysqli_query($ketnoi, "INSERT IGNORE INTO linh_vuc (id, ten_linh_vuc) VALUES (6, 'Sự cố kỹ thuật')");
            mysqli_query($ketnoi, "INSERT IGNORE INTO danh_muc (id, ten_danh_muc, linh_vuc_id) VALUES
                (60, 'Máy móc hỏng hóc', 6),
                (61, 'Hệ thống điện bị lỗi', 6),
                (62, 'Mạng Internet/điện thoại gián đoạn', 6),
                (63, 'Thiết bị an toàn không hoạt động', 6),
                (64, 'Khác', 6)");

            // Lấy ID tài khoản từ session
            $tai_khoan_id = $_SESSION['user_id'];

            $mota = trim($_POST['description'] ?? '');
            $loai = isset($_POST['type']) ? (int)$_POST['type'] : 64;
            $lat = trim($_POST['lat'] ?? '');
            $lon = trim($_POST['lon'] ?? '');
            $diachi = trim($_POST['address'] ?? '');
            if ($diachi === '' && !empty($_POST['address_detail'])) {
                $diachi = trim($_POST['address_detail']);
            }
            $ten = trim($_POST['ten_nguoi_bao_cao'] ?? '');
            $sdt = trim($_POST['so_dien_thoai'] ?? '');
            $noi_dung_khac = !empty($_POST['noi_dung_chi_tiet_khac']) ? trim($_POST['noi_dung_chi_tiet_khac']) : null;

            // Lấy riêng tên Tỉnh và Xã phục vụ thống kê
            $tinh = isset($_POST['tinh_name']) ? trim($_POST['tinh_name']) : '';
            $xa = isset($_POST['xa_name']) ? trim($_POST['xa_name']) : '';

            // Câu lệnh SQL thêm phản ánh kèm tai_khoan_id, tinh, xa
            $sql = "INSERT INTO phan_anh_hien_truong
            (tai_khoan_id, tieu_de, vi_tri, lat, lon, hinh_anh, danh_muc_id, trang_thai, noi_dung_chi_tiet_khac, ten_nguoi_bao_cao, so_dien_thoai, tinh, xa)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'cho_xac_minh', ?, ?, ?, ?, ?)";

            $stmt = $ketnoi->prepare($sql);
            $stmt->bind_param("isssssisssss", $tai_khoan_id, $mota, $diachi, $lat, $lon, $target_file, $loai, $noi_dung_khac, $ten, $sdt, $tinh, $xa);

            if ($stmt->execute()) {
                echo "<script>alert('Gửi phản ánh Sự cố kỹ thuật thành công!'); window.location='demo.php';</script>";
            } else {
                echo "<script>alert('Lỗi CSDL: " . $stmt->error . "');</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('Lỗi upload file!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phản ánh Sự cố kỹ thuật</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #004a99; --bg: #f4f7f6; --text: #1e293b; --accent: #0f766e; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; margin: 0; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 25px; }
        .upload-zone { border: 2px dashed #cbd5e1; border-radius: 16px; padding: 40px; text-align: center; cursor: pointer; transition: 0.3s; }
        .upload-zone:hover { border-color: var(--primary); }
        input, textarea, select { width: 100%; padding: 15px; border: 1px solid #e2e8f0; border-radius: 12px; box-sizing: border-box; }
        .submit-btn { background: var(--primary); color: white; border: none; padding: 18px; width: 100%; border-radius: 12px; cursor: pointer; font-weight: bold; font-size: 1rem; }
        .back-btn-wrapper { margin-bottom: 20px; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #e2e8f0; color: #475569; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 0.9rem; transition: all 0.2s ease; }
        .btn-back:hover { background: #cbd5e1; color: #1e293b; transform: translateX(-5px); }
    </style>
</head>
<body>
<div class="container">
    <h1><i class="fas fa-tools" style="color: var(--accent);"></i> Phản ánh Sự cố kỹ thuật</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="lon" id="lon">
        
        <!-- Các input ẩn chứa tên Tỉnh và Xã truyền sang PHP -->
        <input type="hidden" name="tinh_name" id="tinh_name">
        <input type="hidden" name="xa_name" id="xa_name">

        <div class="back-btn-wrapper">
            <a href="demo.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại trang chủ
            </a>
        </div>

        <div class="form-group">
            <label>Lĩnh vực</label>
            <input type="text" value="Sự cố kỹ thuật" disabled>
            <input type="hidden" name="linh_vuc" value="6">
        </div>

        <div class="form-group">
            <label>Loại sự cố</label>
            <select name="type" id="danh_muc" onchange="checkKhac()" required>
                <option value="60">Máy móc hỏng hóc</option>
                <option value="61">Hệ thống điện bị lỗi</option>
                <option value="62">Mạng Internet/điện thoại gián đoạn</option>
                <option value="63">Thiết bị an toàn không hoạt động</option>
                <option value="64">Khác</option>
            </select>
        </div>

        <div class="form-group" id="div_khac" style="display:none;">
            <label>Vui lòng mô tả cụ thể:</label>
            <textarea name="noi_dung_chi_tiet_khac" placeholder="Nhập nội dung khác..."></textarea>
        </div>

        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="ten_nguoi_bao_cao" required placeholder="Nhập tên của bạn..." value="<?= htmlspecialchars($_SESSION['ho_ten'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="tel" name="so_dien_thoai" required placeholder="Nhập số điện thoại...">
        </div>

        <div class="form-group">
            <label>Hình ảnh/Video</label>
            <div class="upload-zone" onclick="document.getElementById('fileInput').click()">
                <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: var(--primary);"></i>
                <p>Nhấn để chọn ảnh hoặc video</p>
                <input type="file" name="hinh_anh" id="fileInput" style="display: none;" accept="image/*,video/*" required>
            </div>
        </div>

        <div class="form-group">
            <label>Mô tả sự cố</label>
            <textarea name="description" required placeholder="Nhập chi tiết sự cố..."></textarea>
        </div>

        <div class="form-group">
            <label>Tỉnh/Thành phố</label>
            <select id="province" onchange="loadWard()" required>
                <option value="">-- Chọn Tỉnh/Thành --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Xã/Phường</label>
            <select id="ward" required>
                <option value="">-- Chọn Xã/Phường --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Địa chỉ chi tiết</label>
            <input type="text" name="address_detail" placeholder="Ví dụ: số nhà, tên đường, thôn, xã..." required>
        </div>

        <input type="hidden" name="address" id="full_address">

        <button type="submit" name="btn-sucokythuat" class="submit-btn">Gửi phản ánh ngay</button>
    </form>
</div>

<script>
    function checkKhac() {
        var select = document.getElementById("danh_muc");
        var divKhac = document.getElementById("div_khac");
        if (select.options[select.selectedIndex].text.includes("Khác")) {
            divKhac.style.display = "block";
        } else {
            divKhac.style.display = "none";
        }
    }

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            document.getElementById('lat').value = pos.coords.latitude;
            document.getElementById('lon').value = pos.coords.longitude;
        });
    }

    const host = "https://provinces.open-api.vn/api/";

    fetch(host + "?depth=1")
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('province');
            data.forEach(p => select.innerHTML += `<option value="${p.code}">${p.name}</option>`);
        });

    function loadWard() {
        let provinceCode = document.getElementById('province').value;
        let select = document.getElementById('ward');
        if (!provinceCode) {
            select.innerHTML = '<option value="">-- Chọn Xã/Phường --</option>';
            return;
        }

        fetch(host + 'p/' + provinceCode + '?depth=2')
            .then(res => res.json())
            .then(data => {
                select.innerHTML = '<option value="">-- Chọn Xã/Phường --</option>';
                data.districts.forEach(d => {
                    fetch(host + 'd/' + d.code + '?depth=2')
                        .then(res => res.json())
                        .then(dData => {
                            dData.wards.forEach(w => select.innerHTML += `<option value="${w.name}">${w.name}</option>`);
                        });
                });
            });
    }

    document.querySelector('form').addEventListener('submit', function() {
        let provinceSelect = document.getElementById('province');
        let provinceName = provinceSelect.value ? provinceSelect.options[provinceSelect.selectedIndex].text : '';
        let wardName = document.getElementById('ward').value;
        let detail = document.querySelector('input[name="address_detail"]').value.trim();
        
        let fullAddress = [detail, wardName, provinceName].filter(Boolean).join(', ');
        document.getElementById('full_address').value = fullAddress;
        
        // Gán tên Tỉnh và Xã vào input ẩn trước khi submit form
        document.getElementById('tinh_name').value = provinceName;
        document.getElementById('xa_name').value = wardName;
    });
</script>
</body>
</html>