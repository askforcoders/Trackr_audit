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

        // Read Header
        $header = fgetcsv($handle);
        
        // Validate header columns
        $expectedHeaders = ['site_code', 'store_name', 'Division', 'Section', 'Book Qty'];
        $headerValid = true;
        
        if (count($header) >= 5) {
            for ($i = 0; $i < 5; $i++) {
                if (strtolower(trim($header[$i])) != strtolower($expectedHeaders[$i])) {
                    $headerValid = false;
                    break;
                }
            }
        } else {
            $headerValid = false;
        }
        
        if (!$headerValid) {
            fclose($handle);
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid header format. Expected: site_code, store_name, Division, Section, Book Qty'
            ]);
            exit;
        }

        $inserted = 0;
        $skipped = 0;
        $invalid_rows = 0;
        $updated = 0;

        while (($row = fgetcsv($handle)) !== false) {

            // =====================================================
            // VALIDATE COLUMN COUNT (5 columns)
            // =====================================================

            if (count($row) < 5) {
                $invalid_rows++;
                continue;
            }

            // =====================================================
            // GET CSV VALUES
            // =====================================================

            $sit_code = trim(mysqli_real_escape_string($conn, $row[0]));
            $store_name = trim(mysqli_real_escape_string($conn, $row[1]));
            $division = trim(mysqli_real_escape_string($conn, $row[2]));      // Division (category_1)
            $section = trim(mysqli_real_escape_string($conn, $row[3]));       // Section (category_2)
            $book_qty = trim(mysqli_real_escape_string($conn, $row[4]));      // Book Qty (category_3)

            // =====================================================
            // REMOVE EXTRA SPACES
            // =====================================================

            $store_name = preg_replace('/\s+/', ' ', $store_name);
            $division = preg_replace('/\s+/', ' ', $division);
            $section = preg_replace('/\s+/', ' ', $section);
            $book_qty = preg_replace('/\s+/', ' ', $book_qty);

            $store_name = trim($store_name);
            $division = trim($division);
            $section = trim($section);
            $book_qty = trim($book_qty);

            // =====================================================
            // REQUIRED FIELD CHECK
            // =====================================================

            if ($sit_code == '' || $store_name == '' || $division == '' || $section == '') {
                $invalid_rows++;
                continue;
            }

            // =====================================================
            // STORE VALIDATION
            // =====================================================

            $check_store = mysqli_query($conn, "
                SELECT id
                FROM stores
                WHERE LOWER(TRIM(store_name)) = LOWER(TRIM('$store_name'))
                AND LOWER(TRIM(site_code)) = LOWER(TRIM('$sit_code'))
                AND status = 1
            ");

            if (mysqli_num_rows($check_store) == 0) {
                $skipped++;
                continue;
            }

            // =====================================================
            // CHECK/CREATE GLOBAL AUDIT RECORD
            // Check for duplicate based on: category_id = 2, month, sit_code, store_name
            // =====================================================

            $check_global = mysqli_query($conn, "
                SELECT id
                FROM global_audit_setting
                WHERE category_id = 2
                AND month = '$month'
                AND LOWER(TRIM(sit_code)) = LOWER(TRIM('$sit_code'))
                AND LOWER(TRIM(store_name)) = LOWER(TRIM('$store_name'))
            ");

            if (mysqli_num_rows($check_global) > 0) {
                // Global record exists - use it
                $global_data = mysqli_fetch_assoc($check_global);
                $global_id = $global_data['id'];
            } else {
                // Insert new global record with category_id = 2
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
                        2,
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
            // CHECK FOR EXISTING RECORD IN audit_settings (Division + Section)
            // =====================================================

            $check_duplicate = mysqli_query($conn, "
                SELECT id, category_3
                FROM audit_settings
                WHERE global_audit_setting_id = '$global_id'
                AND LOWER(TRIM(category_1)) = LOWER(TRIM('$division'))
                AND LOWER(TRIM(category_2)) = LOWER(TRIM('$section'))
            ");

            // =====================================================
            // UPDATE IF EXISTS, OTHERWISE INSERT
            // =====================================================

            if (mysqli_num_rows($check_duplicate) > 0) {
                // Update existing record with new book_qty
                $existing = mysqli_fetch_assoc($check_duplicate);
                mysqli_query($conn, "
                    UPDATE audit_settings
                    SET category_3 = '$book_qty'
                    WHERE id = '{$existing['id']}'
                ");
                $updated++;
            } else {
                // Insert new record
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
                        '$division',
                        '$section',
                        '$book_qty',
                        1,
                        NOW()
                    )
                ");
                $inserted++;
            }
        }

        fclose($handle);

        // =====================================================
        // RESPONSE
        // =====================================================

        $message = "$inserted records inserted, $updated records updated successfully.";

        if ($skipped > 0) {
            $message .= " $skipped store not found records skipped.";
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
    // GET STORE GROUP DATA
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
                    a.category_1 AS division,
                    a.category_2 AS section,
                    a.category_3 AS book_qty
                FROM global_audit_setting g
                INNER JOIN audit_settings a
                    ON g.id = a.global_audit_setting_id
                WHERE g.month = '$month'
                    AND g.category_id = 2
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
                    a.category_1 AS division,
                    a.category_2 AS section,
                    a.category_3 AS book_qty
                FROM global_audit_setting g
                INNER JOIN audit_settings a
                    ON g.id = a.global_audit_setting_id
                WHERE g.category_id = 2
                    AND g.status = 1
                    AND a.status = 1
                ORDER BY g.id DESC, a.id ASC
                LIMIT 500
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
    // DELETE GLOBAL AUDIT SETTING (Optional - if needed)
    // =====================================================

    case 'delete_global_audit':
        
        $global_id = isset($_POST['global_id'])
            ? mysqli_real_escape_string($conn, $_POST['global_id'])
            : '';

        if ($global_id == '') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Global ID required'
            ]);
            exit;
        }

        // First delete child records from audit_settings
        mysqli_query($conn, "
            UPDATE audit_settings 
            SET status = 0 
            WHERE global_audit_setting_id = '$global_id'
        ");

        // Then delete/update global record
        mysqli_query($conn, "
            UPDATE global_audit_setting 
            SET status = 0 
            WHERE id = '$global_id'
        ");

        echo json_encode([
            'status' => 'success',
            'message' => 'Record deleted successfully'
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