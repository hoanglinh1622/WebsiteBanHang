<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php'); // Chuyển hướng nếu không phải admin
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng điều khiển Quản trị viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            max-width: 600px;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            color: #007bff;
            font-size: 28px;
            margin-bottom: 10px;
        }

        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .nav a {
            display: block;
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .nav a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .logout {
            background: linear-gradient(90deg, #dc3545, #ff4b5c) !important;
        }

        .logout:hover {
            box-shadow: 0 4px 12px rgba(255,0,0,0.3);
        }

        .emoji {
            font-size: 24px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>👑 Xin chào, Quản trị viên!</h1>
        <p>Bạn có toàn quyền quản lý sản phẩm, người dùng và hệ thống website.</p>
        
        <div class="nav">
            <a href="index.php"><span class="emoji">🏠</span>Trang chủ</a>
            <a href="list_product.php"><span class="emoji">📦</span>Quản lý sản phẩm</a>
            <a href="user.php"><span class="emoji">👥</span>Quản lý người dùng</a>
            <a href="logout.php" class="logout"><span class="emoji">🚪</span>Đăng xuất</a>
        </div>
    </div>
</body>
</html>
