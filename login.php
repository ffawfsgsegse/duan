<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Cổng Dịch vụ công</title>
    <style>
        /* Reset cơ bản */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { 
            background-color: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
            border-top: 5px solid #005bb5; /* Nhấn mạnh màu thương hiệu */
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { color: #333; font-size: 24px; margin-bottom: 8px; }
        .header p { color: #666; font-size: 14px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; }
        .form-group input { 
            width: 100%; padding: 12px; border: 1px solid #ccc; 
            border-radius: 6px; font-size: 16px; transition: border-color 0.3s;
        }
        .form-group input:focus { border-color: #005bb5; outline: none; }

        .btn-login {
            width: 100%; padding: 14px; background-color: #005bb5; color: white;
            border: none; border-radius: 6px; font-size: 16px; font-weight: bold;
            cursor: pointer; transition: background 0.3s;
        }
        .btn-login:hover { background-color: #004a94; }

        .footer-links {
            margin-top: 20px; display: flex; justify-content: space-between;
            font-size: 13px;
        }
        .footer-links a { color: #005bb5; text-decoration: none; }
        
        .divider { text-align: center; margin: 20px 0; color: #888; font-size: 12px; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="header">
        <h2>Đăng nhập Hệ thống</h2>
        <p>Cổng Dịch vụ công Quốc gia</p>
    </div>
    
    <form>
        <div class="form-group">
            <label>Tên đăng nhập (Số CCCD/Định danh)</label>
            <input type="text" placeholder="Nhập số CCCD của bạn" required>
        </div>
        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" placeholder="Nhập mật khẩu" required>
        </div>
        <button type="submit" class="btn-login">ĐĂNG NHẬP</button>
    </form>

    <div class="divider">Hoặc đăng nhập với</div>
    
    <div style="text-align: center;">
        <button style="width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 6px;">VNeID</button>
    </div>

    <div class="footer-links">
        <a href="#">Quên mật khẩu?</a>
        <a href="#">Đăng ký tài khoản</a>
    </div>
</div>

</body>
</html>