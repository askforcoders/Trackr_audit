<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    



    // Capture form data and sanitize input
    $generatorDate = sanitize_input($conn, $_POST['generatorDate']);
    $storeOpeningTime = sanitize_input($conn, $_POST['storeOpeningTime']);
    $kwh = sanitize_input($conn, $_POST['kwh']);
    $kvah = sanitize_input($conn, $_POST['kvah']);
    $empcode1 = sanitize_input($conn, $_POST['empcode1']);
    $s1_date_time = date('Y-m-d H:i:s');

    // Insert form data into database, including user_id and the current timestamp for created_at
    $sql = "INSERT INTO electric_meter_records (`generator_date`, `opening_electric_meter_reading_kwh`,`opening_electric_meter_reading_kvah`, `store_opening_time`,`store_id`, `s1`, `s1_created_on`,`status`) VALUES ('$generatorDate', '$kwh', '$kvah', '$storeOpeningTime','$current_store_id', '$empcode1', '$s1_date_time', '1')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}


insertActionHistory($conn, "12", $empcode1, $s1_date_time, $current_store_id,"active", "add");
header("Location: ../views/fuel.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
