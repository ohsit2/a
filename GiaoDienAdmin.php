<?php
session_start();

$conn = new mysqli("localhost", "root", "", "homestay");
$conn->set_charset("utf8");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Không có quyền truy cập");
}

/* ================== THÊM PHÒNG ================== */

if (isset($_POST['add_room'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $sql = "INSERT INTO rooms(name,price,description)
VALUES('$name','$price','$description')";
    $conn->query($sql);
}

/* ================== XÓA PHÒNG ================== */

if (isset($_GET['delete_room'])) {

    $id = $_GET['delete_room'];

    $conn->query("DELETE FROM rooms WHERE id='$id'");
}

/* ================== SỬA PHÒNG ================== */

if (isset($_POST['update_room'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $conn->query("UPDATE rooms 
SET name='$name',
price='$price',
description='$description'
WHERE id='$id'");
}

/* ================== DUYỆT BOOKING ================== */

if (isset($_GET['adminDuyetPhong'])) {

    $id = $_GET['adminDuyetPhong'];

    $conn->query("UPDATE bookings SET status='approved' WHERE id='$id'");
}
if (isset($_GET['adminTuChoiPhong'])) {

    $id = $_GET['adminTuChoiPhong'];

    $conn->query("UPDATE bookings SET status='rejected' WHERE id='$id'");
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI, Arial;
        }

        body {
            background: #f4f6f9;
            padding: 40px;
            color: #333;
        }

        /* tiêu đề */

        h1 {
            margin: 30px 0 15px 0;
            font-size: 26px;
        }

        /* table */

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:hover {
            background: #f7f9fb;
        }

        /* ảnh */

        img {
            border-radius: 6px;
        }

        /* nút chung */

        button {
            border: none;
            padding: 7px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
        }

        /* thêm phòng */

        .add {
            background: #27ae60;
            color: white;
        }

        .add:hover {
            background: #1e8449;
        }

        /* sửa */

        .edit {
            background: #f39c12;
            color: white;
        }

        .edit:hover {
            background: #d68910;
        }

        /* xóa */

        .delete {
            background: #e74c3c;
            color: white;
        }

        .delete:hover {
            background: #c0392b;
        }

        /* duyệt */

        button:not(.edit):not(.delete):not(.add) {
            background: #3498db;
            color: white;
        }

        button:not(.edit):not(.delete):not(.add):hover {
            background: #2c81ba;
        }

        /* container spacing */

        a {
            text-decoration: none;
            margin-right: 5px;
        }

        /* responsive */

        @media(max-width:900px) {

            table {
                font-size: 12px;
            }

            td,
            th {
                padding: 8px;
            }

        }
    </style>
</head>

<body>
    <!-- 
    <h1>QUẢN LÝ PHÒNG</h1> -->
    <!-- 
    <form method="POST">
        <input type="text" name="name" placeholder="Tên phòng" required>

        <input type="number" name="price" placeholder="Giá">

        <input type="text" name="description" placeholder="Mô tả phòng">

        <button name="add_room">Thêm phòng</button>

    </form> -->

    <br>

    <h1>Quản lý phòng</h1>
    <?php
    $sql = "SELECT * FROM rooms";
    $result = $conn->query($sql);
    ?>

    <a href="add_room.php">
        <button class="add">Thêm phòng</button>
    </a>

    <br><br>

    <table>

        <tr>
            <th>ID</th>
            <th>Tên phòng</th>
            <th>Giá</th>
            <th>Sức chứa</th>
            <th>Mô tả</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>

        <?php
        while ($row = $result->fetch_assoc()) {
        ?>

            <tr>

                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo number_format($row['price']); ?></td>
                <td><?php echo $row['capacity']; ?></td>
                <td><?php echo $row['description']; ?></td>

                <td>
                    <img src="pic/<?php echo $row['image']; ?>" width="80">
                </td>

                <td>

                    <a href="edit_room.php?id=<?php echo $row['id']; ?>">
                        <button class="edit">Sửa</button>
                    </a>

                    <a href="delete_room.php?id=<?php echo $row['id']; ?>">
                        <button class="delete">Xóa</button>
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>



    <h1>BOOKING CỦA USER</h1>

    <table>

        <tr>
            <th>User</th>
            <th>Phòng</th>
            <th>Trạng thái</th>
            <th>Duyệt</th>
        </tr>

        <?php

        $sql = "SELECT bookings.id,users.username,rooms.name,bookings.status
FROM bookings
JOIN users ON bookings.user_id=users.id
JOIN rooms ON bookings.room_id=rooms.id";

        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {

        ?>

            <tr>

                <td><?php echo $row['username']; ?></td>

                <td><?php echo $row['name']; ?></td>

                <td><?php echo $row['status']; ?></td>

                <td>

                    <?php if ($row['status'] == 'pending') { ?>

                        <a href="?adminDuyetPhong=<?php echo $row['id']; ?>">

                            <button>Duyệt</button>

                        </a>
                        <a href="?adminTuChoiPhong=<?php echo $row['id']; ?>">

                            <button>Hủy</button>

                        </a>

                    <?php } ?>

                </td>

            </tr>

        <?php } ?>


    </table>
    <a href="logout.php">
        <button class="add">Đăng Xuất</button>
    </a>


</body>

</html>