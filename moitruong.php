<?php
session_start(); // Bắt buộc phải có để lấy ID người dùng đang đăng nhập
include "connect.php"; 

if(isset($_POST['btn-moitruong'])){
    // Cấu hình thư mục lưu file
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
        
        // 1. Lấy ID tài khoản đang đăng nhập (để hiện bên trang Phản ánh của tôi)
        $tai_khoan_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

        $mota = $_POST['description'];
        $loai = (int)$_POST['type']; 
        $lat = $_POST['lat'];
        $lon = $_POST['lon'];
        $diachi = $_POST['address'];
        $ten = $_POST['ten_nguoi_bao_cao'];
        $sdt = $_POST['so_dien_thoai'];
        
        // 2. Lấy tên Tỉnh và Xã được truyền từ form ẩn bên dưới
        $tinh = $_POST['tinh_name'] ?? '';
        $xa = $_POST['xa_name'] ?? '';

        // Lấy nội dung khác nếu người dùng nhập
        $noi_dung_khac = isset($_POST['noi_dung_chi_tiet_khac']) ? $_POST['noi_dung_chi_tiet_khac'] : NULL;

        // 3. Cập nhật câu lệnh SQL thêm tai_khoan_id, tinh, xa vào CSDL
        $sql = "INSERT INTO phan_anh_hien_truong 
        (tai_khoan_id, tieu_de, vi_tri, lat, lon, hinh_anh, danh_muc_id, trang_thai, noi_dung_chi_tiet_khac, ten_nguoi_bao_cao, so_dien_thoai, tinh, xa) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'cho_xac_minh', ?, ?, ?, ?, ?)";

        $stmt = $ketnoi->prepare($sql);
        // Kiểu dữ liệu tương ứng: i (int), s (string) -> tổng 13 tham số: issssssssssss
        $stmt->bind_param("isssssssssss", $tai_khoan_id, $mota, $diachi, $lat, $lon, $target_file, $loai, $noi_dung_khac, $ten, $sdt, $tinh, $xa);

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
        input, textarea, select { width: 100%; padding: 15px; border: 1px solid #e2e8f0; border-radius: 12px; }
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
    <h1><i class="fas fa-leaf" style="color: var(--accent);"></i> Phản ánh hiện trường</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="lon" id="lon">
        
        <!-- Bổ sung 2 input ẩn để truyền tên Tỉnh và Xã lên PHP -->
        <input type="hidden" name="tinh_name" id="tinh_name">
        <input type="hidden" name="xa_name" id="xa_name">

        <div class="back-btn-wrapper">
            <a href="demo.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại trang chủ
            </a>
        </div>

        <div class="form-group">
            <label>Lĩnh vực</label>
            <select name="linh_vuc" id="linh_vuc" onchange="loadDanhMuc(this.value)" disabled>
                <option value="1" selected>Môi trường</option>
            </select>
            <input type="hidden" name="linh_vuc" value="1">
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
            <label>Họ và tên</label>
            <input type="text" name="ten_nguoi_bao_cao" required placeholder="Nhập tên của bạn...">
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

        <button type="submit" name="btn-moitruong" class="submit-btn">Gửi phản ánh ngay</button>
    </form>
</div>

<script>
    // Hàm load danh mục dùng AJAX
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

    // Tự động load khi trang vừa mở
    window.onload = function() {
        loadDanhMuc(1); 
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

    // 3. Xử lý gán tên Tỉnh, Xã vào input ẩn và gộp địa chỉ trước khi submit
    document.querySelector('form').addEventListener('submit', function() {
        let provinceSelect = document.getElementById('province');
        let pName = provinceSelect.options[provinceSelect.selectedIndex].text;
        
        let wardSelect = document.getElementById('ward');
        let wName = wardSelect.value;
        
        let detail = document.querySelector('input[name="address_detail"]').value;
        
        // Gán tên Tỉnh và Xã vào input ẩn để PHP nhận dạng lưu vào database
        document.getElementById('tinh_name').value = pName;
        document.getElementById('xa_name').value = wName;
        
        // Gộp địa chỉ đầy đủ
        document.getElementById('full_address').value = detail + ", " + wName + ", " + pName;
    });
</script>
</body>
</html>