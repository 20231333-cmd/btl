<?php 
include 'includes/db.php';
include 'includes/header.php'; 
?>

<div id="homeCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/banner1" class="d-block w-100" alt="Banner 1">
            <div class="carousel-caption d-none d-md-block">
                <h2 class="display-4 fw-bold"></h2>
                <p>Bộ sưu tập nhẫn cưới mùa yêu 2024</p>
                <a href="#" class="btn btn-custom">Khám phá ngay</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="images/banner2" class="d-block w-100" alt="Banner 2">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="p-4 border">
                <i class="fas fa-ring fa-3x text-warning mb-3"></i>
                <h4>Nhẫn Cầu Hôn</h4>
                <a href="#" class="text-muted text-decoration-none">Xem 50+ mẫu <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border">
                <i class="far fa-heart fa-3x text-warning mb-3"></i>
                <h4>Nhẫn Cưới</h4>
                <a href="#" class="text-muted text-decoration-none">Xem 100+ cặp <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border">
                <i class="far fa-gem fa-3x text-warning mb-3"></i>
                <h4>Kim Cương</h4>
                <a href="#" class="text-muted text-decoration-none">Giấy kiểm định GIA <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="section-title">
        <h3>SẢN PHẨM MỚI NHẤT</h3>
    </div>
    
    <div class="row">
        <?php
        // Lấy 8 sản phẩm mới nhất
        $sql = "SELECT * FROM san_pham ORDER BY id DESC LIMIT 8";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                // Tính toán hiển thị giá
                $gia_hien_thi = $row['gia_khuyen_mai'] > 0 ? $row['gia_khuyen_mai'] : $row['gia_goc'];
                $co_giam_gia = ($row['gia_khuyen_mai'] > 0 && $row['gia_khuyen_mai'] < $row['gia_goc']);
        ?>
            <div class="col-md-3 col-sm-6">
                <div class="product-card">
                    
                    <?php if($co_giam_gia): ?>
                        <span class="badge-sale">SALE</span>
                    <?php endif; ?>

                    <div class="product-img-container">
                        <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                            <img src="<?php echo !empty($row['hinh_anh_chinh']) ? 'images/'.$row['hinh_anh_chinh'] : 'https://via.placeholder.com/300x300?text=No+Image'; ?>" 
                                 alt="<?php echo $row['ten_san_pham']; ?>">
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="product-title">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                                <?php echo $row['ten_san_pham']; ?>
                            </a>
                        </div>
                        <div class="text-muted small mb-2"><?php echo $row['chat_lieu']; ?></div>
                        
                        <div class="price-box">
                            <span class="price-current"><?php echo formatMoney($gia_hien_thi); ?></span>
                            <?php if($co_giam_gia): ?>
                                <span class="price-old"><?php echo formatMoney($row['gia_goc']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo '<p class="text-center">Đang cập nhật sản phẩm...</p>';
        }
        ?>
    </div>
    
   <div class="text-center mt-4">
    <a href="san_pham.php" class="btn btn-outline-dark px-5">XEM TẤT CẢ</a>
</div>
</div>

<?php include 'includes/footer.php'; ?>