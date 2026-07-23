// File: thutuchanhchinh.js

// CSS dùng chung để giảm lặp code (Helper)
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
            <div style="${styles.container}">
                <h2 style="${styles.title}">Thông báo lưu trú</h2>
                <form id="form-luu-tru" style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người lưu trú</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD/Định danh</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày sinh</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>

                    <div>
                        <label style="${styles.label}">Địa chỉ lưu trú</label>
                        <input type="text" placeholder="Số nhà, đường, phường/xã" style="${styles.input}">
                    </div>

                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Từ ngày</label>
                            <input type="date" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Đến ngày</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>

                    <button type="button" onclick="alert('Đã gửi thông báo lưu trú thành công!')" style="${styles.btnSubmit}">Gửi thông báo</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đăng ký tạm trú": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Đăng ký tạm trú</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người đăng ký</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD/Định danh</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Số điện thoại liên hệ</label>
                            <input type="tel" placeholder="Số điện thoại" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Địa chỉ chỗ ở hợp pháp (Tạm trú)</label>
                        <input type="text" placeholder="Số nhà, đường, phường/xã, tỉnh/thành" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Lý do đăng ký tạm trú</label>
                        <input type="text" placeholder="Ví dụ: Đi học, làm việc..." style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã nộp hồ sơ đăng ký tạm trú!')" style="${styles.btnSubmit}">Nộp hồ sơ</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đăng ký thường trú": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Đăng ký thường trú</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên chủ hộ/Người đăng ký</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Nơi ở hiện tại</label>
                            <input type="text" placeholder="Địa chỉ hiện tại" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Địa chỉ chỗ ở mới đăng ký thường trú</label>
                        <input type="text" placeholder="Địa chỉ chỗ ở hợp pháp mới" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Trường hợp đăng ký</label>
                        <select style="${styles.input}">
                            <option>Sở hữu nhà ở hợp pháp</option>
                            <option>Về ở với cha mẹ/con cái</option>
                            <option>Trường hợp khác</option>
                        </select>
                    </div>
                    <button type="button" onclick="alert('Đã nộp hồ sơ đăng ký thường trú!')" style="${styles.btnSubmit}">Nộp hồ sơ</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Khai báo tạm vắng": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Khai báo tạm vắng</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người khai báo</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày sinh</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Nơi đến tạm vắng</label>
                        <input type="text" placeholder="Địa chỉ nơi đến" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Tạm vắng từ ngày</label>
                            <input type="date" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Đến ngày</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã khai báo tạm vắng thành công!')" style="${styles.btnSubmit}">Gửi khai báo</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Điều chỉnh thông tin cư trú": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Điều chỉnh thông tin cư trú</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người yêu cầu</label>
                        <input type="text" placeholder="Nhập họ tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Nội dung điều chỉnh</label>
                            <select style="${styles.input}">
                                <option>Thay đổi chủ hộ</option>
                                <option>Thay đổi thông tin nhân khẩu</option>
                                <option>Điều chỉnh địa chỉ hành chính</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Mô tả chi tiết nội dung cần điều chỉnh</label>
                        <textarea placeholder="Nhập thông tin sai lệch cần sửa đổi..." style="${styles.input}; height:80px;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu điều chỉnh!')" style="${styles.btnSubmit}">Gửi yêu cầu</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Xác nhận thông tin cư trú": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Xác nhận thông tin cư trú (CT07)</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người yêu cầu</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Nơi xin xác nhận</label>
                            <input type="text" placeholder="Tên Công an Xã/Phường" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Mục đích xác nhận</label>
                        <input type="text" placeholder="Ví dụ: Làm thủ tục vay vốn, xin việc..." style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã nộp yêu cầu xác nhận cư trú!')" style="${styles.btnSubmit}">Gửi yêu cầu</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Xóa đăng ký thường trú": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Xóa đăng ký thường trú</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người xóa đăng ký</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Lý do xóa đăng ký</label>
                            <select style="${styles.input}">
                                <option>Định cư ở nước ngoài</option>
                                <option>Đã chết/Mất tích</option>
                                <option>Hủy đăng ký do sai quy định</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu xóa đăng ký thường trú!')" style="${styles.btnSubmit}">Xác nhận xóa</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp thẻ CC người dưới 14 tuổi": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp thẻ Căn cước cho người dưới 14 tuổi</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên trẻ em</label>
                        <input type="text" placeholder="Nhập họ và tên trẻ" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Mã định danh cá nhân trẻ</label>
                            <input type="text" placeholder="Số định danh/Số Khai sinh" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày sinh</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Họ tên người đại diện (Cha/Mẹ/Giám hộ)</label>
                        <input type="text" placeholder="Họ tên người đại diện" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Số CCCD/Định danh người đại diện</label>
                        <input type="text" placeholder="Số CCCD cha/mẹ" style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp Căn cước cho trẻ!')" style="${styles.btnSubmit}">Đăng ký cấp</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp thẻ CC người từ 14 tuổi": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp thẻ Căn cước cho người từ 14 tuổi</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người xin cấp</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Mã định danh cá nhân</label>
                            <input type="text" placeholder="Số định danh" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày sinh</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Địa chỉ thường trú</label>
                        <input type="text" placeholder="Địa chỉ thường trú" style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp mới Căn cước!')" style="${styles.btnSubmit}">Nộp hồ sơ</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp đổi thẻ Căn cước": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp đổi thẻ Căn cước</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người xin cấp đổi</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD/CC hiện tại</label>
                            <input type="text" placeholder="Số thẻ hiện tại" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Lý do cấp đổi</label>
                            <select style="${styles.input}">
                                <option>Đủ độ tuổi (25, 40, 60 t)</option>
                                <option>Thẻ bị hỏng, mờ chữ</option>
                                <option>Thay đổi thông tin nhân thân</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp đổi Căn cước thành công!')" style="${styles.btnSubmit}">Nộp hồ sơ</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp lại thẻ Căn cước": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp lại thẻ Căn cước (Do bị mất)</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người xin cấp lại</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD đã mất</label>
                            <input type="text" placeholder="Số thẻ bị mất" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày sinh</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Lý do cấp lại</label>
                        <input type="text" value="Mất thẻ Căn cước" readonly style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã nộp đơn xin cấp lại thẻ!')" style="${styles.btnSubmit}">Nộp hồ sơ cấp lại</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Xác nhận CMND 09 số": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Xác nhận số CMND 09 số</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CMND 9 số cũ</label>
                            <input type="text" placeholder="Nhập số CMND cũ" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Số CCCD mới</label>
                            <input type="text" placeholder="Số CCCD 12 số" style="${styles.input}">
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã gửi yêu cầu xác nhận số CMND!')" style="${styles.btnSubmit}">Gửi yêu cầu</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp phiếu lý lịch tư pháp": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp phiếu lý lịch tư pháp</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người khai</label>
                        <input type="text" placeholder="Nhập họ và tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Loại phiếu yêu cầu</label>
                            <select style="${styles.input}">
                                <option>Phiếu số 1 (Cá nhân/Cơ quan)</option>
                                <option>Phiếu số 2 (Cơ quan tố tụng)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Mục đích cấp phiếu</label>
                        <input type="text" placeholder="Ví dụ: Xin việc, Đi du học..." style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp Phiếu Lý lịch tư pháp!')" style="${styles.btnSubmit}">Đăng ký cấp</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đăng ký xe lần đầu": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Đăng ký xe lần đầu</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ tên chủ xe</label>
                        <input type="text" placeholder="Nhập tên chủ phương tiện" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD/Mã định danh</label>
                            <input type="text" placeholder="Số CCCD" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Loại phương tiện</label>
                            <select style="${styles.input}">
                                <option>Xe máy / Mô tô</option>
                                <option>Ô tô</option>
                                <option>Xe máy điện</option>
                            </select>
                        </div>
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số khung</label>
                            <input type="text" placeholder="Nhập số khung" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Số máy</label>
                            <input type="text" placeholder="Nhập số máy" style="${styles.input}">
                        </div>
                    </div>
                    <button type="button" onclick="alert('Đã nộp hồ sơ đăng ký xe!')" style="${styles.btnSubmit}">Nộp hồ sơ đăng ký</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đăng ký khai tử, xóa ĐK thường trú, mai táng phí": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Liên thông Khai tử - Xóa thường trú - Mai táng phí</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người mất</label>
                        <input type="text" placeholder="Nhập tên người mất" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD/Định danh người mất</label>
                            <input type="text" placeholder="Số CCCD người mất" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Ngày mất</label>
                            <input type="date" style="${styles.input}">
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Họ tên người đi khai báo</label>
                        <input type="text" placeholder="Nhập tên người khai báo" style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã nộp hồ sơ liên thông khai tử!')" style="${styles.btnSubmit}">Nộp hồ sơ liên thông</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Cấp hộ chiếu phổ thông": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Cấp hộ chiếu phổ thông (Trong nước)</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Họ và tên người cấp</label>
                        <input type="text" placeholder="Nhập họ tên" style="${styles.input}">
                    </div>
                    <div style="${styles.grid2}">
                        <div>
                            <label style="${styles.label}">Số CCCD</label>
                            <input type="text" placeholder="Số CCCD 12 số" style="${styles.input}">
                        </div>
                        <div>
                            <label style="${styles.label}">Chọn loại dịch vụ</label>
                            <select style="${styles.input}">
                                <option>Cấp hộ chiếu lần đầu</option>
                                <option>Cấp lại do hết hạn / hỏng / mất</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label style="${styles.label}">Địa chỉ tiếp nhận hộ chiếu (Chuyển phát)</label>
                        <input type="text" placeholder="Nhập địa chỉ nhận thẻ tại nhà" style="${styles.input}">
                    </div>
                    <button type="button" onclick="alert('Đã đăng ký cấp Hộ chiếu!')" style="${styles.btnSubmit}">Gửi hồ sơ</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Xác nhận thủ tục hành chính": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Xác nhận thủ tục hành chính</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Mã hồ sơ thủ tục</label>
                        <input type="text" placeholder="Nhập mã hồ sơ đã thực hiện" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Nội dung yêu cầu xác nhận</label>
                        <textarea placeholder="Nhập chi tiết yêu cầu xác nhận..." style="${styles.input}; height:80px;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Đã nộp yêu cầu xác nhận TTHC!')" style="${styles.btnSubmit}">Gửi yêu cầu</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đánh giá dịch vụ TTHC": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Đánh giá dịch vụ TTHC</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Mã hồ sơ cần đánh giá</label>
                        <input type="text" placeholder="Nhập mã hồ sơ" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Mức độ hài lòng</label>
                        <select style="${styles.input}">
                            <option>Rất hài lòng ⭐⭐⭐⭐⭐</option>
                            <option>Hài lòng ⭐⭐⭐⭐</option>
                            <option>Bình thường ⭐⭐⭐</option>
                            <option>Không hài lòng ⭐⭐</option>
                        </select>
                    </div>
                    <div>
                        <label style="${styles.label}">Góp ý khác</label>
                        <textarea placeholder="Nhập ý kiến đóng góp của bạn..." style="${styles.input}; height:80px;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Cảm ơn bạn đã đánh giá dịch vụ!')" style="${styles.btnSubmit}">Gửi đánh giá</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    },

    "Đánh giá cải cách hành chính": function() {
        return `
            <div style="${styles.container}">
                <h2 style="${styles.title}">Đánh giá cải cách hành chính</h2>
                <form style="${styles.form}">
                    <div>
                        <label style="${styles.label}">Đơn vị / Cơ quan đánh giá</label>
                        <input type="text" placeholder="Nhập tên đơn vị hành chính" style="${styles.input}">
                    </div>
                    <div>
                        <label style="${styles.label}">Chỉ số cải cách hành chính</label>
                        <select style="${styles.input}">
                            <option>Quy trình thủ tục nhanh chóng, tinh gọn</option>
                            <option>Thái độ phục vụ tốt</option>
                            <option>Hạ tầng công nghệ thông tin mượt mà</option>
                            <option>Cần cải thiện thêm</option>
                        </select>
                    </div>
                    <div>
                        <label style="${styles.label}">Ý kiến đề xuất cải cách</label>
                        <textarea placeholder="Nêu ý kiến cải tiến..." style="${styles.input}; height:80px;"></textarea>
                    </div>
                    <button type="button" onclick="alert('Gửi phản ánh cải cách thành công!')" style="${styles.btnSubmit}">Gửi góp ý</button>
                    <button type="button" onclick="history.back()" style="${styles.btnBack}">Quay lại</button>
                    <button type="button" onclick="alert('Đã đóng!')" style="${styles.btnClose}">Đóng</button>
                </form>
            </div>
        `;
    }
};