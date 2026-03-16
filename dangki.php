<?php
require_once "database.php";
$db = new Database();

// ==================== XỬ LÝ ĐĂNG KÝ ====================
$register_message = "";

if (isset($_POST['register'])) {

    $name     = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    // $confirm  = $_POST['confirm_password'] ?? '';
    $role     = $_POST['role'] ?? 'user';

    if (empty($name) || empty($password)) {
        $register_message = "Vui lòng điền đầy đủ thông tin.";
    } elseif (!preg_match("/^[a-zA-Z0-9]{1,4}$/", $password)) {
        $register_message = "Mật khẩu chỉ được 1-4 ký tự và không có ký tự đặc biệt.";
    } elseif (strlen($password) > 4) {
        $register_message = "Mật khẩu chỉ tối đa 4 ký tự.";
    }
    // elseif ($password !== $confirm) {
    //     $register_message = "Mật khẩu xác nhận không khớp.";
    // }
    else {

        $stmt = $db->conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $register_message = "Tên người dùng đã tồn tại.";
        } else {

            $stmt_insert = $db->conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $name, $password, $role);

            if ($stmt_insert->execute()) {
                $register_message = "Đăng ký thành công!";
            } else {
                $register_message = "Có lỗi xảy ra: " . $conn->error;
            }

            $stmt_insert->close();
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
                <a href="#" class="logo" onclick="showPage('home')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <a href="index.php">
                        <span>Đà Lạt Homestay</span>
                    </a>

                </a>
            </div>
        </div>
    </header>

    <!-- Register Page -->
    <div id="registerPage" class="page active">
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
                    <p>Tạo tài khoản mới</p>
                </div>

                <div class="card">
                    <div class="card-content">
                        <h2 style="margin-bottom: 0.5rem;">Đăng ký</h2>
                        <p style="color: #6b7280; margin-bottom: 1.5rem;">Tạo tài khoản để bắt đầu đặt phòng</p>

                        <div id="registerAlert"></div>

                        <form method="POST">

                            <div class="form-group">
                                <label>Họ và tên</label>
                                <input type="text" name="name" required>
                            </div>

                            <div class="form-group">
                                <label>Mật khẩu</label>
                                <input type="password" name="password" required>
                            </div>

                    </div>
                    <!-- 
<div class="form-group">
<label>Loại tài khoản</label>
<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
</div> -->

                    <p style="color:red;">
                        <?php echo $register_message; ?>
                    </p>

                    <button type="submit" name="register" class="btn btn-primary" style="width:100%;">
                        Đăng ký
                    </button>

                    </form>

                    <div style="margin-top:1rem;text-align:center;font-size:0.875rem;">

                        <a href="dangnhap.php"> <span style="color:#6b7280;">Đã có tài khoản? </span> </a>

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