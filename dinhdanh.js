Object.assign(FormHandler, {
    "Đăng ký tài khoản định danh": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px;">
                    <i class="fas fa-user-tag"></i> Đăng ký tài khoản định danh cho trẻ em
                </h2>
                
                <div style="background: #eff6ff; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 14px;">
                    <p style="margin: 0; color: #1e40af;"><strong>Lưu ý:</strong> Việc đăng ký định danh điện tử cho người dưới 14 tuổi được thực hiện thông qua tài khoản của Cha, Mẹ hoặc Người giám hộ hợp pháp.</p>
                </div>

                <form style="display: flex; flex-direction: column; gap: 12px;">
                    <div>
                        <label style="font-weight: 600; font-size: 14px;">Họ tên trẻ (theo Giấy khai sinh)</label>
                        <input type="text" placeholder="Nhập họ tên trẻ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label style="font-weight: 600; font-size: 14px;">Ngày sinh</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; font-size: 14px;">Số định danh cá nhân (nếu có)</label>
                            <input type="text" placeholder="Số ĐDCN" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>

                    <div style="margin-top: 10px;">
                        <label style="font-weight: 600; font-size: 14px;">Tải lên ảnh Giấy khai sinh/Ảnh chân dung</label>
                        <input type="file" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>

                    <button type="button" 
                            onclick="alert('Đã gửi yêu cầu đăng ký định danh thành công! Vui lòng chờ xác nhận.')" 
                            style="width:100%; padding:14px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">
                        Gửi yêu cầu đăng ký
                    </button>
                </form>
            </div>
        `;
    }
});