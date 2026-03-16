<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "database.php";
$db = new Database();

$sql = "SELECT * FROM rooms";
$result = $db->conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giới thiệu</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* body */
        body {
            background: #f5f5f5;
        }

        /* container */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            padding: 40px 0;
        }

        /* header section */
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .section-header p {
            color: #666;
        }

        /* grid */
        .grid {
            display: grid;
            gap: 25px;
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .grid-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        /* room card */
        .room-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .room-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .room-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .room-card h3 {
            font-size: 22px;
            margin: 15px 15px 5px 15px;
            color: #222;
        }

        .room-card p {
            margin: 4px 15px;
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        /* feature */
        .feature {
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .feature h3 {
            margin-bottom: 5px;
        }

        /* responsive */
        @media(max-width:900px) {

            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media(max-width:500px) {

            .grid-3,
            .grid-4 {
                grid-template-columns: 1fr;
            }

        }

        .room-card p:nth-of-type(1) {
            display: -webkit-box;
            /* -webkit-line-clamp: 2; */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .detail-btn {
            margin: 15px;
            padding: 10px;
            border: none;
            background: #2c3e50;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .detail-btn:hover {
            background: #1a252f;
        }

        .btn-primary {
            display: none;
        }

        .room-card a {
            text-decoration: none;
        }
    </style>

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
                    <a href="index.php">Trang chủ</a>
                    <a href="#">Giới thiệu</a>
                    <a href="tuvandatphong.php">Tư vấn đặt phòng</a>
                    <a href="UuDai.php">Ưu đãi</a>
                    <a href="support.php">Hỗ trợ khách hàng</a>
                    <?php if (isset($_SESSION['user'])) { ?>
                        <a href="user.php">Đặt phòng của tôi</a>
                    <?php } ?>


                </nav>

                <div class="auth-buttons">

                    <?php if (isset($_SESSION['user'])) { ?>

                        <span>Xin chào: <?php echo $_SESSION['user']; ?></span>

                        <a href="logout.php">
                            <button class="btn btn-outline">Đăng Xuất</button>
                        </a>

                    <?php } else { ?>

                        <a href="dangnhap.php">
                            <button class="btn btn-outline">Đăng nhập</button>
                        </a>

                        <a href="dangki.php">
                            <button class="btn btn-outline">Đăng ký</button>
                        </a>

                    <?php } ?>

                </div>

                <div class="user-info hidden" id="userInfo">
                    <span class="user-email" id="userEmail"></span>
                    <button class="btn btn-outline" onclick="logout()">Đăng xuất</button>
                </div>
            </div>

            <div class="mobile-nav">
                <a href="#" onclick="showPage('home')">Phòng</a>
                <a href="#" onclick="showPage('services')">Dịch vụ</a>
                <a href="#" onclick="showPage('bookings')" id="myBookingsLinkMobile" class="hidden">Đặt phòng</a>
            </div>
        </div>
    </header>

    <section id="rooms">

        <div class="container">

            <div class="section-header">
                <h2>Các loại phòng</h2>
                <p>Chọn phòng phù hợp với nhu cầu của bạn</p>
            </div>

            <div class="grid grid-3">

                <?php
                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {
                ?>

                        <div class="room-card">

                            <img src="pic/<?php echo $row['image']; ?>">

                            <h3><?php echo $row['name']; ?></h3>

                            <p><?php echo $row['description']; ?></p>

                            <p><b>Giá:</b> <?php echo number_format($row['price']); ?> VNĐ</p>

                            <p><b>Sức chứa:</b> <?php echo $row['capacity']; ?> người</p>
                            <a href="room-detail.php?id=<?php echo $row['id']; ?>">
                                <button class="detail-btn">Xem chi tiết</button>
                            </a>
                            <a href="book_room.php?id=<?php echo $row['id']; ?>">
                                <button class="btn btn-primary">Đặt phòng</button>
                            </a>

                        </div>

                <?php
                    }
                } else {
                    echo "<p>Chưa có phòng nào</p>";
                }
                ?>

            </div>

        </div>

    </section>

    <section style="background:#f9fafb;">

        <div class="container">

            <div class="section-header">
                <h2>Tiện nghi</h2>
            </div>

            <div class="grid grid-4">

                <div class="feature">
                    <div class="feature-icon">📶</div>
                    <h3>WiFi miễn phí</h3>
                    <p>Tốc độ cao, ổn định</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">❄</div>
                    <h3>Điều hòa</h3>
                    <p>Phòng mát mẻ quanh năm</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">📺</div>
                    <h3>TV hiện đại</h3>
                    <p>Kênh truyền hình đa dạng</p>
                </div>

                <div class="feature">
                    <div class="feature-icon">👨‍💼</div>
                    <h3>Hỗ trợ 24/7</h3>
                    <p>Luôn sẵn sàng phục vụ</p>
                </div>

            </div>

        </div>

    </section>
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>Đà Lạt Homestay</h3>
                    <p>Homestay ấm cúng tại trung tâm Đà Lạt, mang đến trải nghiệm nghỉ dưỡng tuyệt vời.</p>
                </div>
                <div>
                    <h3>Liên hệ</h3>
                    <p>
                        Địa chỉ: 53 Đ. Võ Văn Ngân<br>
                        Điện thoại: 0123.xxx.xxx<br>
                        Email: info@dalathomestay.vn
                    </p>
                </div>
                <div>
                    <h3>Giờ làm việc</h3>
                    <p>
                        Thứ 2<br>
                        Check-in: 7:45<br>
                        Check-out: 11:55
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                © 2026 Đà Lạt Homestay. All rights reserved.
            </div>
        </div>
    </footer>

</body>

</html>