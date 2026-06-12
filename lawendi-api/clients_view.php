<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$result = $conn->query("SELECT * FROM clients");
?>

<h2>Clients List</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Assigned Employee</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['employee_id'] ?></td>
</tr>

<?php } ?>

</table>
