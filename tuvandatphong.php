<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "database.php";
$db = new Database();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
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
                    <a href="index.php">Trang chủ</a>
                    <a href="gioithieu.php">Giới thiệu</a>
                    <a href="#.php">Tư vấn đặt phòng</a>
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

    <!-- Consultation Page -->
    <div id="consultationPage" class="page">
        <section>
            <div class="container">
                <div class="section-header">
                    <h1>Tư vấn đặt phòng</h1>
                    <p>Chúng tôi sẽ hỗ trợ bạn lựa chọn phòng phù hợp và tư vấn các dịch vụ tiện ích</p>
                </div>

                <div style="max-width: 800px; margin: 0 auto;">
                    <div class="card">
                        <div class="card-content">
                            <h3>Liên hệ tư vấn</h3>
                            <p>Để được tư vấn chi tiết về các phòng và dịch vụ, vui lòng liên hệ với chúng tôi qua số điện thoại hoặc email:</p>
                            <p style="color: #2563eb; font-weight: 500;">Điện thoại: 0263.xxx.xxx</p>
                            <p style="color: #2563eb; font-weight: 500;">Email: info@dalathomestay.vn</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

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