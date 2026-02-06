<?php
include 'includes/db.php';
include 'includes/header.php';

// 1. Kiểm tra ID sản phẩm từ URL
if (!isset($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// 2. Lấy thông tin sản phẩm
$sql = "SELECT * FROM san_pham WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div class='container my-5 text-center'><h3>Sản phẩm không tồn tại!</h3><a href='index.php' class='btn btn-dark mt-3'>Về trang chủ</a></div>";
    include 'includes/footer.php';
    exit();
}

$product = $result->fetch_assoc();

// Tính giá
$gia_hien_thi = $product['gia_khuyen_mai'] > 0 ? $product['gia_khuyen_mai'] : $product['gia_goc'];
$co_giam_gia = ($product['gia_khuyen_mai'] > 0 && $product['gia_khuyen_mai'] < $product['gia_goc']);

// 3. Lấy danh sách Size/Ni tay của sản phẩm này
$sql_size = "SELECT * FROM san_pham_size WHERE san_pham_id = $id AND so_luong_ton > 0 ORDER BY size_ni ASC";
$result_size = $conn->query($sql_size);
?>

<nav aria-label="breadcrumb" class="bg-light py-3 mb-4">
    <div class="container">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="san_pham.php" class="text-decoration-none text-muted">Sản phẩm</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $product['ten_san_pham']; ?></li>
        </ol>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="product-detail-img border">
                <img src="<?php echo !empty($product['hinh_anh_chinh']) ? 'images/'.$product['hinh_anh_chinh'] : 'https://via.placeholder.com/500'; ?>" 
                     class="img-fluid w-100" 
                     alt="<?php echo $product['ten_san_pham']; ?>">
            </div>
            </div>

        <div class="col-md-6">
            <h2 class="font-serif fw-bold mb-2"><?php echo $product['ten_san_pham']; ?></h2>
            
            <div class="mb-3">
                <span class="text-warning">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </span>
                <span class="text-muted small ms-2">(Đánh giá bởi chuyên gia)</span>
            </div>

            <div class="price-box mb-4">
                <span class="h3 text-danger fw-bold me-3"><?php echo formatMoney($gia_hien_thi); ?></span>
                <?php if($co_giam_gia): ?>
                    <span class="text-muted text-decoration-line-through fs-5"><?php echo formatMoney($product['gia_goc']); ?></span>
                <?php endif; ?>
            </div>

            <p class="text-muted mb-4">
                <?php echo $product['mo_ta_chi_tiet']; ?>
            </p>

            <ul class="list-unstyled mb-4 small text-secondary">
                <li><i class="far fa-check-circle text-success me-2"></i> Chất liệu: <?php echo $product['chat_lieu']; ?></li>
                <li><i class="far fa-check-circle text-success me-2"></i> Loại đá: <?php echo $product['loai_da']; ?></li>
                <li><i class="far fa-check-circle text-success me-2"></i> Bảo hành: Trọn đời</li>
                <li><i class="far fa-check-circle text-success me-2"></i> Đổi trả: 7 ngày miễn phí</li>
            </ul>

            <form action="them_gio_hang.php" method="POST" class="border-top pt-4">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="row mb-3">
                    <div class="col-6">
                        <label class="fw-bold mb-1">Chọn Size / Ni tay:</label>
                        <select name="size" class="form-select" required>
                            <?php 
                            if ($result_size->num_rows > 0) {
                                while($size = $result_size->fetch_assoc()) {
                                    echo "<option value='".$size['size_ni']."'>Size: ".$size['size_ni']."</option>";
                                }
                            } else {
                                echo "<option value='FreeSize'>FreeSize / Liên hệ</option>";
                            }
                            ?>
                        </select>
                        <a href="#" class="small text-muted text-decoration-underline mt-1 d-block" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">Hướng dẫn đo size</a>
                    </div>
                    <div class="col-6">
                        <label class="fw-bold mb-1">Số lượng:</label>
                        <input type="number" name="quantity" value="1" min="1" max="10" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 text-uppercase fw-bold">
                    <i class="fas fa-shopping-bag me-2"></i> Thêm vào giỏ hàng
                </button>
            </form>
        </div>
    </div>

    <div class="mt-5">
        <div class="section-title">
            <h3>CÓ THỂ BẠN SẼ THÍCH</h3>
        </div>
        <div class="row">
            <?php
            // Lấy 4 sản phẩm cùng danh mục (trừ sản phẩm đang xem)
            $cat_id = $product['danh_muc_id'];
            $sql_rel = "SELECT * FROM san_pham WHERE danh_muc_id = $cat_id AND id != $id LIMIT 4";
            $result_rel = $conn->query($sql_rel);
            
            while($row = $result_rel->fetch_assoc()):
                $gia_rel = $row['gia_khuyen_mai'] > 0 ? $row['gia_khuyen_mai'] : $row['gia_goc'];
            ?>
            <div class="col-md-3 col-6">
                <div class="product-card">
                    <div class="product-img-container" style="height: 200px;">
                        <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                            <img src="images/<?php echo $row['hinh_anh_chinh']; ?>" alt="<?php echo $row['ten_san_pham']; ?>">
                        </a>
                    </div>
                    <div class="card-body p-2">
                        <div class="product-title small">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>"><?php echo $row['ten_san_pham']; ?></a>
                        </div>
                        <div class="price-current small"><?php echo formatMoney($gia_rel); ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="sizeGuideModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hướng dẫn đo ni tay</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Cách đơn giản nhất để đo size nhẫn:</p>
                <ol>
                    <li>Lấy một sợi dây hoặc mảnh giấy nhỏ.</li>
                    <li>Quấn quanh ngón tay muốn đeo nhẫn.</li>
                    <li>Đánh dấu điểm giao nhau.</li>
                    <li>Đo chiều dài đoạn dây (mm) và chia cho 3.14 để ra đường kính.</li>
                    <li>Tra bảng size: Đường kính 16mm = Size 10, v.v...</li>
                </ol>
                <div class="alert alert-warning small">Lưu ý: Nên đo vào buổi tối khi ngón tay có kích thước lớn nhất.</div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>