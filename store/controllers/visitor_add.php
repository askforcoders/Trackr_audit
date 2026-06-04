<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $visitor_type = sanitize_input($conn, $_POST['visitor_type']);
    $visitor_type_data = sanitize_input($conn, $_POST['visitor_type_data']);
    $visitorDate = sanitize_input($conn, $_POST['visitorDate']);
    $visitorName = sanitize_input($conn, $_POST['visitorName']);
    $contactNumber = sanitize_input($conn, $_POST['contactNumber']);
    $address = sanitize_input($conn, $_POST['address']);
    $purpose = sanitize_input($conn, $_POST['purpose']);
    $valuables = sanitize_input($conn, $_POST['valuables']);
    $entryTime = sanitize_input($conn, $_POST['entryTime']);
    $s1 = sanitize_input($conn, $_POST['empcode1']);
    $co=date('Y-m-d H:i:s');
 $rm_rom_name = sanitize_input($conn, $_POST['rm_rom_name']);

    // Insert form data into database, including user_id and the current timestamp for created_at
    $sql = "INSERT INTO visitor_records (visitor_type,visitor_type_data,rm_rom_name,valuables,visitor_date, visitor_name, contact_number, purpose, entry_time, s1, s1_created_on,`status`,store_id) 
            VALUES ('$visitor_type','$visitor_type_data','$rm_rom_name','$valuables','$visitorDate', '$visitorName', '$contactNumber', '$purpose', '$entryTime', '$s1', '$co','1','$current_store_id')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}


insertActionHistory($conn, "11", $s1, $co, $current_store_id,"active", "add");
header("Location: ../views/visitor_register.php");




    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}


?>
