<?php

include '../includes/check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $store_id = intval($_POST['store_id'] ?? 0);
    $slot = intval($_POST['slot'] ?? 0);
    $verified_by = mysqli_real_escape_string($conn, $_POST['verified_by'] ?? '');
    $total_footfall_count = intval($_POST['total_footfall_count'] ?? 0);

    $current_date = date('Y-m-d');
    $current_time = date('Y-m-d H:i:s');

    // ? If slot 14: also update slot_values[1-13]
    if ($slot === 14 && isset($_POST['slot_values']) && is_array($_POST['slot_values'])) {
        foreach ($_POST['slot_values'] as $slot_no => $count) {
            $slot_no = intval($slot_no);
            $count = intval($count);

            if ($slot_no >= 1 && $slot_no <= 13) {
                $check = mysqli_query($conn, "SELECT id FROM footfall WHERE store_id='$store_id' AND date='$current_date' AND slot='$slot_no'");
                
                if (mysqli_num_rows($check) > 0) {
                    mysqli_query($conn, "UPDATE footfall 
                        SET customer_count='$count',  user_id=1 
                        WHERE store_id='$store_id' AND date='$current_date' AND slot='$slot_no'");
                } else {
                    mysqli_query($conn, "INSERT INTO footfall 
                        (store_id, date, slot, customer_count, created_at, user_id) 
                        VALUES ('$store_id', '$current_date', '$slot_no', '$count', NOW(), 1)");
                }
            }
        }
    }

    // ? Insert or update slot 14 itself
    $check14 = mysqli_query($conn, "SELECT id FROM footfall WHERE store_id='$store_id' AND date='$current_date' AND slot='$slot'");
    if (mysqli_num_rows($check14) > 0) {
        $query = "UPDATE footfall 
                  SET verified_by='$verified_by', 
                      verified_date_time='$current_time', 
                      customer_count='$total_footfall_count', 
                      user_id=1 
                  WHERE store_id='$store_id' AND date='$current_date' AND slot='$slot'";
    } else {
        $query = "INSERT INTO footfall 
                  (store_id, date, slot, verified_by, verified_date_time, customer_count, created_at, user_id) 
                  VALUES ('$store_id', '$current_date', '$slot', '$verified_by', '$current_time', '$total_footfall_count', NOW(), 1)";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: ../views/footfall.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}

?>