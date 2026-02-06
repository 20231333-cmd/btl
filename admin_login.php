<?php
session_start();
include 'includes/db.php'; // Đảm bảo đường dẫn này đúng

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // Mã hóa MD5 (khớp với dữ liệu trong hình)

    // LẤY DỮ LIỆU TỪ BẢNG 'admin' (Cột username và password)
    $sql = "SELECT * FROM admin WHERE username = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Thiết lập quyền Admin
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['ho_ten'];
        $_SESSION['user_role'] = 1; // Đánh dấu đây là Admin
        
        // Chuyển hướng sang trang Quản lý đơn hàng (file bạn tạo ở bước trước)
        header("Location: admin.php");
        exit();
    } else {
        $error = "Tài khoản Admin hoặc mật khẩu sai!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white text-center">
                        <h4>QUẢN TRỊ VIÊN</h4>
                    </div>
                    <div class="card-body">
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Tài khoản (Username)</label>
                                <input type="text" name="email" class="form-control" value="admin@gmail.com" required>
                            </div>
                            <div class="mb-3">
                                <label>Mật khẩu</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Đăng Nhập Quản Trị</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>