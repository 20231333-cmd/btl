<?php
include 'includes/db.php';
include 'includes/header.php';

// Xử lý xóa sản phẩm hoặc cập nhật số lượng
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['key'])) {
    unset($_SESSION['gio_hang'][$_GET['key']]);
    header('Location: gio_hang.php');
}
?>

<div class="container my-5">
    <h2 class="text-center font-serif mb-4">GIỎ HÀNG CỦA BẠN</h2>

    <?php if(isset($_SESSION['gio_hang']) && count($_SESSION['gio_hang']) > 0): ?>
    <div class="row">
        <div class="col-md-8">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tong_tien = 0;
                        foreach($_SESSION['gio_hang'] as $key => $item): 
                            $thanh_tien = $item['price'] * $item['quantity'];
                            $tong_tien += $thanh_tien;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="images/<?php echo $item['image']; ?>" width="70" class="me-3 border">
                                    <div>
                                        <p class="mb-1 fw-bold"><?php echo $item['name']; ?></p>
                                        <small class="text-muted">Size: <?php echo $item['size']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo formatMoney($item['price']); ?></td>
                            <td>
                                <input type="number" value="<?php echo $item['quantity']; ?>" min="1" style="width: 50px;" class="form-control form-control-sm text-center" readonly>
                            </td>
                            <td class="fw-bold"><?php echo formatMoney($thanh_tien); ?></td>
                            <td>
                                <a href="gio_hang.php?action=remove&key=<?php echo $key; ?>" class="text-muted" onclick="return confirm('Xóa sản phẩm này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="san_pham.php" class="text-dark"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
        </div>

        <div class="col-md-4 mt-4 mt-md-0">
            <div class="card bg-light border-0 p-4">
                <h5 class="font-serif mb-3">Cộng giỏ hàng</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <span class="fw-bold"><?php echo formatMoney($tong_tien); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Vận chuyển:</span>
                    <span class="text-success">Miễn phí</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="h5">Tổng cộng:</span>
                    <span class="h5 text-danger"><?php echo formatMoney($tong_tien); ?></span>
                </div>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="thanh_toan.php" class="btn btn-dark w-100 py-2 text-uppercase">Tiến hành thanh toán</a>
                <?php else: ?>
                    <a href="dang_nhap.php" class="btn btn-dark w-100 py-2 text-uppercase">Đăng nhập để thanh toán</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="san_pham.php" class="btn btn-dark">Mua sắm ngay</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>