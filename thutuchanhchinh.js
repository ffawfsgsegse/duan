// Nội dung file: thutuchanhchinh.js
const FormHandler = {
    "Thông báo lưu trú": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px;">Thông báo lưu trú</h2>
                <form id="form-luu-tru" style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người lưu trú</label>
                        <input type="text" placeholder="Nhập họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD/Định danh</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ngày sinh</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>

                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ lưu trú</label>
                        <input type="text" placeholder="Số nhà, đường, phường/xã" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Từ ngày</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Đến ngày</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>

                    <button type="button" 
                            onclick="alert('Đã gửi thông báo lưu trú thành công!')" 
                            style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">
                        Gửi thông báo
                    </button>
                </form>
            </div>
        `;
    },
    "Đăng ký tạm trú": function() {
        return `
            <div style="padding: 20px; text-align: left;">
                <h2 style="color: #004a99;">Đăng ký tạm trú</h2>
                <form>
                    <input type="text" placeholder="Họ tên" style="width:100%; padding:10px; margin-bottom:10px;">
                    <button type="button" onclick="alert('Đã đăng ký!')" style="width:100%; padding:10px; background:#004a99; color:white; border:none;">Đăng ký</button>
                </form>
            </div>
        `;
    }
    // Bạn cứ tiếp tục thêm các thủ tục khác vào đây...
};