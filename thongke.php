<?php
session_start();
include "connect.php"; // Kết nối CSDL[cite: 3, 19]

// Kiểm tra quyền (chỉ cán bộ hoặc admin mới được xem thống kê)[cite: 19]
if (!isset($_SESSION['vai_tro']) || ($_SESSION['vai_tro'] != 'canbo' && $_SESSION['vai_tro'] != 'admin')) {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location='login.php';</script>";
    exit();
}

// Lọc theo thời gian (ngay, tuan, thang, quy, nam) và địa bàn từ form gửi lên (GET)[cite: 19]
$filter_time = $_GET['time'] ?? 'thang';
$tinh_filter = $_GET['tinh'] ?? '';
$xa_filter = $_GET['xa'] ?? '';

// Xây dựng điều kiện thời gian động bằng SQL[cite: 19]
$time_condition = "1=1";
if ($filter_time == 'ngay') {
    $time_condition = "DATE(ngay_bao_cao) = CURDATE()";
} elseif ($filter_time == 'tuan') {
    $time_condition = "YEARWEEK(ngay_bao_cao, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter_time == 'thang') {
    $time_condition = "MONTH(ngay_bao_cao) = MONTH(CURDATE()) AND YEAR(ngay_bao_cao) = YEAR(CURDATE())";
} elseif ($filter_time == 'quy') {
    $time_condition = "QUARTER(ngay_bao_cao) = QUARTER(CURDATE()) AND YEAR(ngay_bao_cao) = YEAR(CURDATE())";
} elseif ($filter_time == 'nam') {
    $time_condition = "YEAR(ngay_bao_cao) = YEAR(CURDATE())";
}

// Điều kiện lọc theo địa bàn[cite: 19]
$location_condition = "";
$params = [];
$types = "";

if (!empty($tinh_filter)) {
    $location_condition .= " AND tinh = ?";
    $params[] = $tinh_filter;
    $types .= "s";
}
if (!empty($xa_filter)) {
    $location_condition .= " AND xa = ?";
    $params[] = $xa_filter;
    $types .= "s";
}

// 1. Lấy tổng số lượng theo trạng thái[cite: 19]
$sql_status = "SELECT trang_thai, COUNT(*) as tong FROM phan_anh_hien_truong WHERE $time_condition $location_condition GROUP BY trang_thai";
$stmt = $ketnoi->prepare($sql_status);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result_status = $stmt->get_result();

// 2. Lấy dữ liệu thống kê nhóm theo Xã (để phân chia khu vực)[cite: 19]
$sql_xa = "SELECT xa, COUNT(*) as tong FROM phan_anh_hien_truong WHERE $time_condition $location_condition GROUP BY xa";
$stmt_xa = $ketnoi->prepare($sql_xa);
if (!empty($params)) {
    $stmt_xa->bind_param($types, ...$params);
}
$stmt_xa->execute();
$result_xa = $stmt_xa->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê Phản ánh hiện trường</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #004a99; --bg: #f8fafc; --text: #1e293b; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.03); }
        .filter-form { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 30px; background: #f1f5f9; padding: 20px; border-radius: 12px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 150px; }
        select, input { padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e2e8f0; padding: 12px; text-align: left; }
        th { background: #f8fafc; color: var(--primary); }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; text-decoration: none; color: var(--primary); font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <a href="demo.php" class="back-btn"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
    <h2><i class="fas fa-chart-bar"></i> Báo cáo Thống kê Phản ánh Hiện trường</h2>
    
    <!-- Thanh tùy chọn lọc thời gian và địa bàn[cite: 19] -->
    <form method="GET" class="filter-form">
        <div class="form-group">
            <label><strong>Thời gian:</strong></label>
            <select name="time">
                <option value="ngay" <?= $filter_time == 'ngay' ? 'selected' : ''; ?>>Hôm nay</option>
                <option value="tuan" <?= $filter_time == 'tuan' ? 'selected' : ''; ?>>Tuần này</option>
                <option value="thang" <?= $filter_time == 'thang' ? 'selected' : ''; ?>>Tháng này</option>
                <option value="quy" <?= $filter_time == 'quy' ? 'selected' : ''; ?>>Quý này</option>
                <option value="nam" <?= $filter_time == 'nam' ? 'selected' : ''; ?>>Năm nay</option>
            </select>
        </div>

        <div class="form-group">
            <label><strong>Tỉnh/Thành phố:</strong></label>
            <select name="tinh" id="filter_province" onchange="loadFilterWards()">
                <option value="">-- Tất cả Tỉnh/Thành --</option>
            </select>
        </div>

        <div class="form-group">
            <label><strong>Xã/Phường:</strong></label>
            <select name="xa" id="filter_ward">
                <option value="">-- Tất cả Phường/Xã --</option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-submit"><i class="fas fa-filter"></i> Lọc dữ liệu</button>
        </div>
    </form>

    <div style="margin-top: 30px;">
        <h3>1. Thống kê theo trạng thái xử lý</h3>
        <table>
            <tr>
                <th>Trạng thái</th>
                <th>Số lượng phản ánh</th>
            </tr>
            <?php while ($row = $result_status->fetch_assoc()): 
                // Quy đổi mã trạng thái sang tên tiếng Việt hiển thị đẹp mắt[cite: 19]
                $maTrangThai = trim($row['trang_thai']);
                if ($maTrangThai == 'dang_xuly') {
                    $tenTrangThai = 'Đang xử lý';
                    $badgeColor = '#0284c7';
                } elseif ($maTrangThai == 'da_hoan_thanh') {
                    $tenTrangThai = 'Đã hoàn thành';
                    $badgeColor = '#10b981';
                } else {
                    $tenTrangThai = !empty($maTrangThai) ? 'Chờ xác minh' : 'Chưa cập nhật';
                    $badgeColor = '#f59e0b';
                }
            ?>
            <tr>
                <td>
                    <span style="color: <?= $badgeColor ?>; font-weight: 600;">
                        <?= $tenTrangThai; ?>
                    </span>
                </td>
                <td><strong><?= $row['tong']; ?></strong></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3 style="margin-top: 40px;">2. Phân chia chi tiết theo Xã/Phường</h3>
        <table>
            <tr>
                <th>Xã/Phường</th>
                <th>Tổng số phản ánh</th>
            </tr>
            <?php if ($result_xa->num_rows > 0): ?>
                <?php while ($row_xa = $result_xa->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row_xa['xa'] ?? 'Chưa cập nhật'); ?>[cite: 19]</td>
                    <td><strong><?= $row_xa['tong']; ?></strong>[cite: 19]</td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2" style="text-align: center; color: #64748b;">Không có dữ liệu theo khu vực này.[cite: 19]</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<script>
    const apiHost = "https://provinces.open-api.vn/api/";[cite: 19]
    
    // Load danh sách tỉnh cho trang thống kê[cite: 19]
    fetch(apiHost + "?depth=1")
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('filter_province');
            data.forEach(p => {
                let selected = (p.name === "<?= $tinh_filter ?>") ? "selected" : "";
                select.innerHTML += `<option value="${p.name}" ${selected}>${p.name}</option>`;
            });
            // Nếu đã chọn tỉnh trước đó thì load luôn danh sách xã tương ứng[cite: 19]
            if(select.value) loadFilterWards();
        });

    function loadFilterWards() {
        let provinceName = document.getElementById('filter_province').value;
        let wardSelect = document.getElementById('filter_ward');
        wardSelect.innerHTML = '<option value="">-- Tất cả Phường/Xã --</option>';[cite: 19]
        
        if(!provinceName) return;

        // Tìm code của tỉnh dựa vào tên để gọi API lấy huyện/xã[cite: 19]
        fetch(apiHost + "?depth=2")
            .then(res => res.json())
            .then(provinces => {
                let matchedProv = provinces.find(p => p.name === provinceName);
                if(matchedProv) {
                    matchedProv.districts.forEach(d => {
                        fetch(apiHost + "d/" + d.code + "?depth=2")
                            .then(res => res.json())
                            .then(dData => {
                                dData.wards.forEach(w => {
                                    let selected = (w.name === "<?= $xa_filter ?>") ? "selected" : "";
                                    wardSelect.innerHTML += `<option value="${w.name}" ${selected}>${w.name}</option>`;
                                });
                            });
                    });
                }
            });
    }
</script>

<!-- Nhúng Pusher JavaScript SDK để nhận real-time -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    var pusher = new Pusher('75402e0c772476a902d9', {
        cluster: 'ap1'
    });

    var channel = pusher.subscribe('phan-anh-channel');
    channel.bind('status-updated', function(data) {
        console.log('Trạng thái thay đổi, đang làm mới trang thống kê...', data);
        // Tự động tải lại trang khi có cập nhật trạng thái từ trang quản lý
        location.reload();
    });
</script>

</body>
</html>