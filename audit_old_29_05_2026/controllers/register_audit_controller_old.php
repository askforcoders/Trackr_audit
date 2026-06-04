<?php
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'] ?? '';

switch ($action) {
    
    case 'save_data':
        $audit_date = $_POST['audit_date'];
        $store_name = $_POST['store_id'];
        mysqli_query($conn, "
        INSERT INTO register_audit_main(
            audit_date,
            store_id,
            status)

        VALUES(
            '$audit_date',
            '$store_name',
            '1')
        ");
        $main_id = mysqli_insert_id($conn);

        if ($main_id > 0) {

            foreach ($_POST['register_report'] as $key => $value) {
                $register_report = sanitize_input($conn, $_POST['register_report'][$key] ?? '');
                $maintained = sanitize_input($conn, $_POST['maintained'][$key] ?? '');
                $reason = sanitize_input($conn, $_POST['reason'][$key] ?? '');
                mysqli_query($conn, "
            INSERT INTO register_audit_details(
                main_id,
                register_report,
                maintained,
                non_maintenance_reason
            )
            VALUES(
                '$main_id',
                '$register_report',
                '$maintained',
                '$reason'
            )
         ");
            }
            echo 1;

        } else {
            echo 0;
        }

        break;

    case 'update_data':
        $detail_id = sanitize_input($conn, $_POST['edit_detail_id']);
        $audit_date = sanitize_input($conn, $_POST['edit_audit_date']);
        $store_id = sanitize_input($conn, $_POST['edit_store_id']);
        $register_report = sanitize_input($conn, $_POST['edit_register_report']);
        $maintained = sanitize_input($conn, $_POST['edit_maintained']);
        $reason = sanitize_input($conn, $_POST['edit_reason']);


        $result = mysqli_query($conn, "SELECT main_id FROM register_audit_details WHERE id = '$detail_id'");
        if ($row = mysqli_fetch_assoc($result)) {
            $main_id = $row['main_id'];
        } else {
            echo 0;
            break;
        }

        mysqli_query($conn, "
        UPDATE register_audit_main 
        SET audit_date = '$audit_date', store_id = '$store_id' 
        WHERE id = '$main_id'
    ");

        mysqli_query($conn, "
        UPDATE register_audit_details 
        SET register_report = '$register_report',
        maintained = '$maintained',
        non_maintenance_reason = '$reason' 
        WHERE id = '$detail_id' AND main_id = '$main_id'
    ");

        echo 1;
        break;
}
?>