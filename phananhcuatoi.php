<?php
session_start();
include "connect.php"; // Kết nối CSDL[cite: 3, 11]

// Kiểm tra xem đã đăng nhập và có phải công dân không
if (!isset($_SESSION['vai_tro']) || $_SESSION['vai_tro'] != 'dan') {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$ho_ten = $_SESSION['ho_ten'];

// Truy vấn kết hợp (JOIN) để lấy thêm tên danh mục và tên lĩnh vực
$sql = "SELECT pa.*, dm.ten_danh_muc, lv.ten_linh_vuc 
        FROM phan_anh_hien_truong pa 
        LEFT JOIN danh_muc dm ON pa.danh_muc_id = dm.id 
        LEFT JOIN linh_vuc lv ON dm.linh_vuc_id = lv.id 
        WHERE pa.tai_khoan_id = ? 
        ORDER BY pa.ngay_tao DESC";

$stmt = $ketnoi->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Mảng cấu hình icon cho từng danh mục (đồng bộ với trang quản lý)
$icons = [
    1 => '<i class="fas fa-water" style="color: #007bff;"></i>',
    2 => '<i class="fas fa-trash" style="color: #6c757d;"></i>',
    3 => '<i class="fas fa-smog" style="color: #ff9800;"></i>'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phản ánh của tôi - Cổng Dịch vụ công</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --gray: #64748b; --light: #f8fafc; }
        body { font-family: 'Inter', system-ui, sans-serif; background: #f1f5f9; padding: 40px 20px; color: #1e293b; margin: 0; }
        .container { max-width: 1100px; margin: auto; }
        
        .header-section { margin-bottom: 25px; }
        .header-section h2 { margin: 0 0 10px 0; font-size: 1.5rem; color: #0f172a; }

        .item { 
            background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; 
            display: flex; gap: 20px; align-items: flex-start; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
            transition: transform 0.2s, box-shadow 0.2s; border: 1px solid #e2e8f0;
        }
        .item:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        
        .item img { width: 160px; height: 130px; object-fit: cover; border-radius: 12px; flex-shrink: 0; background: #f1f5f9; }
        .content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .content h3 { margin: 0 0 12px 0; font-size: 1.1rem; color: #0f172a; }

        /* Khung lưới 8 cột đều nhau giống trang quản lý */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(8, 1fr); 
            gap: 12px 15px;
            margin-top: 10px;
        }

        .info-item { 
            display: flex; 
            flex-direction: column; 
            min-width: 0; 
        }

        .info-label { 
            font-size: 0.7rem; 
            color: var(--gray); 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            margin-bottom: 2px; 
            white-space: nowrap; 
        }

        .info-value { 
            font-size: 0.85rem; 
            font-weight: 500; 
            color: #0f172a; 
            word-break: break-word; 
            overflow-wrap: break-word; 
        }
        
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

    <div class="header-section">
        <h2>Danh sách phản ánh của bạn: <?= htmlspecialchars($ho_ten); ?></h2>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): 
            $icon = $icons[$row['danh_muc_id']] ?? '<i class="fas fa-tag"></i>';
        ?>
            <div class="item">
                <!-- Hình ảnh phản ánh -->
                <img src="<?= htmlspecialchars($row['hinh_anh']); ?>" alt="Hiện trường" onerror="this.src='https://via.placeholder.com/160x130?text=No+Image'">
                
                <div class="content">
                    <h3><?= $icon ?> <?= htmlspecialchars($row['tieu_de']) ?></h3>
                    
                    <div class="details-grid">
                        <!-- Lĩnh vực -->
                        <div class="info-item">
                            <span class="info-label">Lĩnh vực</span>
                            <span class="info-value"><?= htmlspecialchars($row['ten_linh_vuc'] ?? 'Môi trường') ?></span>
                        </div>
                        
                        <!-- Danh mục -->
                        <div class="info-item">
                            <span class="info-label">Danh mục</span>
                            <span class="info-value"><?= htmlspecialchars($row['ten_danh_muc'] ?? 'Chưa phân loại') ?></span>
                        </div>
                        
                        <!-- Người báo cáo -->
                        <div class="info-item">
                            <span class="info-label">Người báo cáo</span>
                            <span class="info-value"><?= htmlspecialchars($row['ten_nguoi_bao_cao']) ?></span>
                        </div>
                        
                        <!-- Số điện thoại -->
                        <div class="info-item">
                            <span class="info-label">Số điện thoại</span>
                            <span class="info-value"><?= htmlspecialchars($row['so_dien_thoai']) ?></span>
                        </div>
                        
                        <!-- Ngày gửi -->
                        <div class="info-item">
                            <span class="info-label">Ngày gửi</span>
                            <span class="info-value">
                                <?= !empty($row['ngay_tao']) ? date("d/m/Y H:i", strtotime($row['ngay_tao'])) : '---' ?>
                            </span>
                        </div>

                        <!-- Địa chỉ hiện trường -->
                        <div class="info-item" style="grid-column: span 1; min-width: 150px;">
                            <span class="info-label">Địa chỉ hiện trường</span>
                            <span class="info-value">
                                <i class="fas fa-map-marker-alt" style="color: #ef4444; margin-right: 3px;"></i> 
                                <?= htmlspecialchars($row['vi_tri']) ?>
                            </span>
                        </div>

                        <!-- Mô tả chi tiết (Khác) -->
                        <div class="info-item">
                            <span class="info-label">Mô tả chi tiết</span>
                            <span class="info-value" style="font-style: italic; color: #64748b;">
                                <?= !empty($row['noi_dung_chi_tiet_khac']) ? '"' . htmlspecialchars($row['noi_dung_chi_tiet_khac']) . '"' : 'Không có' ?>
                            </span>
                        </div>

                        <!-- Trạng thái (Hiển thị dạng văn bản đẹp, đồng bộ với CSDL) -->
                        <div class="info-item">
                            <span class="info-label">Trạng thái</span>
                            <span class="info-value">
                                <?php 
                                    $maTrangThai = $row['trang_thai'] ?? 'cho_xac_minh';
                                    
                                    // Quy đổi mã lưu trong CSDL sang tên tiếng Việt và màu sắc tương ứng
                                    if ($maTrangThai == 'dang_xuly') {
                                        $tenTrangThai = 'Đang xử lý';
                                        $badgeColor = '#0284c7'; // Xanh dương
                                    } elseif ($maTrangThai == 'da_hoan_thanh') {
                                        $tenTrangThai = 'Đã hoàn thành';
                                        $badgeColor = '#10b981'; // Xanh lá
                                    } else {
                                        $tenTrangThai = 'Chờ xác minh';
                                        $badgeColor = '#f59e0b'; // Vàng cam
                                    }
                                ?>
                                <span style="color: <?= $badgeColor ?>; font-weight: 600;">
                                    <?= $tenTrangThai ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align:center; padding: 40px; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <p style="color: #64748b; font-size: 1.1rem; margin: 0;">Bạn chưa gửi phản ánh nào lên hệ thống.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>