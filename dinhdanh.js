Object.assign(FormHandler, {
    "Đăng ký tài khoản định danh": function () {
    return `
    <div style="
        max-width:850px;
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
            padding:24px;
            text-align:center;
        ">
            <div style="font-size:45px;">🆔</div>
            <h2 style="margin:10px 0 5px;">ĐĂNG KÝ TÀI KHOẢN ĐỊNH DANH ĐIỆN TỬ</h2>
            <p style="margin:0;font-size:14px;opacity:.9;">
                Dành cho trẻ em dưới 14 tuổi thông qua cha, mẹ hoặc người giám hộ hợp pháp.
            </p>
        </div>

        <div style="padding:25px;">

            <!-- Lưu ý -->
            <div style="
                background:#eff6ff;
                border-left:5px solid #2563eb;
                padding:16px;
                border-radius:12px;
                margin-bottom:25px;
                color:#555;
                line-height:1.7;
            ">
                <strong style="color:#1d4ed8;">📌 Lưu ý</strong><br>
                Người thực hiện đăng ký phải là cha, mẹ hoặc người giám hộ hợp pháp.
                Hồ sơ sẽ được cơ quan có thẩm quyền tiếp nhận và xác minh trước khi cấp tài khoản định danh điện tử.
            </div>

            <!-- Thông tin trẻ -->
            <div style="
                background:#f8fbff;
                border:1px solid #dbeafe;
                border-radius:15px;
                padding:20px;
                margin-bottom:20px;
            ">

                <h3 style="
                    margin-top:0;
                    color:#0056b3;
                    border-left:5px solid #0d6efd;
                    padding-left:10px;
                ">
                    👶 Thông tin trẻ em
                </h3>

                <div style="
                    display:grid;
                    grid-template-columns:repeat(2,1fr);
                    gap:18px;
                    margin-top:18px;
                ">

                    <div style="grid-column:1/3;">
                        <label style="font-weight:600;">Họ và tên</label>
                        <input type="text"
                            placeholder="Nhập họ tên theo Giấy khai sinh"
                            style="
                                width:100%;
                                margin-top:6px;
                                padding:12px;
                                border:1px solid #d1d5db;
                                border-radius:10px;
                                box-sizing:border-box;
                            ">
                    </div>

                    <div>
                        <label style="font-weight:600;">Ngày sinh</label>
                        <input type="date"
                            style="
                                width:100%;
                                margin-top:6px;
                                padding:12px;
                                border:1px solid #d1d5db;
                                border-radius:10px;
                                box-sizing:border-box;
                            ">
                    </div>

                    <div>
                        <label style="font-weight:600;">Giới tính</label>
                        <select style="
                            width:100%;
                            margin-top:6px;
                            padding:12px;
                            border:1px solid #d1d5db;
                            border-radius:10px;
                            box-sizing:border-box;
                        ">
                            <option>Nam</option>
                            <option>Nữ</option>
                            <option>Khác</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-weight:600;">Số định danh cá nhân</label>
                        <input type="text"
                            placeholder="Nếu đã được cấp"
                            style="
                                width:100%;
                                margin-top:6px;
                                padding:12px;
                                border:1px solid #d1d5db;
                                border-radius:10px;
                                box-sizing:border-box;
                            ">
                    </div>

                    <div>
                        <label style="font-weight:600;">Quan hệ với trẻ</label>
                        <select style="
                            width:100%;
                            margin-top:6px;
                            padding:12px;
                            border:1px solid #d1d5db;
                            border-radius:10px;
                            box-sizing:border-box;
                        ">
                            <option>Cha</option>
                            <option>Mẹ</option>
                            <option>Người giám hộ</option>
                        </select>
                    </div>

                </div>

            </div>

            <!-- Hồ sơ -->
            <div style="
                background:#fafafa;
                border:1px dashed #cbd5e1;
                border-radius:15px;
                padding:20px;
            ">

                <h3 style="
                    margin-top:0;
                    color:#0056b3;
                ">
                    📎 Hồ sơ đính kèm
                </h3>

                <label style="font-weight:600;">
                    Giấy khai sinh / CCCD của người giám hộ / Ảnh chân dung
                </label>

                <input
                    type="file"
                    multiple
                    style="
                        width:100%;
                        margin-top:10px;
                        padding:12px;
                        border:1px solid #d1d5db;
                        border-radius:10px;
                        background:white;
                        box-sizing:border-box;
                    ">

            </div>

            <!-- Nút -->
            <div style="
                display:flex;
                gap:15px;
                margin-top:25px;
            ">

                <button
                    onclick="alert('Yêu cầu đăng ký đã được gửi thành công!')"
                    style="
                        flex:1;
                        padding:15px;
                        background:linear-gradient(135deg,#0056b3,#0d6efd);
                        color:white;
                        border:none;
                        border-radius:10px;
                        font-size:15px;
                        font-weight:600;
                        cursor:pointer;
                    ">
                    📨 Gửi yêu cầu
                </button>

                <button
                    style="
                        flex:1;
                        padding:15px;
                        background:#eef4ff;
                        color:#0056b3;
                        border:none;
                        border-radius:10px;
                        font-size:15px;
                        font-weight:600;
                        cursor:pointer;
                    ">
                    📋 Tra cứu hồ sơ
                </button>

            </div>

        </div>

    </div>
    `;
},
});