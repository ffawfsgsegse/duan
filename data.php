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

// 4. Bảng tài khoản / người dùng (Đã gộp chung, khớp với form đăng ký & đăng nhập)
$sql_tai_khoan = "CREATE TABLE IF NOT EXISTS `tai_khoan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE, -- Dùng lưu Số CCCD / Định danh
  `password` VARCHAR(255) NOT NULL,      -- Mật khẩu tài khoản
  `ho_ten` VARCHAR(100) NOT NULL,        -- Họ và tên theo CCCD
  `ngay_sinh` DATE DEFAULT NULL,         -- Ngày sinh (khớp form đăng ký)
  `email` VARCHAR(100) DEFAULT NULL,     -- Địa chỉ Email
  `so_dien_thoai` VARCHAR(15),           -- Số điện thoại liên lạc
  `vai_tro` ENUM('dan', 'canbo', 'admin') DEFAULT 'dan', -- Phân quyền hệ thống
  `ngay_tao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($ketnoi->query($sql_tai_khoan) === TRUE) {
    echo "Đã tạo bảng `tai_khoan` thành công.<br>";
} else {
    echo "Lỗi tạo bảng tai_khoan: " . $ketnoi->error . "<br>";
}

// 5. Bảng phản ánh hiện trường (Bổ sung đầy đủ các cột và thông tin phân công cán bộ)
$sql = "CREATE TABLE IF NOT EXISTS phan_anh_hien_truong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    danh_muc_id INT,
    tieu_de VARCHAR(255) NOT NULL,
    vi_tri TEXT,
    trang_thai ENUM('cho_xac_minh', 'dang_xu_ly', 'da_hoan_thanh') DEFAULT 'cho_xac_minh',
    trang_thai_xy_ly VARCHAR(50) DEFAULT 'cho_tiep_nhan',
    can_bo_phu_trach_id INT DEFAULT NULL,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    hinh_anh VARCHAR(255),
    lat VARCHAR(20),
    lon VARCHAR(20),
    noi_dung_chi_tiet_khac TEXT,
    ten_nguoi_bao_cao VARCHAR(100),
    so_dien_thoai VARCHAR(20),
    ngay_bao_cao DATETIME,
    FOREIGN KEY (danh_muc_id) REFERENCES danh_muc(id),
    FOREIGN KEY (can_bo_phu_trach_id) REFERENCES tai_khoan(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($ketnoi->query($sql) === TRUE) {
    echo "Đã tạo/cập nhật bảng `phan_anh_hien_truong` thành công.<br>";
} else {
    echo "Lỗi tạo bảng phan_anh_hien_truong: " . $ketnoi->error . "<br>";
}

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

echo "<br><b>Đã khởi tạo xong toàn bộ cấu trúc cơ sở dữ liệu hoàn chỉnh!</b>";

// thêm 
$sql = "ALTER TABLE `tai_khoan` 
        ADD COLUMN IF NOT EXISTS `ngay_sinh` DATE DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) DEFAULT NULL;";

if ($ketnoi->query($sql) === TRUE) {
    echo "Cập nhật cấu trúc bảng `tai_khoan` thành công!";
} else {
    echo "Lỗi khi cập nhật bảng: " . $ketnoi->error;
}



// Câu lệnh SQL thêm cột tai_khoan_id kiểu INT vào sau cột id (hoặc để mặc định ở cuối bảng)
$sql = "ALTER TABLE  phan_anh_hien_truong ADD COLUMN IF NOT EXISTS tai_khoan_id INT(11) NULL AFTER id";

if ($ketnoi->query($sql) === TRUE) {
    echo "Thêm cột 'tai_khoan_id' thành công!";
} else {
    echo "Lỗi khi thêm cột: " . $ketnoi->error;
}

// Câu lệnh SQL
$sql = "ALTER TABLE phan_anh_hien_truong 
        ADD  COLUMN IF NOT EXISTS tinh VARCHAR(100) NULL,
        ADD  COLUMN IF NOT EXISTS xa VARCHAR(100) NULL;";

if ($ketnoi->query($sql) === TRUE) {
    echo "<p style='color: green;'>Thêm cột thành công!</p>";
} else {
    echo "<p style='color: red;'>Lỗi: " . $ketnoi->error . "</p>";
}

// 8. Bảng video tuyên truyền
$sql = "CREATE TABLE IF NOT EXISTS video_tuyen_truyen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    duong_dan_file VARCHAR(255) NOT NULL,
    ngay_dang TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($ketnoi->query($sql) === TRUE) {
    echo "Đã tạo/cập nhật bảng `video_tuyen_truyen` thành công.<br>";
} else {
    echo "Lỗi tạo bảng video_tuyen_truyen: " . $ketnoi->error . "<br>";
}





?>