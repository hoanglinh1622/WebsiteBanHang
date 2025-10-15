<?php
include 'includes/db.php';

$username = "admin";
$email = "admin@gmail.com";
$password = "Admin123@"; // bạn có thể đổi
$role = "admin";

// Mã hóa mật khẩu
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Kiểm tra tồn tại
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "Tài khoản admin đã tồn tại!";
} else {
    $insert = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    if ($insert->execute([$username, $email, $hashed_password, $role])) {
        echo "✅ Tạo tài khoản admin thành công!";
    } else {
        echo "❌ Lỗi khi tạo tài khoản admin!";
    }
}
?>
