<?php
include 'connection.php';
include '../../includes/functions.php';
// Get parameters from URL
$table_name = sanitize_input($conn,$_GET['table']);
$store_id = sanitize_input($conn,$_GET['store_id']);
$date_column = sanitize_input($conn,$_GET['date_column']);

$fuel_date = date('Y-m-d', strtotime($_GET['generator_date']));

if (empty($table_name) || empty($store_id) || empty($date_column)) {
    echo json_encode(["error" => "Missing parameters"]);
    exit;
}


// Get today's date
// $today = date('Y-m-d');

// Check if the store has already submitted today
$query = "SELECT id FROM $table_name WHERE store_id = $store_id AND $date_column = '$fuel_date'";
$result = $conn->query($query);
$already_submitted = ($result->num_rows > 0) ? 1 : 0;

$conn->close();

// Return JSON response
echo json_encode(["submitted" => $already_submitted]);


?>