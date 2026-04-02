<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên Hệ</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; --text: #1e293b; --border: #e2e8f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .container { 
            background: white; padding: 40px; border-radius: 16px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            width: 100%; max-width: 500px;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        h2 { text-align: center; margin-bottom: 8px; font-weight: 600; font-size: 28px; }
        p.subtitle { text-align: center; color: #64748b; margin-bottom: 30px; font-size: 14px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #475569; }
        input, textarea { 
            width: 100%; padding: 12px 16px; border: 1px solid var(--border); 
            border-radius: 8px; font-family: inherit; font-size: 15px;
            transition: all 0.3s; background: #f8fafc; outline: none;
        }
        input:focus, textarea:focus { background: white; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        
        .btn { 
            width: 100%; padding: 14px; background: linear-gradient(135deg, #6366f1, #4f46e5); 
            color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 15px -3px rgba(99, 102, 241, 0.4); }
        
        .back { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #64748b; font-size: 14px; transition: color 0.3s; }
        .back:hover { color: var(--primary); }
        
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Liên Hệ Chúng Tôi</h2>
        <p class="subtitle">Gửi tin nhắn cho chúng tôi nếu bạn cần hỗ trợ.</p>
        <form action="" method="POST">
            <div class="form-group">
                <label>Họ tên</label>
                <input type="text" name="name" placeholder="Ví dụ: Nguyễn Văn A" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@domain.com" required>
            </div>
            <div class="form-group">
                <label>Chủ đề</label>
                <input type="text" name="subject" placeholder="Bạn cần giúp gì?" required>
            </div>
            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="message" rows="4" placeholder="Nhập tin nhắn của bạn..." required></textarea>
            </div>
            <button type="submit" class="btn">Gửi thông tin</button>
        </form>
        <a href="index.php" class="back">← Quay lại trang chủ</a>
    </div>
</body>
</html>