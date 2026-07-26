// Nội dung file: thutuchanhchinh.js



const styles = {
    container: 'padding: 20px; text-align: left; font-family: sans-serif;',
    title: 'color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-top: 0;',
    form: 'display: flex; flex-direction: column; gap: 15px;',
    label: 'font-weight: 600; display: block; margin-bottom: 5px; font-size: 14px;',
    input: 'width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size: 14px;',
    grid2: 'display: grid; grid-template-columns: 1fr 1fr; gap: 15px;',
    btnSubmit: 'width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;',
    btnBack: 'width:100%; padding:12px; background:#e2e8f0; color:#333; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;',
    btnClose: 'width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;'
};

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
        <div style="padding: 20px; text-align: left; font-family: sans-serif;">
            <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đăng ký tạm trú</h2>
            <form id="form-tam-tru" style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người đăng ký</label>
                    <input type="text" placeholder="Nhập đầy đủ họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD/Định danh</label>
                        <input type="text" placeholder="Nhập số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số điện thoại liên hệ</label>
                        <input type="tel" placeholder="Nhập số điện thoại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                </div>

                <div>
                    <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ chỗ ở hiện tại muốn đăng ký tạm trú</label>
                    <input type="text" placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nội dung đề nghị</label>
                        <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; background: #fff;">
                            <option value="dang-ky">Đăng ký tạm trú mới</option>
                            <option value="gia-han">Gia hạn tạm trú</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Đến ngày</label>
                        <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                </div>

                <div>
                    <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ tên chủesin (hoặc người cho chỗ ở hợp pháp) đồng ý cho đăng ký</label>
                    <input type="text" placeholder="Nhập họ tên chủ hộ/chủ nhà" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                </div>

                <button type="button" 
                        onclick="alert('Hồ sơ đăng ký tạm trú đã được gửi thành công!')" 
                        style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px; transition: background 0.3s;">
                    Gửi hồ sơ đăng ký
                </button>
            </form>
        </div>
    `;
},
    "Đăng ký thường trú": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đăng ký thường trú</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người đăng ký</label>
                        <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mã số hộ gia đình (nếu có)</label>
                            <input type="text" placeholder="Mã hộ gia đình" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ đề nghị chuyển đến thường trú</label>
                        <input type="text" placeholder="Địa chỉ đầy đủ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ tên chủ hộ đồng ý cho nhập khẩu</label>
                        <input type="text" placeholder="Họ tên chủ hộ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu đăng ký thường trú!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu</button>
                </form>
            </div>
        `;
    },

    "Khai báo tạm vắng": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Khai báo tạm vắng</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người khai báo</label>
                        <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số điện thoại</label>
                            <input type="tel" placeholder="Số điện thoại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Lý do tạm vắng</label>
                        <input type="text" placeholder="VD: Đi công tác, du lịch dài ngày..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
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
                    <button type="button" onclick="alert('Đã khai báo tạm vắng thành công!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Xác nhận khai báo</button>
                </form>
            </div>
        `;
    },

    "Điều chỉnh thông tin cư trú": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Điều chỉnh thông tin cư trú trong Cơ sở dữ liệu về cư trú</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                        <input type="text" placeholder="Họ tên đầy đủ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nội dung cần điều chỉnh</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Thay đổi thông tin cá nhân</option>
                                <option>Đính chính thông tin sai sót</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Chi tiết nội dung đề nghị điều chỉnh</label>
                        <textarea placeholder="Mô tả cụ thể thông tin cần sửa đổi..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; height:80px; box-sizing:border-box;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu điều chỉnh thông tin!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu</button>
                </form>
            </div>
        `;
    },

    "Xác nhận thông tin cư trú": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Xác nhận thông tin cư trú</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người yêu cầu</label>
                        <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Hình thức nhận kết quả</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Trực tuyến (Cổng dịch vụ công)</option>
                                <option>Nhận trực tiếp tại cơ quan công an</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mục đích sử dụng xác nhận</label>
                        <input type="text" placeholder="VD: Làm thủ tục vay vốn, học tập..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Yêu cầu cấp xác nhận cư trú đã được ghi nhận!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Yêu cầu xác nhận</button>
                </form>
            </div>
        `;
    },

    "Xóa đăng ký thường trú": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Xóa đăng ký thường trú</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người cần xóa đăng ký</label>
                        <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Lý do xóa đăng ký</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Chuyển nơi cư trú khác</option>
                                <option>Đã chết / Tuyên bố mất tích</option>
                                <option>Ra nước ngoài định cư</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ thường trú hiện tại</label>
                        <input type="text" placeholder="Địa chỉ hiện tại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu xóa đăng ký thường trú!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu xóa</button>
                </form>
            </div>
        `;
    },

    "Cấp thẻ CC người dưới 14 tuổi": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp thẻ Căn cước cho người dưới 14 tuổi</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên trẻ em</label>
                            <input type="text" placeholder="Họ tên trẻ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ngày sinh của trẻ</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ tên Cha/Mẹ/Người đại diện</label>
                            <input type="text" placeholder="Họ tên người giám hộ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD người đại diện</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nơi đăng ký thường trú của trẻ</label>
                        <input type="text" placeholder="Địa chỉ thường trú" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp thẻ căn cước dưới 14 tuổi!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Đăng ký cấp thẻ</button>
                </form>
            </div>
        `;
    },

    "Cấp thẻ CC người từ 14 tuổi": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp thẻ Căn cước cho người từ đủ 14 tuổi trở lên</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên khai sinh</label>
                            <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ngày sinh</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số điện thoại liên hệ</label>
                            <input type="tel" placeholder="Số điện thoại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nơi đăng ký nhận kết quả</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Công an cấp huyện</option>
                                <option>Nhận qua bưu điện (Chuyển phát)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nơi thường trú</label>
                        <input type="text" placeholder="Địa chỉ thường trú" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp thẻ căn cước từ 14 tuổi!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Đặt lịch thu nhận</button>
                </form>
            </div>
        `;
    },

    "Cấp đổi thẻ Căn cước": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp đổi thẻ Căn cước</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                            <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số định danh / Số thẻ CC hiện tại</label>
                            <input type="text" placeholder="Số CCCD 12 số" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Lý do cấp đổi</label>
                        <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                            <option>Đến tuổi đổi thẻ (25, 40, 60 tuổi)</option>
                            <option>Thay đổi thông tin nhân thân</option>
                            <option>Thẻ bị hư hỏng, sai sót thông tin</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số điện thoại liên hệ</label>
                        <input type="tel" placeholder="Số điện thoại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu cấp đổi thẻ căn cước!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu cấp đổi</button>
                </form>
            </div>
        `;
    },

    "Cấp lại thẻ Căn cước": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp lại thẻ Căn cước</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                            <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số định danh / Số thẻ CC bị mất</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Lý do cấp lại</label>
                        <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                            <option>Bị mất thẻ Căn cước</option>
                            <option>Được trở lại quốc tịch Việt Nam</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ thường trú</label>
                        <input type="text" placeholder="Địa chỉ đầy đủ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu cấp lại thẻ căn cước!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu cấp lại</button>
                </form>
            </div>
        `;
    },

    "Xác nhận CMND 09 số": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Xác nhận số Chứng minh nhân dân 09 số</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                            <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD hiện tại (12 số)</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CMND 09 số cũ cần xác nhận</label>
                            <input type="text" placeholder="Số CMND 09 số" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ngày cấp CMND cũ (nếu nhớ)</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mục đích xác nhận</label>
                        <input type="text" placeholder="VD: Giao dịch ngân hàng, đất đai..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu xác nhận CMND 09 số!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi yêu cầu xác nhận</button>
                </form>
            </div>
        `;
    },

    "Cấp phiếu lý lịch tư pháp": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp Phiếu lý lịch tư pháp</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                            <input type="text" placeholder="Họ và tên" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD / Hộ chiếu</label>
                            <input type="text" placeholder="Số giấy tờ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Loại Phiếu lý lịch tư pháp</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Phiếu số 1</option>
                                <option>Phiếu số 2</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số lượng yêu cầu cấp</label>
                            <input type="number" value="1" min="1" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mục đích xin cấp phiếu</label>
                        <input type="text" placeholder="VD: Xin việc làm, đi lao động nước ngoài..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi tờ khai cấp phiếu lý lịch tư pháp!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi tờ khai</button>
                </form>
            </div>
        `;
    },

    "Đăng ký xe lần đầu": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đăng ký xe lần đầu</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên chủ xe</label>
                            <input type="text" placeholder="Họ và tên chủ xe" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD / Mã định danh</label>
                            <input type="text" placeholder="Số CCCD" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Loại phương tiện</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Ô tô</option>
                                <option>Xe máy / Mô tô</option>
                                <option>Xe máy điện</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nhãn hiệu xe</label>
                            <input type="text" placeholder="VD: Honda, Toyota, Yamaha..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số khung</label>
                            <input type="text" placeholder="Nhập số khung xe" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số máy</label>
                            <input type="text" placeholder="Nhập số máy xe" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã gửi tờ khai đăng ký xe lần đầu!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi tờ khai đăng ký xe</button>
                </form>
            </div>
        `;
    },

    "Đăng ký khai tử, xóa ĐK thường trú, mai táng phí": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đăng ký khai tử, xóa đăng ký thường trú, giải quyết mai táng phí</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người người khai báo</label>
                            <input type="text" placeholder="Họ và tên người khai" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mối quan hệ với người mất</label>
                            <input type="text" placeholder="VD: Vợ, Chồng, Con..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người mất</label>
                            <input type="text" placeholder="Họ và tên người mất" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ngày mất</label>
                            <input type="date" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nguyên nhân / Nơi mất</label>
                        <input type="text" placeholder="Ghi rõ bệnh viện hoặc tại nhà..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi hồ sơ liên thông khai tử thành công!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi hồ sơ liên thông</button>
                </form>
            </div>
        `;
    },

    "Cấp hộ chiếu phổ thông": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Cấp hộ chiếu phổ thông ở trong nước</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên</label>
                            <input type="text" placeholder="Họ và tên đầy đủ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD 12 số" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Nội dung đề nghị</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Cấp hộ chiếu lần đầu</option>
                                <option>Cấp lại do hết hạn</option>
                                <option>Cấp lại do mất</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Hình thức nhận kết quả</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Nhận qua bưu chính (tại nhà)</option>
                                <option>Nhận trực tiếp tại cơ quan quản lý XNC</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Địa chỉ thường trú / tạm trú hiện tại</label>
                        <input type="text" placeholder="Địa chỉ chi tiết" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <button type="button" onclick="alert('Đã gửi tờ khai đề nghị cấp hộ chiếu!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi tờ khai đề nghị</button>
                </form>
            </div>
        `;
    },

    "Xác nhận thủ tục hành chính": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Tra cứu và Xác nhận thủ tục hành chính</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mã hồ sơ thủ tục hành chính</label>
                        <input type="text" placeholder="Nhập mã hồ sơ cần tra cứu/xác nhận" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người nộp</label>
                            <input type="text" placeholder="Họ tên người nộp hồ sơ" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Số điện thoại</label>
                            <input type="tel" placeholder="Số điện thoại" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đang tra cứu trạng thái xác nhận hồ sơ...')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Tra cứu trạng thái</button>
                </form>
            </div>
        `;
    },

    "Đánh giá dịch vụ TTHC": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đánh giá chất lượng dịch vụ Thủ tục hành chính</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mã hồ sơ / Tên thủ tục đã thực hiện</label>
                        <input type="text" placeholder="Nhập mã hồ sơ hoặc tên thủ tục" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mức độ hài lòng chung</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Rất hài lòng</option>
                                <option>Hài lòng</option>
                                <option>Bình thường</option>
                                <option>Chưa hài lòng</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Thái độ phục vụ của cán bộ</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Tốt / Niềm nở</option>
                                <option>Bình thường</option>
                                <option>Cần cải thiện</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Ý kiến đóng góp / Phản ánh</label>
                        <textarea placeholder="Nhập ý kiến đóng góp của bạn..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; height:80px; box-sizing:border-box;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Cảm ơn bạn đã gửi đánh giá dịch vụ!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi đánh giá</button>
                </form>
            </div>
        `;
    },

    "Đánh giá cải cách hành chính": function() {
        return `
            <div style="padding: 20px; text-align: left; font-family: sans-serif;">
                <h2 style="color: #004a99; border-bottom: 2px solid #004a99; padding-bottom: 10px; margin-bottom: 20px;">Đánh giá công tác cải cách hành chính</h2>
                <form style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Lĩnh vực đánh giá</label>
                        <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                            <option>Thủ tục hành chính công an cấp cơ sở</option>
                            <option>Cổng dịch vụ công trực tuyến</option>
                            <option>Tác phong giải quyết công việc của cơ quan nhà nước</option>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Mức độ cải thiện thủ tục</label>
                            <select style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; background:#fff;">
                                <option>Rất nhanh chóng, thuận lợi</option>
                                <option>Cải thiện rõ rệt</option>
                                <option>Bình thường</option>
                                <option>Còn rườm rà</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Họ và tên người đánh giá (Tùy chọn)</label>
                            <input type="text" placeholder="Họ tên (có thể ẩn danh)" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box;">
                        </div>
                    </div>
                    <div>
                        <label style="font-weight: 600; display: block; margin-bottom: 5px;">Đề xuất, kiến nghị giải pháp cải cách</label>
                        <textarea placeholder="Nhập đề xuất cải cách của bạn..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; height:80px; box-sizing:border-box;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Cảm ơn bạn đã đóng góp ý kiến cải cách hành chính!')" style="width:100%; padding:12px; background:#004a99; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; margin-top:10px;">Gửi ý kiến đóng góp</button>
                </form>
            </div>
        `;
    }

};