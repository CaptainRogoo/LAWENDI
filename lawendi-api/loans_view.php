<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$result = $conn->query("SELECT * FROM loans ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Loans</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;}
table{width:95%;margin:20px;border-collapse:collapse;}
th,td{padding:10px;border-bottom:1px solid #374151;}
th{color:#93c5fd;}
</style>
</head>
<body>

<h2 style="margin:20px;">Loans List</h2>

<table>
<tr>
<th>ID</th>
<th>Client</th>
<th>Amount</th>
<th>Paid</th>
<th>Total Due</th>
<th>Status</th>
<th>Due Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['client_id']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['paid']; ?></td>
<td><?php echo $row['total_due']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['due_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
