<?php
session_start();
require_once "database.php";
$db = new Database();

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $description = $_POST['description'];
    $image = $_POST['image'];

    $sql = "INSERT INTO rooms(name,price,capacity,description,image)
VALUES('$name','$price','$capacity','$description','$image')";

    $db->conn->query($sql);

    header("Location: GiaoDienAdmin.php");
}
?>

<form method="POST">

    Tên phòng<br>
    <input name="name"><br>

    Giá<br>
    <input name="price"><br>

    Sức chứa<br>
    <input name="capacity"><br>

    Mô tả<br>
    <textarea name="description"></textarea><br>

    Tên ảnh<br>
    <input name="image"><br><br>

    <button name="add">Thêm phòng</button>

</form>