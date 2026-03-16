<?php
session_start();

// ==================== CẤU HÌNH KẾT NỐI DATABASE ====================
//$host     = "localhost";
//$user     = "root";
//$pass     = "";               // nếu có mật khẩu thì điền vào
//$dbname   = "homestay";

//$conn = new mysqli($host, $user, $pass, $dbname);

//if ($conn->connect_error) {
// die("Kết nối database thất bại: " . $conn->connect_error);
//}

// $conn->set_charset("utf8mb4");

// ==================== ĐĂNG XUẤT ====================

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Đà Lạt Homestay</title>

</head>

<body>
    <!-- Header -->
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
                    <a href="#">Trang chủ</a>
                    <a href="gioithieu.php">Giới thiệu</a>
                    <a href="tuvandatphong.php">Tư vấn đặt phòng</a>
                    <a href="UuDai.php">Ưu đãi</a>
                    <a href="support.php">Hỗ trợ khách hàng</a>
                    <?php if (isset($_SESSION['user'])) { ?>
                        <a href="user.php">Đặt phòng của tôi</a>
                    <?php } ?>


                </nav>

                <div class="auth-buttons">

                    <?php if (isset($_SESSION['user_id'])) { ?>

                        <?php if (isset($_SESSION['username'])) { ?>

                            Xin chào <?php echo $_SESSION['username']; ?>

                            <a href="logout.php">
                                <button>Đăng xuất</button>
                            </a>

                        <?php } else { ?>

                            <!-- <a href="dangnhap.php">
                                <button>Đăng nhập</button>
                            </a> -->

                        <?php } ?>

                        <a href="logout.php">
                            <button class="btn btn-outline">Đăng xuất</button>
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

        </div>
    </header>

    <!-- Home Page -->
    <div id="homePage" class="page active">
        <div class="hero-home">
            <div class="hero-center">
                <h1>Đà Lạt Homestay</h1>
                <p>Không gian nghỉ dưỡng giữa thành phố ngàn hoa</p>

            </div>
        </div>
    </div>




    <!-- Support Page -->
    <div id="supportPage" class="page">
        <section>
            <div class="container">
                <div class="section-header">
                    <h1>Hỗ trợ khách hàng</h1>
                    <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn trong suốt quá trình đặt phòng và nghỉ dưỡng</p>
                </div>

                <div style="max-width: 800px; margin: 0 auto;">
                    <div class="card">
                        <div class="card-content">
                            <h3>Liên hệ hỗ trợ</h3>
                            <p>Để được hỗ trợ về các vấn đề liên quan đến đặt phòng, vui lòng liên hệ với chúng tôi qua số điện thoại hoặc email:</p>
                            <p style="color: #2563eb; font-weight: 500;">Điện thoại: 0263.xxx.xxx</p>
                            <p style="color: #2563eb; font-weight: 500;">Email: support@dalathomestay.vn</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Services Page -->
    <div id="servicesPage" class="page">
        <section>
            <div class="container">
                <div class="section-header">
                    <h1>Dịch vụ của chúng tôi</h1>
                    <p>Các dịch vụ tiện ích giúp chuyến đi của bạn hoàn hảo hơn</p>
                </div>

                <div class="grid grid-2" style="max-width: 900px; margin: 0 auto;">
                    <div class="card">
                        <img src="https://images.unsplash.com/photo-1587094666821-7a1ecab87e70?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3RlbCUyMGJyZWFrZmFzdCUyMHNlcnZpY2V8ZW58MXx8fHwxNzczMDIyMTUwfDA&ixlib=rb-4.1.0&q=80&w=1080" class="card-img" alt="Ăn sáng">
                        <div class="card-content">
                            <h3>Ăn sáng buffet</h3>
                            <p>Buffet sáng phong phú với các món Việt và Âu, phục vụ từ 6h - 10h sáng</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="price">150,000đ</span>
                                <span class="badge badge-secondary">Theo yêu cầu</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <img src="https://images.unsplash.com/photo-1610402601271-5b4bd5b3eba4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3RlbCUyMHNwYSUyMG1hc3NhZ2V8ZW58MXx8fHwxNzczMDIyMTUwfDA&ixlib=rb-4.1.0&q=80&w=1080" class="card-img" alt="Spa">
                        <div class="card-content">
                            <h3>Spa & Massage</h3>
                            <p>Dịch vụ massage thư giãn, chăm sóc sắc đẹp chuyên nghiệp</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="price">300,000đ</span>
                                <span class="badge badge-secondary">Theo yêu cầu</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-content">
                            <h3>Thuê xe máy</h3>
                            <p>Dịch vụ cho thuê xe máy khám phá Đà Lạt, giá theo ngày</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="price">150,000đ</span>
                                <span class="badge badge-secondary">Theo yêu cầu</span>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-content">
                            <h3>Tour du lịch</h3>
                            <p>Hướng dẫn viên địa phương, tour tham quan các điểm nổi tiếng</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="price">500,000đ</span>
                                <span class="badge badge-secondary">Theo yêu cầu</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="max-width: 700px; margin: 3rem auto 0;">
                    <div class="card">
                        <div class="card-content">
                            <h3>Cách đặt dịch vụ</h3>
                            <ol style="margin-top: 1rem; color: #6b7280; line-height: 2;">
                                <li>1. Liên hệ lễ tân qua số điện thoại hoặc trực tiếp tại quầy</li>
                                <li>2. Chọn dịch vụ và thời gian phù hợp</li>
                                <li>3. Thanh toán trực tiếp hoặc ghi vào hóa đơn phòng</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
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
    <script src="script.js"></script>
</body>

</html>