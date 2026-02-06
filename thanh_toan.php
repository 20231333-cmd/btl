<?php
include 'includes/db.php';
include 'includes/header.php';

// Chưa đăng nhập thì bắt đăng nhập mới được thanh toán
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vui lòng đăng nhập để thanh toán!'); window.location.href='dang_nhap.php';</script>";
    exit();
}

// Giỏ hàng trống thì không vào được
if (!isset($_SESSION['gio_hang']) || empty($_SESSION['gio_hang'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Xử lý khi bấm nút "ĐẶT HÀNG"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $ho_ten = $_POST['ho_ten'];
    $sdt = $_POST['sdt'];
    $dia_chi = $_POST['dia_chi'];
    $ghi_chu = $_POST['ghi_chu'];
    $tong_tien = 0;

    foreach ($_SESSION['gio_hang'] as $item) {
        $tong_tien += $item['price'] * $item['quantity'];
    }

    // 1. Lưu vào bảng don_hang
    $sql_order = "INSERT INTO don_hang (khach_hang_id, ho_ten_nguoi_nhan, sdt_nguoi_nhan, dia_chi_giao, ghi_chu, tong_tien) 
                  VALUES ('$user_id', '$ho_ten', '$sdt', '$dia_chi', '$ghi_chu', '$tong_tien')";
    
    if ($conn->query($sql_order) === TRUE) {
        $order_id = $conn->insert_id; // Lấy ID đơn hàng vừa tạo

        // 2. Lưu chi tiết vào bảng chi_tiet_don_hang
        foreach ($_SESSION['gio_hang'] as $item) {
            $sp_id = $item['id'];
            $size = $item['size'];
            $sl = $item['quantity'];
            $gia = $item['price'];
            
            $conn->query("INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, size_da_chon, so_luong, don_gia) 
                          VALUES ('$order_id', '$sp_id', '$size', '$sl', '$gia')");
        }

        // 3. Xóa giỏ hàng và thông báo thành công
        unset($_SESSION['gio_hang']);
        echo "<script>alert('Đặt hàng thành công!'); window.location.href='don_hang_cua_toi.php';</script>";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<div class="container my-5">
    <h2 class="text-center font-serif mb-4">THANH TOÁN</h2>
    <div class="row">
        <div class="col-md-7">
            <form method="POST" class="card p-4 border-0 shadow-sm">
                <h5 class="mb-3">Thông tin giao hàng</h5>
                <div class="mb-3">
                    <label>Họ tên người nhận</label>
                    <input type="text" name="ho_ten" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Số điện thoại</label>
                    <input type="text" name="sdt" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Địa chỉ nhận hàng</label>
                    <textarea name="dia_chi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Ghi chú đơn hàng (tùy chọn)</label>
                    <textarea name="ghi_chu" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-3 mt-3">XÁC NHẬN ĐẶT HÀNG</button>
            </form>
        </div>

        <div class="col-md-5 mt-4 mt-md-0">
            <div class="card bg-light p-4 border-0">
                <h5 class="mb-3">Đơn hàng của bạn</h5>
                <?php 
                $total = 0;
                foreach($_SESSION['gio_hang'] as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <div class="d-flex justify-content-between mb-2 small">
                    <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>) - Size: <?php echo $item['size']; ?></span>
                    <span class="fw-bold"><?php echo formatMoney($subtotal); ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between h5">
                    <span>Tổng cộng:</span>
                    <span class="text-danger"><?php echo formatMoney($total); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>