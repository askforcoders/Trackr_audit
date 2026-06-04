<?php
include '../includes/check.php';
include '../includes/functions.php';

$store_id = $_POST['store_id'] ?? '';
$selected_date = $_POST['selected_date'] ?? '';

if ($store_id != '' && $selected_date != '') {


    // Convert DD-MM-YYYY to YYYY-MM-DD using DateTime
    $dateObj = DateTime::createFromFormat('d-m-Y', $selected_date);
    $formatted_date = $dateObj->format('Y-m-d'); // '2025-03-30'


    $sql = "SELECT * FROM housekeeping_records 
            WHERE store_id = '$store_id' 
            AND hk_date = '$formatted_date'
            AND status = '3' 
            ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $c = 0;
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $c++;
            $total_hour = calculateTotalTime($row['duty_in_time'], $row['duty_out_time']);
            $s1_emp_code=$row['s1'];
            $s2_emp_code=$row['s2'];
            $s3_emp_code=$row['s3'];
            echo "<tr>";
            echo "<td>{$c}</td>";
            echo "<td>" . date('d-m-Y', strtotime($row['hk_date'])) . "</td>";
            echo "<td>{$row['housekeeper_name']}</td>";
            echo "<td>{$row['aadhar_no']}</td>";
            echo "<td>{$row['designation']}</td>";
            echo "<td>{$row['agency_name']}</td>";
            echo "<td>{$row['valuable']}</td>";
            echo "<td>" . date('H:i', strtotime($row['duty_in_time'])) . "</td>";
            echo "<td>" . date('H:i', strtotime($row['duty_out_time'])) . "</td>";
            echo "<td>{$total_hour}</td>";

            $s1_name=singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$s1_emp_code' AND user_category_id='3'", "name");

            $s2_name=singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$s2_emp_code' AND user_category_id='3'", "name");

            $s3_name=singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$s3_emp_code' AND user_category_id='3'", "name");
            echo "<td>{$s1_name}</td>";
            echo "<td>{$s2_name}</td>";
            echo "<td>{$s3_name}</td>";

            // echo "<td>{$s1_name}{$row['s1']}</td>";
            // echo "<td>{$s2_name}{$row['s2']}</td>";
            // echo "<td>{$s3_name}{$row['s3']}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='13' class='text-center'>No records found for this store and date.</td></tr>";
    }
} else {
    echo "<tr><td colspan='13' class='text-center'>Invalid request.</td></tr>";
}
?>
