<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

$loan_id = $_POST['loan_id'];
$amount = $_POST['amount'];

/* 1. Insert repayment */
$conn->query("
INSERT INTO repayments (loan_id, amount)
VALUES ($loan_id, $amount)
");

/* 2. Update loan paid amount */
$conn->query("
UPDATE loans
SET paid = paid + $amount
WHERE id = $loan_id
");

$conn->query("
UPDATE loans
SET status = 'closed'
WHERE paid >= total_due
AND id = $loan_id
");

echo "Repayment recorded successfully";
?>
