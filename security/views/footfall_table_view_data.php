<?php
include '../includes/check.php';
include '../includes/functions.php';

// $selected_date = date('Y-m-d'); // Default to current date if no date is provided
if (isset($_POST['selected_date'])) {
    $selected_date = $_POST['selected_date'];
    $current_store_id = $_POST['store_id'] ?? '';


      // Convert DD-MM-YYYY to YYYY-MM-DD using DateTime
      $dateObj = DateTime::createFromFormat('d-m-Y', $selected_date);
      $formatted_date = $dateObj->format('Y-m-d'); // '2025-03-30'


    // Fetch data for the selected date
    $query = mysqli_query($conn, "SELECT * FROM `footfall` WHERE `date` = '$formatted_date' AND `store_id` = '$current_store_id' ORDER BY `slot` ASC");
  
    

    // echo $sql;
    if (mysqli_num_rows($query) > 0) { // Check if data exists
        while ($row = mysqli_fetch_array($query)) {
           $verified_by_id= $row['verified_by'];
            echo "<tr>";
            echo "<td>" . match ((int)$row['slot']) {
                1 => 'Opening to 11 AM',
                2 => '11 AM - 12 PM',
                3 => '12 PM - 1 PM',
                4 => '1 PM - 2 PM',
                5 => '2 PM - 3 PM',
                6 => '3 PM - 4 PM',
                7 => '4 PM - 5 PM',
                8 => '5 PM - 6 PM',
                9 => '6 PM - 7 PM',
                10 => '7 PM - 8 PM',
                11 => '8 PM - 9 PM',
                12 => '9 PM - 10 PM',
                13 => '10 PM - Closing',
                14 => 'Total Count Check',
                15 => 'Overall Verification',
                default => 'Unknown Slot',
            } . "</td>";
            echo "<td>" . htmlspecialchars($row['customer_count']) . "</td>";

            $verified_by=singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$verified_by_id' AND user_category_id='3'", "name");


            echo "<td>".$verified_by."</td>";
            echo "<td>" . date("Y-m-d H:i:s", strtotime($row['verified_date_time'])) . "</td>";
            echo "</tr>";
        }
    } else {
     //   No data available for the selected date
        echo "<tr><td colspan='4' class='text-center'>No data available for the selected date.</td></tr>";
    }
} else {
    // Invalid request (no selected date)
    echo "<tr><td colspan='4' class='text-center'>Invalid request.</td></tr>";
}
?>
