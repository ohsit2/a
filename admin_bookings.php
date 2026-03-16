<?php
session_start();
$conn = new mysqli("localhost", "root", "", "homestay");

$sql = "SELECT bookings.id, users.username, rooms.name, bookings.status
FROM bookings
JOIN users ON bookings.user_id = users.id
JOIN rooms ON bookings.room_id = rooms.id";

$result = $conn->query($sql);
?>

<h2>Quản lý đặt phòng</h2>

<?php while ($row = $result->fetch_assoc()) { ?>

    <div style="border:1px solid #ccc;padding:10px;margin:10px">

        <p>User: <?php echo $row['username']; ?></p>

        <p>Phòng: <?php echo $row['name']; ?></p>

        <p>Trạng thái: <?php echo $row['status']; ?></p>

        <a href="approve.php?id=<?php echo $row['id']; ?>">
            <button>Duyệt</button>
        </a>

        <a href="reject.php?id=<?php echo $row['id']; ?>">
            <button>Hủy</button>
        </a>

    </div>

<?php } ?>