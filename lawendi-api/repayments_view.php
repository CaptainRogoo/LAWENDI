<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$result = $conn->query("SELECT * FROM repayments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Repayments</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;}
table{width:95%;margin:20px;border-collapse:collapse;}
th,td{padding:10px;border-bottom:1px solid #374151;}
th{color:#93c5fd;}
</style>
</head>
<body>

<h2 style="margin:20px;">Repayments History</h2>

<table>
<tr>
<th>ID</th>
<th>Loan ID</th>
<th>Amount</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['loan_id']; ?></td>
<td><?php echo $row['amount']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
