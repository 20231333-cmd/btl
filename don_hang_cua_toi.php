<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='dang_nhap.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM don_hang WHERE khach_hang_id = $user_id ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <small>Tài khoản của</small>
                            <div class="fw-bold"><?php echo $_SESSION['user_name']; ?></div>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="don_hang_cua_toi.php" class="list-group-item list-group-item-action active bg-dark border-dark">Đơn hàng của tôi</a>
                        <a href="dang_xuat.php" class="list-group-item list-group-item-action text-danger">Đăng xuất</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <h4 class="font-serif mb-4">LỊCH SỬ ĐƠN HÀNG</h4>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="bg-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái (Debug)</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): 
                                // Lấy giá trị gốc và xóa khoảng trắng
                                $goc = $row['trang_thai'];
                                $trang_thai = trim($row['trang_thai']);
                                
                                // Thiết lập mặc định
                                $status_class = 'bg-secondary';
                                $status_text = 'Không nhận diện được';

                                // So sánh (Dùng strtolower để không phân biệt hoa thường)
                                switch(strtolower($trang_thai)) {
                                    case 'cho_xac_nhan': 
                                        $status_class = 'bg-warning text-dark'; 
                                        $status_text = 'Chờ xác nhận'; 
                                        break;

                                    case 'da_xac_nhan':      
                                    case 'đã xác nhận':      
                                        $status_class = 'bg-success'; 
                                        $status_text = 'Đã xác nhận'; 
                                        break;

                                    case 'dang_xu_ly': 
                                        $status_class = 'bg-info text-dark'; 
                                        $status_text = 'Đang xử lý'; 
                                        break;
                                        
                                    case 'dang_giao': 
                                        $status_class = 'bg-primary'; 
                                        $status_text = 'Đang giao'; 
                                        break;

                                    case 'da_giao': 
                                        $status_class = 'bg-success'; 
                                        $status_text = 'Hoàn tất'; 
                                        break;

                                    case 'da_huy': 
                                        $status_class = 'bg-danger'; 
                                        $status_text = 'Đã hủy'; 
                                        break;
                                }
                            ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $row['id']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_dat'])); ?></td>
                                <td class="text-danger fw-bold"><?php echo number_format($row['tong_tien']); ?>đ</td>
                                
                                <td>
                                    <span class="badge <?php echo $status_class; ?> rounded-pill mb-1"><?php echo $status_text; ?></span>
                                    
                                    <br>
                                    <small style="color: red; font-size: 11px; font-weight: bold;">
                                        
                                    </small>
                                </td>
                                
                                <td>
                                    <a href="xem_don_hang.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-dark btn-sm">Xem chi tiết</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5 border bg-light">
                    <p>Bạn chưa có đơn hàng nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>