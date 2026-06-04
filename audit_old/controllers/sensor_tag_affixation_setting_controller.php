<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_POST['action'] == 'save_settings') {

    $id = $_POST['id'];

    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $sort_order = $_POST['sort_order'];

    for ($i = 0; $i < count($division); $i++) {

        $division_val = sanitize_input($conn, $division[$i]);
        $section_val = sanitize_input($conn, $section[$i]);
        $department_val = sanitize_input($conn, $department[$i]);
        $sample_checked_val = sanitize_input($conn, $sample_checked[$i]);
        $sort_order_val = sanitize_input($conn, $sort_order[$i]);
        $id_val = sanitize_input($conn, $id[$i]);

        if ($id[$i] == 0) {

            mysqli_query($conn, "
                INSERT INTO audit_settings
                (
                    category,
                    category_1,
                    category_2,
                    category_3,
                    category_4,
                    sequence_no,
                    status
                )
                VALUES
                (
                    'sensor_tag_affixation',
                    '$division_val',
                    '$section_val',
                    '$department_val',
                    '$sample_checked_val',
                    '$sort_order_val',
                    '1'
                )
            ");

        } else {

            mysqli_query($conn, "
                UPDATE audit_settings
                SET
                    category_1='$division_val',
                    category_2='$section_val',
                    category_3='$department_val',
                    category_4='$sample_checked_val',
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