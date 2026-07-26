<?php
session_start();
include "connect.php"; // Nhúng kết nối cơ sở dữ liệu[cite: 13, 19]

// 1. KIỂM TRA ĐĂNG NHẬP: Bắt buộc phải đăng nhập mới được vào trang[cite: 19]
if (!isset($_SESSION['vai_tro'])) {
    echo "<script>alert('Vui lòng đăng nhập để tiếp tục!'); window.location='login.php';</script>";
    exit();
}

$vai_tro = $_SESSION['vai_tro'];
$ho_ten = $_SESSION['ho_ten'] ?? 'Người dùng';

// 2. PHÂN QUYỀN: Cho phép 'congdan', 'canbo', hoặc 'admin' truy cập chung file này[cite: 19]
if ($vai_tro != 'dan' && $vai_tro != 'canbo' && $vai_tro != 'admin') {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location='login.php';</script>";
    exit();
}

// Biến kiểm tra quyền cán bộ/admin[cite: 19]
$is_canbo_or_admin = ($vai_tro == 'canbo' || $vai_tro == 'admin');

// 3. TRUY VẤN DỮ LIỆU TỪ BẢNG phan_anh_hien_truong
$sql_pa = "SELECT p.*, d.ten_danh_muc, l.ten_linh_vuc 
           FROM phan_anh_hien_truong p 
           LEFT JOIN danh_muc d ON p.danh_muc_id = d.id 
           LEFT JOIN linh_vuc l ON d.linh_vuc_id = l.id 
           WHERE p.trang_thai = 'cho_xac_minh'
           ORDER BY p.id DESC LIMIT 3"; // Lấy ra 4 phản ánh mới nhất hiển thị trang chủ
$result_pa = $ketnoi->query($sql_pa);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Dịch vụ công Thông minh</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #004a99; --secondary: #0066cc; --bg: #f8fafc; --text: #1e293b; --white: #ffffff; }
        
        body { font-family: 'Inter', -apple-system, sans-serif; background: var(--bg); color: var(--text); margin: 0; line-height: 1.6; }
        .main-wrapper { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        /* Card Tìm kiếm */
        .search-main-card {
            background: var(--white); border-radius: 28px; padding: 50px; display: flex; gap: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06); align-items: center; border: 1px solid #f1f5f9;
        }
        .search-input-group { 
            display: flex; background: #f1f5f9; border-radius: 16px; padding: 10px; margin-top: 30px;
            border: 2px solid transparent; transition: 0.3s;
        }
        .search-input-group:focus-within { border-color: var(--primary); background: white; }
        .search-input-group input { flex: 1; border: none; background: transparent; padding: 15px; outline: none; font-size: 16px; }
        .search-btn { background: var(--primary); color: white; border: none; padding: 15px 30px; border-radius: 12px; font-weight: 600; cursor: pointer; }

        /* Filter bar chuyên nghiệp */
        .filter-bar { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; margin: 50px 0 30px; }
        .filter-btn { 
            padding: 12px 24px; border: 1px solid #e2e8f0; border-radius: 14px; background: white; 
            cursor: pointer; font-weight: 500; transition: 0.3s; text-decoration: none; color: var(--text);
        }
        .filter-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }

        /* Grid */
        .container-reflect { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; }
        .card { 
            background: white; padding: 25px; border-radius: 20px; border-left: 6px solid var(--primary);
            box-shadow: 0 10px 15px rgba(0,0,0,0.03); transition: 0.3s;
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px rgba(0,0,0,0.1); }

        /* Dashboard Grid */
        .dashboard-grid { display: grid; grid-template-columns: 1fr 350px; gap: 30px; margin-top: 50px; }
        .news-card { background: white; padding: 30px; border-radius: 24px; box-shadow: 0 10px 15px rgba(0,0,0,0.03); }
        .news-item { display: flex; gap: 20px; align-items: start; margin-top: 25px; }
        .widget { padding: 30px; border-radius: 24px; color: white; display: flex; flex-direction: column; justify-content: space-between; min-height: 150px; }
        .ai-widget { background: linear-gradient(135deg, var(--primary), #002d5e); }
        .btn-widget { background: rgba(255,255,255,0.2); border: none; padding: 12px; border-radius: 12px; color: white; cursor: pointer; font-weight: 600; margin-top: 15px; backdrop-filter: blur(5px); }

        /* Modal Styles */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 30px; border-radius: 24px; width: 500px; max-height: 80vh; overflow-y: auto; text-align: center; position: relative; }
    
        /* Giao diện bản tin phong cách báo chí */
.news-feed-container { display: flex; flex-direction: column; gap: 20px; margin-top: 15px; }
.news-feed-item { display: flex; gap: 15px; align-items: flex-start; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; }
.news-feed-item:last-child { border-bottom: none; padding-bottom: 0; }

/* Khối ngày tháng hình vuông bên trái */
.news-date-box {
    background: #f1f5f9;
    color: #1e293b;
    padding: 8px 12px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    min-width: 45px;
    line-height: 1.2;
}
.news-date-day { font-size: 1.1rem; display: block; }
.news-date-month { font-size: 0.75rem; color: #64748b; text-transform: uppercase; display: block; }

/* Phần nội dung tin tức bên phải */
.news-content-box h4 { margin: 0 0 4px 0; font-size: 0.95rem; color: #0f172a; transition: color 0.2s; cursor: pointer; }
.news-content-box h4:hover { color: var(--primary); }
.news-content-box p { margin: 0; font-size: 0.85rem; color: #64748b; line-height: 1.4; }
    
    /* Chia bố cục thành 2 cột: Cột trái (Thông báo), Cột phải (Bài báo) */
.dashboard-main-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: start;
}

/* Giao diện khung bài báo bên phải */
.featured-news-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.featured-news-card h2.news-title {
    font-size: 1.35rem;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 15px;
    font-weight: 700;
}

.featured-news-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}

.featured-news-card .news-meta {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 12px;
}

.featured-news-card .news-desc {
    font-size: 0.92rem;
    color: #334155;
    line-height: 1.6;
    margin-bottom: 15px;
}

.sub-news-list {
    list-style: none;
    padding: 0;
    margin: 0;
    border-top: 1px solid #f1f5f9;
    padding-top: 12px;
}

.sub-news-list li {
    position: relative;
    padding-left: 15px;
    margin-bottom: 10px;
    font-size: 0.88rem;
    color: #1e293b;
    line-height: 1.4;
    cursor: pointer;
}

.sub-news-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 6px;
    width: 6px;
    height: 6px;
    background: #dc2626; /* Chấm vuông/đỏ giống mẫu */
}

.sub-news-list li:hover {
    color: #2563eb;
}

/* Responsive khi màn hình nhỏ */
@media (max-width: 1024px) {
    .dashboard-main-layout {
        grid-template-columns: 1fr;
    }
} 
/* Bố cục 2 cột chính */
.dashboard-main-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: stretch; /* Giúp 2 cột tự động cao bằng nhau */
    max-width: 1400px;
    margin: 0 auto;
}

/* Chung cho các khung card */
.news-card, .featured-news-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
}

/* --- CỘT TRÁI: TỰ ĐỘNG GIÃN ĐẦY KHUNG --- */
.news-feed-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    /* Không dùng chiều cao cố định nữa để khung tự động kéo dài cân đối */
}

.news-feed-item {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    padding-bottom: 15px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: opacity 0.2s;
}
.news-feed-item:hover { opacity: 0.8; }
.news-feed-item:last-child { border-bottom: none; padding-bottom: 0; }

.news-date-box {
    background: #f1f5f9;
    color: #1e293b;
    padding: 8px 12px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    min-width: 45px;
    line-height: 1.2;
}
.news-date-day { font-size: 1.1rem; display: block; }
.news-date-month { font-size: 0.75rem; color: #64748b; text-transform: uppercase; display: block; }

.news-content-box h4 { margin: 0 0 4px 0; font-size: 0.95rem; color: #0f172a; }
.news-content-box p { margin: 0; font-size: 0.85rem; color: #64748b; line-height: 1.4; }

/* --- CỘT PHẢI: BÀI BÁO NỔI BẬT --- */
.featured-news-card h2.news-title {
    font-size: 1.35rem;
    color: #0f172a;
    line-height: 1.4;
    margin-bottom: 15px;
    font-weight: 700;
}
.featured-news-img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}
.featured-news-card .news-meta {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 10px;
}
.featured-news-card .news-desc {
    font-size: 0.9rem;
    color: #334155;
    line-height: 1.5;
    margin-bottom: 15px;
}
.sub-news-list {
    list-style: none;
    padding: 0;
    margin: 0;
    border-top: 1px solid #f1f5f9;
    padding-top: 12px;
    margin-top: auto;
}
.sub-news-list li {
    position: relative;
    padding-left: 15px;
    margin-bottom: 10px;
    font-size: 0.85rem;
    color: #1e293b;
    line-height: 1.4;
    cursor: pointer;
}
.sub-news-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 6px;
    width: 6px;
    height: 6px;
    background: #dc2626;
}
.sub-news-list li:hover { color: #2563eb; }

@media (max-width: 1024px) {
    .dashboard-main-layout { grid-template-columns: 1fr; }
}
    </style>
</head>
<body>

<nav style="background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
    <div style="font-weight: bold; color: var(--primary);">
        Xin chào, <?= $is_canbo_or_admin ? 'Cán bộ/Quản trị viên' : 'Công dân'; ?>: <?= htmlspecialchars($ho_ten); ?>
    </div>
    <div>
        <?php if ($is_canbo_or_admin): ?>
            <!-- Nút chỉ dành cho cán bộ[cite: 19] -->
            <a href="quanly_phananh.php" style="background: #e11d48; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px;">
                <i class="fas fa-tasks"></i> Quản lý phản ánh
            </a>
            <a href="thongke.php" style="background: #10b981; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px;">
                <i class="fas fa-chart-pie"></i> Thống kê báo cáo
            </a>
        <?php else: ?>
            <!-- Nút bổ sung dành riêng cho Công dân xem các phản ánh của mình[cite: 19] -->
            <a href="phananhcuatoi.php" style="background: #0284c7; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px;">
                <i class="fas fa-user-clock"></i> Phản ánh của tôi
            </a>
        <?php endif; ?>

        <a href="logout.php" style="background: #64748b; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-sign-out-alt"></i> Đăng xuất
        </a>
    </div>
</nav>

<div class="main-wrapper">
    <!-- Thay thế phần <section class="search-main-card"> cũ bằng đoạn này -->
<section class="search-main-card" style="position: relative; overflow: visible;">
    <div class="left-side" style="flex: 1;">
        <div style="color: var(--primary); font-weight: 700; margin-bottom: 10px;">
            <i class="fas fa-shield-halved"></i> DỊCH VỤ CÔNG QUỐC GIA - <?= $is_canbo_or_admin ? 'KHU VỰC CÁN BỘ' : 'KHU VỰC CÔNG DÂN'; ?>
        </div>
        <h1>Tra cứu thủ tục nhanh chóng và chính xác</h1>
        <div class="search-input-group" style="position: relative;">
            <i class="fas fa-search" style="padding: 18px; color: #94a3b8;"></i>
            <input type="text" id="globalSearchInput" placeholder="Bạn cần hỗ trợ thủ tục, phản ánh hoặc dịch vụ nào?" oninput="handleGlobalSearch(this.value)">
            <button class="search-btn" onclick="handleGlobalSearch(document.getElementById('globalSearchInput').value)">Tra cứu</button>
            
            <!-- KHUNG HIỂN THỊ KẾT QUẢ TÌM KIẾM NHANH -->
            <div id="searchSuggestionsBox" style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); margin-top: 10px; z-index: 1000; max-height: 350px; overflow-y: auto; padding: 15px; border: 1px solid #e2e8f0;"></div>
        </div>
    </div>
    <div class="right-side" style="background: #f0fdf4; border-radius: 20px; padding: 25px; border: 1px solid #dcfce7; min-width: 250px;">
        <p style="color: #166534; font-weight: 600;">Gợi ý hôm nay</p>
        <h3>Thủ tục hành chính</h3>
        <p style="font-size: 0.9rem;">Danh mục các thủ tục phổ biến.</p>
        <button onclick="openModal()" style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: #bbf7d0; color: #166534; font-weight: 600; cursor: pointer;">Xem chi tiết</button>
    </div>
</section>

    <h2 style="text-align: center; margin-top: 40px;">Tiếp nhận phản ánh hiện trường</h2>
    <div class="filter-bar">
    <a href="moitruong.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-leaf"></i> Môi trường</a>
    <a href="trattucongcong.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-shield-alt"></i> Trật tự công cộng</a>
    <a href="ansinhxahoi.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-hands-helping"></i> An sinh xã hội</a>
    <a href="pccc&cuunan.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-fire-extinguisher"></i> PCCC & Cứu nạn</a>
    <a href="antoanhatang.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-hard-hat"></i> An toàn hạ tầng</a>
    <a href="trattudothi.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-city"></i> Trật tự đô thị</a>
    <a href="sucokythuat.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-tools"></i> Sự cố kỹ thuật</a>
    <a href="yte_antoantp.php?linh_vuc_id=1" class="filter-btn"><i class="fas fa-hospital"></i> Y tế / An toàn TP</a>        
    </div>

        <!-- HIỂN THỊ DANH SÁCH PHẢN ÁNH TỪ CƠ SỞ DỮ LIỆU -->
        <main class="container-reflect">
        <?php if ($result_pa && $result_pa->num_rows > 0): ?>
            <?php while ($row = $result_pa->fetch_assoc()): ?>
                <div class="card">
                    <h3><i class="fas fa-bullhorn" style="color: var(--primary);"></i> <?= htmlspecialchars($row['tieu_de']); ?></h3>
                    <p><i class="fas fa-map-marker-alt" style="color: #ef4444;"></i> Vị trí: <?= htmlspecialchars($row['vi_tri']); ?></p>
                    
                    <?php 
                        $trang_thai = $row['trang_thai'] ?? 'cho_xac_minh';
                        if ($trang_thai == 'dang_xuly') {
                            $ten_tt = 'Đang xử lý'; $mau_tt = '#0284c7';
                        } elseif ($trang_thai == 'da_hoan_thanh') {
                            $ten_tt = 'Đã hoàn thành'; $mau_tt = '#10b981';
                        } else {
                            $ten_tt = 'Chờ xác minh'; $mau_tt = '#f59e0b';
                        }
                    ?>

                    <!-- KHUNG CẬP NHẬT TRẠNG THÁI (DÀNH CHO CÁN BỘ/ADMIN) HOẶC XEM TRẠNG THÁI -->
                    <?php if ($is_canbo_or_admin): ?>
                    <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px;">
                        <form action="quanly_phananh.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                            <input type="hidden" name="id_phan_anh" value="<?= $row['id']; ?>">
                            <select name="trang_thai_moi" style="padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; flex: 1;">
                                <option value="cho_xac_minh" <?= ($trang_thai == 'cho_xac_minh') ? 'selected' : ''; ?>>Chờ xác minh</option>
                                <option value="dang_xuly" <?= ($trang_thai == 'dang_xuly') ? 'selected' : ''; ?>>Đang xử lý</option>
                                <option value="da_hoan_thanh" <?= ($trang_thai == 'da_hoan_thanh') ? 'selected' : ''; ?>>Đã hoàn thành</option>
                            </select>
                            <button type="submit" name="cap_nhat_trang_thai" style="background: #2563eb; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">Cập nhật</button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px; font-size: 0.9rem; color: #64748b;">
                        Trạng thái: <strong style="color: <?= $mau_tt; ?>;"><?= $ten_tt; ?></strong> (Công dân xem)
                    </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 30px; background: white; border-radius: 16px;">
                <p style="color: #64748b; margin: 0;">Chưa có phản ánh hiện trường nào trong cơ sở dữ liệu.</p>
            </div>
        <?php endif; ?>
    </main>

    <div class="dashboard-grid">
    <div class="news-card">
        <h2><i class="fas fa-bell" style="color: #f59e0b;"></i> Thông báo hệ thống</h2>
        
        <div class="news-feed-container" style="max-height: 450px; overflow-y: auto; padding-right: 5px;">
            <!-- Thông báo 1 -->
            <div class="news-feed-item" style="cursor: pointer;" onclick="window.open('https://vnexpress.net', '_blank')">
                <div class="news-date-box"><span class="news-date-day">15</span><span class="news-date-month">Th12</span></div>
                <div class="news-content-box">
                    <h4>Cập nhật quy định thường trú mới nhất</h4>
                    <p>Quy trình thực hiện được rút gọn qua hệ thống dịch vụ công quốc gia.</p>
                </div>
            </div>

            <!-- Thông báo 2 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">20</span><span class="news-date-month">Th07</span></div>
                <div class="news-content-box">
                    <h4>Triển khai tiếp nhận phản ánh hiện trường 24/7</h4>
                    <p>Nâng cấp hệ thống tiếp nhận ý kiến đóng góp và phản ánh của người dân trực tuyến.</p>
                </div>
            </div>

            <!-- Thông báo 3 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">12</span><span class="news-date-month">Th06</span></div>
                <div class="news-content-box">
                    <h4>Hướng dẫn tích hợp căn cước công dân gắn chip</h4>
                    <p>Tích hợp các loại giấy tờ tùy thân trực tiếp lên ứng dụng định danh quốc gia.</p>
                </div>
            </div>

            <!-- Thông báo 4 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">05</span><span class="news-date-month">Th05</span></div>
                <div class="news-content-box">
                    <h4>Ra mắt tính năng sổ sức khỏe điện tử toàn quốc</h4>
                    <p>Người dân có thể tra cứu lịch sử khám chữa bệnh và đơn thuốc trực tuyến.</p>
                </div>
            </div>

            <!-- Thông báo 5 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">28</span><span class="news-date-month">Th04</span></div>
                <div class="news-content-box">
                    <h4>Thay đổi mức thu phí các dịch vụ đăng ký xe</h4>
                    <p>Cập nhật biểu phí mới áp dụng từ tháng tới đối với ô tô và xe máy.</p>
                </div>
            </div>

            <!-- Thông báo 6 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">14</span><span class="news-date-month">Th03</span></div>
                <div class="news-content-box">
                    <h4>Triển khai cấp phiếu lý lịch tư pháp qua VNeID</h4>
                    <p>Tiết kiệm thời gian đi lại, người dân có thể nộp hồ sơ trực tuyến hoàn toàn.</p>
                </div>
            </div>

            <!-- Thông báo 7 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">02</span><span class="news-date-month">Th02</span></div>
                <div class="news-content-box">
                    <h4>Thông báo lịch nghỉ Tết Nguyên Đán dịch vụ công</h4>
                    <p>Các cơ quan hành chính nhà nước tạm nghỉ và tiếp nhận lại sau kỳ nghỉ lễ.</p>
                </div>
            </div>

            <!-- Thông báo 8 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">19</span><span class="news-date-month">Th01</span></div>
                <div class="news-content-box">
                    <h4>Bảo trì hệ thống mạng lưới định danh điện tử</h4>
                    <p>Hệ thống sẽ tạm ngưng từ 0h đến 03h sáng để nâng cấp máy chủ bảo mật.</p>
                </div>
            </div>

            <!-- Thông báo 9 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">10</span><span class="news-date-month">Th11</span></div>
                <div class="news-content-box">
                    <h4>Kế hoạch chuyển đổi số và xác thực tài khoản cấp 2</h4>
                    <p>Khuyến cáo người dân hoàn thiện thông tin sinh trắc học trước thời hạn.</p>
                </div>
            </div>

            <!-- Thông báo 10 -->
            <div class="news-feed-item">
                <div class="news-date-box"><span class="news-date-day">25</span><span class="news-date-month">Th10</span></div>
                <div class="news-content-box">
                    <h4>Hướng dẫn thanh toán trực tuyến lệ phí hành chính</h4>
                    <p>Hỗ trợ đa dạng các cổng thanh toán qua ví điện tử và tài khoản ngân hàng liên kết.</p>
                </div>
                </div>
            </div>
            
        </div>
        <div class="featured-news-card">
        <h2 class="news-title">Phó Thủ tướng Thường trực nghe báo cáo, đôn đốc tiến độ tuyến đường kết nối sân bay Gia Bình – Hà Nội</h2>
        
        <img src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=800&q=80" alt="Họp chính phủ" class="featured-news-img">
        
        <div class="news-meta">
            <i class="far fa-clock"></i> Chiều 23/7, Ủy viên Bộ Chính trị, Phó Thủ tướng Thường trực Phạm Gia Túc chủ trì cuộc họp...
        </div>
        
        <p class="news-desc">
            Cuộc họp tập trung tháo gỡ các vướng mắc về mặt bằng, đẩy nhanh tiến độ triển khai thi công dự án đầu tư xây dựng tuyến đường quan trọng kết nối giao thông vùng thủ đô.
        </p>

        <!-- Danh sách tin tức liên quan bên dưới bài báo -->
        <ul class="sub-news-list">
            <li onclick="window.open('#', '_blank')">Thủ tướng: Kiến nghị của doanh nghiệp phải được xử lý đến cùng và triệt để</li>
            <li onclick="window.open('#', '_blank')">TỔNG THUẬT: Hội nghị Thường trực Chính phủ với cộng đồng doanh nghiệp</li>
            <li onclick="window.open('#', '_blank')">Tổng Bí thư, Chủ tịch nước Tô Lâm gặp mặt cựu cán bộ công chức</li>
            <li onclick="window.open('#', '_blank')">Phó Thủ tướng Thường trực Chính phủ Phạm Gia Túc làm việc với doanh nghiệp Hoa Kỳ</li>
        </ul>
    </div>
        </div>
    </div>

<!-- Modal -->
<!-- Modal -->
<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <span onclick="closeModal()" style="position:absolute; top:15px; right:20px; cursor:pointer; font-size:24px; color:#64748b;">&times;</span>
        <h2>Thủ tục hành chính</h2>
        <div id="services-container" style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-top:20px;"></div>
        <button onclick="closeModal()" style="margin-top:25px; width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:12px; font-weight:600; cursor:pointer;">Đóng</button>
    </div>
</div>

           <?php
// Truy vấn lấy ra 4 video mới nhất
$sql_video = "SELECT * FROM video_tuyen_truyen ORDER BY id DESC LIMIT 4";
$result_video = $ketnoi->query($sql_video);
?>

<!-- KHUNG THƯ VIỆN VIDEO TUYÊN TRUYỀN (ĐỘNG TỪ CSDL) -->
<div class="news-card" style="margin-top: 30px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;"><i class="fas fa-photo-film" style="color: #2563eb;"></i> Thư viện Video Tuyên truyền</h2>
        
        <?php if ($is_canbo_or_admin): ?>
            <a href="upload_video.php" style="background: #10b981; color: white; text-decoration: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-upload"></i> Đăng video mới
            </a>
        <?php endif; ?>
    </div>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
        <?php if ($result_video && $result_video->num_rows > 0): ?>
            <?php while ($v_row = $result_video->fetch_assoc()): ?>
                <div style="background: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; display: flex; flex-direction: column;">
                    <video controls style="width: 100%; height: 130px; object-fit: cover; background: #000;">
                        <source src="<?= htmlspecialchars($v_row['duong_dan_file']); ?>" type="video/mp4">
                        Trình duyệt không hỗ trợ.
                    </video>
                    <div style="padding: 12px; display: flex; flex-direction: column; flex: 1; justify-content: space-between;">
                        <h4 style="margin: 0 0 6px 0; font-size: 0.85rem; color: #0f172a; line-height: 1.3;"><?= htmlspecialchars($v_row['tieu_de']); ?></h4>
                        <span style="font-size: 0.7rem; color: #64748b;"><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($v_row['ngay_dang'])); ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; color: #64748b; padding: 20px;">
                Chưa có video tuyên truyền nào được đăng tải.
            </div>
        <?php endif; ?>
    </div>
</div>
            

            <!-- PHẦN CHÍNH PHỦ VỚI CÔNG DÂN & DOANH NGHIỆP -->
<div style="max-width: 1200px; margin: 40px auto 20px auto; padding: 0 15px; font-family: Arial, sans-serif;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        
        <!-- CỘT 1: CHÍNH PHỦ VỚI CÔNG DÂN -->
        <div style="border-top: 3px solid #b91c1c; padding-top: 15px;">
            <h3 style="color: #0f172a; font-size: 1.05rem; font-weight: bold; text-transform: uppercase; margin-top: 0; margin-bottom: 15px;">
                Chính phủ với công dân
            </h3>
            
            <!-- Tin chính kèm ảnh -->
            <div style="display: flex; gap: 15px; margin-bottom: 15px; align-items: flex-start;">
                <img src="https://via.placeholder.com/130x85" alt="Ảnh tin tức" style="width: 130px; height: 85px; object-fit: cover; border-radius: 4px; flex-shrink: 0;">
                <div>
                    <h4 style="margin: 0 0 6px 0; font-size: 0.9rem; line-height: 1.3;">
                        <a href="#" style="color: #0f172a; text-decoration: none; font-weight: bold;">Căn cứ xác định địa bàn miền núi để hưởng phụ cấp ưu đãi giáo viên</a>
                    </h4>
                    <p style="margin: 0; font-size: 0.75rem; color: #475569; line-height: 1.4;">(Chinhphu.vn) - Theo phản ánh của bà Nguyễn Thúy Linh, chế độ phụ cấp ưu đãi cho giáo viên hiện nay...</p>
                </div>
            </div>

            <!-- Danh sách tin phụ -->
            <div style="border-top: 1px solid #e2e8f0; padding-top: 8px;">
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 8px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">12:06</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Tính thời hạn khi bổ nhiệm sau sáp nhập đơn vị</a>
                </div>
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 8px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">11:05</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Xác định dự án có nguy cơ tác động xấu đến môi trường</a>
                </div>
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 12px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">10:04</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Làm đại lý bán hàng cho doanh nghiệp nước ngoài, tính thuế thế nào?</a>
                </div>
            </div>

            <!-- Nút gửi phản ánh -->
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" style="background-color: #dc2626; color: #ffffff; padding: 8px 24px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                    Gửi phản ánh, kiến nghị <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                </a>
            </div>
        </div>

        <!-- CỘT 2: CHÍNH PHỦ VỚI DOANH NGHIỆP -->
        <div style="border-top: 3px solid #b91c1c; padding-top: 15px;">
            <h3 style="color: #0f172a; font-size: 1.05rem; font-weight: bold; text-transform: uppercase; margin-top: 0; margin-bottom: 15px;">
                Chính phủ với doanh nghiệp
            </h3>
            
            <!-- Tin chính kèm ảnh -->
            <div style="display: flex; gap: 15px; margin-bottom: 15px; align-items: flex-start;">
                <img src="https://via.placeholder.com/130x85" alt="Ảnh tin tức" style="width: 130px; height: 85px; object-fit: cover; border-radius: 4px; flex-shrink: 0;">
                <div>
                    <h4 style="margin: 0 0 6px 0; font-size: 0.9rem; line-height: 1.3;">
                        <a href="#" style="color: #0f172a; text-decoration: none; font-weight: bold;">Thủ tục đăng ký doanh nghiệp qua mạng như thế nào?</a>
                    </h4>
                    <p style="margin: 0; font-size: 0.75rem; color: #475569; line-height: 1.4;">(Chinhphu.vn) - Chính phủ ban hành Nghị định số 296/2026/NĐ-CP ngày 23/7/2026 sửa đổi, bổ sung một...</p>
                </div>
            </div>

            <!-- Danh sách tin phụ -->
            <div style="border-top: 1px solid #e2e8f0; padding-top: 8px;">
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 8px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">15:44</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Các nhóm nhiệm vụ tháo gỡ, khơi thông nguồn lực cho doanh nghiệp</a>
                </div>
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 8px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">14:47</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Khung chuẩn mực đạo đức, văn hóa kinh doanh gắn với bản sắc dân tộc và tiếp cận được tinh hoa văn...</a>
                </div>
                <div style="display: flex; gap: 10px; font-size: 0.82rem; margin-bottom: 12px; align-items: baseline;">
                    <span style="color: #64748b; font-size: 0.75rem; min-width: 35px;">17:13</span>
                    <a href="#" style="color: #1e293b; text-decoration: none; line-height: 1.3;">Hình thành các doanh nghiệp công nghệ chiến lược quy mô lớn giai đoạn 2026-2030</a>
                </div>
            </div>

            <!-- Nút gửi phản ánh -->
            <div style="text-align: center; margin-top: 15px;">
                <a href="#" style="background-color: #dc2626; color: #ffffff; padding: 8px 24px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: bold; display: inline-flex; align-items: center; gap: 6px;">
                    Gửi phản ánh, kiến nghị <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- PHẦN CÁC TRANG THÀNH PHẦN -->
    <div style="margin-top: 40px; border-top: 2px solid #b91c1c; padding-top: 15px;">
        <h3 style="color: #0f172a; font-size: 0.95rem; font-weight: bold; text-transform: uppercase; margin-top: 0; margin-bottom: 15px;">
            Các trang thành phần
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
            
            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-briefcase" style="color: #0b4da2; font-size: 1.1rem;"></i> Trang thông tin doanh nghiệp
            </a>

            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-laptop" style="color: #0b4da2; font-size: 1.1rem;"></i> Giải đáp chính sách Online
            </a>

            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-landmark" style="color: #0b4da2; font-size: 1.1rem;"></i> Chuyên trang Thủ đô Hà Nội
            </a>

            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-city" style="color: #0b4da2; font-size: 1.1rem;"></i> Chuyên trang Thành phố Hồ Chí Minh
            </a>

            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-users" style="color: #0b4da2; font-size: 1.1rem;"></i> Diễn đàn Cạnh tranh quốc gia
            </a>

            <a href="#" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 4px; text-decoration: none; color: #1e293b; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; font-weight: 500;">
                <i class="fas fa-bell" style="color: #0b4da2; font-size: 1.1rem;"></i> Tiếng chuông
            </a>

        </div>
    </div>
</div>

            <!-- CHÂN TRANG (FOOTER) CHUẨN GIAO DIỆN CHÍNH PHỦ -->
<footer style="background-color: #0b4da2; color: #ffffff; padding: 25px 0 15px 0; font-family: Arial, sans-serif; margin-top: 40px; border-top: 3px solid #002663;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
        
        <!-- Cột thông tin cơ quan bên trái -->
        <div style="flex: 1.5; min-width: 300px;">
            <h3 style="font-size: 0.95rem; font-weight: bold; text-transform: uppercase; margin: 0 0 10px 0; letter-spacing: 0.5px;">
                © CỤC THÔNG TIN VÀ TRUYỀN THÔNG CHÍNH PHỦ
            </h3>
            <p style="font-size: 0.8rem; margin: 4px 0; line-height: 1.4;">Cục trưởng: Nguyễn Hồng Sầm</p>
            <p style="font-size: 0.8rem; margin: 4px 0; line-height: 1.4;">Trụ sở: 16 Lê Hồng Phong - Ba Đình - Hà Nội</p>
            <p style="font-size: 0.8rem; margin: 4px 0; line-height: 1.4;">Điện thoại: Văn phòng: 088.48162 - Fax: 088.48924</p>
            <p style="font-size: 0.8rem; margin: 4px 0; line-height: 1.4;">Email: thongtinchinhphu@chinhphu.vn</p>
        </div>

        <!-- Cột các biểu tượng liên kết dịch vụ bên phải -->
        <div style="flex: 2; min-width: 320px; display: grid; grid-template-columns: repeat(4, 1fr); text-align: center; gap: 15px; border-left: 1px solid rgba(255, 255, 255, 0.2); padding-left: 20px;">
            
            <a href="#" style="color: #ffffff; text-decoration: none; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 6px; line-height: 1.2;">
                <div style="font-size: 1.1rem; height: 24px; display: flex; align-items: center;"><i class="fas fa-building"></i></div>
                <span>Giới thiệu Cục Thông tin và Truyền thông Chính phủ</span>
            </a>

            <a href="#" style="color: #ffffff; text-decoration: none; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 6px; line-height: 1.2;">
                <div style="font-size: 1.1rem; height: 24px; display: flex; align-items: center;"><i class="fas fa-envelope-open-text"></i></div>
                <span>Thư điện tử công vụ Chính phủ</span>
            </a>

            <a href="#" style="color: #ffffff; text-decoration: none; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 6px; line-height: 1.2;">
                <div style="font-size: 1.1rem; height: 24px; display: flex; align-items: center;"><i class="fas fa-id-card"></i></div>
                <span>Liên hệ</span>
            </a>

            <a href="#" style="color: #ffffff; text-decoration: none; font-size: 0.7rem; display: flex; flex-direction: column; align-items: center; gap: 6px; line-height: 1.2;">
                <div style="font-size: 1.1rem; height: 24px; display: flex; align-items: center;"><i class="fas fa-sitemap"></i></div>
                <span>Sơ đồ Cổng TTĐT Chính phủ</span>
            </a>

        </div>
    </div>

    <!-- Dòng thông báo bản quyền dưới cùng -->
    <div style="text-align: center; font-size: 0.75rem; border-top: 1px solid rgba(255, 255, 255, 0.15); margin-top: 20px; padding-top: 10px; color: #e2e8f0;">
        Ghi rõ nguồn "Thông tin và Truyền thông Chính phủ" khi phát hành lại thông tin từ nguồn này.
    </div>
</footer>
<!-- Các file script liên quan -->
<script src="thutuchanhchinh.js"></script>
<script src="hososuckhoe.js"></script>
<script src="dichvukhac.js"></script>
<script src="dinhdanh.js"></script>
<script src="vigiayto.js"></script>
<script src="coquan.js"></script>

<script>
    const serviceGroups = [
    {
        title: "Thủ tục hành chính",
        items: [
            { id: "thong-bao-luu-tru", name: "Thông báo lưu trú", icon: "fas fa-user-edit" },
            { name: "Đăng ký tạm trú", icon: "fas fa-building" },
            { name: "Đăng ký thường trú", icon: "fas fa-home" },
            { name: "Khai báo tạm vắng", icon: "fas fa-calendar-alt" },
            { name: "Điều chỉnh thông tin cư trú", icon: "fas fa-book" },
            { name: "Xác nhận thông tin cư trú", icon: "fas fa-file-invoice" },
            { name: "Xóa đăng ký thường trú", icon: "fas fa-house-damage" },
            { name: "Cấp thẻ CC người dưới 14 tuổi", icon: "fas fa-id-card-alt" },
            { name: "Cấp thẻ CC người từ 14 tuổi", icon: "fas fa-user-plus" },
            { name: "Cấp đổi thẻ Căn cước", icon: "fas fa-exchange-alt" },
            { name: "Cấp lại thẻ Căn cước", icon: "fas fa-sync" },
            { name: "Xác nhận CMND 09 số", icon: "fas fa-clipboard-check" },
            { name: "Cấp phiếu lý lịch tư pháp", icon: "fas fa-file-shield" },
            { name: "Đăng ký xe lần đầu", icon: "fas fa-car" },
            { name: "Đăng ký khai tử, xóa ĐK thường trú, mai táng phí", icon: "fas fa-scroll" },
            { name: "Cấp hộ chiếu phổ thông", icon: "fas fa-passport" },
            { name: "Xác nhận thủ tục hành chính", icon: "fas fa-check-double" },
            { name: "Đánh giá dịch vụ TTHC", icon: "fas fa-star" },
            { name: "Đánh giá cải cách hành chính", icon: "fas fa-pen-nib" }
        ]
    },
    {
        title: "Hồ sơ sức khỏe",
        items: [
            { name: "Sổ sức khỏe điện tử", icon: "fas fa-notes-medical" },
            { name: "Giấy chuyển tuyến", icon: "fas fa-hospital-user" },
            { name: "Giấy hẹn khám lại", icon: "fas fa-calendar-check" },
            { name: "Nhà thuốc", icon: "fas fa-pills" }
        ]
    },
    {
        title: "Dịch vụ khác",
        items: [
            { name: "Phản ánh kiến nghị", icon: "fas fa-envelope-open-text" },
            { name: "Thông tin truy nã", icon: "fas fa-gavel" },
            { name: "Chữ ký số", icon: "fas fa-signature" },
            { name: "Dịch vụ ngân hàng", icon: "fas fa-university" },
            { name: "Ví điện tử", icon: "fas fa-wallet" },
            { name: "Bảo hiểm", icon: "fas fa-shield-alt" },
            { name: "Dịch vụ hàng không", icon: "fas fa-plane" },
            { name: "Thông tin sử dụng điện", icon: "fas fa-bolt" },
            { name: "Thông tin cho CQNN", icon: "fas fa-database" },
            { name: "Tra cứu xuất nhập cảnh", icon: "fas fa-passport" }
        ]
    },
    {
        title: "Định danh người dưới 14 tuổi",
        items: [
            { name: "Đăng ký tài khoản định danh", icon: "fas fa-user-tag" }
        ]
    },
    {
        title: "Ví giấy tờ",
        items: [
            { name: "Tích hợp giấy tờ", icon: "fas fa-file-import" },
            { name: "Xuất trình giấy tờ", icon: "fas fa-qrcode" },
            { name: "Thông tin cá nhân", icon: "fas fa-user-circle" },
            { name: "Thẻ Căn cước/CCCD", icon: "fas fa-id-card" },
            { name: "Đăng ký xe", icon: "fas fa-motorcycle" },
            { name: "Thẻ BHYT", icon: "fas fa-heartbeat" },
            { name: "Số điện thoại", icon: "fas fa-phone-alt" },
            { name: "Bảo hiểm", icon: "fas fa-shield-alt" },
            { name: "Bằng cấp, chứng chỉ", icon: "fas fa-graduation-cap" },
            { name: "Vé giao thông", icon: "fas fa-ticket-alt" },
            { name: "Điểm của GPLX", icon: "fas fa-star-half-alt" },
            { name: "Giấy phép lái xe", icon: "fas fa-id-badge" },
            { name: "Thông tin cư trú", icon: "fas fa-house-user" },
            { name: "Người phụ thuộc", icon: "fas fa-users" },
            { name: "GCN quyền sử dụng đất", icon: "fas fa-map-marked-alt" },
            { name: "Học bạ", icon: "fas fa-book-open" },
            { name: "GCN đăng ký tàu cá", icon: "fas fa-ship" },
            { name: "Bảo hiểm xã hội", icon: "fas fa-user-shield" },
            { name: "Hộ chiếu", icon: "fas fa-passport" },
            { name: "Thông tin thuế", icon: "fas fa-file-invoice-dollar" },
            { name: "Tình trạng hôn nhân", icon: "fas fa-heart" },
            { name: "Thông tin Lý lịch tư pháp", icon: "fas fa-file-alt" }
        ]
    },
    {
        title: "Thông báo từ cơ quan nhà nước",
        items: [
            { name: "Toà án", icon: "fas fa-landmark" },
            { name: "Thi hành án dân sự", icon: "fas fa-gavel" }
        ]
    }
    ];

    function openServiceForm(serviceName) {
        if (serviceName === 'Tích hợp giấy tờ') { window.location.href = 'tichhopgiayto.php'; return; }
        if (serviceName === 'Xuất trình giấy tờ') { window.location.href = 'xuattrinhgiayto.php'; return; }
        if (serviceName === 'Thông tin cá nhân') { window.location.href = 'thongtincanhan.php'; return; }
        if (serviceName === 'Thẻ Căn cước/CCCD') { window.location.href = 'thecancuoc.php'; return; }
        if (serviceName === 'Đăng ký xe') { window.location.href = 'dangkyxe.php'; return; }
        if (serviceName === 'Thẻ BHYT') { window.location.href = 'thebaohiemyte.php'; return; }
        if (serviceName === 'Số điện thoại') { window.location.href = 'sodienthoai.php'; return; }
        if (serviceName === 'Bảo hiểm') { window.location.href = 'baohiem.php'; return; }
        if (serviceName === 'Bằng cấp, chứng chỉ') { window.location.href = 'bangcap.php'; return; }
        if (serviceName === 'Vé giao thông') { window.location.href = 'vegiaothong.php'; return; }
        if (serviceName === 'Điểm của GPLX') { window.location.href = 'diemgplx.php'; return; }
        if (serviceName === 'Giấy phép lái xe') { window.location.href = 'giaypheplaixe.php'; return; }
        if (serviceName === 'Thông tin cư trú') { window.location.href = 'thongtincu%20tru.php'; return; }
        if (serviceName === 'Người phụ thuộc') { window.location.href = 'nguoiphuthuoc.php'; return; }
        if (serviceName === 'GCN quyền sử dụng đất') { window.location.href = 'giaychungnhanquyensudungdat.php'; return; }
        if (serviceName === 'Học bạ') { window.location.href = 'hocba.php'; return; }
        if (serviceName === 'GCN đăng ký tàu cá') { window.location.href = 'GCNdangkytauca.php'; return; }
        if (serviceName === 'Bảo hiểm xã hội') { window.location.href = 'baohiemxahoi.php'; return; }
        if (serviceName === 'Hộ chiếu') { window.location.href = 'hochieu.php'; return; }
        if (serviceName === 'Thông tin thuế') { window.location.href = 'thongtinthue.php'; return; }
        if (serviceName === 'Tình trạng hôn nhân') { window.location.href = 'tinhtranghonnhan.php'; return; }
        if (serviceName === 'Thông tin Lý lịch tư pháp') { window.location.href = 'thongtinlylichtuphap.php'; return; }

        const modalContent = document.getElementById('services-container');
        
        if (typeof FormHandler !== 'undefined' && FormHandler[serviceName]) {
            modalContent.innerHTML = FormHandler[serviceName]() + 
            `<button type="button" onclick="renderServices()" style="margin-top:10px; background:#e2e8f0; border:none; padding:10px; width:100%; cursor:pointer;">Quay lại</button>`;
        } else {
            modalContent.innerHTML = `<div style="padding: 20px;">Chức năng này đang được cập nhật hoặc không tìm thấy dữ liệu.</div>
            <button type="button" onclick="renderServices()" style="margin-top:10px; width:100%; padding:10px;">Quay lại</button>`;
        }
    }

    function renderServices() {
        const container = document.getElementById('services-container');
        container.style.display = "block";
        
        container.innerHTML = serviceGroups.map(group => `
            <div style="margin-bottom: 20px; text-align: left;">
                <h3 style="font-size: 16px; color: #004a99; margin-bottom: 10px; border-bottom: 2px solid #f1f5f9; padding-bottom: 5px;">${group.title}</h3>
                <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px;">
                    ${group.items.map(item => `
                        <div style="border:1px solid #e2e8f0; padding:10px; border-radius:16px; cursor:pointer; transition:0.3s; text-align:center;" 
                             onmouseover="this.style.borderColor='#004a99'; this.style.backgroundColor='#eff6ff'" 
                             onmouseout="this.style.borderColor='#e2e8f0'; this.style.backgroundColor='transparent'"
                             onclick="openServiceForm('${item.name}')">
                            <i class="${item.icon}" style="color:#e11d48; font-size:22px;"></i>
                            <div style="font-size:10px; margin-top:8px; line-height:1.2; font-weight: 500;">${item.name}</div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');
    }

    function openModal() { document.getElementById('detailModal').style.display = 'flex'; renderServices(); }
    function closeModal() { document.getElementById('detailModal').style.display = 'none'; }

    // Dữ liệu phản ánh hiện trường được render từ PHP để JS có thể tìm kiếm
const reflectionData = [
    <?php 
    // Truy vấn lại toàn bộ phản ánh (hoặc danh sách mẫu) để tìm kiếm nhanh
    $sql_all_pa = "SELECT * FROM phan_anh_hien_truong ORDER BY id DESC";
    $result_all_pa = $ketnoi->query($sql_all_pa);
    if ($result_all_pa && $result_all_pa->num_rows > 0) {
        while ($pa_row = $result_all_pa->fetch_assoc()) {
            echo "{ title: " . json_encode($pa_row['tieu_de']) . ", location: " . json_encode($pa_row['vi_tri']) . ", type: 'Phản ánh hiện trường' },\n";
        }
    }
    ?>
];

function handleGlobalSearch(keyword) {
    const box = document.getElementById('searchSuggestionsBox');
    if (!keyword || keyword.trim() === '') {
        box.style.display = 'none';
        box.innerHTML = '';
        return;
    }

    const query = keyword.toLowerCase().trim();
    let matches = [];

    // 1. Tìm trong tất cả các nhóm dịch vụ & gợi ý (serviceGroups)
    serviceGroups.forEach(group => {
        group.items.forEach(item => {
            if (item.name.toLowerCase().includes(query)) {
                matches.push({
                    name: item.name,
                    category: 'Thủ tục / Dịch vụ (' + group.title + ')',
                    icon: item.icon,
                    type: 'service'
                });
            }
        });
    });

    // 2. Tìm trong Phản ánh hiện trường
    reflectionData.forEach(ref => {
        if (ref.title.toLowerCase().includes(query) || ref.location.toLowerCase().includes(query)) {
            matches.push({
                name: ref.title,
                category: 'Phản ánh hiện trường (Vị trí: ' + ref.location + ')',
                icon: 'fas fa-bullhorn',
                type: 'reflection'
            });
        }
    });

    // Hiển thị kết quả
    if (matches.length > 0) {
        box.style.display = 'block';
        box.innerHTML = `<div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 10px;">KẾT QUẢ TÌM KIẾM (${matches.length})</div>` +
            matches.map(m => `
                <div style="padding: 10px 12px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: 0.2s;"
                     onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'"
                     onclick="${m.type === 'service' ? `openModal(); openServiceForm('${m.name}');` : `alert('Bạn đã chọn phản ánh: ${m.name}')`}">
                    <i class="${m.icon}" style="color: var(--primary); font-size: 18px; min-width: 20px; text-align: center;"></i>
                    <div>
                        <div style="font-weight: 600; font-size: 14px; color: var(--text);">${m.name}</div>
                        <div style="font-size: 11px; color: #64748b;">${m.category}</div>
                    </div>
                </div>
            `).join('');
    } else {
        box.style.display = 'block';
        box.innerHTML = `<div style="padding: 15px; text-align: center; color: #64748b; font-size: 14px;">Không tìm thấy kết quả phù hợp cho "${keyword}"</div>`;
    }
}

// Ẩn bảng gợi ý khi click ra ngoài ô tìm kiếm
document.addEventListener('click', function(e) {
    const searchGroup = document.querySelector('.search-input-group');
    const box = document.getElementById('searchSuggestionsBox');
    if (searchGroup && !searchGroup.contains(e.target)) {
        box.style.display = 'none';
    }
});
</script>
</body>
</html>