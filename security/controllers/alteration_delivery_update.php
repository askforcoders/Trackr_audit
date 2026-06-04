<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data
    $delivery_date = sanitize_input($conn, $_POST['delivery_date']);
    $emp_code = sanitize_input($conn, $_POST['emp_code']);
    $record_id = sanitize_input($conn, $_POST['record_id']);
    $s2_created_on = date('Y-m-d H:i:s');
//   echo "-".$record_id;
    
    // Insert form data into database
    $sql = "UPDATE `alteration_records` SET `delivery_date`='$delivery_date',`delivery_status`='2',`s2`=' $emp_code',`s2_created_on`='$s2_created_on',`status`='2' WHERE id='$record_id'";


    echo $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}

header("Location: ../views/alteration.php");
?>





<?php
//  include '../includes/check.php';

//  include '../includes/functions.php';
// // Check if the form was submitted
// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     // Capture form data
//     $delivery_date = sanitize_input($conn, $_POST['delivery_date']);
//     $emp_code = sanitize_input($conn, $_POST['emp_code']);
//     $record_id = sanitize_input($conn, $_POST['record_id']);
    
//   echo "-".$record_id;
    
//     // Insert form data into database
//     $sql = "UPDATE `alteration_records` SET `delivery_date`='$delivery_date',`delivery_status`='2',`s2`=' $emp_code' WHERE id='$record_id'";


//     echo $sql;
//     // Execute query and check for success
//     if (mysqli_query($conn, $sql)) {
//         echo "Record added successfully.";
//     } else {
//         echo "Error: " . $sql . "<br>" . mysqli_error($conn);
//     }

//     // Close the database connection
//     mysqli_close($conn);
// }

// header("Location: ../views/alteration.php");
?>
