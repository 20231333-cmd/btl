<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// 1. Lấy thông tin chung đơn hàng (và phải đảm bảo đơn này của đúng user đang login)
$sql_order = "SELECT * FROM don_hang WHERE id = $order_id AND khach_hang_id = $user_id";
$result_order = $conn->query($sql_order);

if ($result_order->num_rows == 0) {
    echo "<div class='container my-5'><h3>Không tìm thấy đơn hàng!</h3></div>";
    include 'includes/footer.php';
    exit();
}

$order = $result_order->fetch_assoc();
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-serif">CHI TIẾT ĐƠN HÀNG #<?php echo $order_id; ?></h4>
        <a href="don_hang_cua_toi.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Địa chỉ nhận hàng</div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $order['ho_ten_nguoi_nhan']; ?></h5>
                    <p class="card-text mb-1 text-muted">Điện thoại: <?php echo $order['sdt_nguoi_nhan']; ?></p>
                    <p class="card-text text-muted">Địa chỉ: <?php echo $order['dia_chi_giao']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mt-3 mt-md-0">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Thông tin thanh toán</div>
                <div class="card-body">
                    <p class="mb-1">Phương thức: <strong><?php echo $order['phuong_thuc_tt']; ?></strong></p>
                    <p class="mb-1">Trạng thái: <strong><?php echo $order['trang_thai']; ?></strong></p>
                    <p>Ghi chú: <em><?php echo $order['ghi_chu'] ? $order['ghi_chu'] : 'Không có'; ?></em></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Sản phẩm đã mua</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Sản phẩm</th>
                            <th>Phân loại</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end pe-4">Đơn giá</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Join bảng chi tiết với bảng sản phẩm để lấy tên và ảnh
                        $sql_detail = "SELECT c.*, s.ten_san_pham, s.hinh_anh_chinh 
                                       FROM chi_tiet_don_hang c 
                                       LEFT JOIN san_pham s ON c.san_pham_id = s.id 
                                       WHERE c.don_hang_id = $order_id";
                        $result_detail = $conn->query($sql_detail);
                        
                        while($item = $result_detail->fetch_assoc()):
                        ?>
                        <tr class="border-bottom">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="images/<?php echo $item['hinh_anh_chinh']; ?>" alt="Product" width="60" class="me-3 border rounded">
                                    <div>
                                        <p class="mb-0 fw-bold"><?php echo $item['ten_san_pham']; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">Size: <?php echo $item['size_da_chon']; ?></td>
                            <td class="text-center">x<?php echo $item['so_luong']; ?></td>
                            <td class="text-end pe-4"><?php echo formatMoney($item['don_gia']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold pt-3">Tổng tiền thanh toán:</td>
                            <td class="text-end pe-4 fw-bold text-danger pt-3 fs-5"><?php echo formatMoney($order['tong_tien']); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>