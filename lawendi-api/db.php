<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

echo "DB CONNECTED SUCCESSFULLY";
?>
