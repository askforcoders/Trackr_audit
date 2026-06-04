<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $lostFoundDate = sanitize_input($conn, $_POST['lostFoundDate']);
    $lostFoundItemName = sanitize_input($conn, $_POST['lostFoundItemName']);
    $lostFoundItemValue = sanitize_input($conn, $_POST['lostFoundItemValue']);
    $foundBy = sanitize_input($conn, $_POST['foundBy']);
    $foundAtLocation = sanitize_input($conn, $_POST['foundAtLocation']);
    $s1 = sanitize_input($conn, $_POST['emp_code']);
    $s1_created_at = date('Y-m-d H:i:s');


    // Insert form data into database
    $sql = "INSERT INTO lost_and_found_records (lost_found_date, item_name,item_value, found_by, found_at_location,  s1,s1_created_on,store_id,`status`) 
            VALUES ('$lostFoundDate', '$lostFoundItemName','$lostFoundItemValue',  '$foundBy', '$foundAtLocation','$s1', '$s1_created_at','$current_store_id','1')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}

insertActionHistory($conn, "8", $s1, $s1_created_at, $current_store_id,"active", "add");

header("Location: ../views/lost_found.php");


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}

?>
