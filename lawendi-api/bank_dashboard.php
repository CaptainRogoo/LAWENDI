<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

/* DATA */
$totalLoans = $conn->query("SELECT COUNT(*) AS c FROM loans")->fetch_assoc()['c'];
$totalBorrowed = $conn->query("
SELECT IFNULL(SUM(amount),0) AS s FROM loans
")->fetch_assoc()['s'];

$totalRepaid = $conn->query("
SELECT IFNULL(SUM(paid),0) AS s FROM loans
")->fetch_assoc()['s'];

$activeLoans = $conn->query("SELECT COUNT(*) AS c FROM loans WHERE status='active'")->fetch_assoc()['c'];
$overdueLoans = $conn->query("SELECT COUNT(*) AS c FROM loans WHERE due_date < CURDATE()")->fetch_assoc()['c'];
$totalClients = $conn->query("SELECT COUNT(*) AS c FROM clients")->fetch_assoc()['c'];
$totalEmployees = $conn->query("SELECT COUNT(*) AS c FROM employees")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>LAWENDI Bank Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#0b1220;
    color:white;
}

/* TOP BAR */
.topbar{
    background:#0f172a;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1f2937;
}

.logo{
    font-size:20px;
    font-weight:bold;
    color:#38bdf8;
}

.nav a{
    color:white;
    margin-left:20px;
    text-decoration:none;
}

.nav a:hover{
    color:#38bdf8;
}

/* CONTAINER */
.container{
    padding:25px;
}

/* GRID CARDS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:#111827;
    padding:20px;
    border-radius:12px;
    border:1px solid #1f2937;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
    border-color:#38bdf8;
}

/* LABEL */
.label{
    font-size:14px;
    color:#9ca3af;
}

/* VALUE */
.value{
    font-size:26px;
    margin-top:10px;
    color:#38bdf8;
    font-weight:bold;
}

.footer{
    margin-top:30px;
    text-align:center;
    color:#6b7280;
    font-size:12px;
}

</style>

</head>

<body>

<!-- TOP BAR -->
<div class="topbar">

<div class="logo">🏦 LAWENDI BANK</div>

<div class="nav">
<a href="#">Dashboard</a>
<a href="clients_view.php">Clients</a>
<a href="employees.php">Employees</a>
<a href="logout.php">Logout</a>
</div>

</div>

<!-- CONTENT -->
<div class="container">

<h2>Financial Overview</h2>

<div class="grid">

<div class="card">
<div class="label">Total Loans</div>
<div class="value"><?= $totalLoans ?></div>
</div>

<div class="card">
<div class="label">Total Borrowed</div>
<div class="value"><?= $totalBorrowed ?></div>
</div>

<div class="card">
<div class="label">Total Repaid</div>
<div class="value"><?= $totalRepaid ?></div>
</div>

<div class="card">
<div class="label">Active Loans</div>
<div class="value"><?= $activeLoans ?></div>
</div>

<div class="card">
<div class="label">Overdue Loans</div>
<div class="value"><?= $overdueLoans ?></div>
</div>

<div class="card">
<div class="label">Total Clients</div>
<div class="value"><?= $totalClients ?></div>
</div>

<div class="card">
<div class="label">Employees</div>
<div class="value"><?= $totalEmployees ?></div>
</div>

<div class="card">
<div class="label">Profit</div>
<div class="value"><?= $profit ?></div>
</div>

</div>

<div class="footer">
LAWENDI FINANCIAL SYSTEM • Secure Banking Dashboard
</div>

</div>

</body>
</html>
