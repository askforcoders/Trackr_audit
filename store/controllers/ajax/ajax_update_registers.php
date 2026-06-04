<?php
include 'connection.php';

$user_id = $_POST['user_id'];
$registers = $_POST['registers'];

// Clear existing mappings for the user
mysqli_query($conn, "DELETE FROM user_mapped_registers WHERE user_id = '$user_id'");

// Insert new mappings
foreach ($registers as $register) {
    $register_id = $register['register_id'];
    $status = ($register['status'] == 'active') ? 1 : 0;
    $query = "INSERT INTO user_mapped_registers (user_id, register_id, status) VALUES ('$user_id', '$register_id', '$status')";
    mysqli_query($conn, $query);
}

echo json_encode(['status' => 'success']);

// Close connection
mysqli_close($conn);
?>
