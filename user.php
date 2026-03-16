<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo" onclick="showPage('home')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Đà Lạt Homestay</span>
                </a>

                <nav id="mainNav">
                    <a href="#" onclick="showPage('home')">Trang chủ</a>
                    <a href="#" onclick="showPage('about')">Giới thiệu</a>
                    <a href="#" onclick="showPage('consultation')">Tư vấn đặt phòng</a>
                    <a href="#" onclick="showPage('promotions')">Ưu đãi</a>
                    <a href="#" onclick="showPage('support')">Hỗ trợ khách hàng</a>
                    <a href="#" onclick="showPage('bookings')" id="myBookingsLink" class="hidden">Đặt phòng của tôi</a>
                </nav>

                <div class="auth-buttons" id="authButtons">
                    <a href="logout.php">
                        <button class="btn btn-outline">Đăng Xuất</button>
                    </a>
                </div>
            </div>

            <div class="mobile-nav">
                <a href="#" onclick="showPage('home')">Phòng</a>
                <a href="#" onclick="showPage('services')">Dịch vụ</a>
                <a href="#" onclick="showPage('bookings')" id="myBookingsLinkMobile" class="hidden">Đặt phòng</a>
            </div>
        </div>
    </header>
    <h1>User chưa làm gì đâu hẹ hẹ hẹ</h1>
</body>
</html> -->

<?php
session_start();
$conn = new mysqli("localhost", "root", "", "homestay");
$conn->set_charset("utf8");

if (!isset($_SESSION['user_id'])) {
    header("Location: dangnhap.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang người dùng</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        section {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        /* tiêu đề */

        h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }

        /* bảng booking */

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f7f9fb;
        }

        /* trạng thái */

        .status-pending {
            color: #f39c12;
            font-weight: bold;
        }

        .status-approved {
            color: #27ae60;
            font-weight: bold;
        }

        .status-rejected {
            color: #e74c3c;
            font-weight: bold;
        }

        /* card welcome */

        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
            text-align: center;
        }

        .welcome-card .btn {
            display: inline-block;
            margin-top: 15px;
        }

        .welcome-card h1 {
            margin-top: 0;
        }

        /* nút */

        .btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 10px;
        }

        .btn:hover {
            background: #1e8449;
        }
    </style>

</head>

<body>
    <header>
        <div class="container">
            <div class="header-content">

                <a href="user.php" class="logo">
                    Đà Lạt Homestay
                </a>

                <nav id="mainNav">

                    <a href="index.php">Trang chủ</a>
                    <a href="gioithieu.php">Giới thiệu</a>
                    <a href="tuvandatphong.php">Tư vấn đặt phòng</a>
                    <a href="UuDai.php">Ưu đãi</a>
                    <a href="support.php">Hỗ trợ khách hàng</a>

                    <?php if (isset($_SESSION['user'])) { ?>
                        <a href="user.php">Đặt phòng của tôi</a>
                    <?php } ?>

                </nav>

                <div class="auth-buttons">

                    <span>Xin chào <?php echo $_SESSION['user']; ?></span>

                    <a href="logout.php">
                        <button class="btn btn-outline">Đăng xuất</button>
                    </a>

                </div>

            </div>
        </div>
    </header>
    <div class="welcome-card">

        <h1>Chào mừng <?php echo $_SESSION['user']; ?></h1>

        <p>Đây là trang quản lý các phòng bạn đã đặt.</p>

        <a href="gioithieu.php">
            <button class="btn">Xem phòng và đặt phòng</button>
        </a>

    </div>
    <section style="padding:40px">
        <h2>Phòng bạn đã đặt</h2>

        <table border="1" cellpadding="10">

            <tr>
                <th>Tên phòng</th>
                <th>Giá</th>
                <th>Trạng thái</th>
            </tr>

            <?php

            $user_id = $_SESSION['user_id'];

            $sql = "SELECT rooms.name, rooms.price, bookings.status
        FROM bookings
        JOIN rooms ON bookings.room_id = rooms.id
        WHERE bookings.user_id = '$user_id'";

            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {

            ?>

                <tr>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo number_format($row['price']); ?> VNĐ</td>

                    <td>

                        <?php

                        if ($row['status'] == "pending") {
                            echo "<span class='status-pending'>Chờ xác nhận</span>";
                        }

                        if ($row['status'] == "approved") {
                            echo "<span class='status-approved'>Đã duyệt</span>";
                        }

                        if ($row['status'] == "rejected") {
                            echo "<span class='status-rejected'>Bị từ chối</span>";
                        }

                        ?>

                    </td>

                </tr>

            <?php } ?>

        </table>



    </section>

</body>

</html>