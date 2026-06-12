<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$keyword = $_GET['q'] ?? '';

$result = $conn->query("
SELECT * FROM clients 
WHERE name LIKE '%$keyword%' 
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Clients</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;}
table{width:95%;margin:20px;border-collapse:collapse;}
th,td{padding:10px;border-bottom:1px solid #374151;}
</style>
</head>
<body>

<h2 style="margin:20px;">Search Clients</h2>

<form>
<input type="text" name="q" placeholder="Search name">
<button>Search</button>
</form>

<table>
<tr><th>ID</th><th>Name</th><th>Phone</th></tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
