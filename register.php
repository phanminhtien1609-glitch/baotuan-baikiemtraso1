<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #10b981; --bg: #f3f4f6; --text: #1f2937; --border: #e5e7eb; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .container { 
            background: white; padding: 40px; border-radius: 16px; 
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); width: 100%; max-width: 420px;
            animation: fadeIn 0.5s ease-out;
        }
        
        h2 { text-align: center; margin-bottom: 24px; font-weight: 600; font-size: 26px; }
        
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #4b5563; }
        input { 
            width: 100%; padding: 12px 14px; border: 1px solid var(--border); 
            border-radius: 8px; font-family: inherit; font-size: 15px; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15); }
        
        .btn { 
            width: 100%; padding: 14px; background: var(--primary); color: white; 
            border: none; border-radius: 8px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn:hover { background: #059669; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
        
        .links { margin-top: 24px; text-align: center; font-size: 14px; }
        .links a { color: var(--primary); text-decoration: none; font-weight: 500; display: block; margin-bottom: 8px; transition: 0.2s; }
        .links a:hover { text-decoration: underline; }
        
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tạo tài khoản mới</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label>Họ tên</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn">Đăng Ký</button>
        </form>
        <div class="links">
            <a href="login.php">Đã có tài khoản? Đăng nhập ngay</a>
            <a href="index.php" style="color:#6b7280; margin-top:15px;">← Trở về trang chủ</a>
        </div>
    </div>
</body>
</html>
