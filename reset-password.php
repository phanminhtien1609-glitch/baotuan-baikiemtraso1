<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Mật Khẩu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #ef4444; --bg: #fef2f2; --text: #1e293b; --border: #fca5a5; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .container { 
            background: white; padding: 40px; border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.08); width: 100%; max-width: 400px;
        }
        
        h2 { text-align: center; margin-bottom: 8px; font-weight: 600; font-size: 24px; color: #0f172a; }
        p.subtitle { text-align: center; color: #64748b; margin-bottom: 24px; font-size: 14px; line-height: 1.5; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #475569; }
        input { 
            width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; 
            border-radius: 8px; font-family: inherit; font-size: 15px; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15); }
        
        .btn { 
            width: 100%; padding: 14px; background: var(--primary); color: white; 
            border: none; border-radius: 8px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: 0.3s;
        }
        .btn:hover { background: #dc2626; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
        
        .links { margin-top: 24px; text-align: center; font-size: 14px; }
        .links a { color: #64748b; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .links a:hover { color: #0f172a; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Mật Khẩu</h2>
        <p class="subtitle">Nhập email của bạn, chúng tôi sẽ gửi liên kết để đặt lại mật khẩu.</p>
        <form action="" method="POST">
            <div class="form-group">
                <label>Email liên kết với tài khoản</label>
                <input type="email" name="email" required placeholder="email@domain.com">
            </div>
            <button type="submit" class="btn">Gửi yêu cầu</button>
        </form>
        <div class="links">
            <a href="login.php">← Quay lại đăng nhập</a>
        </div>
    </div>
</body>
</html>
