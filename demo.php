<?php
session_start();
include "connect.php"; // Nhúng kết nối cơ sở dữ liệu[cite: 13]

// 1. KIỂM TRA ĐĂNG NHẬP: Bắt buộc phải đăng nhập mới được vào trang
if (!isset($_SESSION['vai_tro'])) {
    echo "<script>alert('Vui lòng đăng nhập để tiếp tục!'); window.location='login.php';</script>";
    exit();
}

$vai_tro = $_SESSION['vai_tro'];
$ho_ten = $_SESSION['ho_ten'] ?? 'Người dùng';

// 2. PHÂN QUYỀN: Cho phép 'congdan', 'canbo', hoặc 'admin' truy cập chung file này
if ($vai_tro != 'dan' && $vai_tro != 'canbo' && $vai_tro != 'admin') {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location='login.php';</script>";
    exit();
}

// Biến kiểm tra quyền cán bộ/admin
$is_canbo_or_admin = ($vai_tro == 'canbo' || $vai_tro == 'admin');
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
    </style>
</head>
<body>

<nav style="background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
    <div style="font-weight: bold; color: var(--primary);">
        Xin chào, <?= $is_canbo_or_admin ? 'Cán bộ/Quản trị viên' : 'Công dân'; ?>: <?= htmlspecialchars($ho_ten); ?>
    </div>
    <div>
        <?php if ($is_canbo_or_admin): ?>
            <!-- Nút chỉ dành cho cán bộ -->
            <a href="quanly_phananh.php" style="background: #e11d48; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px;">
                <i class="fas fa-tasks"></i> Quản lý phản ánh
            </a>
            <a href="thongke.php" style="background: #10b981; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px;">
    <i class="fas fa-chart-pie"></i> Thống kê báo cáo
</a>
        <?php else: ?>
            <!-- Nút bổ sung dành riêng cho Công dân xem các phản ánh của mình -->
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
    <section class="search-main-card">
        <div class="left-side" style="flex: 1;">
            <div style="color: var(--primary); font-weight: 700; margin-bottom: 10px;">
                <i class="fas fa-shield-halved"></i> DỊCH VỤ CÔNG QUỐC GIA - <?= $is_canbo_or_admin ? 'KHU VỰC CÁN BỘ' : 'KHU VỰC CÔNG DÂN'; ?>
            </div>
            <h1>Tra cứu thủ tục nhanh chóng và chính xác</h1>
            <div class="search-input-group">
                <i class="fas fa-search" style="padding: 18px; color: #94a3b8;"></i>
                <input type="text" placeholder="Bạn cần hỗ trợ thủ tục nào?">
                <button class="search-btn">Tra cứu</button>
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

    <main class="container-reflect">
        <div class="card">
            <h3><i class="fas fa-trash-alt" style="color: var(--primary);"></i> Nhà hàng A xả thải</h3>
            <p>Vị trí: Đường 3/2, Phường 1...</p>
            
            <!-- CHỈ HIỆN KHUNG CẬP NHẬT TRẠNG THÁI NẾU LÀ CÁN BỘ/ADMIN -->
            <?php if ($is_canbo_or_admin): ?>
            <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px;">
                <form action="su_ly_phan_anh.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                    <input type="hidden" name="id_phan_anh" value="1">
                    <select name="trang_thai_moi" style="padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; flex: 1;">
                        <option value="cho_xac_minh">Chờ xác minh</option>
                        <option value="dang_xu_ly" selected>Đang xử lý</option>
                        <option value="da_hoan_thanh">Đã hoàn thành</option>
                    </select>
                    <button type="submit" name="cap_nhat_trang_thai" style="background: #2563eb; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">Cập nhật</button>
                </form>
            </div>
            <?php else: ?>
            <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px; font-size: 0.9rem; color: #64748b;">
                Trạng thái: Đang xử lý (Công dân chỉ có quyền xem)
            </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3><i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> Cháy rừng ven khu dân cư</h3>
            <p>Vị trí: Khu vực đồi thông...</p>
            
            <!-- CHỈ HIỆN KHUNG CẬP NHẬT TRẠNG THÁI NẾU LÀ CÁN BỘ/ADMIN -->
            <?php if ($is_canbo_or_admin): ?>
            <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px;">
                <form action="su_ly_phan_anh.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                    <input type="hidden" name="id_phan_anh" value="2">
                    <select name="trang_thai_moi" style="padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; flex: 1;">
                        <option value="cho_xac_minh" selected>Chờ xác minh</option>
                        <option value="dang_xu_ly">Đang xử lý</option>
                        <option value="da_hoan_thanh">Đã hoàn thành</option>
                    </select>
                    <button type="submit" name="cap_nhat_trang_thai" style="background: #2563eb; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;">Cập nhật</button>
                </form>
            </div>
            <?php else: ?>
            <div style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 10px; font-size: 0.9rem; color: #64748b;">
                Trạng thái: Chờ xác minh (Công dân chỉ có quyền xem)
            </div>
            <?php endif; ?>
        </div>
    </main>

    <div class="dashboard-grid">
        <div class="news-card">
            <h2><i class="fas fa-bell" style="color: #f59e0b;"></i> Thông báo hệ thống</h2>
            <div class="news-item">
                <div style="background: #f1f5f9; padding: 10px; border-radius: 12px; text-align: center;">15<br>Th12</div>
                <div><h4 style="margin:0;">Cập nhật quy định thường trú</h4><p style="font-size: 0.85rem;">Quy trình rút gọn qua hệ thống dịch vụ công.</p></div>
            </div>
        </div>
        <div class="side-widgets">
            <div class="widget ai-widget">
                <div><h3>Trợ lý AI</h3><p style="font-size: 0.9rem; opacity: 0.9;">Giải đáp thủ tục 24/7</p></div>
                <button class="btn-widget" onclick="if(window.AIChatbot) AIChatbot.toggleChat(true);">Bắt đầu hỏi <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <span onclick="closeModal()" style="position:absolute; top:15px; right:20px; cursor:pointer; font-size:24px; color:#64748b;">&times;</span>
        <h2>Thủ tục hành chính</h2>
        <div id="services-container" style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-top:20px;"></div>
        <button onclick="closeModal()" style="margin-top:25px; width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:12px; font-weight:600; cursor:pointer;">Đóng</button>
    </div>
</div>

<script>
    function openModal() { document.getElementById('detailModal').style.display = 'flex'; }
    function closeModal() { document.getElementById('detailModal').style.display = 'none'; }
</script>
</body>
</html>