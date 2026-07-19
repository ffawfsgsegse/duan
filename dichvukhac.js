Object.assign(FormHandler, {
    "Phản ánh kiến nghị": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;"><i class="fas fa-envelope-open-text"></i> Phản ánh kiến nghị</h2>
                <p>Gửi ý kiến đóng góp hoặc phản ánh về các vấn đề dân sinh, trật tự đô thị tại địa phương.</p>
                <textarea placeholder="Nhập nội dung phản ánh của bạn..." style="width:100%; height:100px; padding:10px; border:1px solid #ccc; border-radius:8px;"></textarea>
                <button style="width:100%; margin-top:10px; padding:12px; background:#e11d48; color:white; border:none; border-radius:8px;">Gửi phản ánh</button>
            </div>
        `;
    },
    "Chữ ký số": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;"><i class="fas fa-signature"></i> Chữ ký số</h2>
                <p>Quản lý và sử dụng chữ ký số cá nhân để xác thực giao dịch điện tử.</p>
                <div style="background:#f1f5f9; padding:15px; border-radius:8px;">
                    <strong>Trạng thái:</strong> Còn hiệu lực <br>
                    <strong>Thời hạn đến:</strong> 31/12/2027
                </div>
                <button style="width:100%; margin-top:15px; padding:12px; background:#004a99; color:white; border:none; border-radius:8px;">Gia hạn / Kiểm tra</button>
            </div>
        `;
    },
    "Tra cứu xuất nhập cảnh": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;"><i class="fas fa-passport"></i> Tra cứu xuất nhập cảnh</h2>
                <p>Kiểm tra tình trạng hồ sơ hộ chiếu và thông tin di chuyển quốc tế.</p>
                <input type="text" placeholder="Số hộ chiếu" style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:8px;">
                <button style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px;">Tra cứu kết quả</button>
            </div>
        `;
    }
    // Bạn tiếp tục bổ sung các dịch vụ khác theo mẫu này...
});