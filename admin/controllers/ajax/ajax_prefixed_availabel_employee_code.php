<?php
include 'connection.php';

$prefix = $_POST['prefix'];
$latest = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(employee_code) as max_code FROM employee_code WHERE employee_code LIKE '$prefix%'"));
$lastCode = $latest['max_code'] ?? $prefix . '0000';

$nextNum = (int)substr($lastCode, strlen($prefix)) + 1;
echo $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
?>
