<?php
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'];
switch ($action) {
    case 'save_settings':
        $ids = $_POST['id'];
        $division_group = $_POST['division_group'];
        $division = $_POST['division'];
        $sequence = $_POST['sequence'];

        for ($i = 0; $i < count($division_group); $i++) {
            $id = $ids[$i];
            if ($id == 0) {
                mysqli_query($conn, "
                INSERT INTO audit_settings
                (
                    category,
                    category_1,
                    category_2,
                    sequence_no,
                    status
                )
                VALUES
                (
                'fascia_count',
                    '" . $division_group[$i] . "',
                    '" . $division[$i] . "',
                    '" . $sequence[$i] . "',
                    '1'
                )
                ");
            } else {
                mysqli_query($conn, "
                UPDATE audit_settings
                SET
                category_1 ='" . $division_group[$i] . "',
                category_2 ='" . $division[$i] . "',
                sequence_no ='" . $sequence[$i] . "'
                WHERE id ='$id'
                ");

            }

        }
        echo 1;
        break;

    case 'delete_row':
        $id = sanitize_input($conn, $_POST['id']);
        mysqli_query($conn, "
        DELETE FROM audit_settings
        WHERE id='$id'
        ");
        echo 1;
        break;
}
?>