<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: dangnhap.php");
    exit();
}

$db = new Database();

$room_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

if ($room_id == 0) {
    die("Phòng không tồn tại");
}

$sql = "INSERT INTO bookings(user_id,room_id,status)
VALUES('$user_id','$room_id','pending')";

if ($db->conn->query($sql)) {
    echo "Đặt phòng thành công!";
} else {
    echo "Lỗi đặt phòng";
}
