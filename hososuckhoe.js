// Thêm vào file thutuchanhchinh.js
Object.assign(FormHandler, {
    // ... các thủ tục cũ
    
    "Sổ sức khỏe điện tử": function () {
    return `
    <div style="
        max-width:850px;
        margin:auto;
        background:#ffffff;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 8px 25px rgba(0,0,0,.12);
        font-family:'Segoe UI',sans-serif;
    ">

        <!-- Header -->
        <div style="
            background:linear-gradient(135deg,#0056b3,#0d6efd);
            color:white;
            padding:25px;
            text-align:center;
        ">
            <div style="font-size:45px;">🩺</div>
            <h2 style="margin:10px 0 5px;">SỔ SỨC KHỎE ĐIỆN TỬ</h2>
            <div style="opacity:.9;font-size:14px;">
                Quản lý hồ sơ sức khỏe cá nhân
            </div>
        </div>

        <div style="padding:25px;">

            <!-- Thông tin cá nhân -->
            <div style="
                background:#f8fbff;
                border:1px solid #dbeafe;
                border-radius:15px;
                padding:20px;
                margin-bottom:25px;
            ">

                <h3 style="
                    margin-top:0;
                    color:#0056b3;
                    border-left:5px solid #0d6efd;
                    padding-left:10px;
                ">
                    👤 Thông tin hành chính
                </h3>

                <div style="
                    display:grid;
                    grid-template-columns:repeat(2,1fr);
                    gap:15px;
                    margin-top:15px;
                    font-size:15px;
                ">

                    <div>
                        <span style="color:#666;">Họ và tên</span><br>
                        <strong>Nguyễn Văn A</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày sinh</span><br>
                        <strong>01/01/1990</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Mã BHYT</span><br>
                        <strong>DN479123456789</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Nhóm máu</span><br>
                        <strong style="color:#d90429;">O+</strong>
                    </div>

                </div>

            </div>

            <!-- Tình trạng sức khỏe -->
            <div style="
                display:grid;
                grid-template-columns:repeat(2,1fr);
                gap:18px;
                margin-bottom:25px;
            ">

                <div style="
                    background:#fff7ed;
                    border-left:5px solid #f97316;
                    padding:18px;
                    border-radius:12px;
                ">
                    <div style="font-size:14px;color:#555;">
                        ⚠️ Tiền sử dị ứng
                    </div>
                    <div style="
                        font-size:20px;
                        font-weight:bold;
                        margin-top:8px;
                    ">
                        Không có
                    </div>
                </div>

                <div style="
                    background:#eff6ff;
                    border-left:5px solid #2563eb;
                    padding:18px;
                    border-radius:12px;
                ">
                    <div style="font-size:14px;color:#555;">
                        ❤️ Bệnh mãn tính
                    </div>
                    <div style="
                        font-size:20px;
                        font-weight:bold;
                        margin-top:8px;
                    ">
                        Viêm xoang
                    </div>
                </div>

            </div>

            <!-- Hồ sơ khám -->
            <h3 style="
                color:#0056b3;
                margin-bottom:12px;
            ">
                📋 Hồ sơ khám gần đây
            </h3>

            <table style="
                width:100%;
                border-collapse:collapse;
                overflow:hidden;
                border-radius:10px;
                font-size:14px;
            ">

                <thead>
                    <tr style="
                        background:#0d6efd;
                        color:white;
                    ">
                        <th style="padding:12px;">Ngày khám</th>
                        <th>Chuyên khoa</th>
                        <th>Kết luận</th>
                    </tr>
                </thead>

                <tbody>

                    <tr style="background:#fafafa;">
                        <td style="padding:12px;text-align:center;">20/06/2026</td>
                        <td style="text-align:center;">Tai - Mũi - Họng</td>
                        <td style="text-align:center;">Viêm xoang</td>
                    </tr>

                    <tr>
                        <td style="padding:12px;text-align:center;">10/03/2026</td>
                        <td style="text-align:center;">Khám tổng quát</td>
                        <td style="text-align:center;">Sức khỏe tốt</td>
                    </tr>

                    <tr style="background:#fafafa;">
                        <td style="padding:12px;text-align:center;">05/11/2025</td>
                        <td style="text-align:center;">Nội khoa</td>
                        <td style="text-align:center;">Theo dõi định kỳ</td>
                    </tr>

                </tbody>

            </table>

            <!-- Nút chức năng -->
            <div style="
                display:flex;
                gap:15px;
                margin-top:30px;
            ">

                <button style="
                    flex:1;
                    padding:14px;
                    border:none;
                    border-radius:10px;
                    background:linear-gradient(135deg,#0056b3,#0d6efd);
                    color:white;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    📄 Xuất hồ sơ PDF
                </button>

                <button style="
                    flex:1;
                    padding:14px;
                    border:none;
                    border-radius:10px;
                    background:#eef4ff;
                    color:#0056b3;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    📖 Xem lịch sử khám
                </button>

            </div>

        </div>

    </div>
    `;
},
    
   "Giấy chuyển tuyến": function() {
    return `
        <div style="
            max-width:520px;
            margin:20px auto;
            background:#fff;
            border-radius:16px;
            box-shadow:0 8px 24px rgba(0,0,0,.12);
            overflow:hidden;
            font-family:Arial,sans-serif;
        ">

            <div style="
                background:linear-gradient(135deg,#0056b3,#007bff);
                color:#fff;
                padding:20px;
                text-align:center;
            ">
                <div style="font-size:42px;">🏥</div>
                <h2 style="margin:8px 0 5px;">Tra cứu giấy chuyển tuyến</h2>
                <p style="margin:0;font-size:14px;opacity:.9;">
                    Vui lòng nhập mã giấy chuyển tuyến để tra cứu thông tin.
                </p>
            </div>

            <div style="padding:25px;">

                <label style="
                    display:block;
                    font-weight:bold;
                    color:#333;
                    margin-bottom:8px;
                ">
                    Mã giấy chuyển tuyến
                </label>

                <input
                    type="text"
                    placeholder="Ví dụ: GCT-2026-000123"
                    style="
                        width:100%;
                        padding:13px 15px;
                        border:1px solid #dcdcdc;
                        border-radius:10px;
                        font-size:15px;
                        outline:none;
                        box-sizing:border-box;
                        transition:.3s;
                    "
                    onfocus="this.style.borderColor='#007bff';this.style.boxShadow='0 0 8px rgba(0,123,255,.25)'"
                    onblur="this.style.borderColor='#dcdcdc';this.style.boxShadow='none'"
                >

                <button style="
                    width:100%;
                    margin-top:20px;
                    padding:14px;
                    background:linear-gradient(135deg,#0056b3,#007bff);
                    color:white;
                    border:none;
                    border-radius:10px;
                    font-size:16px;
                    font-weight:bold;
                    cursor:pointer;
                    transition:.3s;
                "
                onmouseover="this.style.opacity='0.9'"
                onmouseout="this.style.opacity='1'">
                    🔍 Tra cứu thông tin
                </button>

                <div style="
                    margin-top:18px;
                    background:#f8f9fa;
                    border-left:4px solid #007bff;
                    padding:12px;
                    border-radius:8px;
                    color:#666;
                    font-size:13px;
                    line-height:1.6;
                ">
                    <b>Lưu ý:</b><br>
                    • Nhập đúng mã giấy chuyển tuyến được cấp.<br>
                    • Kiểm tra lại ký tự nếu hệ thống không tìm thấy dữ liệu.<br>
                    • Liên hệ cơ sở y tế nếu cần hỗ trợ.
                </div>

            </div>
        </div>
    `;
},

   "Giấy hẹn khám lại": function () {
    return `
    <div style="
        max-width:700px;
        margin:20px auto;
        background:#fff;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 8px 25px rgba(0,0,0,.12);
        font-family:'Segoe UI',sans-serif;
    ">

        <!-- Header -->
        <div style="
            background:linear-gradient(135deg,#0056b3,#0d6efd);
            color:white;
            padding:22px;
            text-align:center;
        ">
            <div style="font-size:42px;">📅</div>
            <h2 style="margin:10px 0 5px;">GIẤY HẸN KHÁM LẠI</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Thông tin lịch hẹn tái khám của người bệnh
            </p>
        </div>

        <div style="padding:25px;">

            <!-- Trạng thái -->
            <div style="
                background:#ecfdf5;
                border-left:5px solid #22c55e;
                padding:15px;
                border-radius:12px;
                margin-bottom:20px;
            ">
                <strong style="color:#15803d;">✔ Lịch hẹn còn hiệu lực</strong><br>
                <span style="font-size:14px;color:#555;">
                    Vui lòng đến đúng thời gian ghi trên giấy hẹn.
                </span>
            </div>

            <!-- Thông tin lịch hẹn -->
            <div style="
                background:#f8fbff;
                border:1px solid #dbeafe;
                border-radius:15px;
                padding:20px;
            ">

                <h3 style="
                    margin-top:0;
                    color:#0056b3;
                    border-left:5px solid #0d6efd;
                    padding-left:10px;
                ">
                    🏥 Thông tin lịch hẹn
                </h3>

                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:18px;
                    margin-top:18px;
                    font-size:15px;
                ">

                    <div>
                        <span style="color:#666;">Bệnh viện</span><br>
                        <strong>BV Đa khoa Tỉnh</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Chuyên khoa</span><br>
                        <strong>Tai - Mũi - Họng</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày khám</span><br>
                        <strong>25/07/2026</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Giờ khám</span><br>
                        <strong>08:00</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Bác sĩ phụ trách</span><br>
                        <strong>BS. Nguyễn Văn B</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Số phòng</span><br>
                        <strong>Phòng 203</strong>
                    </div>

                </div>

            </div>

            <!-- Lưu ý -->
            <div style="
                margin-top:20px;
                background:#fff7ed;
                border-left:5px solid #f97316;
                padding:15px;
                border-radius:12px;
                font-size:14px;
                color:#555;
                line-height:1.7;
            ">
                <strong>📌 Lưu ý</strong><br>
                • Có mặt trước giờ hẹn ít nhất 15 phút.<br>
                • Mang theo CCCD/Căn cước và thẻ BHYT (nếu có).<br>
                • Mang theo các kết quả xét nghiệm hoặc đơn thuốc cũ để bác sĩ tiện theo dõi.
            </div>

            <!-- Nút chức năng -->
            <div style="
                display:flex;
                gap:15px;
                margin-top:25px;
            ">

                <button style="
                    flex:1;
                    padding:14px;
                    background:linear-gradient(135deg,#0056b3,#0d6efd);
                    color:white;
                    border:none;
                    border-radius:10px;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    🖨 In giấy hẹn
                </button>

                <button style="
                    flex:1;
                    padding:14px;
                    background:#eef4ff;
                    color:#0056b3;
                    border:none;
                    border-radius:10px;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    📋 Xem chi tiết
                </button>

            </div>

        </div>

    </div>
    `;
},

   "Nhà thuốc": function () {
    return `
    <div style="
        max-width:800px;
        margin:20px auto;
        background:#fff;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 8px 25px rgba(0,0,0,.12);
        font-family:'Segoe UI',sans-serif;
    ">

        <!-- Header -->
        <div style="
            background:linear-gradient(135deg,#0056b3,#0d6efd);
            color:#fff;
            padding:22px;
            text-align:center;
        ">
            <div style="font-size:42px;">💊</div>
            <h2 style="margin:10px 0 5px;">NHÀ THUỐC LIÊN KẾT</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Tra cứu các nhà thuốc được liên kết với hệ thống
            </p>
        </div>

        <div style="padding:25px;">

            <!-- Ô tìm kiếm -->
            <div style="margin-bottom:25px;">
                <input
                    type="text"
                    placeholder="🔍 Nhập tên nhà thuốc hoặc khu vực..."
                    style="
                        width:100%;
                        padding:14px 18px;
                        border:1px solid #d1d5db;
                        border-radius:12px;
                        font-size:15px;
                        outline:none;
                        box-sizing:border-box;
                    ">
            </div>

            <!-- Danh sách -->
            <div style="
                display:flex;
                flex-direction:column;
                gap:15px;
            ">

                <div style="
                    background:#f8fbff;
                    border:1px solid #dbeafe;
                    border-radius:14px;
                    padding:18px;
                ">
                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                    ">
                        <div>
                            <h3 style="margin:0;color:#0056b3;">
                                💊 Nhà thuốc Long Châu
                            </h3>
                            <p style="margin:8px 0;color:#666;font-size:14px;">
                                📍 Quận 1, TP. Hồ Chí Minh
                            </p>
                            <p style="margin:0;color:#22c55e;font-size:14px;">
                                ✔ Đang hoạt động
                            </p>
                        </div>

                        <button style="
                            padding:10px 18px;
                            border:none;
                            border-radius:8px;
                            background:#0d6efd;
                            color:#fff;
                            cursor:pointer;
                            font-weight:600;
                        ">
                            Xem
                        </button>
                    </div>
                </div>

                <div style="
                    background:#f8fbff;
                    border:1px solid #dbeafe;
                    border-radius:14px;
                    padding:18px;
                ">
                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                    ">
                        <div>
                            <h3 style="margin:0;color:#0056b3;">
                                💊 Nhà thuốc Pharmacity
                            </h3>
                            <p style="margin:8px 0;color:#666;font-size:14px;">
                                📍 Quận 3, TP. Hồ Chí Minh
                            </p>
                            <p style="margin:0;color:#22c55e;font-size:14px;">
                                ✔ Đang hoạt động
                            </p>
                        </div>

                        <button style="
                            padding:10px 18px;
                            border:none;
                            border-radius:8px;
                            background:#0d6efd;
                            color:#fff;
                            cursor:pointer;
                            font-weight:600;
                        ">
                            Xem
                        </button>
                    </div>
                </div>

                <div style="
                    background:#f8fbff;
                    border:1px solid #dbeafe;
                    border-radius:14px;
                    padding:18px;
                ">
                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                    ">
                        <div>
                            <h3 style="margin:0;color:#0056b3;">
                                💊 Nhà thuốc An Khang
                            </h3>
                            <p style="margin:8px 0;color:#666;font-size:14px;">
                                📍 Quận Bình Thạnh, TP. Hồ Chí Minh
                            </p>
                            <p style="margin:0;color:#22c55e;font-size:14px;">
                                ✔ Đang hoạt động
                            </p>
                        </div>

                        <button style="
                            padding:10px 18px;
                            border:none;
                            border-radius:8px;
                            background:#0d6efd;
                            color:#fff;
                            cursor:pointer;
                            font-weight:600;
                        ">
                            Xem
                        </button>
                    </div>
                </div>

            </div>

            <!-- Ghi chú -->
            <div style="
                margin-top:25px;
                background:#eff6ff;
                border-left:5px solid #0d6efd;
                padding:15px;
                border-radius:12px;
                font-size:14px;
                color:#555;
            ">
                <strong>📌 Lưu ý</strong><br>
                Danh sách trên bao gồm các nhà thuốc đã được liên kết với hệ thống.
                Người bệnh nên mang theo đơn thuốc điện tử hoặc mã đơn thuốc khi đến mua thuốc.
            </div>

        </div>

    </div>
    `;
},
});