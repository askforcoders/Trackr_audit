<?php
include '../includes/check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $store_id = isset($_POST['store_id']) ? intval($_POST['store_id']) : 0;
    $slot = isset($_POST['slot']) ? intval($_POST['slot']) : 0;
    $verified_by = isset($_POST['verified_by']) ? $_POST['verified_by'] : '';
    $current_date = date('Y-m-d');
    $current_time = date('Y-m-d H:i:s');
    $total_footfall_count = $_POST['total_footfall_count'];

// Debugging output
echo "Store ID: " . $store_id . "<br>";
echo "Slot: " . $slot . "<br>";
echo "Verified By: " . $verified_by . "<br>";
echo "Total Footfall Count: " . $total_footfall_count . "<br>";
echo "Current Time: " . $current_time . "<br>";




// if($slot == 14){
    $total_footfall_count = isset($_POST['total_footfall_count']) ? intval($_POST['total_footfall_count']) : 0;

    $query = "INSERT INTO footfall (store_id,date, slot, verified_by ,  verified_date_time   , customer_count, created_at, user_id)
                  VALUES ('$store_id','$current_date', $slot, $verified_by, '$current_time',  $total_footfall_count, NOW(), 1)";

echo $query;
if (mysqli_query($conn, $query)) {
    header("Location: ../views/footfall.php"); // Redirect to the form page after success
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}

// }
// elseif($slot == 15){

//     $query = "INSERT INTO footfall (store_id,date, slot, verified_by ,  verified_date_time   , customer_count, created_at, user_id)
//                   VALUES ('$store_id','$current_date', $slot_no, $verified_by, '$current_time',  $total_footfall_count, NOW(), 1)";



// }
    // if ($slot == 13) {
    //     $query = "UPDATE footfall SET s13 = '$verified_by', s13_date_time = '$current_time', total_footfall = $total_footfall_count
    //               WHERE store_id = $store_id AND slot = $slot";
    // } elseif ($slot == 14) {
    //     $query = "UPDATE footfall SET s14 = '$verified_by', s14_date_time = '$current_time'
    //               WHERE store_id = $store_id AND slot = $slot";
    // }

    // if (mysqli_query($conn, $query)) {
    //     header("Location: ../views/footfall.php");
    //     exit;
    // } else {
    //     echo "Error: " . mysqli_error($conn);
    // }
}
