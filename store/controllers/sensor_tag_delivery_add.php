<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sensor_id = sanitize_input($conn,$_POST['sensor_id']);
 
    $emp_code_for_delivery = sanitize_input($conn,$_POST['emp_code_for_delivery']);

    // Lists from form
    $toWhomList = $_POST['packet_issued_to_whom'];
    $tagIssuedList = $_POST['tag_packet_issued'];
    $pinIssuedList = $_POST['pin_packet_issued'];
    $empCodeList = $_POST['emp_code'];
    $status = 1;
    $created_on = date("Y-m-d H:i:s");

    foreach ($toWhomList as $index => $to_whom) {
        $to_whom = sanitize_input($conn, $to_whom);
        $tag_issued = sanitize_input($conn, $tagIssuedList[$index]);
        $pin_issued = sanitize_input($conn, $pinIssuedList[$index]);
        $emp_code = sanitize_input($conn, $empCodeList[$index]);

        $sql = "INSERT INTO sensor_tag_issuance 
                    (sensor_tag_id, emp_code, tag_packet_issued_to_whom, tag_packet_issued_count, pin_packet_issued_count, created_on,`s2`, `s2_created_on`, status)
                VALUES 
                    ('$sensor_id','$emp_code', '$to_whom', '$tag_issued', '$pin_issued', '$created_on','$emp_code_for_delivery','$created_on', '2')";

               
        if (!mysqli_query($conn, $sql)) {
            echo "Error inserting into sensor_tag_issuance: " . mysqli_error($conn);
            
        }
    }
  
    $update_sql = "UPDATE `sensor_tag_main`
                   SET `s2` = '$emp_code_for_delivery', 
                       `s2_created_on` = '$created_on', 
                        `status` = '2'
                   WHERE `id` = '$sensor_id'";

    if (!mysqli_query($conn, $update_sql)) {
        echo "Error updating sensor_tag_main: " . mysqli_error($conn);
        exit;
    }

 header("location:../views/sensor_tag.php");
}
?>