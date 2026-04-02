<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text-main); line-height: 1.6; }
        
        header { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 20px 50px; background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            position: sticky; top: 0; z-index: 100;
        }
        .logo { font-size: 28px; font-weight: 700; color: var(--primary); letter-spacing: -1px; }
        nav a { 
            margin-left: 30px; text-decoration: none; color: var(--text-main); 
            font-weight: 500; transition: color 0.3s; 
        }
        nav a:hover { color: var(--primary); }
        .nav-login { 
            background: var(--primary); color: white !important; 
            padding: 10px 20px; border-radius: 99px; transition: all 0.3s;
        }
        .nav-login:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }

        .hero { 
            text-align: center; padding: 120px 20px; max-width: 800px; margin: 0 auto;
            animation: fadeIn 1s ease-out;
        }
        .hero h1 { font-size: 48px; font-weight: 700; margin-bottom: 20px; color: #0f172a; line-height: 1.2; }
        .hero p { font-size: 18px; color: var(--text-muted); margin-bottom: 40px; }
        
        .btn-group { display: flex; justify-content: center; gap: 20px; }
        .btn { 
            display: inline-block; padding: 14px 32px; font-size: 16px; font-weight: 600; 
            text-decoration: none; border-radius: 99px; transition: all 0.3s; cursor: pointer;
        }
        .btn-primary { 
            background: linear-gradient(135deg, var(--primary), var(--primary-hover)); 
            color: white; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4); 
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 25px -5px rgba(99, 102, 241, 0.5); }
        .btn-outline { 
            background: white; color: var(--text-main); border: 1px solid #e2e8f0; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-3px); }

        footer { text-align: center; padding: 30px; color: var(--text-muted); font-size: 14px; margin-top: 50px; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <header>
        <div class="logo">Tien36</div>
        <nav>
            <a href="index.php">Trang Chủ</a>
            <a href="#">Giới Thiệu</a>
            <a href="contact.php">Liên Hệ</a>
            <a href="login.php" class="nav-login">Đăng Nhập</a>
        </nav>
    </header>

    <div class="hero">
        <h1>Quản lý dễ dàng, <br>hiệu quả tối đa</h1>
        <p>Nền tảng giúp bạn kiểm soát mọi thứ từ sản phẩm, đơn hàng đến người dùng một cách trực quan và mượt mà nhất. Bắt đầu ngay hôm nay.</p>
        <div class="btn-group">
            <a href="register.php" class="btn btn-primary">Đăng Ký</a>
            <a href="login.php" class="btn btn-outline">Đăng Nhập</a>
        </div>
    </div>

    <footer>
        &copy; 2026 Bản quyền thuộc về Tien36.
    </footer>
</body>
</html>
