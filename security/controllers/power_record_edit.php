
<?php
 include '../includes/check.php';
 include '../includes/functions.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    $store_opening_time = sanitize_input($conn, $_POST['store_opening_time']);
    $gen_opening_meter_reading = sanitize_input($conn, $_POST['gen_opening_meter_reading']);
    $diesel_opening_balance = sanitize_input($conn, $_POST['dieselOpeningBalance']);
    $store_closing_time = sanitize_input($conn, $_POST['store_closing_time']);
    $diesel_purchased = sanitize_input($conn, $_POST['diesel_purchased']);
    $diesel_closing_balance = sanitize_input($conn, $_POST['diesel_closing_balance']);
    $gen_closing_reading = sanitize_input($conn, $_POST['gen_closing_reading']);
    $diesel_consumed = sanitize_input($conn, $_POST['dieselConsumed']);
    $total_run_hours = sanitize_input($conn, $_POST['totalRunHours']);
    $average_consumption_per_hour = sanitize_input($conn, $_POST['averageConsumptionPerHour']);
    $last_servicing_date = sanitize_input($conn, $_POST['last_servicing_date']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']); // Captures the user who made the edit
 // Captures the user who made the edit



    // 1️⃣ Fetch the existing data before updating
    $query = "SELECT * FROM power_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        echo json_encode(["status" => "error", "message" => "Record not found"]);
        exit;
    }

  // 2️⃣ Insert old data into `power_records_edit_history`
  $insertHistoryQuery = "INSERT INTO power_records_action_history 
  (id, store_id, generator_date, store_opening_time, gen_opening_meter_reading, 
   dieselOpeningBalance, store_closing_time, s1, s1_date_time, diesel_purchased, 
   diesel_closing_balance, gen_closing_reading, dieselConsumed, totalRunHours, 
   averageConsumptionPerHour, last_servicing_date, s2, s2_date_time, s3, s3_date_time, 
   edited_by, edited_on, status)
  VALUES 
  ('$id', '{$oldData['store_id']}', '{$oldData['generator_date']}', 
   '{$oldData['store_opening_time']}', '{$oldData['gen_opening_meter_reading']}', 
   '{$oldData['dieselOpeningBalance']}', '{$oldData['store_closing_time']}', 
   '{$oldData['s1']}', '{$oldData['s1_date_time']}', '{$oldData['diesel_purchased']}', 
   '{$oldData['diesel_closing_balance']}', '{$oldData['gen_closing_reading']}', 
   '{$oldData['dieselConsumed']}', '{$oldData['totalRunHours']}', 
   '{$oldData['averageConsumptionPerHour']}', '{$oldData['last_servicing_date']}', 
   '{$oldData['s2']}', '{$oldData['s2_date_time']}', '{$oldData['s3']}', 
   '{$oldData['s3_date_time']}', '$edited_by', NOW(), '{$oldData['status']}')";

mysqli_query($conn, $insertHistoryQuery);

    echo $insertHistoryQuery;
    echo "<br>";

    // 3️⃣ Update the main `power_records` table with new values
    $updateQuery = "UPDATE power_records SET 
                    store_opening_time = '$store_opening_time',
                    gen_opening_meter_reading = '$gen_opening_meter_reading',
                    dieselOpeningBalance = '$diesel_opening_balance',
                    store_closing_time = '$store_closing_time',
                    diesel_purchased = '$diesel_purchased',
                    diesel_closing_balance = '$diesel_closing_balance',
                    gen_closing_reading = '$gen_closing_reading',
                    dieselConsumed = '$diesel_consumed',
                    totalRunHours = '$total_run_hours',
                    averageConsumptionPerHour = '$average_consumption_per_hour',
                    last_servicing_date = '$last_servicing_date',
                    edited_by = '$edited_by',
                    edited_on = NOW()
                    WHERE id = '$id'";

echo $updateQuery;

    if (mysqli_query($conn, $updateQuery)) {
        echo json_encode(["status" => "success", "message" => "Record updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating record: " . mysqli_error($conn)]);
    }
}

mysqli_close($conn);


header("Location: ../views/power.php");
?>
