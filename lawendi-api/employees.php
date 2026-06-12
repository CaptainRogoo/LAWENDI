<?php
session_start();

$conn = new mysqli("127.0.0.1","root","","lawendi",3306);

$result = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>
</head>
<body>

<h2>Employee Management</h2>

<a href="add_employee.php">Add Employee</a>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Role</th>
<th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['role']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>
