<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "lawendi";

$conn = new mysqli($host, $user, $pass, $db, 3306);

if ($conn->connect_error) {
    die("FAILED: " . $conn->connect_error);
}

echo "DB CONNECTED SUCCESSFULLY";
?>
