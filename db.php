<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "trang_suc_db";

$conn = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($conn, 'UTF8');

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Hàm định dạng tiền tệ (VD: 5.000.000₫)
function formatMoney($number) {
    return number_format($number, 0, ',', '.') . '₫';
}
?>