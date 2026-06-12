<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

$name = $_POST['name'];
$phone = $_POST['phone'];

$sql = "INSERT INTO clients (name, phone) VALUES ('$name', '$phone')";

if ($conn->query($sql)) {
    echo "Client added successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
