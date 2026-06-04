<?php

include '../includes/check.php';
include '../includes/functions.php';

if (isset($_POST['action'])) {
    switch ($_POST['action']) {

        /*=========================================================
        SAVE DATA
        =========================================================*/
        case 'save_data':

            function generatePCCode($conn)
            {
                $year = date("y");
                $nextYear = date("y", strtotime("+1 year"));

                $fy = $year . $nextYear;

                $prefix = "PC" . $fy;

                $query = mysqli_query($conn, "
                    SELECT pc_code
                    FROM physical_count_master
                    WHERE pc_code LIKE '$prefix%'
                    ORDER BY id DESC
                    LIMIT 1
                ");

                if (mysqli_num_rows($query) > 0) {
                    $row = mysqli_fetch_assoc($query);
                    $lastCode = $row['pc_code'];
                    $lastNumber = substr($lastCode, strlen($prefix));
                    $newNumber = intval($lastNumber) + 1;
                } else {
                    $newNumber = 1001;
                }
                return $prefix . $newNumber;
            }

            $pc_code = generatePCCode($conn);
            $audit_date = sanitize_input($conn, $_POST['audit_date']);
            $store_id = sanitize_input($conn, $_POST['store_id']);
            $audit_master_id = sanitize_input($conn, $_POST['audit_master_id']);
            $audit_category_status_id = sanitize_input($conn, $_POST['audit_category_status_id']);

            $co = date('Y-m-d H:i:s');
            mysqli_query($conn, "
                INSERT INTO physical_count_master(
                    pc_code,
                    audit_date,
                    store_id,
                    auditor_id,
                    row_created_on,
                    audit_master_id,
                    audit_category_status_id,
                    status
                ) VALUES(
                    '$pc_code',
                    '$audit_date',
                    '$store_id',
                    '$employee_code',
                    '$co',
                    '$audit_master_id',
                    '$audit_category_status_id',
                    '3'
                )
            ");

            $master_id = mysqli_insert_id($conn);

            foreach ($_POST['division'] as $key => $value) {
                // $division = sanitize_input($conn, $_POST['division'][$key]);
                $division = sanitize_input($conn, $value);
                $section_name = sanitize_input($conn, $_POST['section_name'][$key]);
                $book_qty = sanitize_input($conn, $_POST['book_qty'][$key]);
                $physical_qty = sanitize_input($conn, $_POST['physical_qty'][$key]);
                $variance_qty = sanitize_input($conn, $_POST['variance_qty'][$key]);

                mysqli_query($conn, "
                    INSERT INTO physical_count_details(
                        master_id,
                        division,
                        section_name,
                        book_qty,
                        physical_qty,
                        variance_qty
                    ) VALUES(
                        '$master_id',
                        '$division',
                        '$section_name',
                        '$book_qty',
                        '$physical_qty',
                        '$variance_qty'
                    )
                ");

            }

            echo 1;

            break;


        /*=========================================================
        UPDATE DATA
        =========================================================*/
        case 'update_data':

            $p_count_id = sanitize_input($conn, $_POST['p_count_id']);
            $audit_date = sanitize_input($conn, $_POST['edit_audit_date']);
            $store_id = sanitize_input($conn, $_POST['edit_store_id']);
            $division = sanitize_input($conn, $_POST['edit_division']);
            $section_name = sanitize_input($conn, $_POST['edit_section']);
            $book_qty = sanitize_input($conn, $_POST['edit_book_qty']);
            $physical_qty = sanitize_input($conn, $_POST['edit_physical_qty']);
            $variance_qty = sanitize_input($conn, $_POST['edit_variance_qty']);

            /*=========================================================
            GET MASTER ID
            =========================================================*/

            $getMaster = mysqli_query($conn, "
        SELECT master_id
        FROM physical_count_details
        WHERE id = '$p_count_id'
        LIMIT 1
    ");

            if (!$getMaster || mysqli_num_rows($getMaster) == 0) {

                echo "0";
                exit;

            }

            $masterRow = mysqli_fetch_assoc($getMaster);

            $master_id = $masterRow['master_id'];

            /*=========================================================
            UPDATE MASTER TABLE
            =========================================================*/

            $updateMaster = mysqli_query($conn, "
        UPDATE physical_count_master
        SET
            audit_date = '$audit_date',
            store_id = '$store_id'
        WHERE id = '$master_id'
    ");

            /*=========================================================
            UPDATE DETAILS TABLE
            =========================================================*/

            $updateDetails = mysqli_query($conn, "
        UPDATE physical_count_details
        SET
            division = '$division',
            section_name = '$section_name',
            book_qty = '$book_qty',
            physical_qty = '$physical_qty',
            variance_qty = '$variance_qty'
        WHERE id = '$p_count_id'
    ");

            /*=========================================================
            FINAL RESPONSE
            =========================================================*/

            if ($updateMaster && $updateDetails) {

                echo "1";

            } else {

                echo "0";

            }

            exit;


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
                    sequence_no,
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
                UPDATE audit_settings
                SET
                    category_1='$division',
                    category_2='$section',
                    sequence_no='$sort'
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
}
?>