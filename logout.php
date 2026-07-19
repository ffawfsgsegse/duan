<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đăng xuất</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        .logout-card {
            background: white; padding: 40px; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center; width: 100%; max-width: 400px;
        }

        .icon { font-size: 50px; color: #dc3545; margin-bottom: 20px; }
        h2 { color: #333; margin-bottom: 15px; }
        p { color: #666; margin-bottom: 30px; font-size: 14px; line-height: 1.5; }

        .btn-group { display: flex; gap: 10px; }
        
        button { flex: 1; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        
        .btn-logout { background-color: #dc3545; color: white; }
        .btn-logout:hover { background-color: #c82333; }
        
        .btn-cancel { background-color: #e9ecef; color: #495057; }
        .btn-cancel:hover { background-color: #dee2e6; }
    </style>
</head>
<body>

<div class="logout-card">
    <div class="icon">⚠️</div>
    <h2>Xác nhận đăng xuất</h2>
    <p>Bạn có chắc chắn muốn thoát khỏi hệ thống? Vui lòng lưu lại các thay đổi trước khi đăng xuất.</p>
    
    <div class="btn-group">
        <button class="btn-cancel" onclick="window.history.back()">Quay lại</button>
        <button class="btn-logout" onclick="performLogout()">Đăng xuất</button>
    </div>
</div>

<script>
    function performLogout() {
        // Giả lập xóa token/session
        localStorage.clear();
        sessionStorage.clear();
        
        // Chuyển hướng về trang chủ hoặc trang đăng nhập
        window.location.href = 'login.html';
    }
</script>

</body>
</html>