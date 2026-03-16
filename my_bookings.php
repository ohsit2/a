<?php
session_start();
$conn = new mysqli("localhost", "root", "", "homestay");

$user_id = $_SESSION['user_id'];

$sql = "SELECT rooms.name, bookings.status
FROM bookings
JOIN rooms ON bookings.room_id = rooms.id
WHERE bookings.user_id='$user_id'";

$result = $conn->query($sql);
?>

<h2>Phòng đã đặt</h2>

<?php while ($row = $result->fetch_assoc()) { ?>

    <div style="border:1px solid #ccc;padding:10px;margin:10px">

        <p>Phòng: <?php echo $row['name']; ?></p>

        <p>Trạng thái: <?php echo $row['status']; ?></p>

    </div>

<?php } ?>