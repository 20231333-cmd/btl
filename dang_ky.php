<?php
include 'includes/db.php';
include 'includes/header.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $sdt = mysqli_real_escape_string($conn, $_POST['sdt']);
    $mat_khau = md5($_POST['password']);

    // Kiểm tra email đã tồn tại chưa
    $check = $conn->query("SELECT * FROM khach_hang WHERE email='$email'");
    if($check->num_rows > 0){
        $message = "<div class='alert alert-danger'>Email này đã được sử dụng!</div>";
    } else {
        $sql = "INSERT INTO khach_hang (ho_ten, email, mat_khau, so_dien_thoai) VALUES ('$ho_ten', '$email', '$mat_khau', '$sdt')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>Đăng ký thành công! <a href='dang_nhap.php'>Đăng nhập ngay</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Lỗi: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h3 class="text-center font-serif mb-4">ĐĂNG KÝ</h3>
                    <?php echo $message; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Họ và tên</label>
                            <input type="text" name="ho_ten" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Số điện thoại</label>
                            <input type="text" name="sdt" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-2">ĐĂNG KÝ</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>