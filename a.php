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
            cursor: pointer; font-weight: 500; transition: 0.3s;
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
         /* Thêm vào phần <style> */
         .service-item {
         border: 1px solid #e2e8f0; 
         padding: 15px; 
            border-radius: 16px; 
            text-align: center; 
         transition: 0.3s;
            cursor: pointer;
         }
         .service-item:hover {
            border-color: #004a99;
         background-color: #eff6ff;
            }
         .service-item i {
             color: #e11d48; /* Màu đỏ cho icon */
            font-size: 24px;
            margin-bottom: 8px;
            display: block;
         }
            .service-item p {
         font-size: 12px;
         margin: 0;
         font-weight: 500;
            }
    </style>
</head>
<body>

<nav style="background: white; padding: 15px 50px; display: flex; justify-content: flex-end; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
    <a href="quanly_phananh.php" style="background: #e11d48; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="fas fa-tasks"></i> Quản lý phản ánh
    </a>
</nav>

<div class="main-wrapper">
    <section class="search-main-card">
        <div class="left-side">
            <div style="color: var(--primary); font-weight: 700; margin-bottom: 10px;"><i class="fas fa-shield-halved"></i> DỊCH VỤ CÔNG QUỐC GIA</div>
            <h1>Tìm kiếm thủ tục nhanh chóng và chính xác</h1>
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

    <h2 style="text-align: center;">Tiếp nhận phản ánh hiện trường</h2>
    <div class="filter-bar">
        <a href="moitruong.php?linh_vuc_id=1" class="filter-btn" style="text-decoration: none;"><i class="fas fa-leaf"></i> Môi trường</a>
        <button class="filter-btn"><i class="fas fa-users"></i> Trật tự công cộng</button>
        <a href="ansinhxahoi.php?linh_vuc_id=1" class="filter-btn" style="text-decoration: none;"><i class="fas fa-leaf"></i> An sinh xã hội</a>
        <button class="filter-btn"><i class="fas fa-fire-extinguisher"></i> PCCC & Cứu nạn</button>
        <button class="filter-btn"><i class="fas fa-fire-extinguisher"></i> An toàn hạ tầng</button>
        <button class="filter-btn"><i class="fas fa-fire-extinguisher"></i> Trật tự đô thị</button>
        <button class="filter-btn"><i class="fas fa-heart"></i> Sự cố kỹ thuật</button>
        <button class="filter-btn"><i class="fas fa-heart"></i> Y tế/An toàn TP</button>
    </div>

    <main class="container-reflect">
        <div class="card"><h3><i class="fas fa-trash-alt" style="color: var(--primary);"></i> Nhà hàng A xả thải</h3><p>Vị trí: Đường 3/2, Phường 1...</p></div>
        <div class="card"><h3><i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> Cháy rừng ven khu dân cư</h3><p>Vị trí: Khu vực đồi thông...</p></div>
    </main>

    <div class="dashboard-grid">
        <div class="news-card">
            <h2><i class="fas fa-bell" style="color: #f59e0b;"></i> Thông báo mới</h2>
            <div class="news-item">
                <div style="background: #f1f5f9; padding: 10px; border-radius: 12px; text-align: center;">15<br>Th12</div>
                <div><h4 style="margin:0;">Cập nhật quy định thường trú 2024</h4><p style="font-size: 0.85rem;">Quy trình rút gọn qua VNeID.</p></div>
            </div>
        </div>
        <div class="side-widgets">
            <div class="widget ai-widget">
                <div><h3>Trợ lý AI</h3><p style="font-size: 0.9rem; opacity: 0.9;">Giải đáp thủ tục 24/7</p></div>
                <button class="btn-widget">Bắt đầu hỏi <i class="fas fa-arrow-right"></i></button>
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
    // Chỉ giữ lại hàm này, xóa các hàm openServiceForm cũ đi
    function openServiceForm(serviceName) {
    if (serviceName === 'Tích hợp giấy tờ') {
        window.location.href = 'tichhopgiayto.php';
        return;
    }
    if (serviceName === 'Xuất trình giấy tờ') {
        window.location.href = 'xuattrinhgiayto.php';
        return;
    }
    if (serviceName === 'Thông tin cá nhân') {
        window.location.href = 'thongtincanhan.php';
        return;
    }
    if (serviceName === 'Thẻ Căn cước/CCCD') {
        window.location.href = 'thecancuoc.php';
        return;
    }
    if (serviceName === 'Đăng ký xe') {
        window.location.href = 'dangkyxe.php';
        return;
    }
    if (serviceName === 'Thẻ BHYT') {
        window.location.href = 'thebaohiemyte.php';
        return;
    }
    if (serviceName === 'Số điện thoại') {
        window.location.href = 'sodienthoai.php';
        return;
    }
    if (serviceName === 'Bảo hiểm') {
        window.location.href = 'baohiem.php';
        return;
    }
    if (serviceName === 'Bằng cấp, chứng chỉ') {
        window.location.href = 'bangcap.php';
        return;
    }
    if (serviceName === 'Vé giao thông') {
        window.location.href = 'vegiaothong.php';
        return;
    }
    if (serviceName === 'Điểm của GPLX') {
        window.location.href = 'diemgplx.php';
        return;
    }
    if (serviceName === 'Giấy phép lái xe') {
        window.location.href = 'giaypheplaixe.php';
        return;
    }
    if (serviceName === 'Thông tin cư trú') {
        window.location.href = 'thongtincu%20tru.php';
        return;
    }
    if (serviceName === 'Người phụ thuộc') {
        window.location.href = 'nguoiphuthuoc.php';
        return;
    }
    if (serviceName === 'GCN quyền sử dụng đất') {
        window.location.href = 'giaychungnhanquyensudungdat.php';
        return;
    }
    if (serviceName === 'Học bạ') {
        window.location.href = 'hocba.php';
        return;
    }
    if (serviceName === 'GCN đăng ký tàu cá') {
        window.location.href = 'GCNdangkytauca.php';
        return;
    }
    if (serviceName === 'Bảo hiểm xã hội') {
        window.location.href = 'baohiemxahoi.php';
        return;
    }
    if (serviceName === 'Hộ chiếu') {
        window.location.href = 'hochieu.php';
        return;
    }
    if (serviceName === 'Thông tin thuế') {
        window.location.href = 'thongtinthue.php';
        return;
    }
    if (serviceName === 'Tình trạng hôn nhân') {
        window.location.href = 'tinhtranghonnhan.php';
        return;
    }
    if (serviceName === 'Thông tin Lý lịch tư pháp') {
        window.location.href = 'thongtinlylichtuphap.php';
        return;
    }

    const modalContent = document.getElementById('services-container');
    
    // Kiểm tra an toàn: FormHandler phải tồn tại và chứa serviceName
    if (typeof FormHandler !== 'undefined' && FormHandler[serviceName]) {
        modalContent.innerHTML = FormHandler[serviceName]() + 
        `<button type="button" onclick="renderServices()" style="margin-top:10px; background:#e2e8f0; border:none; padding:10px; width:100%; cursor:pointer;">Quay lại</button>`;
    } else {
        // Log lỗi ra console để debug nếu không hiển thị
        console.error("Lỗi: FormHandler không tồn tại hoặc không tìm thấy hàm cho:", serviceName);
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
                             onclick="openServiceForm('${item.name}')"> <!-- ĐÃ THÊM ONCLICK -->
                            <i class="${item.icon}" style="color:#e11d48; font-size:22px;"></i>
                            <div style="font-size:10px; margin-top:8px; line-height:1.2; font-weight: 500;">${item.name}</div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `).join('');
    }

    // HÀM ĐÃ ĐƯỢC DI CHUYỂN RA NGOÀI renderServices
    //    function openServiceForm(serviceName) {
    //     const modalContent = document.getElementById('services-container');
    
    //     // Kiểm tra xem dịch vụ có trong FormHandler không
    //     if (FormHandler[serviceName]) {
    //         modalContent.innerHTML = FormHandler[serviceName]() + 
    //         `<button type="button" onclick="renderServices()" style="margin-top:10px; background:#e2e8f0; border:none; padding:10px; width:100%; cursor:pointer;">Quay lại</button>`;
    //     } else {
    //         modalContent.innerHTML = `<div style="padding: 20px;">Chức năng này đang được cập nhật.</div>
    //         <button onclick="renderServices()">Quay lại</button>`;
    //     }
    //     }

    function openModal() { document.getElementById('detailModal').style.display = 'flex'; renderServices(); }
    function closeModal() { document.getElementById('detailModal').style.display = 'none'; }

    window.onload = renderServices;
</script>


</body>
</html>