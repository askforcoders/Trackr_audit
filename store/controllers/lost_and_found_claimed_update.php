<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the POST data
    $recordId = sanitize_input($conn, $_POST['record_id']);
    $claimDate = sanitize_input($conn, $_POST['claimDate']);
    $claimedBy = sanitize_input($conn, $_POST['claimedBy']);
    $claimedMobileNo = sanitize_input($conn, $_POST['claimedMobileNo']);
    $lostFoundRemark = sanitize_input($conn, $_POST['lostFoundRemark']);
    $empCode = sanitize_input($conn, $_POST['emp_code']);
    // Set the current timestamp for the `s2_created_on` column
    $s2CreatedOn = date('Y-m-d H:i:s');

    // Update query
    $sql = mysqli_query($conn," UPDATE `lost_and_found_records`
        SET 
            `claim_date` ='$claimDate',
            `claimed_by` = '$claimedBy',
            `claimed_mobile_no` = '$claimedMobileNo',
            `claimed_remark` ='$lostFoundRemark',
            `s2` = '$empCode',
            `s2_created_on` = '$s2CreatedOn',
            `status` = '2'
        WHERE `id` ='$recordId'");
}

header("Location: ../views/lost_found.php");

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
