<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pi_dates = $_POST['pi_date'];           // Array of selected dates (1-31)
    $division_ids = $_POST['division_ids'];  // Array of division IDs
    $section_ids = $_POST['section_ids'];    // Array of section IDs
    $row_created_on = date('Y-m-d H:i:s');

    foreach ($pi_dates as $index => $date) {
        $division_id = $division_ids[$index];
        $section_id = $section_ids[$index];

        // Validate inputs
        if (!empty($date) && !empty($division_id) && !empty($section_id)) {
            // Check if the same combination already exists with status 1
            $check_sql = "SELECT id FROM pi_control_settings 
                          WHERE control_date = '$date' 
                          AND division_id = '$division_id' 
                          AND section_id = '$section_id'
                       
                          LIMIT 1";

            $check_result = mysqli_query($conn, $check_sql);

            if (mysqli_num_rows($check_result) === 0) {
                // Insert only if no duplicate found
                $insert_sql = "INSERT INTO pi_control_settings 
                               (control_date, division_id, section_id, row_created_on, status) 
                               VALUES ('$date', '$division_id', '$section_id', '$row_created_on', '1')";
                mysqli_query($conn, $insert_sql);
            }
        }
    }

    header("Location: ../views/pi_setting.php");
    exit;
}
?>
