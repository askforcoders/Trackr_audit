<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


// Include your DB connection file
include '../includes/check.php'; // Adjust path as needed






////////////////////////////////////////////////////EMPTY SENSOR TAG///////////////////////////////////////////////////
//  'sensor_tag_questions',

// $tablesToTruncate = [
//     'sensor_tag_main',
//     'sensor_tag_issuance',
//     'sensor_tag_answers'
// ];

// foreach ($tablesToTruncate as $table) {
//     $sql = "TRUNCATE TABLE `$table`";
//     if (mysqli_query($conn, $sql)) {
//         echo "<p style='color:green;'>✅ Table <code>$table</code> has been emptied successfully.</p>";
//     } else {
//         echo "<p style='color:red;'>❌ Failed to empty table <code>$table</code>: " . mysqli_error($conn) . "</p>";
//     }
// }





///////////////////////////////////////////////////OPERATIONAL DASHBOARD//////////////////////////////////////////////////////////
// Check if the 'chat_box' column already exists

        // Column does not exist, add it
        // $alterQuery = "ALTER TABLE `operation_dashboard` ADD COLUMN `chat_box` TEXT AFTER `percentage`";
        // if ($conn->query($alterQuery) === TRUE) {
        //     echo "✅ Column 'chat_box' added successfully.";
        // } else {
        //     echo "❌ Error adding column: " . $conn->error;
        // }
   

?>
