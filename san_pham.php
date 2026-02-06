<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Xử lý logic: Nếu chọn danh mục thì lọc, nếu không thì hiện tất cả
$title = "Tất cả sản phẩm";
$sql = "SELECT * FROM san_pham ORDER BY id DESC"; // Mặc định lấy tất cả mới nhất

if (isset($_GET['dm_id'])) {
    $dm_id = intval($_GET['dm_id']); // Lấy ID danh mục từ URL
    $sql = "SELECT * FROM san_pham WHERE danh_muc_id = $dm_id ORDER BY id DESC";
    
    // Lấy tên danh mục để hiện lên tiêu đề
    $sql_dm = "SELECT ten_danh_muc FROM danh_muc WHERE id = $dm_id";
    $result_dm = $conn->query($sql_dm);
    if ($row_dm = $result_dm->fetch_assoc()) {
        $title = $row_dm['ten_danh_muc'];
    }
}

$result = $conn->query($sql);
?>

<div class="bg-light py-4 mb-5">
    <div class="container">
        <h2 class="fw-bold font-serif text-center"><?php echo $title; ?></h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $title; ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold text-uppercase">Danh mục</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="san_pham.php" class="text-decoration-none text-dark <?php echo !isset($_GET['dm_id']) ? 'fw-bold text-warning' : ''; ?>">
                            Tất cả sản phẩm
                        </a>
                    </li>
                    <?php
                    // Lấy danh sách danh mục từ DB
                    $sql_nav = "SELECT * FROM danh_muc";
                    $result_nav = $conn->query($sql_nav);
                    while($nav = $result_nav->fetch_assoc()):
                    ?>
                    <li class="list-group-item">
                        <a href="san_pham.php?dm_id=<?php echo $nav['id']; ?>" class="text-decoration-none text-dark <?php echo (isset($_GET['dm_id']) && $_GET['dm_id'] == $nav['id']) ? 'fw-bold text-warning' : ''; ?>">
                            <?php echo $nav['ten_danh_muc']; ?>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        $gia_hien_thi = $row['gia_khuyen_mai'] > 0 ? $row['gia_khuyen_mai'] : $row['gia_goc'];
                        $co_giam_gia = ($row['gia_khuyen_mai'] > 0 && $row['gia_khuyen_mai'] < $row['gia_goc']);
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card">
                            <?php if($co_giam_gia): ?>
                                <span class="badge-sale">SALE</span>
                            <?php endif; ?>

                            <div class="product-img-container">
                                <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                                    <img src="<?php echo !empty($row['hinh_anh_chinh']) ? 'images/'.$row['hinh_anh_chinh'] : 'https://via.placeholder.com/300x300'; ?>" alt="<?php echo $row['ten_san_pham']; ?>">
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
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Không tìm thấy sản phẩm nào trong danh mục này.</p>
                        <a href="san_pham.php" class="btn btn-outline-dark">Xem tất cả</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>