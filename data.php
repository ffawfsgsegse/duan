<?php
include "connect.php";

// 1. Tạo Database
$csdl = "CREATE DATABASE IF NOT EXISTS duan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if(mysqli_query($ketnoi, $csdl)){
    echo "Tạo/Sử dụng CSDL thành công <br>";
    mysqli_select_db($ketnoi, "duan");
}

// 2. Bảng lĩnh vực
$sql = "CREATE TABLE IF NOT EXISTS linh_vuc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_linh_vuc VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

// 3. Bảng danh mục (liên kết với lĩnh vực)
$sql = "CREATE TABLE IF NOT EXISTS danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(255) NOT NULL,
    linh_vuc_id INT,
    FOREIGN KEY (linh_vuc_id) REFERENCES linh_vuc(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

// 4. Bảng người dùng
$sql = "CREATE TABLE IF NOT EXISTS nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    so_cccd VARCHAR(20) NOT NULL UNIQUE,
    ngay_sinh DATE NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    vai_tro ENUM('cong_dan', 'can_bo', 'quan_tri') DEFAULT 'cong_dan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

// 5. Bảng phản ánh hiện trường (Bổ sung đầy đủ các cột)
$sql = "CREATE TABLE IF NOT EXISTS phan_anh_hien_truong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    danh_muc_id INT,
    tieu_de VARCHAR(255) NOT NULL,
    vi_tri TEXT,
    trang_thai ENUM('cho_xac_minh', 'dang_xu_ly', 'da_hoan_thanh') DEFAULT 'cho_xac_minh',
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    hinh_anh VARCHAR(255),
    lat VARCHAR(20),
    lon VARCHAR(20),
    noi_dung_chi_tiet_khac TEXT,
    ten_nguoi_bao_cao VARCHAR(100),
    so_dien_thoai VARCHAR(20),
    ngay_bao_cao DATETIME,
    FOREIGN KEY (danh_muc_id) REFERENCES danh_muc(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

// 6. Bảng thông báo
$sql = "CREATE TABLE IF NOT EXISTS thong_bao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noi_dung TEXT NOT NULL,
    ngay_dang DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

// 7. Bảng thủ tục hành chính
$sql = "CREATE TABLE IF NOT EXISTS thu_tuc_hanh_chinh (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_thu_tuc VARCHAR(255) NOT NULL,
    mo_ta TEXT,
    thoi_gian_xu_ly VARCHAR(100),
    noi_bat BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$ketnoi->query($sql);

echo "Đã khởi tạo xong toàn bộ cấu trúc cơ sở dữ liệu.";
?>