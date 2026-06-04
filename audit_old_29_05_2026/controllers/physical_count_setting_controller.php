<?php

include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'] ?? '';

switch ($action) {

    /*=====================================================
    SAVE SETTINGS
    =====================================================*/

    case 'save_settings':
        $ids = $_POST['id'];
        $divisions = $_POST['division'];
        $sections = $_POST['section_name'];
        $sortOrders = $_POST['sort_order'];
        $category = 'physical_count';

        for ($i = 0; $i < count($divisions); $i++) {
            $id = sanitize_input($conn, $ids[$i]);
            $division = sanitize_input($conn, $divisions[$i]);
            $section = sanitize_input($conn, $sections[$i]);
            $sort = sanitize_input($conn, $sortOrders[$i]);
            if ($id == 0) {
                mysqli_query($conn, "
                INSERT IGNORE INTO audit_settings
                (
                    category,
                    category_1,
                    category_2,
                    category_3,
                    status
                )
                VALUES
                (
                    '$category',
                    '$division',
                    '$section',
                    '$sort',
                    '1'
                )
                ");

            } else {

                mysqli_query($conn, "
                UPDATE physical_count_settings
                SET
                    category_2='$division',
                    category_3='$section',
                    category_4='$sort'
                WHERE id='$id'
                ");
            }
        }
        echo 1;

        break;

    /*=====================================================
    DELETE ROW
    =====================================================*/
    case 'delete_row':
        $id = sanitize_input($conn, $_POST['id']);
        mysqli_query($conn, "
        UPDATE physical_count_settings
        SET status='0'
        WHERE id='$id'
        ");
        echo 1;

        break;

}
?>