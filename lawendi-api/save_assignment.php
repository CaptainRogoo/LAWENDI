<?php

$conn = new mysqli(
"127.0.0.1",
"root",
"",
"lawendi",
3306
);

$client_id = $_POST['client_id'];
$employee_id = $_POST['employee_id'];

$conn->query(
"UPDATE clients
SET employee_id=$employee_id
WHERE id=$client_id"
);

echo "Assignment successful";
?>
