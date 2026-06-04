<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/check.php';
include '../includes/functions.php';
if ($_POST['action'] == 'save_settings') {

    $id = $_POST['id'];
    $bill_month = $_POST['bill_month'];
    $description = $_POST['description'];
    $unit = $_POST['unit'];
    $sort_order = $_POST['sort_order'];

    for ($i = 0; $i < count($description); $i++) {

        $id_val = (int) $id[$i];

        $bill_month_val = sanitize_input($conn, $bill_month[$i]);
        $description_val = sanitize_input($conn, $description[$i]);
        $unit_val = sanitize_input($conn, $unit[$i]);
        $sort_order_val = sanitize_input($conn, $sort_order[$i]);

        if ($id_val == 0) {

            mysqli_query($conn, "
            INSERT INTO audit_settings
            (
                category,
                category_1,
                category_2,
                category_3,
                sequence_no,
                status
            )
            VALUES
            (
                'power_factor_ratio',
                '$bill_month_val',
                '$description_val',
                '$unit_val',
                '$sort_order_val',
                '1'
            )
            ");

        } else {

            mysqli_query($conn, "
            UPDATE audit_settings
            SET
                category_1='$bill_month_val',
                category_2='$description_val',
                category_3='$unit_val',
                sequence_no='$sort_order_val'
            WHERE id='$id_val'
            ");

        }

    }

    echo 1;

}

if ($_POST['action'] == 'delete_row') {

    $id = sanitize_input($conn, $_POST['id']);

    mysqli_query($conn, "
    UPDATE audit_settings
    SET status='0'
    WHERE id='$id'
    ");

    echo 1;

}

?>