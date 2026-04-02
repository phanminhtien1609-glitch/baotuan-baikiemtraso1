<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập Nhật Sản Phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #f59e0b; /* Amber */ --bg: #f8fafc; --text: #1e293b; --border: #cbd5e1; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text); padding: 40px 20px; display: flex; justify-content: center; }
        
        .container { 
            background: white; padding: 40px; border-radius: 16px; 
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); width: 100%; max-width: 550px;
        }
        
        .back-link { display: inline-block; margin-bottom: 24px; text-decoration: none; color: #64748b; font-size: 14px; transition: 0.2s; }
        .back-link:hover { color: #0f172a; }
        
        h2 { margin-bottom: 24px; font-weight: 600; font-size: 24px; color: #0f172a; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: #475569; }
        input, textarea { 
            width: 100%; padding: 12px 16px; border: 1px solid var(--border); 
            border-radius: 8px; font-family: inherit; font-size: 15px; outline: none; transition: 0.3s;
            background: #f8fafc;
        }
        input:focus, textarea:focus { background: white; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15); }
        
        .btn { 
            width: 100%; padding: 14px; background: var(--primary); color: white; 
            border: none; border-radius: 8px; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3); }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; Quay lại danh sách sản phẩm</a>
        <h2>Cập Nhật Sản Phẩm</h2>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Tên Sản Phẩm</label>
                <input type="text" name="name" value="Bàn phím cơ XYZ" required>
            </div>
            <div class="form-group">
                <label>Giá (VNĐ)</label>
                <input type="number" name="price" value="1500000" required>
            </div>
            <div class="form-group">
                <label>Mô tả sản phẩm</label>
                <textarea name="description" rows="5" required>Đây là mô tả mẫu cho sản phẩm Bàn phím cơ XYZ đang được cập nhật. Sản phẩm hỗ trợ hotswap, đèn LED RGB với phím gõ êm ái.</textarea>
            </div>
            <button type="submit" class="btn">Lưu Cập Nhật</button>
        </form>
    </div>
</body>
</html>
