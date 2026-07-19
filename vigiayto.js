

Object.assign(FormHandler, {
    "Thẻ Căn cước/CCCD": function() {
        return `
            <div style="padding: 20px; text-align: center; font-family: sans-serif;">
                <h2 style="color: #004a99;"><i class="fas fa-id-card"></i> Thông tin Căn cước</h2>
                <div style="background: linear-gradient(135deg, #004a99, #0066cc); color: white; padding: 20px; border-radius: 15px; text-align: left; margin: 15px 0;">
                    <p style="margin: 0; font-size: 0.8rem; opacity: 0.8;">Họ và tên</p>
                    <h3 style="margin: 5px 0;">NGUYỄN VĂN A</h3>
                    <p style="margin: 0; font-size: 0.9rem;">Số: 079xxxxxxxxx</p>
                    <p style="margin: 10px 0 0 0; font-size: 0.8rem;">Ngày sinh: 01/01/1990</p>
                </div>
                <div style="padding: 10px; background: white; border: 1px solid #ccc; display: inline-block;">
                    <i class="fas fa-qrcode" style="font-size: 80px; color: #333;"></i>
                </div>
                <p style="font-size: 0.8rem; color: #64748b; margin-top: 10px;">Sử dụng mã QR này để xuất trình tại các cơ quan chức năng</p>
            </div>
        `;
    },
    "Giấy phép lái xe": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;"><i class="fas fa-id-badge"></i> Giấy phép lái xe</h2>
                <div style="border: 1px solid #e2e8f0; padding: 15px; border-radius: 12px; background: #f8fafc;">
                    <p><strong>Hạng:</strong> B2</p>
                    <p><strong>Số GPLX:</strong> 790123456789</p>
                    <p><strong>Ngày cấp:</strong> 15/05/2023</p>
                    <p><strong>Ngày hết hạn:</strong> 15/05/2033</p>
                </div>
                <button style="width:100%; margin-top:15px; padding:12px; background:#004a99; color:white; border:none; border-radius:8px;">Kiểm tra vi phạm giao thông</button>
            </div>
        `;
    },
    "Thẻ BHYT": function() {
        return `
            <div style="padding: 20px; text-align: center;">
                <h2 style="color: #004a99;"><i class="fas fa-heartbeat"></i> Thẻ BHYT</h2>
                <div style="border: 2px dashed #004a99; padding: 20px; border-radius: 15px; margin: 15px 0;">
                    <p style="font-size: 1.2rem; font-weight: bold;">Mã số: DN479123456789</p>
                    <p>Giá trị sử dụng từ: 01/01/2026</p>
                </div>
                <button style="width:100%; padding:12px; background:#22c55e; color:white; border:none; border-radius:8px;">Tải xuống thẻ BHYT điện tử</button>
            </div>
        `;
    }
});
