<?php
session_start();
include 'includes/db.php';

if (isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    $size = isset($_POST['size']) ? $_POST['size'] : 'FreeSize'; // Mặc định FreeSize nếu không chọn
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Lấy thông tin sản phẩm
    $sql = "SELECT * FROM san_pham WHERE id = $id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();

    if ($product) {
        // Tạo Key duy nhất cho sản phẩm trong giỏ (ID + Size)
        // Ví dụ: Nhẫn A size 10 khác Nhẫn A size 12
        $key = $id . '_' . $size;
        $price = $product['gia_khuyen_mai'] > 0 ? $product['gia_khuyen_mai'] : $product['gia_goc'];

        $item = [
            'id' => $product['id'],
            'name' => $product['ten_san_pham'],
            'image' => $product['hinh_anh_chinh'],
            'price' => $price,
            'size' => $size,
            'quantity' => $quantity
        ];

        // Nếu đã có trong giỏ thì tăng số lượng, chưa có thì thêm mới
        if (isset($_SESSION['gio_hang'][$key])) {
            $_SESSION['gio_hang'][$key]['quantity'] += $quantity;
        } else {
            $_SESSION['gio_hang'][$key] = $item;
        }
    }
}

// Quay lại trang trước đó
header('Location: ' . $_SERVER['HTTP_REFERER']);
?>