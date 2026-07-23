<?php
include "connect.php"; // Nhúng file kết nối CSDL

$error = "";
$error_hovaten = "";
$thanh_cong = "";

if (isset($_POST['btn-register'])) {
    // Lấy dữ liệu từ form
    $hovaten   = trim($_POST['hoten']);
    $cccd      = trim($_POST['socccd']);
    $date      = trim($_POST['ngaysinh']);
    $email     = trim($_POST['email']);
    $pass      = $_POST['pass'];
    $re_pass   = $_POST['re-pass'];
    
    // 1. Validate dữ liệu không được để trống
    if (empty($hovaten) || empty($cccd) || empty($date) || empty($email) || empty($pass) || empty($re_pass)) {
        $error = "Vui lòng không để trống các trường thông tin!";
    } 
    // 2. Kiểm tra mật khẩu khớp nhau
    elseif ($pass !== $re_pass) {
        $error = "Mật khẩu nhập lại không khớp!";
    }
    // 3. Kiểm tra độ dài mật khẩu (tối thiểu 8 ký tự như placeholder)
    elseif (strlen($pass) < 8) {
        $error = "Mật khẩu phải có ít nhất 8 ký tự!";
    } else {
        // Kiểm tra xem số CCCD (username) hoặc Email đã tồn tại trong database chưa
        $stmt_check = $ketnoi->prepare("SELECT id FROM tai_khoan WHERE username = ? OR email = ?");
        $stmt_check->bind_param("ss", $cccd, $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error = "Số CCCD/Định danh hoặc Email này đã được đăng ký!";
        } else {
            // Mã hóa mật khẩu để bảo mật trước khi lưu vào CSDL
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            
            // Mặc định vai trò đăng ký từ form là 'dan' (người dân)
            $vai_tro = 'dan'; 

            // Thực hiện câu lệnh INSERT vào bảng tai_khoan
            $stmt_insert = $ketnoi->prepare("INSERT INTO tai_khoan (username, password, ho_ten, ngay_sinh, email, vai_tro) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("ssssss", $cccd, $hashed_password, $hovaten, $date, $email, $vai_tro);

            if ($stmt_insert->execute()) {
                // Tạo đoạn mã JavaScript hiện thông báo và chuyển hướng sang login.php
                $script_js = "<script>
                    alert('Đăng ký tài khoản thành công!');
                    window.location.href = 'login.php';
                </script>";
            } else {
                $error = "Lỗi hệ thống khi đăng ký: " . $ketnoi->error;
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Cổng Dịch vụ công</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        
        body { 
            background-color: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            padding: 20px;
        }

        .register-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            border-top: 5px solid #28a745; /* Màu xanh lá cho đăng ký */
        }

        .header { text-align: center; margin-bottom: 25px; }
        .header h2 { color: #333; margin-bottom: 8px; }
        .header p { color: #666; font-size: 14px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .full-width { grid-column: span 2; }
        
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; color: #444; }
        input, select { 
            width: 100%; padding: 10px; border: 1px solid #ccc; 
            border-radius: 6px; font-size: 14px;
        }

        .btn-register {
            width: 100%; padding: 12px; background-color: #28a745; color: white;
            border: none; border-radius: 6px; font-weight: bold; cursor: pointer;
            margin-top: 10px; transition: 0.3s;
        }
        .btn-register:hover { background-color: #218838; }

        .login-link { text-align: center; margin-top: 20px; font-size: 14px; }
        .login-link a { color: #005bb5; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="header">
        <h2>Tạo tài khoản công dân</h2>
        <p>Vui lòng điền đầy đủ thông tin xác thực</p>
    </div>
    
    <form action="register.php" method="POST">
        <div class="form-group full-width">
            <label>Họ và tên (theo CCCD)</label>
            <input type="text" name="hoten" placeholder="NGUYỄN VĂN A" >
            <?php                  
                     echo "<h3 style='color: red; text-align: center; font-size: 15px; margin-bottom: 15px; font-weight: 600;'>" . $error_hovaten . "</h3>";                    
                ?>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label>Số CCCD/Định danh</label>
                <input type="text" name="socccd" placeholder="001..." >
            </div>
            <div class="form-group">
                <label>Ngày sinh</label>
                <input type="date" name="ngaysinh">
            </div>
        </div>

        <div class="form-group">
            <label>Địa chỉ Email</label>
            <input type="email"name="email" placeholder="email@example.com" >
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="pass" placeholder="Tối thiểu 8 ký tự" >
        </div>

        <div class="form-group">
            <label>Nhập lại mật khẩu</label>
            <input type="password" name="re-pass" placeholder="Tối thiểu 8 ký tự" >
        </div>

        <?php 
                 if (!empty($error)) {
                     echo "<h3 style='color: red; text-align: center; font-size: 15px; margin-bottom: 15px; font-weight: 600;'>" . $error . "</h3>";
                     } 
             ?>

        <button type="submit" name="btn-register" class="btn-register">ĐĂNG KÝ TÀI KHOẢN</button>
    </form>

    <div class="login-link">
        Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
    </div>
</div>

</body>
</html>