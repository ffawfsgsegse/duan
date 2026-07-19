<?php
    include "connect.php";

    // biến chứa lỗi
        $error="";
        $error_hovaten="";

    if(isset($_POST['btn-register'])){
        // echo " ok";

        // gọi các biến ra để validate
            $hovaten= $_POST['hoten'];
            $cccd=$_POST['socccd'];
            $date=$_POST['ngaysinh'];
            $email =$_POST['email'];
            $pass=$_POST['pass'];
            $re_pass = $_POST['re-pass'];
        
        // validate
        if(empty($hovaten)||empty($cccd)||empty($date)||empty($email)||empty($pass)||empty($re_pass)){
            $error=" Không được để trống";
            if(strlen($hovaten) < 8){
                $error_hovaten=" Tài khoản phải lớn hơn 8 kí tự";
            }
            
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
        Đã có tài khoản? <a href="login.html">Đăng nhập ngay</a>
    </div>
</div>

</body>
</html>