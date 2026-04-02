<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #3b82f6; --bg: #f0fdf4; /* Light green-blue bg */ --text: #1e293b; --border: #cbd5e1; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .container { 
            background: white; padding: 40px; border-radius: 16px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); width: 100%; max-width: 400px;
            animation: fadeIn 0.5s ease;
        }
        
        h2 { text-align: center; margin-bottom: 8px; font-weight: 600; font-size: 26px; }
        p.subtitle { text-align: center; color: #64748b; margin-bottom: 24px; font-size: 14px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #475569; }
        input { 
            width: 100%; padding: 12px 14px; border: 1px solid var(--border); 
            border-radius: 8px; font-family: inherit; font-size: 15px; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); }
        
        .btn { 
            width: 100%; padding: 14px; background: var(--primary); color: white; 
            border: none; border-radius: 8px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: 0.3s;
        }
        .btn:hover { background: #2563eb; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transform: translateY(-1px); }
        
        .links { margin-top: 24px; text-align: center; font-size: 14px; display: flex; flex-direction: column; gap: 10px; }
        .links a { color: var(--primary); text-decoration: none; font-weight: 500; transition: 0.2s; }
        .links a:hover { text-decoration: underline; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Đăng Nhập</h2>
        <p class="subtitle">Mừng bạn quay trở lại hệ thống</p>
        <form action="dashboard.php" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="nhapemail@domain.com">
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">Đăng Nhập</button>
        </form>
        <div class="links">
            <a href="reset-password.php">Quên mật khẩu?</a>
            <a href="register.php" style="color: #10b981;">Chưa có tài khoản? Đăng ký ngay</a>
        </div>
    </div>
</body>
</html>
