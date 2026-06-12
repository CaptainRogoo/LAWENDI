<?php
session_start();

$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username'");

if ($result->num_rows == 1) {

    $user = $result->fetch_assoc();

    if ($user['password'] == $password) {

        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();

    } else {
        echo "Wrong password";
    }

} else {
    echo "User not found";
}
?>
