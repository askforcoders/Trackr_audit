<?php
include 'connection.php';

$user_id = $_POST['user_id'];

// Fetch all registers
$registers_query = "SELECT id, register_name FROM registers";
$registers_result = mysqli_query($conn, $registers_query);

// Fetch mapped registers for the selected user
$mapped_query = "SELECT register_id FROM user_mapped_registers WHERE user_id = '$user_id' AND status = 1";
$mapped_result = mysqli_query($conn, $mapped_query);

// Create an array of mapped register IDs
$mapped_registers = array();
while ($row = mysqli_fetch_assoc($mapped_result)) {
    $mapped_registers[] = $row['register_id'];
}



// Output register boxes
while ($row = mysqli_fetch_assoc($registers_result)) {
    $register_id = $row['id'];
    $register_name = $row['register_name'];

    // Check if the register is mapped to the user
    $is_mapped = in_array($register_id, $mapped_registers);
    $class = $is_mapped ? 'active-register' : 'inactive-register';

    echo "<div class='register-box col-md-3 $class' data-id='$register_id'>$register_name</div>";
}

echo "<small><center>*Click on the boxes for activating or deactivating a register access for the user and update.</center></small>";

// Close connection
mysqli_close($conn);
?>
