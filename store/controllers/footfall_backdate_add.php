<?php
include '../includes/check.php';
include '../includes/functions.php';


$current_store_id   = sanitize_input($conn, $_POST['backdate_store_id']);
$entry_date         = $_POST['backdate_entry_date'] ?? '';
$verified_by        = sanitize_input($conn, $_POST['backdate_checked_by']);
$slot_values        = $_POST['backdate_slots'] ?? [];
$user_id            = 1; // fallback default
$dttime             = date('Y-m-d H:i:s');
$errors             = [];
$success_count      = 0;
$skipped_count      = 0;

// Basic validation
if (empty($current_store_id) || empty($entry_date) || empty($verified_by)) {
    die("❌ Required data missing. Please go back and fill all fields.");
}

foreach ($slot_values as $slot_no => $customer_count) {
    $slot_no = (int) $slot_no;
    $customer_count = (int) $customer_count;

    // if ($customer_count === 0) continue; // Skip empty/0 slots

    // Check for existing entry
    $check_sql = "SELECT id FROM footfall 
                  WHERE store_id = '$current_store_id' 
                  AND date = '$entry_date' 
                  AND slot = $slot_no 
                  LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) === 0) {
        // No duplicate — insert
        $query = "INSERT INTO footfall (
                      store_id, date, slot, verified_by, 
                      verified_date_time, customer_count, created_at, user_id
                  ) VALUES (
                      '$current_store_id', '$entry_date', $slot_no, '$verified_by', 
                      '$dttime', $customer_count, NOW(), $user_id
                  )";

        if (mysqli_query($conn, $query)) {
            $success_count++;
        } else {
            $errors[] = "❌ Failed to insert slot $slot_no: " . mysqli_error($conn);
        }
    } else {
        $skipped_count++;
        $errors[] = "⚠ Slot $slot_no already exists for this store and date. Skipped.";
    }
}

// header('location:../views/footfall.php');



// Final response
if ($success_count > 0 && empty($errors)) {
    echo "<script>alert('✅ Footfall successfully recorded.'); window.location.href='../views/footfall.php';</script>";
} else {
    echo "<div style='padding:20px'>";
    echo "<h4>✅ Inserted: $success_count slot(s)</h4>";
    if ($skipped_count > 0) echo "<h5>⚠ Skipped: $skipped_count duplicate slot(s)</h5>";
    if (!empty($errors)) {
        echo "<hr><h5>Details:</h5><ul>";
        foreach ($errors as $err) echo "<li>$err</li>";
        echo "</ul>";
    }
    echo "<br><a href='javascript:history.back()'>🔙 Go Back</a>";
    echo "</div>";
}
?>
