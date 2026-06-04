<?php
 include '../includes/check.php';

 include '../includes/functions.php';

 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grc_records_id = intval($_POST['grc_records_id']);
    $grc_no = mysqli_real_escape_string($conn, $_POST['grc_no']);
    $grc_date = mysqli_real_escape_string($conn, $_POST['grc_date']);
    $total_packets_grc = intval($_POST['total_packets_grc']);
    $total_qty_grc = intval($_POST['total_qty_grc']);
    $rt_no = mysqli_real_escape_string($conn, $_POST['rt_no']);
    $rt_date = mysqli_real_escape_string($conn, $_POST['rt_date']);
    $rt_remark = mysqli_real_escape_string($conn, $_POST['rt_remark']);
    $s2_employee_code = mysqli_real_escape_string($conn, $_POST['employee_code']);
    $S2_date_time = date('Y-m-d H:i:s');
   

    $sql1 = mysqli_query($conn," UPDATE `grc_records`
    SET `s2` = '$s2_employee_code',
        `s2_created_on` = '$S2_date_time',
        `status` = '2'
    WHERE `id` ='$grc_records_id'");

    $sql = "INSERT INTO grc_records_extention 
            (grc_records_id, grc_no, grc_date, total_packets_grc, total_qty_grc, rt_no, rt_date, rt_remark, s2_emp_code,s2_date_time,`status`) 
            VALUES 
            ($grc_records_id, '$grc_no', '$grc_date', $total_packets_grc, $total_qty_grc, '$rt_no', '$rt_date', '$rt_remark', '$s2_employee_code', '$S2_date_time','2')";
echo $sql;
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "GRC details updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating GRC details: " . mysqli_error($conn)]);
    }
 }

mysqli_close($conn);
header("Location: ../views/grc.php");
?>