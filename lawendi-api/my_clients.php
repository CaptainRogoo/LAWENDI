<?php
session_start();

$conn = new mysqli(
"127.0.0.1",
"root",
"",
"lawendi",
3306
);

$id = $_SESSION['employee_id'];

$result = $conn->query(
"SELECT * FROM clients
WHERE employee_id=$id"
);

?>

<h2>My Clients</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
</tr>

<?php } ?>

</table>
