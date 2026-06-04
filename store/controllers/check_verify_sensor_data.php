<?php
include '../includes/check.php';
include '../includes/functions.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $allowedIds = isset($_POST['allowed_ids']) ? json_decode($_POST['allowed_ids'], true) : [];
    $emp_code = isset($_POST['entered_text']) ? $_POST['entered_text'] : '';
    $created_on = date("Y-m-d H:i:s");

    if (!empty($allowedIds) && !empty($emp_code)) {
        // foreach ($allowedIds as $id) {
        
        //     $updateQuery = "
        //         UPDATE sensor_tag_main 
        //         SET 
        //             s3 = '$emp_code', 
        //             s3_created_on = '$created_on', 
        //             status = '3' 
        //         WHERE 
        //             id = '$id'
        //     ";
        //     mysqli_query($conn, $updateQuery);
        // }
   foreach ($allowedIds as $id) {
            $updatesensor = "
                UPDATE sensor_tag_issuance 
                SET 
                    s3 = '$emp_code', 
                    s3_created_on = '$created_on', 
                    status = '3' 
                WHERE 
                    id = '$id'
            ";
            mysqli_query($conn, $updatesensor);
        }


        foreach ($allowedIds as $id) {
            // Step 1: Get sensor_tag_id from sensor_tag_main
            $result = mysqli_query($conn, "SELECT sensor_tag_id FROM sensor_tag_issuance WHERE id = '$id'");
            if ($row = mysqli_fetch_assoc($result)) {
                $sensor_tag_id = $row['sensor_tag_id'];

                // Step 2: Check in sensor_tag_issuance if any record (for this sensor_tag_id) has status = 2
                $check = mysqli_query($conn, "
                    SELECT COUNT(*) as count 
                    FROM sensor_tag_issuance 
                    WHERE sensor_tag_id = '$sensor_tag_id' 
                    AND status = 2
                ");
                $checkRow = mysqli_fetch_assoc($check);

                if ($checkRow['count'] == 0) {
                    $update = "
                        UPDATE sensor_tag_main 
                        SET 
                            s3 = '$emp_code', 
                            s3_created_on = '$created_on', 
                            status = '3' 
                        WHERE id = '$sensor_tag_id'
                    ";
                    mysqli_query($conn, $update);
                }
            }
        }


        
     
    }
    header("location:../views/sensor_tag.php");
    exit;
}
?>