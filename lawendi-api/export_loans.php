<?php
$conn = new mysqli("127.0.0.1", "root", "", "lawendi", 3306);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="loans_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ["ID", "Client ID", "Amount", "Paid", "Total Due", "Status"]);

$result = $conn->query("SELECT * FROM loans");

while($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>
