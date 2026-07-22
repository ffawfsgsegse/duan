Object.assign(FormHandler, {
   "Phản ánh kiến nghị": function () {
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
            background:linear-gradient(135deg,#dc2626,#ef4444);
            color:white;
            padding:22px;
            text-align:center;
        ">
            <div style="font-size:42px;">📢</div>
            <h2 style="margin:10px 0 5px;">PHẢN ÁNH - KIẾN NGHỊ</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Tiếp nhận ý kiến phản ánh và kiến nghị của người dân
            </p>
        </div>

        <div style="padding:25px;">

            <!-- Thông tin -->
            <div style="
                background:#fff8f8;
                border-left:5px solid #ef4444;
                padding:15px;
                border-radius:12px;
                margin-bottom:20px;
                color:#555;
                line-height:1.6;
            ">
                <strong>📌 Nội dung tiếp nhận</strong><br>
                Phản ánh các vấn đề liên quan đến y tế, môi trường, an toàn thực phẩm,
                dịch vụ công hoặc các kiến nghị nhằm nâng cao chất lượng phục vụ.
            </div>

            <!-- Tiêu đề -->
            <label style="
                display:block;
                margin-bottom:8px;
                font-weight:600;
                color:#374151;
            ">
                Tiêu đề phản ánh
            </label>

            <input
                type="text"
                placeholder="Nhập tiêu đề..."
                style="
                    width:100%;
                    padding:13px;
                    border:1px solid #d1d5db;
                    border-radius:10px;
                    font-size:15px;
                    margin-bottom:18px;
                    box-sizing:border-box;
                ">

            <!-- Nội dung -->
            <label style="
                display:block;
                margin-bottom:8px;
                font-weight:600;
                color:#374151;
            ">
                Nội dung phản ánh
            </label>

            <textarea
                placeholder="Nhập nội dung phản ánh hoặc kiến nghị..."
                style="
                    width:100%;
                    height:140px;
                    padding:14px;
                    border:1px solid #d1d5db;
                    border-radius:10px;
                    resize:none;
                    font-size:15px;
                    box-sizing:border-box;
                ">
            </textarea>

            <!-- Đính kèm -->
            <div style="margin-top:18px;">
                <label style="
                    display:block;
                    margin-bottom:8px;
                    font-weight:600;
                    color:#374151;
                ">
                    📎 Đính kèm hình ảnh (nếu có)
                </label>

                <input
                    type="file"
                    style="
                        width:100%;
                        padding:10px;
                        border:1px dashed #cbd5e1;
                        border-radius:10px;
                        background:#f8fafc;
                        box-sizing:border-box;
                    ">
            </div>

            <!-- Nút -->
            <div style="
                display:flex;
                gap:15px;
                margin-top:25px;
            ">

                <button style="
                    flex:1;
                    padding:14px;
                    border:none;
                    border-radius:10px;
                    background:#dc2626;
                    color:white;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    📤 Gửi phản ánh
                </button>

                <button style="
                    flex:1;
                    padding:14px;
                    border:none;
                    border-radius:10px;
                    background:#eef2f7;
                    color:#374151;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    🗂 Xem lịch sử
                </button>

            </div>

        </div>

    </div>
    `;
},
    "Chữ ký số": function () {
    return `
    <div style="
        max-width:750px;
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
            <div style="font-size:42px;">✍️</div>
            <h2 style="margin:10px 0 5px;">CHỮ KÝ SỐ CÁ NHÂN</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Quản lý và xác thực chữ ký số phục vụ các giao dịch điện tử.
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
                <strong style="color:#15803d;">✔ Chữ ký số đang hoạt động</strong><br>
                <span style="font-size:14px;color:#555;">
                    Chữ ký số của bạn còn hiệu lực và có thể sử dụng bình thường.
                </span>
            </div>

            <!-- Thông tin -->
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
                    🔐 Thông tin chứng thư số
                </h3>

                <div style="
                    display:grid;
                    grid-template-columns:repeat(2,1fr);
                    gap:18px;
                    margin-top:18px;
                    font-size:15px;
                ">

                    <div>
                        <span style="color:#666;">Chủ sở hữu</span><br>
                        <strong>Nguyễn Văn A</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Nhà cung cấp</span><br>
                        <strong>VNPT-CA</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Mã chứng thư</span><br>
                        <strong>CA-2026-001245</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Trạng thái</span><br>
                        <strong style="color:#16a34a;">Còn hiệu lực</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày cấp</span><br>
                        <strong>01/01/2025</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày hết hạn</span><br>
                        <strong>31/12/2027</strong>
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
                • Không chia sẻ mã PIN hoặc khóa bí mật của chữ ký số.<br>
                • Kiểm tra thời hạn chứng thư để gia hạn trước khi hết hiệu lực.<br>
                • Chữ ký số được sử dụng để ký các hồ sơ và giao dịch điện tử.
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
                    border:none;
                    border-radius:10px;
                    background:linear-gradient(135deg,#0056b3,#0d6efd);
                    color:#fff;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    🔄 Gia hạn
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
                    ✔ Kiểm tra chứng thư
                </button>

            </div>

        </div>

    </div>
    `;
},
   "Tra cứu xuất nhập cảnh": function () {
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
            <div style="font-size:42px;">🛂</div>
            <h2 style="margin:10px 0 5px;">TRA CỨU XUẤT NHẬP CẢNH</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Tra cứu thông tin hộ chiếu và hồ sơ xuất nhập cảnh.
            </p>
        </div>

        <div style="padding:25px;">

            <!-- Hướng dẫn -->
            <div style="
                background:#eff6ff;
                border-left:5px solid #2563eb;
                padding:15px;
                border-radius:12px;
                margin-bottom:20px;
                color:#555;
                line-height:1.6;
            ">
                <strong>📌 Hướng dẫn</strong><br>
                Nhập số hộ chiếu hoặc mã hồ sơ để kiểm tra tình trạng xử lý và lịch sử xuất nhập cảnh.
            </div>

            <!-- Form -->
            <label style="
                display:block;
                font-weight:600;
                color:#374151;
                margin-bottom:8px;
            ">
                Số hộ chiếu
            </label>

            <input
                type="text"
                placeholder="Ví dụ: B12345678"
                style="
                    width:100%;
                    padding:13px;
                    border:1px solid #d1d5db;
                    border-radius:10px;
                    font-size:15px;
                    margin-bottom:18px;
                    box-sizing:border-box;
                ">

            <label style="
                display:block;
                font-weight:600;
                color:#374151;
                margin-bottom:8px;
            ">
                Mã hồ sơ (nếu có)
            </label>

            <input
                type="text"
                placeholder="Ví dụ: HS2026000123"
                style="
                    width:100%;
                    padding:13px;
                    border:1px solid #d1d5db;
                    border-radius:10px;
                    font-size:15px;
                    box-sizing:border-box;
                ">

            <!-- Kết quả mẫu -->
            <div style="
                margin-top:25px;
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
                    📄 Thông tin hồ sơ
                </h3>

                <div style="
                    display:grid;
                    grid-template-columns:repeat(2,1fr);
                    gap:16px;
                    margin-top:18px;
                    font-size:15px;
                ">

                    <div>
                        <span style="color:#666;">Họ và tên</span><br>
                        <strong>Nguyễn Văn A</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Số hộ chiếu</span><br>
                        <strong>B12345678</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Tình trạng hồ sơ</span><br>
                        <strong style="color:#16a34a;">Đã cấp</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày cấp</span><br>
                        <strong>15/04/2026</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Ngày hết hạn</span><br>
                        <strong>15/04/2036</strong>
                    </div>

                    <div>
                        <span style="color:#666;">Cơ quan cấp</span><br>
                        <strong>Cục Quản lý Xuất nhập cảnh</strong>
                    </div>

                </div>

            </div>

            <!-- Nút -->
            <div style="
                display:flex;
                gap:15px;
                margin-top:25px;
            ">

                <button style="
                    flex:1;
                    padding:14px;
                    background:linear-gradient(135deg,#0056b3,#0d6efd);
                    color:#fff;
                    border:none;
                    border-radius:10px;
                    font-size:15px;
                    font-weight:600;
                    cursor:pointer;
                ">
                    🔍 Tra cứu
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
                    📜 Xem lịch sử
                </button>

            </div>

        </div>

    </div>
    `;
},
"Thông tin truy nã": function () {
return `
<div style="max-width:800px;margin:20px auto;background:#fff;border-radius:18px;box-shadow:0 8px 25px rgba(0,0,0,.12);overflow:hidden;font-family:'Segoe UI',sans-serif;">

<div style="background:linear-gradient(135deg,#b91c1c,#ef4444);padding:22px;text-align:center;color:#fff;">
<div style="font-size:42px;">🚨</div>
<h2>TRA CỨU THÔNG TIN TRUY NÃ</h2>
<p>Kiểm tra thông tin theo số CCCD hoặc họ tên.</p>
</div>

<div style="padding:25px;">

<input type="text"
placeholder="Nhập số CCCD hoặc họ tên..."
style="width:100%;padding:13px;border:1px solid #ddd;border-radius:10px;box-sizing:border-box;">

<button style="margin-top:20px;width:100%;padding:14px;background:#dc2626;color:#fff;border:none;border-radius:10px;font-weight:bold;cursor:pointer;">
🔍 Tra cứu
</button>

<div style="margin-top:25px;background:#fff7ed;padding:15px;border-left:5px solid orange;border-radius:10px;">
<b>Kết quả mẫu</b><br>
✔ Không tìm thấy thông tin truy nã.
</div>

</div>
</div>
`;
},
"Dịch vụ ngân hàng": function () {
return `
<div style="max-width:850px;margin:20px auto;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);">

<div style="background:linear-gradient(135deg,#0056b3,#0d6efd);color:white;padding:22px;text-align:center;">
<div style="font-size:42px;">🏦</div>
<h2>DỊCH VỤ NGÂN HÀNG</h2>
</div>

<div style="padding:25px;display:grid;grid-template-columns:repeat(2,1fr);gap:15px;">

<div style="background:#f8fbff;padding:18px;border-radius:12px;">
💳<br><b>Tài khoản</b><br>********6789
</div>

<div style="background:#f8fbff;padding:18px;border-radius:12px;">
💰<br><b>Số dư</b><br>12.500.000 VNĐ
</div>

<div style="background:#f8fbff;padding:18px;border-radius:12px;">
📈<br><b>Tiết kiệm</b><br>50.000.000 VNĐ
</div>

<div style="background:#f8fbff;padding:18px;border-radius:12px;">
🏧<br><b>Ngân hàng</b><br>Vietcombank
</div>

</div>

<div style="padding:20px;">
<button style="width:100%;padding:14px;background:#0d6efd;color:white;border:none;border-radius:10px;">Xem chi tiết</button>
</div>

</div>
`;
},
"Ví điện tử": function () {
return `
<div style="max-width:750px;margin:auto;background:white;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);">

<div style="background:linear-gradient(135deg,#ec4899,#f43f5e);color:white;padding:22px;text-align:center;">
<div style="font-size:42px;">👛</div>
<h2>VÍ ĐIỆN TỬ</h2>
</div>

<div style="padding:25px;">

<div style="background:#fff1f2;padding:18px;border-radius:12px;">
<b>Số dư ví</b>
<h2>2.450.000 VNĐ</h2>
</div>

<div style="margin-top:20px;display:flex;gap:10px;">

<button style="flex:1;padding:14px;background:#f43f5e;color:white;border:none;border-radius:10px;">
💸 Chuyển tiền
</button>

<button style="flex:1;padding:14px;background:#fce7f3;color:#f43f5e;border:none;border-radius:10px;">
📜 Lịch sử
</button>

</div>

</div>
</div>
`;
},
"Bảo hiểm": function () {
return `
<div style="max-width:800px;margin:auto;background:#fff;border-radius:18px;box-shadow:0 8px 25px rgba(0,0,0,.12);overflow:hidden;">

<div style="background:linear-gradient(135deg,#059669,#10b981);color:white;padding:22px;text-align:center;">
<div style="font-size:42px;">🛡️</div>
<h2>BẢO HIỂM</h2>
</div>

<div style="padding:25px;">

<div style="background:#ecfdf5;padding:20px;border-radius:12px;">
<b>Mã BHYT:</b> DN479123456789<br>
<b>Trạng thái:</b> ✔ Còn hiệu lực<br>
<b>Ngày hết hạn:</b> 31/12/2027
</div>

<button style="margin-top:20px;width:100%;padding:14px;background:#10b981;color:white;border:none;border-radius:10px;">
Xem quyền lợi BHYT
</button>

</div>
</div>
`;
},
"Dịch vụ hàng không": function () {
return `
<div style="max-width:800px;margin:auto;background:white;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);">

<div style="background:linear-gradient(135deg,#2563eb,#3b82f6);padding:22px;color:white;text-align:center;">
<div style="font-size:42px;">✈️</div>
<h2>DỊCH VỤ HÀNG KHÔNG</h2>
</div>

<div style="padding:25px;">

<input type="text"
placeholder="Nhập mã chuyến bay..."
style="width:100%;padding:13px;border:1px solid #ddd;border-radius:10px;">

<button style="margin-top:20px;width:100%;padding:14px;background:#2563eb;color:white;border:none;border-radius:10px;">
Tra cứu chuyến bay
</button>

</div>
</div>
`;
},
"Thông tin sử dụng điện": function () {
return `
<div style="max-width:800px;margin:auto;background:white;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);">

<div style="background:linear-gradient(135deg,#f59e0b,#f97316);color:white;padding:22px;text-align:center;">
<div style="font-size:42px;">⚡</div>
<h2>THÔNG TIN SỬ DỤNG ĐIỆN</h2>
</div>

<div style="padding:25px;">

<div style="background:#fffbeb;padding:18px;border-radius:12px;">
<b>Khách hàng:</b> Nguyễn Văn A<br>
<b>Sản lượng:</b> 235 kWh<br>
<b>Tiền điện:</b> 615.000 VNĐ
</div>

<button style="margin-top:20px;width:100%;padding:14px;background:#f59e0b;color:white;border:none;border-radius:10px;">
Xem hóa đơn
</button>

</div>
</div>
`;
},
"Thông tin cho CQNN": function () {
return `
<div style="max-width:850px;margin:auto;background:white;border-radius:18px;overflow:hidden;box-shadow:0 8px 25px rgba(0,0,0,.12);">

<div style="background:linear-gradient(135deg,#4f46e5,#6366f1);padding:22px;color:white;text-align:center;">
<div style="font-size:42px;">🏛️</div>
<h2>THÔNG TIN CHO CƠ QUAN NHÀ NƯỚC</h2>
</div>

<div style="padding:25px;">

<div style="background:#eef2ff;padding:18px;border-radius:12px;line-height:1.8;">
<b>Họ tên:</b> Nguyễn Văn A<br>
<b>CCCD:</b> 012345678901<br>
<b>Địa chỉ:</b> TP. Hồ Chí Minh<br>
<b>Tình trạng:</b> ✔ Đã xác thực
</div>

<div style="display:flex;gap:15px;margin-top:20px;">

<button style="flex:1;padding:14px;background:#4f46e5;color:white;border:none;border-radius:10px;">
📄 Chia sẻ
</button>

<button style="flex:1;padding:14px;background:#eef2ff;color:#4f46e5;border:none;border-radius:10px;">
👁 Xem chi tiết
</button>

</div>

</div>

</div>
`;
},
    // Bạn tiếp tục bổ sung các dịch vụ khác theo mẫu này...
});