<?php

require_once "database.php";
$db = new Database();

$id = $_GET['id'];

$sql = "SELECT * FROM rooms WHERE id=$id";
$result = $db->conn->query($sql);

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi tiết phòng</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
        }

        .container {
            width: 95%;
            max-width: 1500px;
            margin: 60px auto;
        }

        .card {
            display: flex;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .room-img {
            width: 60%;
        }

        .room-img img {
            width: 100%;
            height: 600px;
            object-fit: cover;
        }

        .room-info {
            width: 40%;
            padding: 50px;
        }

        .room-info h1 {
            margin-top: 0;
            font-size: 40px;
            color: #333;
        }

        .price {
            font-size: 32px;
            color: #e67e22;
            font-weight: bold;
            margin: 25px 0;
        }

        .desc {
            line-height: 1.8;
            font-size: 18px;
            color: #555;
        }

        .capacity {
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
        }

        .btn-back {
            display: inline-block;
            text-align: center;
            padding: 12px;
            background: #ecf0f1;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            width: 140px;
            transition: 0.3s;
            margin-left: 0;
        }

        .btn-back:hover {
            background: #dfe6e9;
        }

        .btn-book {
            display: block;
            text-align: center;
            padding: 18px;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-book:hover {
            background: #1e8449;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        /* nhóm nút */

        .button-group {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <div class="room-img">
                <img src="pic/<?php echo $row['image']; ?>">
            </div>

            <div class="room-info">

                <h1><?php echo $row['name']; ?></h1>

                <div class="price">
                    <?php echo number_format($row['price']); ?> VNĐ / đêm
                </div>

                <div class="desc">
                    <?php echo $row['description']; ?>
                </div>

                <div class="capacity">
                    Sức chứa: <?php echo $row['capacity']; ?> người
                </div>

                <div class="button-group">

                    <a class="btn-book" href="book_room.php?id=<?php echo $row['id']; ?>">
                        Đặt phòng ngay
                    </a>

                    <a class="btn-back" href="gioithieu.php">
                        ← Quay lại
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>

</html>