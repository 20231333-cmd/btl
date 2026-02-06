<?php 
// Bắt đầu session ngay đầu trang nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Jewelry - Tinh Hoa Trang Sức</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="bg-light py-1 text-center small text-muted">
    <span><i class="fas fa-phone-alt"></i> Hotline: 1900 123 456</span>
    <span class="mx-2">|</span>
    <span><i class="fas fa-truck"></i> Miễn phí vận chuyển toàn quốc</span>
</div>

<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand font-serif" href="index.php">
            <i class="far fa-gem text-warning"></i> LUXURY JEWELRY
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-bold">
                <li class="nav-item"><a class="nav-link" href="index.php">Trang Chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="san_pham.php?dm_id=2">Nhẫn Cưới</a></li>
                <li class="nav-item"><a class="nav-link" href="san_pham.php?dm_id=1">Nhẫn Cầu Hôn</a></li>
                <li class="nav-item"><a class="nav-link" href="san_pham.php?dm_id=6">Dây Chuyền</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
            </ul>

            <div class="d-flex align-items-center">
                <a href="#" class="text-dark me-3"><i class="fas fa-search"></i></a>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="dropdown me-3">
                        <a href="#" class="text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="far fa-user"></i> Chào, <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            
                            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 1): ?>
                                <li>
                                    <a class="dropdown-item fw-bold text-primary" href="admin_don_hang.php">
                                        <i class="fas fa-user-shield"></i> Trang Quản Trị
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="don_hang_cua_toi.php">Đơn hàng của tôi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="dang_xuat.php">Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="dang_nhap.php" class="text-dark me-3" title="Đăng nhập"><i class="far fa-user"></i></a>
                <?php endif; ?>

                <a href="gio_hang.php" class="text-dark position-relative">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                    <?php 
                    $count = 0;
                    if(isset($_SESSION['gio_hang'])) {
                        foreach($_SESSION['gio_hang'] as $item) {
                            $count += $item['quantity'];
                        }
                    }
                    ?>
                    <?php if($count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            <?php echo $count; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</nav>