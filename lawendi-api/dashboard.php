<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}
?>

<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

if ($conn->connect_error) {
    die("DB Error");
}
$conn->query("
UPDATE loans 
SET status='overdue' 
WHERE due_date < CURDATE() 
AND paid < total_due
AND status='active'
");

/* TOTAL CLIENTS */
$clients = $conn->query("SELECT COUNT(*) as total FROM clients")->fetch_assoc();

/* TOTAL LOANS */
$loans = $conn->query("SELECT SUM(amount) as total FROM loans")->fetch_assoc();

/* TOTAL PAID */
$paid = $conn->query("SELECT SUM(paid) as total FROM loans")->fetch_assoc();

/* OUTSTANDING */
$outstanding = $loans['total'] - $paid['total'];

$overdue = $conn->query("SELECT COUNT(*) as total FROM loans WHERE status='active' AND paid < total_due")->fetch_assoc();

$overdue = $conn->query("
SELECT COUNT(*) as total 
FROM loans 
WHERE status='active' 
AND due_date < CURDATE()
AND paid < total_due
")->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
<title>LAWENDI Dashboard</title>

<style>
body{
    font-family: Arial;
    background:#0f172a;
    color:white;
    margin:0;
}

.header{
    padding:20px;
    background:#111827;
    font-size:22px;
    font-weight:bold;
}

.container{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    padding:20px;
}

.card{
    background:#1f2937;
    padding:20px;
    border-radius:12px;
}

.card h3{
    margin:0;
    color:#93c5fd;
}

.card p{
    font-size:22px;
    margin-top:10px;
}

.table{
    margin:20px;
    background:#1f2937;
    padding:15px;
    border-radius:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #374151;
}

th{
    text-align:left;
    color:#93c5fd;
}
</style>
</head>

<body>

<div class="header">
LAWENDI FINTECH DASHBOARD
</div>

<div class="container">

<div class="card">
<h3>Total Clients</h3>
<p><?php echo $clients['total']; ?></p>
</div>

<div class="card">
<h3>Total Loans</h3>
<p><?php echo $loans['total']; ?></p>
</div>

<div class="card">
<h3>Total Paid</h3>
<p><?php echo $paid['total']; ?></p>
</div>

<div class="card">
<h3>Overdue Loans</h3>
<p><?php echo $overdue['total']; ?></p>
</div>

<div class="card">
    <h3>Clients</h3>
    <p><?php echo $clients['total']; ?></p>
</div>

<div class="card">
    <h3>Total Loans</h3>
    <p><?php echo $loans['total']; ?></p>
</div>

<div class="card">
    <h3>Total Paid</h3>
    <p><?php echo $paid['total']; ?></p>
</div>

<div class="card">
    <h3>Outstanding</h3>
    <p><?php echo $outstanding; ?></p>
</div>

<div class="card">
    <h3>Active Loans</h3>
    <p><?php echo $overdue['total']; ?></p>
</div>

<div class="card">
    <h3>Overdue Loans</h3>
    <p><?php echo $overdue['total']; ?></p>
</div>

<a href="assign_client.php">
Assign Clients
</a>

<div style="margin:20px;">
  <a href="loans_view.php" style="color:#60a5fa;">View Loans</a> |
  <a href="repayments_view.php" style="color:#60a5fa;">View Repayments</a> |
  <a href="search.php" style="color:#60a5fa;">Search Clients</a> |
  <a href="overdue.php" style="color:#f87171;">Overdue Loans</a> |
  <a href="export_loans.php" style="color:#34d399;">Export Report</a>
</div>

<a href="employees.php">
Manage Employees
</a>

</body>
</html>
