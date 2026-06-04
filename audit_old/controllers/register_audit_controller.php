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
            auditor_id,
            status)

        VALUES(
            '$audit_date',
            '$store_name',
            '$employee_code',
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
    case 'save_register_settings':
        $ids = $_POST['id'];
        $register_report = $_POST['register_report'];
        $type = $_POST['type'];
        $information_classification = $_POST['information_classification'];
        $responsible = $_POST['responsible'];
        $reference_sop = $_POST['reference_sop'];
        $remarks = $_POST['remarks'];
        $replenishment = $_POST['replenishment'];
        $sequence_no = $_POST['sequence_no'];

        for ($i = 0; $i < count($register_report); $i++) {
            $id = sanitize_input($conn, $ids[$i]);
            $register_report_value = sanitize_input($conn, $register_report[$i]);
            $type_value = sanitize_input($conn, $type[$i]);
            $information_classification_value = sanitize_input(
                $conn,
                $information_classification[$i]
            );

            $responsible_value = sanitize_input(
                $conn,
                $responsible[$i]
            );
            $reference_sop_value = sanitize_input(
                $conn,
                $reference_sop[$i]
            );
            $remarks_value = sanitize_input(
                $conn,
                $remarks[$i]
            );
            $replenishment_value = sanitize_input(
                $conn,
                $replenishment[$i]
            );
            $sequence_no_value = sanitize_input(
                $conn,
                $sequence_no[$i]
            );

            // INSERT
            if ($id == 0 || $id == '') {

                mysqli_query($conn, "

                    INSERT INTO audit_settings
                    (
                        category,
                        category_1,
                        category_2,
                        category_3,
                        category_4,
                        category_5,
                        category_6,
                        category_7,
                        sequence_no,
                        status
                    )

                    VALUES
                    (
                        'audit_register',
                        '$register_report_value',
                        '$type_value',
                        '$information_classification_value',
                        '$responsible_value',
                        '$reference_sop_value',
                        '$remarks_value',
                        '$replenishment_value',
                        '$sequence_no_value',
                        '1'
                    )

                ");

            }
            // UPDATE
            else {

                mysqli_query($conn, "
                    UPDATE audit_settings
                    SET
                    category_1='$register_report_value',
                    category_2='$type_value',
                    category_3='$information_classification_value',
                    category_4='$responsible_value',
                    category_5='$reference_sop_value',
                    category_6='$remarks_value',
                    category_7='$replenishment_value',
                    sequence_no='$sequence_no_value'
                    WHERE id='$id'
                ");
            }
        }
        echo 1;
        break;
    // DELETE ROW
    case 'delete_register_row':
        $id = sanitize_input($conn, $_POST['id']);
        mysqli_query($conn, "
            DELETE FROM audit_settings
            WHERE id='$id'
        ");
        echo 1;
        break;
}
?>