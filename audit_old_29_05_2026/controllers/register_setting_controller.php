<?php

include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'];

switch ($action) {
    // SAVE & UPDATE SETTINGS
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