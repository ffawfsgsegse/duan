<?php
include "connect.php";

$sql = "SELECT p.*, d.ten_danh_muc, l.ten_linh_vuc 
        FROM phan_anh_hien_truong p 
        LEFT JOIN danh_muc d ON p.danh_muc_id = d.id 
        LEFT JOIN linh_vuc l ON d.linh_vuc_id = l.id 
        ORDER BY p.id DESC";
$result = $ketnoi->query($sql);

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
        .container { max-width: 1100px; margin: auto; }
        .header-section { margin-bottom: 30px; }
        .header-section h2 { margin: 0; font-size: 1.5rem; color: #0f172a; }
        .item { 
            background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; 
            display: flex; gap: 20px; align-items: flex-start; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); 
            border: 1px solid #e2e8f0;
        }
        .item img { width: 160px; height: 130px; object-fit: cover; border-radius: 12px; flex-shrink: 0; }
        .content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .content h3 { margin: 0 0 12px 0; font-size: 1.1rem; color: #0f172a; }
        .details-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 12px 15px; margin-top: 10px; }
        .info-item { display: flex; flex-direction: column; min-width: 0; }
        .info-label { font-size: 0.7rem; color: var(--gray); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; white-space: nowrap; }
        .info-value { font-size: 0.85rem; font-weight: 500; color: #1e293b; word-break: break-word; overflow-wrap: break-word; }
        .back-btn-wrapper { margin-bottom: 20px; }
        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #e2e8f0; color: #475569; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 0.9rem; }
        #toast { position: fixed; bottom: 20px; right: 20px; background: #10b981; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 600; display: none; z-index: 999; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h2><i class="fas fa-list-ul" style="color: var(--primary);"></i> Danh sách Phản ánh Hiện trường</h2>
    </div>
    
    <div class="back-btn-wrapper">
        <a href="demo.php" class="btn-back"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): 
            $icon = $icons[$row['danh_muc_id']] ?? '<i class="fas fa-tag"></i>';
            
            // Xác định màu sắc mặc định theo trạng thái trong DB khi load trang
            $st_bg = '#fef3c7'; $st_color = '#d97706'; $st_border = '#fcd34d';
            if ($row['trang_thai'] == 'dang_xuly') {
                $st_bg = '#e0f2fe'; $st_color = '#0284c7'; $st_border = '#38bdf8';
            } elseif ($row['trang_thai'] == 'da_hoan_thanh') {
                $st_bg = '#dcfce7'; $st_color = '#16a34a'; $st_border = '#4ade80';
            }
        ?>
            <div class="item">
                <?php if (!empty($row['hinh_anh'])): ?>
                    <img src="<?= htmlspecialchars($row['hinh_anh']) ?>" alt="Hiện trường">
                <?php endif; ?>
                
                <div class="content">
                    <h3><?= $icon ?> <?= htmlspecialchars($row['tieu_de']) ?></h3>
                    
                    <div class="details-grid">
                        <div class="info-item"><span class="info-label">Lĩnh vực</span><span class="info-value"><?= htmlspecialchars($row['ten_linh_vuc'] ?? 'Chưa rõ') ?></span></div>
                        <div class="info-item"><span class="info-label">Danh mục</span><span class="info-value"><?= htmlspecialchars($row['ten_danh_muc'] ?? 'Khác') ?></span></div>
                        <div class="info-item"><span class="info-label">Người báo cáo</span><span class="info-value"><?= htmlspecialchars($row['ten_nguoi_bao_cao']) ?></span></div>
                        <div class="info-item"><span class="info-label">Số điện thoại</span><span class="info-value"><?= htmlspecialchars($row['so_dien_thoai']) ?></span></div>
                        <div class="info-item"><span class="info-label">Ngày gửi</span><span class="info-value"><?= !empty($row['ngay_tao']) ? date("d/m/Y H:i", strtotime($row['ngay_tao'])) : '---' ?></span></div>
                        <div class="info-item" style="min-width: 150px;"><span class="info-label">Địa chỉ hiện trường</span><span class="info-value"><i class="fas fa-map-marker-alt" style="color: #ef4444; margin-right: 3px;"></i> <?= htmlspecialchars($row['vi_tri']) ?></span></div>
                        <div class="info-item"><span class="info-label">Mô tả chi tiết</span><span class="info-value" style="font-style: italic;"><?= !empty($row['noi_dung_chi_tiet_khac']) ? '"' . htmlspecialchars($row['noi_dung_chi_tiet_khac']) . '"' : 'Không có' ?></span></div>
                        <div class="info-item">
                            <span class="info-label">Trạng thái</span>
                            <span class="info-value">
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    <select id="status_<?= $row['id']; ?>" onchange="changeSelectColor(this)" style="padding: 6px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: 0.3s; background: <?= $st_bg; ?>; color: <?= $st_color; ?>; border: 1px solid <?= $st_border; ?>;">
                                        <option value="cho_xac_minh" style="background: #ffffff; color: #1e293b;" <?= ($row['trang_thai'] == 'cho_xac_minh') ? 'selected' : ''; ?>>Chờ xác minh</option>
                                        <option value="dang_xuly" style="background: #ffffff; color: #1e293b;" <?= ($row['trang_thai'] == 'dang_xuly') ? 'selected' : ''; ?>>Đang xử lý</option>
                                        <option value="da_hoan_thanh" style="background: #ffffff; color: #1e293b;" <?= ($row['trang_thai'] == 'da_hoan_thanh') ? 'selected' : ''; ?>>Đã hoàn thành</option>
                                    </select>
                                    <button type="button" onclick="updateStatus(<?= $row['id']; ?>)" style="background: #2563eb; color: white; border: none; padding: 4px 8px; border-radius: 6px; cursor: pointer; font-size: 0.7rem; font-weight: 600;">Xác nhận</button>
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="text-align:center; padding: 40px; background: white; border-radius: 16px;"><p>Chưa có phản ánh nào được gửi.</p></div>
    <?php endif; ?>
</div>

<div id="toast">Cập nhật trạng thái thành công!</div>

<script>
function changeSelectColor(selectObj) {
    let val = selectObj.value;
    if (val === 'dang_xuly') {
        selectObj.style.background = '#e0f2fe';
        selectObj.style.color = '#0284c7';
        selectObj.style.borderColor = '#38bdf8';
    } else if (val === 'da_hoan_thanh') {
        selectObj.style.background = '#dcfce7';
        selectObj.style.color = '#16a34a';
        selectObj.style.borderColor = '#4ade80';
    } else {
        selectObj.style.background = '#fef3c7';
        selectObj.style.color = '#d97706';
        selectObj.style.borderColor = '#fcd34d';
    }
}

function updateStatus(id) {
    let selectElement = document.getElementById('status_' + id);
    let trangThaiMoi = selectElement.value;

    let formData = new FormData();
    formData.append('id', id);
    formData.append('trang_thai', trangThaiMoi);

    fetch('update_status.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            changeSelectColor(selectElement);
            let toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => { toast.style.display = 'none'; }, 2000);
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(error => console.error('Lỗi kết nối:', error));
}
</script>

<!-- Nhúng Pusher JavaScript SDK -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    var pusher = new Pusher('75402e0c772476a902d9', {
        cluster: 'ap1'
    });

    var channel = pusher.subscribe('phan-anh-channel');
    channel.bind('status-updated', function(data) {
        let selectBox = document.getElementById('status_' + data.id);
        if (selectBox && selectBox.value !== data.trang_thai) {
            selectBox.value = data.trang_thai;
            changeSelectColor(selectBox);
        }
    });
</script>
</body>
</html>