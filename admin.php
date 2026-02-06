<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location.href='index.php';</script>";
    exit();
}

// 2. Xử lý Duyệt đơn
if (isset($_POST['btn_duyet'])) {
    $id_don = $_POST['order_id'];
    
    // Cập nhật trạng thái thành 'Da_xac_nhan'
    $sql_update = "UPDATE don_hang SET trang_thai = 'Da_xac_nhan' WHERE id = $id_don";
    
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Đã duyệt đơn hàng #$id_don thành công!'); window.location.href='admin.php';</script>";
    } else {
        echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
    }
}

// 3. Lấy danh sách đơn hàng
$sql = "SELECT * FROM don_hang ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="container my-5">
    <h2 class="text-center mb-4 text-danger fw-bold">QUẢN LÝ ĐƠN HÀNG (ADMIN)</h2>
    
    <div class="table-responsive shadow">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="bg-dark text-white">
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái (Debug)</th> <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                
                <?php $trang_thai = trim($row['trang_thai']); ?>

                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['ngay_dat']; ?></td>
                    <td class="text-danger fw-bold"><?php echo number_format($row['tong_tien']); ?>đ</td>
                    
                    <td>
                        <small class="text-muted">(Code: <?php echo $trang_thai; ?>)</small><br>

                        <?php if($trang_thai == 'Dang_giao'): ?>
                            <span class="badge bg-success">✅ Đã xác nhận</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">⏳ Chờ xác nhận</span>
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <?php if($trang_thai == 'Dang_giao'): ?>
                            <button class="btn btn-secondary btn-sm" disabled>Đã xong</button>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="btn_duyet" class="btn btn-primary btn-sm fw-bold" href="/trang_suc/admin.php">
                                    Duyệt ngay
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>