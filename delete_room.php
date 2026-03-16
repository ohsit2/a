<?php

require_once "database.php";
$db = new Database();

$id = $_GET['id'];

$sql = "DELETE FROM rooms WHERE id=$id";

$db->conn->query($sql);

header("Location: GiaoDienAdmin.php");
