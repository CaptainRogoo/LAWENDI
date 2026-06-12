<?php

$conn = new mysqli(
"127.0.0.1",
"root",
"",
"lawendi",
3306
);

$name = $_POST['name'];
$username = $_POST['username'];
$password = $_POST['password'];

$conn->query(
"INSERT INTO employees
(name,username,password)
VALUES
('$name','$username','$password')"
);

header("Location: employees.php");
exit();
?>
