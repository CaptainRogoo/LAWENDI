<?php
session_start();

if(!isset($_SESSION['employee_id'])){
    header("Location: employee_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Staff Dashboard</title>
</head>
<body>

<h2>
Welcome <?php echo $_SESSION['employee_name']; ?>
</h2>

<p>LAWENDI Staff Portal</p>

<ul>

<li>
<a href="my_clients.php">
My Clients
</a>
</li>

<li>My Loans</li>
<li>Record Repayment</li>
<li>Performance</li>
</ul>

<a href="logout.php">Logout</a>

</body>
</html>
