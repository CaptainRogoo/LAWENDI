<?php
session_start();

$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "lawendi",
    3306
);

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query(
"SELECT * FROM employees
WHERE username='$username'
AND password='$password'"
);

if($result->num_rows == 1){

    $employee = $result->fetch_assoc();

    $_SESSION['employee_id'] = $employee['id'];
    $_SESSION['employee_name'] = $employee['name'];

    header("Location: staff_dashboard.php");
    exit();

}else{

    echo "Invalid Login";

}
?>
