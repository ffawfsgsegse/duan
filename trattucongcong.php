<?php
// 1. Khởi động session để lấy thông tin tài khoản đăng nhập
session_start();
include "connect.php"; // Kết nối CSDL[cite: 3, 7]

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập trước khi gửi phản ánh!'); window.location='login.php';</script>";
    exit();
}

if(isset($_POST['btn-TTCC'])){
    // Cấu hình thư mục lưu file
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
        
        // Lấy tai_khoan_id từ session
        $tai_khoan_id = $_SESSION['user_id'];

        $mota = $_POST['description'];
        $loai = (int)$_POST['type']; 
        $lat = $_POST['lat'];
        $lon = $_POST['lon'];
        $diachi = $_POST['address'];
        $ten = $_POST['ten_nguoi_bao_cao'];
        $sdt = $_POST['so_dien_thoai'];
        
        // Lấy nội dung khác nếu người dùng nhập
        $noi_dung_khac = isset($_POST['noi_dung_chi_tiet_khac']) ? $_POST['noi_dung_chi_tiet_khac'] : NULL;

        // Lấy tên Tỉnh và Xã để phục vụ cho trang thống kê
        $tinh = isset($_POST['tinh_name']) ? $_POST['tinh_name'] : '';
        $xa = isset($_POST['xa_name']) ? $_POST['xa_name'] : '';

        // Câu lệnh SQL thêm phản ánh kèm theo tai_khoan_id, tinh, xa
        $sql = "INSERT INTO phan_anh_hien_truong 
        (tai_khoan_id, tieu_de, vi_tri, lat, lon, hinh_anh, danh_muc_id, trang_thai, noi_dung_chi_tiet_khac, ten_nguoi_bao_cao, so_dien_thoai, tinh, xa) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'cho_xac_minh', ?, ?, ?, ?, ?)";

        $stmt = $ketnoi->prepare($sql);
        $stmt->bind_param("isssssisssss", $tai_khoan_id, $mota, $diachi, $lat, $lon, $target_file, $loai, $noi_dung_khac, $ten, $sdt, $tinh, $xa);

        if($stmt->execute()){
            echo "<script>alert('Gửi phản ánh thành công!'); window.location='demo.php';</script>";
        } else {
            echo "<script>alert('Lỗi CSDL: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Lỗi upload file!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phản ánh Sự cố</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #004a99; --bg: #f4f7f6; --text: #1e293b; --accent: #10b981; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 25px; }
        .upload-zone { border: 2px dashed #cbd5e1; border-radius: 16px; padding: 40px; text-align: center; cursor: pointer; }
        input, textarea, select { width: 100%; padding: 15px; border: 1px solid #e2e8f0; border-radius: 12px; box-sizing: border-box; }
        .submit-btn { background: var(--primary); color: white; border: none; padding: 18px; width: 100%; border-radius: 12px; cursor: pointer; font-weight: bold; }
        .back-btn-wrapper { margin-bottom: 20px; }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #e2e8f0;
            color: #475569;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .btn-back:hover {
            background: #cbd5e1;
            color: #1e293b;
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="back-btn-wrapper">
        <a href="demo.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Quay lại trang chủ
        </a>
    </div>

    <h1><i class="fas fa-shield-alt" style="color: var(--accent);"></i> Trật tự công cộng</h1>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="lon" id="lon">
        
        <!-- Các input ẩn để truyền tên tỉnh và xã xử lý thống kê -->
        <input type="hidden" name="tinh_name" id="tinh_name">
        <input type="hidden" name="xa_name" id="xa_name">

        <div class="form-group">
            <label>Lĩnh vực</label>
            <select name="linh_vuc" id="linh_vuc" disabled>
                <option value="2" selected>Trật tự công cộng</option>
            </select>
            <input type="hidden" name="linh_vuc" value="2">
        </div>

        <div class="form-group">
            <label>Loại sự cố</label>
            <select name="type" id="danh_muc" onchange="checkKhac()" required>
                <option value="">-- Chọn danh mục --</option>
            </select>
        </div>

        <div class="form-group" id="div_khac" style="display:none;">
            <label>Vui lòng mô tả cụ thể:</label>
            <textarea name="noi_dung_chi_tiet_khac" placeholder="Nhập nội dung khác..."></textarea>
        </div>

        <div class="form-group">
            <label>Mô tả sự cố</label>
            <textarea name="description" required placeholder="Nhập chi tiết sự cố..."></textarea>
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
                <p>Nhấn để chọn ảnh</p>
                <input type="file" name="hinh_anh" id="fileInput" style="display: none;" accept="image/*,video/*" required>
            </div>
        </div>
       
        <div class="form-group">
            <label>Tỉnh/Thành phố</label>
            <select id="province" onchange="loadWard()" required>
                <option value="">-- Chọn Tỉnh/Thành --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Phường/Xã</label>
            <select id="ward" required>
                <option value="">-- Chọn Phường/Xã --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Thôn/Số nhà, tên đường</label>
            <input type="text" name="address_detail" placeholder="Ví dụ: Thôn 1, số nhà 123..." required>
        </div>

        <input type="hidden" name="address" id="full_address">

        <button type="submit" name="btn-TTCC" class="submit-btn">Gửi phản ánh ngay</button>
    </form>
</div>

<script>
    // Hàm load danh mục dùng AJAX (truyền id danh mục lĩnh vực phù hợp, ví dụ ID lĩnh vực Trật tự công cộng)
    function loadDanhMuc(linhVucId) {
        fetch('get_danh_muc.php?linh_vuc_id=' + linhVucId)
            .then(response => response.text())
            .then(data => { 
                document.getElementById('danh_muc').innerHTML = data; 
            });
    }

    // Hàm kiểm tra option "Khác"
    function checkKhac() {
        var select = document.getElementById("danh_muc");
        var divKhac = document.getElementById("div_khac");
        if (select.options[select.selectedIndex].text.includes("Khác")) {
            divKhac.style.display = "block";
        } else {
            divKhac.style.display = "none";
        }
    }

    // Tự động load danh mục khi trang vừa mở (truyền ID lĩnh vực Trật tự công cộng tương ứng trong CSDL của bạn, ví dụ: 2)
    window.onload = function() {
        loadDanhMuc(2); 
    };

    // Lấy tọa độ GPS
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            document.getElementById('lat').value = pos.coords.latitude;
            document.getElementById('lon').value = pos.coords.longitude;
        });
    }
    
    const host = "https://provinces.open-api.vn/api/";

    // 1. Tải danh sách Tỉnh/Thành
    fetch(host + "?depth=1")
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('province');
            data.forEach(p => select.innerHTML += `<option value="${p.code}">${p.name}</option>`);
        });

    // 2. Tải Phường/Xã trực tiếp từ Tỉnh
    function loadWard() {
        let provinceCode = document.getElementById('province').value;
        fetch(host + "p/" + provinceCode + "?depth=2")
            .then(res => res.json())
            .then(data => {
                let select = document.getElementById('ward');
                select.innerHTML = '<option value="">-- Chọn Phường/Xã --</option>';
                data.districts.forEach(d => {
                    fetch(host + "d/" + d.code + "?depth=2")
                        .then(res => res.json())
                        .then(dData => {
                            dData.wards.forEach(w => select.innerHTML += `<option value="${w.name}">${w.name}</option>`);
                        });
                });
            });
    }

    // 3. Gộp địa chỉ đầy đủ và gán tên tỉnh/xã vào input ẩn trước khi submit
    document.querySelector('form').addEventListener('submit', function() {
        let provinceSelect = document.getElementById('province');
        let pName = provinceSelect.options[provinceSelect.selectedIndex].text;
        let wName = document.getElementById('ward').value;
        let detail = document.querySelector('input[name="address_detail"]').value;
        
        document.getElementById('full_address').value = detail + ", " + wName + ", " + pName;
        document.getElementById('tinh_name').value = pName;
        document.getElementById('xa_name').value = wName;
    });
</script>
</body>
</html>