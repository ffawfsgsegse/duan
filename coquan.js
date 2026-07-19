Object.assign(FormHandler, {
    "Toà án": function() {
        return `
            <div style="padding: 25px; text-align: center; font-family: sans-serif;">
                <i class="fas fa-landmark" style="font-size: 50px; color: #004a99; margin-bottom: 20px;"></i>
                <h2 style="color: #004a99;">Thông báo từ Toà án</h2>
                <div style="background: #f1f5f9; padding: 20px; border-radius: 15px; text-align: left; margin: 15px 0;">
                    <p style="margin: 0; color: #475569;">Bạn hiện không có thông báo mới từ Toà án.</p>
                </div>
                <button type="button" onclick="renderServices()" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; cursor:pointer;">Quay lại</button>
            </div>
        `;
    },
    "Thi hành án dân sự": function() {
        return `
            <div style="padding: 25px; text-align: center; font-family: sans-serif;">
                <i class="fas fa-gavel" style="font-size: 50px; color: #e11d48; margin-bottom: 20px;"></i>
                <h2 style="color: #004a99;">Thi hành án dân sự</h2>
                <div style="border: 1px solid #e2e8f0; padding: 20px; border-radius: 15px; margin: 15px 0; background: #fffdfd;">
                    <p style="font-weight: 600;">Trạng thái: <strong>Không có hồ sơ</strong></p>
                    <p style="font-size: 0.9rem; color: #64748b;">Mọi thay đổi về hồ sơ thi hành án sẽ được thông báo tại đây.</p>
                </div>
                <button type="button" onclick="renderServices()" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; cursor:pointer;">Quay lại</button>
            </div>
        `;
    }
});