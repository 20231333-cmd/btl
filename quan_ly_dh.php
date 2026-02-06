<?php
include 'includes/db.php';
include 'includes/header.php';

// KIỂM TRA QUYỀN ADMIN
// Nếu chưa đăng nhập hoặc vai_tro không phải là 1 (Admin) thì đuổi ra
// Kiểm tra thẻ bài
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    // Nếu không có thẻ, hoặc thẻ không phải số 1 -> Chặn ngay
    die("Bạn không có quyền truy cập!"); 
}
    include 'includes/footer.php';
    exit();


// XỬ LÝ CẬP NHẬT TRẠNG THÁI (Khi bấm nút cập nhật)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $don_hang_id = $_POST['don_hang_id'];
    $trang_thai_moi = $_POST['trang_thai'];
    
    $conn->query("UPDATE don_hang SET trang_thai = '$trang_thai_moi' WHERE id = $don_hang_id");
    echo "<script>alert('Đã cập nhật trạng thái đơn hàng #$don_hang_id');</script>";
}

// Lấy tất cả đơn hàng (Mới nhất lên đầu)
$sql = "SELECT * FROM don_hang ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-serif fw-bold text-uppercase">Quản lý đơn hàng (Admin)</h2>
        <a href="index.php" class="btn btn-outline-secondary">Về trang chủ</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái hiện tại</th>
                            <th>Hành động (Cập nhật)</th>
                            <th>Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold">#<?php echo $row['id']; ?></td>
                            <td>
                                <strong><?php echo $row['ho_ten_nguoi_nhan']; ?></strong><br>
                                <small class="text-muted"><?php echo $row['sdt_nguoi_nhan']; ?></small>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_dat'])); ?></td>
                            <td class="text-danger fw-bold"><?php echo formatMoney($row['tong_tien']); ?></td>
                            
                            <td>
                                <?php 
                                $class = 'bg-secondary';
                                $txt = $row['trang_thai'];
                                if($txt == 'Cho_xac_nhan') $class='bg-warning text-dark';
                                if($txt == 'Dang_giao') $class='bg-primary';
                                if($txt == 'Da_giao') $class='bg-success';
                                if($txt == 'Da_huy') $class='bg-danger';
                                echo "<span class='badge $class'>$txt</span>";
                                ?>
                            </td>

                            <td>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="don_hang_id" value="<?php echo $row['id']; ?>">
                                    <select name="trang_thai" class="form-select form-select-sm me-2" style="width: 130px;">
                                        <option value="Cho_xac_nhan" <?php echo ($row['trang_thai']=='Cho_xac_nhan')?'selected':''; ?>>Chờ xác nhận</option>
                                        <option value="Dang_xu_ly" <?php echo ($row['trang_thai']=='Dang_xu_ly')?'selected':''; ?>>Đang xử lý</option>
                                        <option value="Dang_giao" <?php echo ($row['trang_thai']=='Dang_giao')?'selected':''; ?>>Đang giao</option>
                                        <option value="Da_giao" <?php echo ($row['trang_thai']=='Da_giao')?'selected':''; ?>>Đã giao</option>
                                        <option value="Da_huy" <?php echo ($row['trang_thai']=='Da_huy')?'selected':''; ?>>Hủy đơn</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-success">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>

                            <td>
                                <a href="#" class="btn btn-sm btn-outline-dark" onclick="alert('Tính năng xem chi tiết cho Admin đang phát triển')"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>