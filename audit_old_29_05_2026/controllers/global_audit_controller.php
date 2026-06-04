<?php

include '../includes/check.php';
include '../includes/functions.php';

$action = isset($_POST['action'])
    ? $_POST['action']
    : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {

    // =====================================================
    // UPLOAD CSV
    // =====================================================

    case 'upload_excel':

        $month = isset($_POST['month'])
            ? sanitize_input($conn, $_POST['month'])
            : '';

        if ($month == '') {

            echo json_encode([
                'status' => 'error',
                'message' => 'Month required'
            ]);

            exit;
        }

        if (!isset($_FILES['audit_file'])) {

            echo json_encode([
                'status' => 'error',
                'message' => 'File missing'
            ]);

            exit;
        }

        $file_tmp  = $_FILES['audit_file']['tmp_name'];
        $file_name = $_FILES['audit_file']['name'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_ext != 'csv') {

            echo json_encode([
                'status' => 'error',
                'message' => 'Only CSV allowed'
            ]);

            exit;
        }

        $handle = fopen($file_tmp, 'r');

        if (!$handle) {

            echo json_encode([
                'status' => 'error',
                'message' => 'Unable to open CSV file'
            ]);

            exit;
        }

        // Skip Header
        fgetcsv($handle);

        $inserted = 0;
        $skipped = 0;
        $invalid_rows = 0;

        while (($row = fgetcsv($handle)) !== false) {

            // =====================================================
            // VALIDATE COLUMN COUNT
            // =====================================================

            if (count($row) < 5) {  // Reduced from 6 to 5 since Actual Fascia is not stored

                $invalid_rows++;
                continue;
            }

            // =====================================================
            // GET CSV VALUES
            // =====================================================

            $sit_code = trim(mysqli_real_escape_string($conn, $row[0]));
            $store_name = trim(mysqli_real_escape_string($conn, $row[1]));
            $division_group = trim(mysqli_real_escape_string($conn, $row[2]));
            $division = trim(mysqli_real_escape_string($conn, $row[3]));
            $plan_fascia = trim(mysqli_real_escape_string($conn, $row[4]));
            // $actual_fascia = trim(mysqli_real_escape_string($conn, $row[5])); // NOT STORED - This is dynamic audit data

            // =====================================================
            // REMOVE EXTRA SPACES
            // =====================================================

            $store_name = preg_replace('/\s+/', ' ', $store_name);
            $division_group = preg_replace('/\s+/', ' ', $division_group);
            $division = preg_replace('/\s+/', ' ', $division);
            $plan_fascia = preg_replace('/\s+/', ' ', $plan_fascia);
            // $actual_fascia = preg_replace('/\s+/', ' ', $actual_fascia); // NOT STORED

            $store_name = trim($store_name);
            $division_group = trim($division_group);
            $division = trim($division);
            $plan_fascia = trim($plan_fascia);
            // $actual_fascia = trim($actual_fascia); // NOT STORED

            // =====================================================
            // REQUIRED FIELD CHECK
            // =====================================================

            if (
                $sit_code == '' ||
                $store_name == '' ||
                $division_group == '' ||
                $division == ''
            ) {

                $invalid_rows++;
                continue;
            }

            // =====================================================
            // STORE VALIDATION
            // =====================================================

            $check_store = mysqli_query($conn, "

                SELECT id

                FROM stores

                WHERE
                LOWER(TRIM(store_name)) = LOWER(TRIM('$store_name'))
                AND LOWER(TRIM(site_code)) = LOWER(TRIM('$sit_code'))
                AND status = 1

            ");

            if (mysqli_num_rows($check_store) == 0) {

                $skipped++;
                continue;
            }

            // =====================================================
            // CHECK/CREATE GLOBAL AUDIT RECORD
            // =====================================================

            $check_global = mysqli_query($conn, "

                SELECT id

                FROM global_audit_setting

                WHERE
                month = '$month'
                AND LOWER(TRIM(sit_code)) = LOWER(TRIM('$sit_code'))
                AND LOWER(TRIM(store_name)) = LOWER(TRIM('$store_name'))
                AND category_id = 3

            ");

            if (mysqli_num_rows($check_global) > 0) {

                $global_data = mysqli_fetch_assoc($check_global);
                $global_id = $global_data['id'];

            } else {

                mysqli_query($conn, "

                    INSERT INTO global_audit_setting
                    (
                        category_id,
                        month,
                        sit_code,
                        store_name,
                        status,
                        row_created_on
                    )

                    VALUES
                    (
                        3,
                        '$month',
                        '$sit_code',
                        '$store_name',
                        1,
                        NOW()
                    )

                ");

                $global_id = mysqli_insert_id($conn);

            }

            // =====================================================
            // DUPLICATE CHECK - Only check Division Group, Division, Plan Fascia
            // =====================================================

            $check_duplicate = mysqli_query($conn, "

                SELECT id

                FROM audit_settings

                WHERE

                global_audit_setting_id = '$global_id'

                AND LOWER(TRIM(category_1)) =
                    LOWER(TRIM('$division_group'))

                AND LOWER(TRIM(category_2)) =
                    LOWER(TRIM('$division'))

                AND LOWER(TRIM(category_3)) =
                    LOWER(TRIM('$plan_fascia'))

            ");

            // =====================================================
            // SKIP DUPLICATE
            // =====================================================

            if (mysqli_num_rows($check_duplicate) > 0) {

                $skipped++;
                continue;

            }

            // =====================================================
            // INSERT AUDIT SETTINGS - MASTER DATA ONLY
            // category_1 = Division Group
            // category_2 = Division
            // category_3 = Plan Fascia
            // NOTE: Actual Fascia is NOT stored here (it's dynamic audit data)
            // =====================================================

            mysqli_query($conn, "

                INSERT INTO audit_settings
                (
                    global_audit_setting_id,
                    category_1,
                    category_2,
                    category_3,
                    status,
                    row_created_on
                )

                VALUES
                (
                    '$global_id',
                    '$division_group',
                    '$division',
                    '$plan_fascia',
                    1,
                    NOW()
                )

            ");

            $inserted++;

        }

        fclose($handle);

        // =====================================================
        // RESPONSE
        // =====================================================

        $message = "$inserted master records inserted successfully.";

        if ($skipped > 0) {

            $message .= " $skipped duplicate/invalid records skipped.";

        }

        if ($invalid_rows > 0) {

            $message .= " $invalid_rows invalid rows found.";

        }

        echo json_encode([
            'status' => 'success',
            'message' => $message
        ]);

        break;

    // =====================================================
    // GET STORE GROUP DATA - Only return master data
    // =====================================================

    case 'get_store_group_data':

        $month = isset($_GET['month'])
            ? mysqli_real_escape_string($conn, $_GET['month'])
            : '';

        if ($month != '') {

            $sql = "

                SELECT

                    g.id AS global_id,
                    g.month,
                    g.sit_code,
                    g.store_name,

                    a.id AS audit_id,
                    a.category_1 AS division_group,
                    a.category_2 AS division,
                    a.category_3 AS plan_fascia

                FROM global_audit_setting g

                INNER JOIN audit_settings a
                ON g.id = a.global_audit_setting_id

                WHERE
                g.month = '$month'
                AND g.status = 1
                AND a.status = 1

                ORDER BY g.id DESC, a.id ASC

            ";

        } else {

            $sql = "

                SELECT

                    g.id AS global_id,
                    g.month,
                    g.sit_code,
                    g.store_name,

                    a.id AS audit_id,
                    a.category_1 AS division_group,
                    a.category_2 AS division,
                    a.category_3 AS plan_fascia

                FROM global_audit_setting g

                INNER JOIN audit_settings a
                ON g.id = a.global_audit_setting_id

                WHERE
                g.status = 1
                AND a.status = 1

                ORDER BY g.id DESC, a.id ASC

                LIMIT 200

            ";

        }

        $result = mysqli_query($conn, $sql);

        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {

            $data[] = $row;

        }

        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);

        break;

    // =====================================================
    // INVALID ACTION
    // =====================================================

    default:

        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid action'
        ]);

        break;

}

mysqli_close($conn);

?>