<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dates = $_POST['fmcg_date'] ?? [];
    $days = $_POST['day_name'] ?? [];
    $divisions = $_POST['division_ids'] ?? [];
    $departments = $_POST['department_ids'] ?? []; // now this is an array of arrays


    $row_created_on = date('Y-m-d H:i:s');
    $status = 1;
    $inserted = 0;

    foreach ($dates as $index => $date) {
        $date_val = mysqli_real_escape_string($conn, $date);
        $day = mysqli_real_escape_string($conn, $days[$index] ?? '');
        $division_id = mysqli_real_escape_string($conn, $divisions[$index] ?? '');
        $department_ids = $departments[$index] ?? []; // array of department IDs

        


// Convert department ID array into JSON
    $department_ids_clean = array_map('intval', $department_ids);
    $department_json = mysqli_real_escape_string($conn, json_encode($department_ids_clean));

 

            $sql = "INSERT INTO fmcg_price_mismatch_division_department_controll_setting (
                        date_of_fmcg_price_controll_setting,
                        day_name,
                        division_id,
                        department,
                        permission,
                        row_created_on,
                        status
                    ) VALUES (
                        '$date_val',
                        '$day',
                        '$division_id',
                        '$department_json',
                        '1',
                        '$row_created_on',
                        '$status'
                    )";
                    // echo $sql;
            if (mysqli_query($conn, $sql)) {
                $inserted++;
            } else {
                echo "Error on row $index, dept $department_id: " . mysqli_error($conn);
            }
      
    }

    if ($inserted > 0) {
        echo "<script>alert('Successfully inserted $inserted record(s).');
         window.location.href='../views/fmcg_price_mismatch_division_department_controll_setting.php';</script>";
    } else {
        echo "<script>alert('Insert failed.'); window.history.back();</script>";
    }
}
?>
