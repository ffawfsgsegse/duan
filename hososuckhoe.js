// Thêm vào file thutuchanhchinh.js
Object.assign(FormHandler, {
    // ... các thủ tục cũ
    
    "Sổ sức khỏe điện tử": function() {
    return `
        <div style="padding: 20px; text-align: left; font-family: sans-serif;">
            <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px;">Sổ sức khỏe điện tử</h2>
            
            <!-- Thông tin cá nhân -->
            <div style="background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
                <h3 style="margin-top: 0; font-size: 16px; color: #334155;">Thông tin hành chính</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 14px;">
                    <p><strong>Họ tên:</strong> Nguyễn Văn A</p>
                    <p><strong>Ngày sinh:</strong> 01/01/1990</p>
                    <p><strong>Mã BHYT:</strong> DN479123456789</p>
                    <p><strong>Nhóm máu:</strong> O+</p>
                </div>
            </div>

            <!-- Tiền sử sức khỏe -->
            <div style="margin-bottom: 20px;">
                <h3 style="font-size: 16px; color: #334155;">Thông tin y tế</h3>
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <tr style="background: #f1f5f9;">
                        <th style="padding: 10px; border: 1px solid #e2e8f0;">Tiền sử dị ứng</th>
                        <th style="padding: 10px; border: 1px solid #e2e8f0;">Bệnh mãn tính</th>
                    </tr>
                    <tr>
                        <td style="padding: 10px; border: 1px solid #e2e8f0; text-align: center;">Không có</td>
                        <td style="padding: 10px; border: 1px solid #e2e8f0; text-align: center;">Viêm xoang</td>
                    </tr>
                </table>
            </div>

            <button style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:600; cursor:pointer;">
                <i class="fas fa-file-medical"></i> Xuất hồ sơ PDF
            </button>
            <button style="width:100%; padding:12px; background:#f1f5f9; color:#475569; border:none; border-radius:8px; font-weight:600; cursor:pointer; margin-top:10px;">
                Xem lịch sử khám chi tiết
            </button>
        </div>
    `;
},
    
    "Giấy chuyển tuyến": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;">Giấy chuyển tuyến</h2>
                <input type="text" placeholder="Nhập mã giấy chuyển tuyến" style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:8px;">
                <button style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px;">Tra cứu thông tin</button>
            </div>
        `;
    },

    "Giấy hẹn khám lại": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;">Giấy hẹn khám lại</h2>
                <p>Thông tin lịch hẹn gần nhất:</p>
                <div style="border: 1px solid #e2e8f0; padding: 15px; border-radius: 8px; margin: 10px 0;">
                    <strong>Bệnh viện:</strong> BV Đa Khoa Tỉnh<br>
                    <strong>Thời gian:</strong> 08:00 - 25/07/2026
                </div>
            </div>
        `;
    },

    "Nhà thuốc": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;">Danh sách nhà thuốc liên kết</h2>
                <input type="text" placeholder="Tìm kiếm nhà thuốc gần bạn..." style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:8px;">
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 10px 0; border-bottom: 1px solid #eee;">Nhà thuốc Long Châu - Q.1</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid #eee;">Nhà thuốc Pharmacity - Q.3</li>
                </ul>
            </div>
        `;
    }
});