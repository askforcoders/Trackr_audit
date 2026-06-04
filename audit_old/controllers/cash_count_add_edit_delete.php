<?php
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'];

switch ($action) {

    /* SAVE DATA */
    case 'save':
        $id = sanitize_input($conn, $_POST['id']);
        $audit_date = sanitize_input($conn, $_POST['audit_date']);
        $store_name = sanitize_input($conn, $_POST['store_name']);
        // $verify_hour = sanitize_input($conn, $_POST['verify_hour']);
        // $verify_minute = sanitize_input($conn, $_POST['verify_minute']);
        $opening_cash = sanitize_input($conn, $_POST['opening_cash']);
        $deposit_total = sanitize_input($conn, $_POST['deposit_total']);
        $physical_total = sanitize_input($conn, $_POST['physical_total']);
        $differential_cash = sanitize_input($conn, $_POST['differential_cash']);
        $net_difference = sanitize_input($conn, $_POST['net_difference']);
        $co = date('Y-m-d H:i:s');

        /* FILE UPLOAD */
        $opening_cash_attachment = '';
        $deposit_slip_attachment = '';

        /* OPENING CASH ATTACHMENT */
        if (!empty($_FILES['opening_cash_attachment']['name'])) {
            $opening_cash_attachment =
                time() . '_opening_' .
                $_FILES['opening_cash_attachment']['name'];
            move_uploaded_file(
                $_FILES['opening_cash_attachment']['tmp_name'],
                '../img/cash_count/' . $opening_cash_attachment
            );
        }

        /* DEPOSIT SLIP ATTACHMENT */
        if (!empty($_FILES['deposit_slip_attachment']['name'])) {
            $deposit_slip_attachment =
                time() . '_deposit_' .
                $_FILES['deposit_slip_attachment']['name'];
            move_uploaded_file(
                $_FILES['deposit_slip_attachment']['tmp_name'],
                '../img/cash_count/' . $deposit_slip_attachment
            );
        }

        /* INSERT */
        //  verify_hour,
        //         verify_minute,
        //   '$verify_hour',
        //         '$verify_minute',


        if ($id == '') {
            mysqli_query($conn, "

            INSERT INTO cash_verification_main
            (
                audit_date,
                store_name,
                auditor_id,
                opening_cash,
                opening_cash_attachment,
                deposit_slip_attachment,
                deposit_total,
                physical_total,
                differential_cash,
                net_difference,
                status,
                row_created_on
            )

            VALUES
            (
                '$audit_date',
                '$store_name',
                '$employee_code',
                '$opening_cash',

                '$opening_cash_attachment',
                '$deposit_slip_attachment',
                '$deposit_total',
                '$physical_total',
                '$differential_cash',
                '$net_difference',
                '1',
                '$co'
            )

            ");
            $main_id = mysqli_insert_id($conn);
        } else {
            /* OLD FILE FETCH */
            $old_data = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT *
        FROM cash_verification_main
        WHERE id='$id'
    "));

            if (!empty($_FILES['opening_cash_attachment']['name'])) {
                if (
                    $old_data['opening_cash_attachment'] != '' &&
                    file_exists(
                        '../img/cash_count/' .
                        $old_data['opening_cash_attachment']
                    )
                ) {
                    unlink(
                        '../img/cash_count/' .
                        $old_data['opening_cash_attachment']
                    );
                }
                $opening_cash_attachment =
                    time() . '_opening_' .
                    $_FILES['opening_cash_attachment']['name'];
                move_uploaded_file(
                    $_FILES['opening_cash_attachment']['tmp_name'],
                    '../img/cash_count/' .
                    $opening_cash_attachment
                );
            } else {
                /* KEEP OLD FILE */
                $opening_cash_attachment =
                    $old_data['opening_cash_attachment'];
            }

            /* DEPOSIT SLIP FILE UPDATE */
            if (!empty($_FILES['deposit_slip_attachment']['name'])) {
                /* DELETE OLD FILE */
                if (
                    $old_data['deposit_slip_attachment'] != '' &&
                    file_exists(
                        '../img/cash_count/' .
                        $old_data['deposit_slip_attachment']
                    )
                ) {
                    unlink(
                        '../img/cash_count/' .
                        $old_data['deposit_slip_attachment']
                    );
                }
                /* UPLOAD NEW FILE */
                $deposit_slip_attachment =
                    time() . '_deposit_' .
                    $_FILES['deposit_slip_attachment']['name'];
                move_uploaded_file(
                    $_FILES['deposit_slip_attachment']['tmp_name'],
                    '../img/cash_count/' .
                    $deposit_slip_attachment
                );
            } else {
                /* KEEP OLD FILE */
                $deposit_slip_attachment =
                    $old_data['deposit_slip_attachment'];
            }
            /* UPDATE QUERY 
               verify_hour='$verify_hour',
            verify_minute='$verify_minute',

            */
            mysqli_query($conn, "
        UPDATE cash_verification_main SET
            audit_date='$audit_date',
            store_name='$store_name',
         
            opening_cash='$opening_cash',
            opening_cash_attachment='$opening_cash_attachment',
            deposit_slip_attachment='$deposit_slip_attachment',
            deposit_total='$deposit_total',
            physical_total='$physical_total',
            differential_cash='$differential_cash',
            net_difference='$net_difference'
        WHERE id='$id'

    ");
            $main_id = $id;
            /* DELETE OLD DETAILS */
            mysqli_query($conn, "
        DELETE FROM cash_deposit_details
        WHERE main_id='$main_id'

    ");
            mysqli_query($conn, "
        DELETE FROM cash_physical_details
        WHERE main_id='$main_id'

    ");
        }
        /* DEPOSIT DETAILS */
        foreach ($_POST['deposit_denomination'] as $key => $value) {
            $denomination =
                $_POST['deposit_denomination'][$key];
            $qty =
                $_POST['deposit_qty'][$key];
            $amount =
                $_POST['deposit_amount'][$key];
            mysqli_query($conn, "
            INSERT INTO cash_deposit_details
            (
                main_id,
                denomination,
                qty,
                amount
            )
            VALUES
            (
                '$main_id',
                '$denomination',
                '$qty',
                '$amount'
            )
            ");
        }


        /* PHYSICAL DETAILS */
        foreach ($_POST['physical_denomination'] as $key => $value) {
            $denomination =
                $_POST['physical_denomination'][$key];
            $qty =
                $_POST['physical_qty'][$key];
            $amount =
                $_POST['physical_amount'][$key];
            mysqli_query($conn, "
            INSERT INTO cash_physical_details
            (
                main_id,
                denomination,
                qty,
                amount
            )

            VALUES
            (
                '$main_id',
                '$denomination',
                '$qty',
                '$amount'
            )

            ");
        }
        echo 1;
        break;
    /* FETCH DATA */

    case 'fetch':
        $user_category = sanitize_input($conn, $_POST['user_category']);
        if ($user_category != 'Audit Admin') {
            $where = "WHERE cv.auditor_id='$employee_code'";
        } else {
            $where = "WHERE 1=1";
        }

        // Get all unique denominations from both tables
        $deposit_denominations = [];
        $deposit_query = mysqli_query($conn, "SELECT DISTINCT denomination FROM cash_deposit_details ORDER BY CAST(denomination AS UNSIGNED) DESC");
        while ($row = mysqli_fetch_assoc($deposit_query)) {
            $deposit_denominations[] = $row['denomination'];
        }

        $physical_denominations = [];
        $physical_query = mysqli_query($conn, "SELECT DISTINCT denomination FROM cash_physical_details ORDER BY CAST(denomination AS UNSIGNED) DESC");
        while ($row = mysqli_fetch_assoc($physical_query)) {
            $physical_denominations[] = $row['denomination'];
        }

        // Fetch main data
        $select = mysqli_query($conn, "
        SELECT
            cv.*,
            s.store_name
        FROM cash_verification_main cv
        JOIN stores s
        ON cv.store_name = s.id
        $where
        ORDER BY cv.id DESC
    ");

        $tableData = '';
        $c = 1;

        while ($row = mysqli_fetch_assoc($select)) {

            // Fetch Deposit Details
            $deposit_data = [];
            $deposit_query_data = mysqli_query($conn, "SELECT `denomination`, `qty` FROM `cash_deposit_details` WHERE main_id = '{$row['id']}'");
            while ($dep_row = mysqli_fetch_assoc($deposit_query_data)) {
                $deposit_data[$dep_row['denomination']] = $dep_row['qty'];
            }

            // Fetch Physical Details
            $physical_data = [];
            $physical_query_data = mysqli_query($conn, "SELECT `denomination`, `qty` FROM `cash_physical_details` WHERE main_id = '{$row['id']}'");
            while ($phys_row = mysqli_fetch_assoc($physical_query_data)) {
                $physical_data[$phys_row['denomination']] = $phys_row['qty'];
            }

            $tableData .= '<tr>';
            $tableData .= '<td>' . $c . '</td>';
            $tableData .= '<td>' . $row['audit_date'] . '</td>';
            $tableData .= '<td>' . $row['store_name'] . '</td>';
            $tableData .= '<td>' . $row['opening_cash'] . '</td>';
            $tableData .= '<td>' . $row['deposit_total'] . '</td>';
            $tableData .= '<td>' . $row['physical_total'] . '</td>';
            $tableData .= '<td>' . $row['net_difference'] . '</td>';

            // OPENING CASH FILE
            $tableData .= '<td>';
            if (!empty($row['opening_cash_attachment'])) {
                $file_ext = strtolower(pathinfo($row['opening_cash_attachment'], PATHINFO_EXTENSION));
                $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                if (in_array($file_ext, $image_extensions)) {
                    $tableData .= '<a href="../img/cash_count/' . $row['opening_cash_attachment'] . '" target="_blank">
                                <img src="../img/cash_count/' . $row['opening_cash_attachment'] . '" alt="Opening Cash" width="30px" height="30px" style="border-radius: 4px;">
                              </a>';
                } else {
                    $tableData .= '<a href="../img/cash_count/' . $row['opening_cash_attachment'] . '" target="_blank" class="btn btn-sm btn-info">
                                <i class="fa fa-file"></i> View File
                              </a>';
                }
            } else {
                $tableData .= '<span class="text-muted">No file</span>';
            }
            $tableData .= '</td>';


            $tableData .= '<td>';
            if (!empty($row['deposit_slip_attachment'])) {
                $file_ext = strtolower(pathinfo($row['deposit_slip_attachment'], PATHINFO_EXTENSION));
                $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
                if (in_array($file_ext, $image_extensions)) {
                    $tableData .= '<a href="../img/cash_count/' . $row['deposit_slip_attachment'] . '" target="_blank">
                                <img src="../img/cash_count/' . $row['deposit_slip_attachment'] . '" alt="Deposit Slip" width="30px" height="30px" style="border-radius: 4px;">
                              </a>';
                } else {
                    $tableData .= '<a href="../img/cash_count/' . $row['deposit_slip_attachment'] . '" target="_blank" class="btn btn-sm btn-info">
                                <i class="fa fa-file"></i> View File
                              </a>';
                }
            } else {
                $tableData .= '<span class="text-muted">No file</span>';
            }
            $tableData .= '</td>';

            // DYNAMIC DEPOSIT COLUMNS
            foreach ($deposit_denominations as $denom) {
                $qty = isset($deposit_data[$denom]) ? $deposit_data[$denom] : '0';
                $tableData .= '<td>' . $qty . '</td>';
            }

            // DYNAMIC PHYSICAL COLUMNS
            foreach ($physical_denominations as $denom) {
                $qty = isset($physical_data[$denom]) ? $physical_data[$denom] : '0';
                $tableData .= '<td>' . $qty . '</td>';
            }

            if ($user_category != 'Audit Admin') {
                $tableData .= '<td>
                        <img src="../img/edit.png" width="25px" alt="edit_image" onclick="editData(' . $row['id'] . ')" style="cursor:pointer">
                        &nbsp;
                        <img src="../img/cancel.png" width="25px" alt="delete_image" onclick="deleteData(' . $row['id'] . ')" style="cursor:pointer">
                       </td>';
            }
            $tableData .= '</tr>';
            $c++;

        }

        // Return JSON response with headers and data
        $response = [
            'headers' => [
                'deposit_denominations' => $deposit_denominations,
                'physical_denominations' => $physical_denominations
            ],
            'tableData' => $tableData
        ];

        echo json_encode($response);
        break;

    /* EDIT */
    case 'edit':
        $id = $_POST['id'];
        $main = mysqli_fetch_assoc(
            mysqli_query($conn, "
                SELECT *
                FROM cash_verification_main
                WHERE id='$id'

            ")
        );

        /* DEPOSIT */
        $deposit = [];
        $deposit_q = mysqli_query($conn, "
            SELECT *
            FROM cash_deposit_details
            WHERE main_id='$id'

        ");
        while ($row = mysqli_fetch_assoc($deposit_q)) {
            $deposit[] = $row;
        }
        /* PHYSICAL */

        $physical = [];
        $physical_q = mysqli_query($conn, "
            SELECT *
            FROM cash_physical_details
            WHERE main_id='$id'
        ");

        while ($row = mysqli_fetch_assoc($physical_q)) {
            $physical[] = $row;
        }
        echo json_encode([
            'main' => $main,
            'deposit' => $deposit,
            'physical' => $physical

        ]);

        break;
    /* DELETE */

    case 'delete':
        $id = $_POST['id'];
        /* DELETE FILES */
        $file_data = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT
                opening_cash_attachment,
                deposit_slip_attachment
            FROM cash_verification_main
            WHERE id='$id'
        "));



        if ($file_data['opening_cash_attachment'] != '') {
            @unlink(
                '../uploads/cash_count/' .
                $file_data['opening_cash_attachment']
            );
        }
        if ($file_data['deposit_slip_attachment'] != '') {
            @unlink(
                '../uploads/cash_count/' .
                $file_data['deposit_slip_attachment']
            );
        }

        /* DELETE MAIN */
        mysqli_query($conn, "
            DELETE FROM cash_verification_main
            WHERE id='$id'
        ");
        /* DELETE DEPOSIT */
        mysqli_query($conn, "
            DELETE FROM cash_deposit_details
            WHERE main_id='$id'
        ");
        /* DELETE PHYSICAL */
        mysqli_query($conn, "
            DELETE FROM cash_physical_details
            WHERE main_id='$id'

        ");
        echo 1;
        break;
}

?>