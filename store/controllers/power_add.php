<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $generatorDate = sanitize_input($conn, $_POST['generatorDate']);
    $storeOpeningTime = sanitize_input($conn, $_POST['storeOpeningTime']);
    // $genOpeningMeterReading = sanitize_input($conn, $_POST['genOpeningMeterReading']);
        // Generator Opening Meter Reading (Hours & Minutes)
        $genOpeningHour = isset($_POST['genOpeningMeterReading_hourInput']) ? (int)$_POST['genOpeningMeterReading_hourInput'] : 0;
        $genOpeningMinute = isset($_POST['genOpeningMeterReading_minuteInput']) ? (int)$_POST['genOpeningMeterReading_minuteInput'] : 0;
    
        // Combine into HH:MM format
        $genOpeningMeterReading = sprintf("%02d:%02d", $genOpeningHour, $genOpeningMinute);

    $dieselOpeningBalance = sanitize_input($conn, $_POST['dieselOpeningBalance']);
    $s1_check_by= sanitize_input($conn, $_POST['s1_check_by']);
    $cur_time=date("Y-m-d H:i:s");

    // Insert form data into database, including user_id and the current timestamp for created_at
    $sql = "INSERT INTO `power_records` (generator_date, store_id, store_opening_time, gen_opening_meter_reading, dieselOpeningBalance, s1, s1_date_time,`status`) 
            VALUES ('$generatorDate', '$current_store_id', '$storeOpeningTime', '$genOpeningMeterReading', '$dieselOpeningBalance', '$s1_check_by', '$cur_time','1')";

    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}

insertActionHistory($conn, "4", $s1_check_by, $cur_time, $current_store_id,"active", "add");
header("Location: ../views/power.php");



    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}


?>
