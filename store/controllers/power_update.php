<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $recordId = sanitize_input($conn, $_POST['recordId']);
    $diesel_purchased = sanitize_input($conn, $_POST['diesel_purchased']);
    $diesel_closing_balance = sanitize_input($conn, $_POST['diesel_closing_balance']);
    $dieselConsumed = sanitize_input($conn, $_POST['dieselConsumed']);
    // $gen_closing_reading = sanitize_input($conn, $_POST['gen_closing_reading']);

// Retrieve Generator Closing Meter Reading (Hour and Minute separately)
$genClosingHour = isset($_POST['gen_closing_reading_hourInput']) ? (int)$_POST['gen_closing_reading_hourInput'] : 0;
$genClosingMinute = isset($_POST['gen_closing_reading_minuteInput']) ? (int)$_POST['gen_closing_reading_minuteInput'] : 0;

// Combine into "HH:MM" format
$gen_closing_reading = sprintf("%d:%d", $genClosingHour, $genClosingMinute);



    $totalRunHours = sanitize_input($conn, $_POST['totalRunHours']);
    $averageConsumptionPerHour = sanitize_input($conn, $_POST['averageConsumptionPerHour']);
    $last_servicing_date = sanitize_input($conn, $_POST['last_servicing_date']);
    $store_closing_time = sanitize_input($conn, $_POST['store_closing_time']);
    $s2 = sanitize_input($conn, $_POST['s2']);
 
    $cur_time=date("Y-m-d H:i:s");

    // Insert form data into database, including user_id and the current timestamp for created_at
    $sql = "UPDATE `power_records` SET `diesel_purchased`='$diesel_purchased',`diesel_closing_balance`='$diesel_closing_balance',`gen_closing_reading`='$gen_closing_reading',`dieselConsumed`='$dieselConsumed',`totalRunHours`='$totalRunHours',`averageConsumptionPerHour`='$averageConsumptionPerHour',`last_servicing_date`='$last_servicing_date',`s2`='$s2',`s2_date_time`=' $cur_time',`store_closing_time`='$store_closing_time',`status`='2' WHERE `id`='$recordId'";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}


header("Location: ../views/power.php");
?>
