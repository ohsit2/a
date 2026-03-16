<?php
session_start();
require_once "database.php";
$db = new Database();

$sql = "SELECT * FROM rooms";
$result = $db->conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Quản lý phòng</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2563eb;
            color: white;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .add {
            background: #16a34a;
            color: white;
        }

        .edit {
            background: #f59e0b;
            color: white;
        }

        .delete {
            background: #dc2626;
            color: white;
        }
    </style>

</head>

<body>

    <h1>Quản lý phòng</h1>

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


    <a href="logout.php">
        <button class="add">Đăng Xuất</button>
    </a>

</body>

</html>