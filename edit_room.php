<?php

require_once "database.php";
$db = new Database();

$id = $_GET['id'];

$sql = "SELECT * FROM rooms WHERE id=$id";
$result = $db->conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $description = $_POST['description'];

    $sql = "UPDATE rooms SET
name='$name',
price='$price',
capacity='$capacity',
description='$description'
WHERE id=$id";

    $db->conn->query($sql);

    header("Location: GiaoDienAdmin.php");
}

?>

<form method="POST">

    Tên phòng<br>
    <input name="name" value="<?php echo $row['name']; ?>"><br>

    Giá<br>
    <input name="price" value="<?php echo $row['price']; ?>"><br>

    Sức chứa<br>
    <input name="capacity" value="<?php echo $row['capacity']; ?>"><br>

    Mô tả<br>
    <textarea name="description"><?php echo $row['description']; ?></textarea><br>

    <button name="update">Cập nhật</button>

</form>