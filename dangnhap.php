<?php
session_start();
require_once "database.php";
$db = new Database();

// ==================== LOGIN ====================
$login_message = "";

if (isset($_POST['login'])) {

    $name     = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($password)) {
        $login_message = "Vui lòng nhập đầy đủ tên tài khoản và mật khẩu.";
    } else {

        $stmt = $db->conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");

        if (!$stmt) {
            die("SQL lỗi: " . $conn->error);
        }

        $stmt->bind_param("s", $name);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if ($password === $user['password']) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user']    = $user['username'];
                $_SESSION['role']    = $user['role'];

                if ($user['role'] === 'admin') {

                    header("Location: GiaoDienAdmin.php");
                    exit();
                } else {

                    header("Location: user.php");
                    exit();
                }


                header("Location: user.php");
                exit();
            } else {
                $login_message = "Sai mật khẩu.";
            }
        } else {
            $login_message = "Không tồn tại tài khoản.";
        }

        $stmt->close();
    }
}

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
                <a href="dangki.php">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Đà Lạt Homestay</span>
                </a>

            </div>
        </div>
    </header>

    <!-- Login Page -->
    <div id="loginPage" class="page active">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <a href="#" class="logo" onclick="showPage('home')" style="justify-content: center; margin-bottom: 1rem;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Đà Lạt Homestay</span>
                    </a>
                    <p>Đăng nhập để đặt phòng</p>
                </div>

                <div class="card">
                    <div class="card-content">
                        <h2 style="margin-bottom: 0.5rem;">Đăng nhập</h2>
                        <p style="color: #6b7280; margin-bottom: 1.5rem;">Nhập thông tin tài khoản của bạn</p>

                        <div id="loginAlert" style="color:red; margin-bottom:10px;">
                            <?php echo $login_message; ?>
                        </div>

                        <?php if (!empty($login_message)) { ?>
                            <script>
                                window.onload = function() {
                                    showPage('login');
                                }
                            </script>
                        <?php } ?>

                        <form method="POST">

                            <div class="form-group">
                                <label>Tên tài khoản</label>
                                <input type="text" name="name" required>
                            </div>

                            <div class="form-group">
                                <label>Mật khẩu</label>
                                <input type="password" name="password" required>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary" style="width:100%;">
                                Đăng nhập
                            </button>

                        </form>

                        <div style="margin-top:1rem;text-align:center;font-size:0.875rem;">
                            <span style="color:#6b7280;">Chưa có tài khoản? </span>
                            <a href="#" onclick="showPage('register')" style="color:#2563eb;">Đăng ký ngay</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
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