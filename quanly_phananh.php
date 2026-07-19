<?php
include "connect.php";

// Truy vấn lấy dữ liệu từ bảng phản ánh, nối với bảng danh mục và lĩnh vực
$sql = "SELECT p.*, d.ten_danh_muc, l.ten_linh_vuc 
        FROM phan_anh_hien_truong p 
        LEFT JOIN danh_muc d ON p.danh_muc_id = d.id 
        LEFT JOIN linh_vuc l ON d.linh_vuc_id = l.id 
        ORDER BY p.id DESC";
$result = $ketnoi->query($sql);

// Mảng cấu hình icon cho từng danh mục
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
    <title>Quản lý Phản ánh Hiện trường</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --gray: #64748b; --light: #f8fafc; }
        body { font-family: 'Inter', system-ui, sans-serif; background: #f1f5f9; padding: 40px 20px; color: #1e293b; }
        .container { max-width: 900px; margin: auto; }
        
        .header-section { margin-bottom: 30px; }
        .header-section h2 { margin: 0; font-size: 1.5rem; color: #0f172a; }

        .item { 
            background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; 
            display: flex; gap: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
            transition: transform 0.2s, box-shadow 0.2s; border: 1px solid #e2e8f0;
        }
        .item:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        
        .item img { width: 180px; height: 140px; object-fit: cover; border-radius: 12px; }
        .content { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .content h3 { margin: 0 0 10px 0; font-size: 1.1rem; color: #0f172a; }

        /* Grid layout cho chi tiết */
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 20px;
            margin-top: 10px;
        }
        .info-item { display: flex; flex-direction: column; }
        .info-label { font-size: 0.7rem; color: var(--gray); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
        .info-value { font-size: 0.9rem; font-weight: 500; color: #0f172a; }
        .full-width { grid-column: span 2; } 
        .back-btn-wrapper {
    margin-bottom: 20px;
}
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
    <div class="header-section">
        <h2><i class="fas fa-list-ul" style="color: var(--primary);"></i> Danh sách Phản ánh Hiện trường</h2>
    </div>
    <div class="back-btn-wrapper">
    <a href="demo.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Quay lại trang chủ
    </a>
</div>
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): 
            $icon = $icons[$row['danh_muc_id']] ?? '<i class="fas fa-tag"></i>';
        ?>
            <div class="item">
                <?php if (!empty($row['hinh_anh'])): ?>
                    <img src="<?= $row['hinh_anh'] ?>" alt="Hiện trường">
                <?php endif; ?>
                
                <div class="content">
                    <h3><?= $icon ?> <?= htmlspecialchars($row['tieu_de']) ?></h3>
                    
                    <div class="details-grid">
                        <div class="info-item">
                            <span class="info-label">Lĩnh vực</span>
                            <span class="info-value"><?= htmlspecialchars($row['ten_linh_vuc'] ?? 'Chưa rõ') ?></span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Danh mục</span>
                            <span class="info-value"><?= htmlspecialchars($row['ten_danh_muc'] ?? 'Khác') ?></span>
                        </div>
                        <div class="details-grid">
    <div class="info-item">
        <span class="info-label">Người báo cáo</span>
        <span class="info-value"><?= htmlspecialchars($row['ten_nguoi_bao_cao']) ?></span>
    </div>
    <div class="info-item">
        <span class="info-label">Số điện thoại</span>
        <span class="info-value"><?= htmlspecialchars($row['so_dien_thoai']) ?></span>
    </div>
    <div class="info-item full-width">
        <span class="info-label">Ngày gửi</span>
        <span class="info-value"><?= date("d/m/Y H:i", strtotime($row['ngay_bao_cao'])) ?></span>
    </div>
</div>
                        <div class="info-item full-width" style="margin-top: 10px; background: #f8fafc; padding: 10px; border-radius: 8px;">
    <span class="info-label">Địa chỉ hiện trường</span>
    <span class="info-value">
        <i class="fas fa-map-marker-alt" style="color: #ef4444; margin-right: 5px;"></i> 
        <?= htmlspecialchars($row['vi_tri']) ?>
    </span>
</div>

<?php if (!empty($row['noi_dung_chi_tiet_khac'])): ?>
<div class="info-item full-width" style="margin-top: 5px; color: #64748b; font-size: 0.85rem; font-style: italic;">
    <span class="info-label">Mô tả chi tiết (Khác)</span>
    <span>"<?= htmlspecialchars($row['noi_dung_chi_tiet_khac']) ?>"</span>
</div>
<?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align:center; padding: 40px; background: white; border-radius: 16px;">
            <p>Chưa có phản ánh nào được gửi.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>