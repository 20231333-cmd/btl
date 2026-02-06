<?php
include 'includes/db.php';
include 'includes/header.php';

$error = "";

// Kiểm tra xem người dùng có bấm nút Đăng nhập không
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // Mã hóa MD5

    // --- SỬA LẠI: Dùng cột 'email' và 'mat_khau' ---
    $sql = "SELECT * FROM khach_hang WHERE email = '$email' AND mat_khau = '$password'";
    
    // Thực thi câu lệnh
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // --- ĐĂNG NHẬP THÀNH CÔNG ---
        $row = $result->fetch_assoc();
        
        // Lưu thông tin vào Session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['ho_ten'];
        
        // Lưu quyền hạn (để kiểm tra Admin)
        if(isset($row['vai_tro'])) {
            $_SESSION['user_role'] = $row['vai_tro'];
        } else {
            $_SESSION['user_role'] = 0;
        }
        
        // Chuyển hướng về trang chủ
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        // --- ĐĂNG NHẬP THẤT BẠI ---
        $error = "Email hoặc mật khẩu không chính xác!";
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h3 class="text-center font-serif mb-4">ĐĂNG NHẬP</h3>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger text-center mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Nhập email..." required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-2 text-uppercase fw-bold">Đăng nhập</button>
                    </form>

                    <div class="text-center mt-3">
                        <small>Chưa có tài khoản? <a href="dang_ky.php" class="text-warning fw-bold">Đăng ký ngay</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>