<?php
$conn = new mysqli("localhost", "root", "", "homestay");

$id = $_GET['id'];

$sql = "UPDATE bookings SET status='approved' WHERE id='$id'";

$conn->query($sql);

header("Location: admin_bookings.php");
