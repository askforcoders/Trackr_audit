<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $generatorDate = sanitize_input($conn, $_POST['generatorDate']);
    $storeOpeningTime = sanitize_input($conn, $_POST['storeOpeningTime']);

    $genOpeningHour = isset($_POST['genOpeningMeterReading_hourInput']) ? (int)$_POST['genOpeningMeterReading_hourInput'] : 0;
    $genOpeningMinute = isset($_POST['genOpeningMeterReading_minuteInput']) ? (int)$_POST['genOpeningMeterReading_minuteInput'] : 0;
    $genOpeningMeterReading = sprintf("%02d:%02d", $genOpeningHour, $genOpeningMinute);

    $dieselOpeningBalance = sanitize_input($conn, $_POST['dieselOpeningBalance']);
    $s1_check_by= sanitize_input($conn, $_POST['s1_check_by']);
    $cur_time=date("Y-m-d H:i:s");

    // Count Total Entries Already Done
    $check_sql = "SELECT COUNT(*) as cnt FROM power_records WHERE store_id='$current_store_id' AND generator_date='$generatorDate'";
    $check_res = mysqli_query($conn, $check_sql);
    $check_row = mysqli_fetch_assoc($check_res);
    $total_count = $check_row['cnt'];

    // Auto Calculate Generator No
    $generator_no = $total_count + 1;

    // Insert Data
    $sql = "INSERT INTO `power_records` (generator_no, generator_date, store_id, store_opening_time, gen_opening_meter_reading, dieselOpeningBalance, s1, s1_date_time, `status`) 
            VALUES ('$generator_no', '$generatorDate', '$current_store_id', '$storeOpeningTime', '$genOpeningMeterReading', '$dieselOpeningBalance', '$s1_check_by', '$cur_time','1')";

    if (mysqli_query($conn, $sql)) {

        insertActionHistory($conn, "4", $s1_check_by, $cur_time, $current_store_id,"active", "add");

        // Send Count Response to JS
        echo $generator_no;

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
