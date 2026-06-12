<?php

$conn = new mysqli(
"127.0.0.1",
"root",
"",
"lawendi",
3306
);

$clients = $conn->query("SELECT * FROM clients");
$employees = $conn->query("SELECT * FROM employees");

?>

<h2>Assign Client</h2>

<form action="save_assignment.php" method="POST">

<select name="client_id">

<?php
while($c = $clients->fetch_assoc()){
?>

<option value="<?php echo $c['id']; ?>">
<?php echo $c['name']; ?>
</option>

<?php } ?>

</select>

<br><br>

<select name="employee_id">

<?php
while($e = $employees->fetch_assoc()){
?>

<option value="<?php echo $e['id']; ?>">
<?php echo $e['name']; ?>
</option>

<?php } ?>

</select>

<br><br>

<button>
Assign
</button>

</form>
