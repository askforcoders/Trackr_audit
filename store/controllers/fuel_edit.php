
<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['recordId_edit']) ? $_POST['recordId_edit'] : '';
    $openingKWH = isset($_POST['opening_electric_meter_reading_kwh']) ? $_POST['opening_electric_meter_reading_kwh'] : '';
    $closingKWH = isset($_POST['closing_electric_meter_reading_kwh']) ? $_POST['closing_electric_meter_reading_kwh'] : '';
    $openingKVAH = isset($_POST['opening_electric_meter_reading_kvah']) ? $_POST['opening_electric_meter_reading_kvah'] : '';
    $closingKVAH = isset($_POST['closing_electric_meter_reading_kvah']) ? $_POST['closing_electric_meter_reading_kvah'] : '';
    $powerFactor = isset($_POST['power_factor_reading']) ? $_POST['power_factor_reading'] : '';
    $storeOpeningTime = isset($_POST['store_opening_time']) ? $_POST['store_opening_time'] : '';
    $storeClosingTime = isset($_POST['store_closing_time_for_edit']) ? $_POST['store_closing_time_for_edit'] : '';
    $editedBy = isset($_POST['edit_emp_code']) ? $_POST['edit_emp_code'] : '';
    $editedAt = date('Y-m-d H:i:s');
    
    if(empty($id) || empty($editedBy)) {
        echo "Error: Required fields are missing";
        exit;
    }
    
    $consumedKWH = ($closingKWH !== '' && $openingKWH !== '') ? $closingKWH - $openingKWH : '';
    $consumedKVAH = ($closingKVAH !== '' && $openingKVAH !== '') ? $closingKVAH - $openingKVAH : '';
    



// Fetch data for the given ID
$query = "SELECT * FROM `electric_meter_records` WHERE id='$id'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    // Prepare the insert query with PHP variables
    $insertQuery = "INSERT INTO `electric_meter_records_edit_action` (
        `electric_meter_id`, `generator_date`, `opening_electric_meter_reading_kwh`, `opening_electric_meter_reading_kvah`, 
        `closing_electric_meter_reading_kwh`, `closing_electric_meter_reading_kvah`, `power_factor_reading`, 
        `store_opening_time`, `store_closing_time`, `store_id`, `s1`, `s1_created_on`, `s2`, `s2_created_on`, 
        `s3`, `s3_created_on`, `status`,`edited_by`,`edited_on`
    ) VALUES (
        '{$id}', '{$row["generator_date"]}', '{$row["opening_electric_meter_reading_kwh"]}', '{$row["opening_electric_meter_reading_kvah"]}', 
        '{$row["closing_electric_meter_reading_kwh"]}', '{$row["closing_electric_meter_reading_kvah"]}', '{$row["power_factor_reading"]}', 
        '{$row["store_opening_time"]}', '{$row["store_closing_time"]}', '{$row["store_id"]}', '{$row["s1"]}', '{$row["s1_created_on"]}', 
        '{$row["s2"]}', '{$row["s2_created_on"]}', '{$row["s3"]}', '{$row["s3_created_on"]}', '{$row["status"]}','$editedBy','$editedAt'
    )";

    // Execute the insert query
    if (mysqli_query($conn, $insertQuery)) {
        echo "Record inserted successfully";

        
    // Update record with new values
    $updateQuery = "UPDATE electric_meter_records SET 
    opening_electric_meter_reading_kwh = '$openingKWH',
    closing_electric_meter_reading_kwh = '$closingKWH',
    opening_electric_meter_reading_kvah = '$openingKVAH',
    closing_electric_meter_reading_kvah = '$closingKVAH',
    power_factor_reading = '$powerFactor',
    store_opening_time = '$storeOpeningTime',
    store_closing_time = '$storeClosingTime',
    edited_by = '$editedBy',
    edited_on = '$editedAt' 
    WHERE id = '$id'";

if (mysqli_query($conn, $updateQuery)) {
    echo "success";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}



    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "No record found with ID $id";
}

insertActionHistory($conn, "12", $editedBy, $editedAt, $current_store_id,"active", "edit");
header("Location: ../views/fuel.php");


// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>
