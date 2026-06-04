<?php
include '../includes/check.php';

include '../includes/functions.php';





if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    // $key_issuance_date = sanitize_input($conn, $_POST['key_issuance_date']);
    $key_issuance_time = sanitize_input($conn, $_POST['key_issuance_time']);
    $key_name = sanitize_input($conn, $_POST['key_name']);
    $reason = sanitize_input($conn, $_POST['reason']);
    $key_issued_to = sanitize_input($conn, $_POST['key_issued_to']);
    $key_issuer = sanitize_input($conn, $_POST['key_issuer']);
    $key_return_date = sanitize_input($conn, $_POST['key_return_date']);
    $key_return_time = sanitize_input($conn, $_POST['key_return_time']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']); // User making the edit
    $edited_datetime = date('Y-m-d H:i:s'); // Current timestamp




    echo "<pre>";
    echo "ID: $id\n";
    // echo "Key Issuance Date: $key_issuance_date\n";
    echo "Key Issuance Time: $key_issuance_time\n";
    echo "Key Name: $key_name\n";
    echo "Reason: $reason\n";
    echo "Key Issued To: $key_issued_to\n";
    echo "Key Issuer: $key_issuer\n";
    echo "Key Return Date: $key_return_date\n";
    echo "Key Return Time: $key_return_time\n";
    echo "Edited By: $edited_by\n";
    echo "Edited DateTime: $edited_datetime\n";
    echo "</pre>";





    // 1️⃣ Fetch the existing data before updating
    $query = "SELECT * FROM key_issuance_records WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $oldData = mysqli_fetch_assoc($result);

    if (!$oldData) {
        echo json_encode(["status" => "error", "message" => "Record not found"]);
        exit;
    }


    $insertHistoryQuery = "INSERT INTO key_issuance_records_edit_history 
    (original_id, key_issuance_date, key_issuance_time, key_name, reason, key_issued_to, 
     key_issuer, key_return_date, key_return_time, created_at, store_id, 
     s1, s1_created_on, s2_created_on, s3_created_on, s2, s3, status, 
     keyHandlerSignature, keyIssuerSignature, keyBag_Locked_or_sealed, row_created_on, row_created_by)
    VALUES 
    ('$id','{$oldData['key_issuance_date']}', '{$oldData['key_issuance_time']}', '{$oldData['key_name']}', 
     '{$oldData['reason']}', '{$oldData['key_issued_to']}', '{$oldData['key_issuer']}', 
     '{$oldData['key_return_date']}', '{$oldData['key_return_time']}', '{$oldData['created_at']}', 
     '{$oldData['store_id']}', '{$oldData['s1']}', '{$oldData['s1_created_on']}', 
     '{$oldData['s2_created_on']}', '{$oldData['s3_created_on']}', '{$oldData['s2']}', 
     '{$oldData['s3']}', '{$oldData['status']}', '{$oldData['keyHandlerSignature']}', 
     '{$oldData['keyIssuerSignature']}', '{$oldData['keyBag_Locked_or_sealed']}', '$edited_datetime','$edited_by')";



    echo $insertHistoryQuery;

    mysqli_query($conn, $insertHistoryQuery);


    $updateQuery = "UPDATE key_issuance_records SET 
                    key_issuance_time = '$key_issuance_time',
                    key_name = '$key_name',
                    reason = '$reason',
                    key_issued_to = '$key_issued_to',
                    key_issuer = '$key_issuer',
                    key_return_date = '$key_return_date',
                    key_return_time = '$key_return_time',
                    edited_by = '$edited_by',
                    edited_datetime = '$edited_datetime'
                    WHERE id = '$id'";

mysqli_query($conn, $updateQuery);
// echo $updateQuery;

    //     if (mysqli_query($conn, $updateQuery)) {
//         echo json_encode(["status" => "success", "message" => "Record updated successfully!"]);
//     } else {
//         echo json_encode(["status" => "error", "message" => "Error updating record: " . mysqli_error($conn)]);
//     }
}
// 
mysqli_close($conn);
header("Location: ../views/key_movement.php");
?>

<!-- header("Location: ../views/key_movement.php"); -->
?>