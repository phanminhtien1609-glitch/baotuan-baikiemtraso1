<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; --text: #1e293b; --card-bg: #ffffff; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text); }
        
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 250px; background: #0f172a; color: white; padding: 20px; }
        .sidebar h2 { color: white; margin-bottom: 30px; font-weight: 700; font-size: 24px; letter-spacing: -0.5px; }
        .sidebar a { display: block; padding: 12px 15px; color: #94a3b8; text-decoration: none; border-radius: 8px; margin-bottom: 8px; transition: 0.3s; font-weight: 500; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: white; }
        
        .main-content { margin-left: 250px; padding: 30px 40px; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        h1 { font-size: 28px; font-weight: 600; color: #0f172a; }
        .logout { color: #ef4444; text-decoration: none; font-weight: 500; background: #fee2e2; padding: 8px 16px; border-radius: 99px; transition: 0.2s; }
        .logout:hover { background: #fecaca; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { 
            background: var(--card-bg); padding: 24px; border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 14px; color: #64748b; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .stat-card .value { font-size: 36px; font-weight: 700; color: #0f172a; }

        .btn { 
            display: inline-flex; align-items: center; justify-content: center;
            padding: 12px 24px; background: var(--primary); color: white; 
            text-decoration: none; border-radius: 8px; font-weight: 500; transition: 0.3s;
        }
        .btn:hover { background: #4f46e5; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Tien36</h2>
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="product/index.php">📦 Sản phẩm</a>
        <a href="#">👥 Người dùng</a>
        <a href="#">🛒 Đơn hàng</a>
    </div>

    <div class="main-content">
        <header>
            <h1>Tổng Quan</h1>
            <a href="index.php" class="logout">Đăng Xuất</a>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Tổng Sản phẩm</h3>
                <div class="value">120</div>
            </div>
            <div class="stat-card">
                <h3>Người dùng mới</h3>
                <div class="value">45</div>
            </div>
            <div class="stat-card">
                <h3>Đơn hàng tháng này</h3>
                <div class="value">302</div>
            </div>
        </div>

        <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            <h2 style="font-size: 18px; margin-bottom: 20px;">Lối tắt quản lý</h2>
            <p style="color: #64748b; margin-bottom: 20px;">Truy cập nhanh vào hệ thống quản lý dữ liệu sản phẩm của bạn.</p>
            <a href="product/index.php" class="btn">Đi đến Quản Lý Sản Phẩm →</a>
        </div>
    </div>
</body>
</html>
