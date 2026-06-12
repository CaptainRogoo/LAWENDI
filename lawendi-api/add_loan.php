<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

if ($conn->connect_error) {
    die("DB Error");
}

$client_id = $_POST['client_id'];
$amount = $_POST['amount'];
$interest_rate = 10;

/* Get employee assigned to this client */
$client = $conn->query(
    "SELECT employee_id FROM clients WHERE id=$client_id"
)->fetch_assoc();

$employee_id = $client['employee_id'];

/* calculate total */
$total_due = $amount + ($amount * $interest_rate / 100);

/* due date = 30 days from now */
$due_date = date('Y-m-d', strtotime('+30 days'));

/* insert loan */
$sql = "INSERT INTO loans
(client_id, employee_id, amount, paid, interest_rate, total_due, due_date)
VALUES
('$client_id', '$employee_id', '$amount', 0, '$interest_rate', '$total_due', '$due_date')";

if ($conn->query($sql)) {
    echo "Loan created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
