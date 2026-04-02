<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Sản Phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0ea5e9; --bg: #f8fafc; --text: #1e293b; --border: #e2e8f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text); padding: 40px; }
        
        .container { max-width: 1000px; margin: 0 auto; }
        
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { font-size: 26px; font-weight: 600; color: #0f172a; }
        .back { color: #64748b; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; transition: 0.2s; }
        .back:hover { color: #0f172a; }
        
        .actions { margin-bottom: 20px; text-align: right; }
        .btn-add { 
            background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 10px 20px; 
            text-decoration: none; border-radius: 8px; font-weight: 500; display: inline-block; transition: 0.3s;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 12px -2px rgba(16, 185, 129, 0.3); }

        .table-container { 
            background: white; border-radius: 12px; overflow: hidden; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid var(--border);
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 16px 20px; border-bottom: 1px solid var(--border); }
        th { background: #f8fafc; font-weight: 600; color: #475569; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { font-size: 15px; color: #334155; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f1f5f9; }

        .btn-sm { padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; text-decoration: none; margin-right: 8px; transition: 0.2s; }
        .btn-edit { background: #fef3c7; color: #d97706; }
        .btn-edit:hover { background: #fde68a; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #fecaca; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="../dashboard.php" class="back">← Quay lại Dashboard</a>
            <h1>Danh Sách Sản Phẩm</h1>
        </header>

        <div class="actions">
            <a href="create.php" class="btn-add">+ Thêm Sản Phẩm</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Tên Sản Phẩm</th>
                        <th>Giá</th>
                        <th width="150">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#1</td>
                        <td style="font-weight: 500;">Bàn phím cơ XYZ</td>
                        <td>1,500,000 VNĐ</td>
                        <td>
                            <a href="update.php?id=1" class="btn-sm btn-edit">Sửa</a>
                            <a href="#" class="btn-sm btn-delete">Xóa</a>
                        </td>
                    </tr>
                    <tr>
                        <td>#2</td>
                        <td style="font-weight: 500;">Chuột không dây ABC</td>
                        <td>300,000 VNĐ</td>
                        <td>
                            <a href="update.php?id=2" class="btn-sm btn-edit">Sửa</a>
                            <a href="#" class="btn-sm btn-delete">Xóa</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
