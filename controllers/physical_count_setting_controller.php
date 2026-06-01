<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../includes/check.php';
include '../includes/functions.php';

header('Content-Type: application/json');

// Log the request for debugging
error_log("Request received. POST: " . print_r($_POST, true));
error_log("FILES: " . print_r($_FILES, true));

$action = isset($_POST['action'])
    ? $_POST['action']
    : (isset($_GET['action']) ? $_GET['action'] : '');

function generatePhysicalCountCode($conn, $month)
{
    $dateObj = DateTime::createFromFormat('Y-m', $month);
    if (!$dateObj) {
        $dateObj = new DateTime($month);
    }
    $year = $dateObj->format('y'); 
    $monthNum = $dateObj->format('m'); 
    $prefix = "PC" . $year . $monthNum;

    $query = "SELECT MAX(CAST(SUBSTRING(pc_code, 8) AS UNSIGNED)) as max_seq 
              FROM physical_count 
              WHERE pc_code LIKE '" . mysqli_real_escape_string($conn, $prefix) . "%'";

    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $next_seq = ($row['max_seq'] ?? 0) + 1;
    return $prefix . str_pad($next_seq, 4, '0', STR_PAD_LEFT);
}

switch ($action) {

    /*=====================================================
    UPLOAD EXCEL/CSV
    =====================================================*/
    case 'upload_excel':
        try {
            $month = isset($_POST['month'])
                ? mysqli_real_escape_string($conn, trim($_POST['month']))
                : '';

            if (empty($month)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Month is required.'
                ]);
                exit;
            }

            if (!isset($_FILES['physical_count_file']) || $_FILES['physical_count_file']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Please select CSV file. Error code: ' . ($_FILES['physical_count_file']['error'] ?? 'No file')
                ]);
                exit;
            }

            $file_name = $_FILES['physical_count_file']['name'];
            $file_tmp = $_FILES['physical_count_file']['tmp_name'];
            $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if ($extension != 'csv') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Only CSV file allowed. Got: ' . $extension
                ]);
                exit;
            }

            $handle = fopen($file_tmp, 'r');
            if (!$handle) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Unable to open CSV file.'
                ]);
                exit;
            }

            // Read header
            $header = fgetcsv($handle);
            error_log("CSV Header: " . print_r($header, true));

            $inserted = 0;
            $skipped = 0;
            $invalid_rows = 0;
            $row_count = 0;
            $duplicate_sitecode_in_same_month = 0;

            // Get current timestamp for this upload session
            $upload_timestamp = date('Y-m-d H:i:s');

            // Store processed site codes for this upload session
            $processed_site_codes = array();
            $audit_date = date('Y-m-d'); // Current date as audit date

            while (($row = fgetcsv($handle)) !== false) {
                $row_count++;
                error_log("Processing row $row_count: " . print_r($row, true));

                // Expected columns: site_code, store_name, division, section_name, physical_count_value
                if (count($row) < 5) {
                    $invalid_rows++;
                    error_log("Row $row_count has insufficient columns: " . count($row));
                    continue;
                }

                $site_code = sanitize_input($conn, trim($row[0]));
                $store_name = sanitize_input($conn, trim($row[1]));
                $division = sanitize_input($conn, trim($row[2]));
                $section_name = sanitize_input($conn, trim($row[3]));
                $physical_qty = sanitize_input($conn, trim($row[4]));

                if (empty($site_code) || empty($store_name) || empty($division) || empty($section_name)) {
                    $invalid_rows++;
                    error_log("Row $row_count has empty required fields");
                    continue;
                }

                // Check if store exists
                $store_query = "SELECT id
                                FROM stores
                                WHERE LOWER(TRIM(site_code)) = LOWER(TRIM('$site_code'))
                                AND LOWER(TRIM(store_name)) = LOWER(TRIM('$store_name'))
                                AND status = 1";
                $store_result = mysqli_query($conn, $store_query);

                if (mysqli_num_rows($store_result) == 0) {
                    $skipped++;
                    error_log("Store not found: $site_code - $store_name");
                    continue;
                }

                $store_row = mysqli_fetch_assoc($store_result);
                $store_id = $store_row['id'];

                // Check if site_code exists with DIFFERENT timestamp for the same month
                $different_timestamp_query = "SELECT id, row_created_on
                                   FROM physical_count
                                   WHERE month = '$month'
                                   AND store_id = $store_id
                                   AND status = 5
                                   AND row_created_on != '$upload_timestamp'";
                $different_timestamp_result = mysqli_query($conn, $different_timestamp_query);

                if (mysqli_num_rows($different_timestamp_result) > 0) {
                    $existing_row = mysqli_fetch_assoc($different_timestamp_result);
                    $duplicate_sitecode_in_same_month++;
                    $skipped++;
                    error_log("Store '$site_code' already exists for month '$month' with DIFFERENT timestamp - NOT ALLOWED. Existing timestamp: " . $existing_row['row_created_on'] . " | Current timestamp: $upload_timestamp");
                    continue;
                }

                // Check if site_code already exists with SAME timestamp (this IS allowed)
                $same_timestamp_query = "SELECT id, row_created_on
                                   FROM physical_count
                                   WHERE month = '$month'
                                   AND store_id = $store_id
                                   AND status = 5
                                   AND row_created_on = '$upload_timestamp'";
                $same_timestamp_result = mysqli_query($conn, $same_timestamp_query);

                if (mysqli_num_rows($same_timestamp_result) > 0) {
                    // Same timestamp found - this is allowed, get the existing ID
                    $existing_row = mysqli_fetch_assoc($same_timestamp_result);
                    $physical_count_id = $existing_row['id'];
                    error_log("Store '$site_code' already exists with SAME timestamp - ALLOWED. Using existing physical_count_id: $physical_count_id");

                    // Mark as processed
                    $processed_site_codes[$site_code] = $physical_count_id;

                    // Look ahead in the CSV for more rows with same site_code
                    $current_site_rows = array();
                    $current_site_rows[] = array(
                        'division' => $division,
                        'section_name' => $section_name,
                        'physical_qty' => $physical_qty
                    );

                    $temp_position = ftell($handle);
                    while (($next_row = fgetcsv($handle)) !== false) {
                        $next_site_code = sanitize_input($conn, trim($next_row[0]));
                        if ($next_site_code == $site_code) {
                            $current_site_rows[] = array(
                                'division' => sanitize_input($conn, trim($next_row[2])),
                                'section_name' => sanitize_input($conn, trim($next_row[3])),
                                'physical_qty' => sanitize_input($conn, trim($next_row[4]))
                            );
                            $row_count++;
                        } else {
                            fseek($handle, $temp_position);
                            break;
                        }
                        $temp_position = ftell($handle);
                    }

                    // Insert detail records
                    foreach ($current_site_rows as $site_row) {
                        // Check for duplicate detail
                        $duplicate_query = "SELECT id
                                            FROM physical_count_details
                                            WHERE physical_count_id = $physical_count_id
                                            AND LOWER(TRIM(division)) = LOWER(TRIM('{$site_row['division']}'))
                                            AND LOWER(TRIM(section_name)) = LOWER(TRIM('{$site_row['section_name']}'))";
                        $duplicate_result = mysqli_query($conn, $duplicate_query);

                        if (mysqli_num_rows($duplicate_result) > 0) {
                            $skipped++;
                            error_log("Duplicate detail found for store: $site_code, division: {$site_row['division']}, section: {$site_row['section_name']}");
                            continue;
                        }

                        $book_qty = 0; // Default book quantity
                        $variance_qty = $site_row['physical_qty'] - $book_qty;
                        $nature = ($variance_qty >= 0) ? 'Surplus' : 'Shortage';
                        $max_marks = 100;
                        $obtain_marks = 0;

                        $detail_query = "INSERT INTO physical_count_details
                                        (physical_count_id, division, section_name, book_qty, physical_qty, 
                                         variance_qty, nature, max_marks, obtain_marks, status, created_at)
                                        VALUES ($physical_count_id, '{$site_row['division']}', '{$site_row['section_name']}', 
                                                '$book_qty', '{$site_row['physical_qty']}', 
                                                '$variance_qty', '$nature', '$max_marks', '$obtain_marks', 
                                                '1', '$upload_timestamp')";

                        if (mysqli_query($conn, $detail_query)) {
                            $inserted++;
                            error_log("Successfully inserted detail for store: $site_code, division: {$site_row['division']}, section: {$site_row['section_name']}");
                        } else {
                            $invalid_rows++;
                            error_log("Failed to insert detail: " . mysqli_error($conn));
                        }
                    }

                    continue; // Skip the main insertion since we already handled it
                }

                // No existing record with any timestamp - proceed with new insertion
                // Insert into physical_count
                $pc_code = generatePhysicalCountCode($conn, $month);
                $audit_master_id = 0; // Default value
                $audit_category_status_id = 0; // Default value
                $auditor_id = 0; // Default or get from session

                $insert_query = "INSERT INTO physical_count
                                (pc_code, month, audit_date, store_id, auditor_id, 
                                 audit_master_id, audit_category_status_id, status, row_created_on)
                                VALUES ('$pc_code', '$month', '$audit_date', $store_id, '$auditor_id', 
                                        '$audit_master_id', '$audit_category_status_id', 5, '$upload_timestamp')";

                if (!mysqli_query($conn, $insert_query)) {
                    error_log("Failed to insert into physical_count: " . mysqli_error($conn));
                    $invalid_rows++;
                    continue;
                }
                $physical_count_id = mysqli_insert_id($conn);

                // Mark this site_code as processed
                $processed_site_codes[$site_code] = $physical_count_id;

                // Look ahead in the CSV for more rows with same site_code
                $current_site_rows = array();
                $current_site_rows[] = array(
                    'division' => $division,
                    'section_name' => $section_name,
                    'physical_qty' => $physical_qty
                );

                $temp_position = ftell($handle);
                while (($next_row = fgetcsv($handle)) !== false) {
                    $next_site_code = sanitize_input($conn, trim($next_row[0]));
                    if ($next_site_code == $site_code) {
                        $current_site_rows[] = array(
                            'division' => sanitize_input($conn, trim($next_row[2])),
                            'section_name' => sanitize_input($conn, trim($next_row[3])),
                            'physical_qty' => sanitize_input($conn, trim($next_row[4]))
                        );
                        $row_count++;
                    } else {
                        fseek($handle, $temp_position);
                        break;
                    }
                    $temp_position = ftell($handle);
                }

                // Insert all rows for this site_code
                foreach ($current_site_rows as $site_row) {
                    // Check for duplicate detail within the same upload
                    $duplicate_query = "SELECT id
                                        FROM physical_count_details
                                        WHERE physical_count_id = $physical_count_id
                                        AND LOWER(TRIM(division)) = LOWER(TRIM('{$site_row['division']}'))
                                        AND LOWER(TRIM(section_name)) = LOWER(TRIM('{$site_row['section_name']}'))";
                    $duplicate_result = mysqli_query($conn, $duplicate_query);

                    if (mysqli_num_rows($duplicate_result) > 0) {
                        $skipped++;
                        error_log("Duplicate found for store: $site_code, division: {$site_row['division']}, section: {$site_row['section_name']}");
                        continue;
                    }

                    $book_qty = 0;
                    $variance_qty = $site_row['physical_qty'] - $book_qty;
                    $nature = ($variance_qty >= 0) ? 'Surplus' : 'Shortage';
                    $max_marks = 100;
                    $obtain_marks = 0;

                    $detail_query = "INSERT INTO physical_count_details
                                    (physical_count_id, division, section_name, book_qty, physical_qty, 
                                     variance_qty, nature, max_marks, obtain_marks, status, created_at)
                                    VALUES ($physical_count_id, '{$site_row['division']}', '{$site_row['section_name']}', 
                                            '$book_qty', '{$site_row['physical_qty']}', 
                                            '$variance_qty', '$nature', '$max_marks', '$obtain_marks', 
                                            '1', '$upload_timestamp')";

                    if (mysqli_query($conn, $detail_query)) {
                        $inserted++;
                        error_log("Successfully inserted row for store: $site_code, division: {$site_row['division']}, section: {$site_row['section_name']}");
                    } else {
                        $invalid_rows++;
                        error_log("Failed to insert into physical_count_details: " . mysqli_error($conn));
                    }
                }
            }

            fclose($handle);

            $message = "$inserted records inserted successfully.";
            if ($skipped > 0) {
                $message .= " $skipped records skipped.";
            }
            if ($invalid_rows > 0) {
                $message .= " $invalid_rows invalid rows found.";
            }
            if ($duplicate_sitecode_in_same_month > 0) {
                $message .= " $duplicate_sitecode_in_same_month duplicate store entries with different timestamps skipped.";
            }

            echo json_encode([
                'status' => 'success',
                'message' => $message,
                'debug' => [
                    'rows_processed' => $row_count,
                    'inserted' => $inserted,
                    'skipped' => $skipped,
                    'invalid' => $invalid_rows,
                    'duplicate_stores' => $duplicate_sitecode_in_same_month,
                    'upload_timestamp' => $upload_timestamp
                ]
            ]);

        } catch (Exception $e) {
            error_log("Exception: " . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
        break;

    /*=====================================================
    GET STORE DATA
    =====================================================*/
    case 'get_store_data':
        $month = isset($_GET['month'])
            ? mysqli_real_escape_string($conn, trim($_GET['month']))
            : '';

        $where = "";
        if (!empty($month)) {
            $where = " AND pc.month = '$month' ";
        }

        $sql = "
            SELECT
                pc.id AS physical_count_id,
                pc.pc_code,
                pc.month,
                pc.audit_date,
                pc.row_created_on AS pc_created_on,
                s.store_name,
                s.site_code,
                pcd.id AS detail_id,
                pcd.division,
                pcd.section_name,
                pcd.book_qty,
                pcd.physical_qty,
                pcd.variance_qty,
                pcd.nature,
                pcd.max_marks,
                pcd.obtain_marks,
                pcd.created_at AS detail_created_at
            FROM physical_count pc
            INNER JOIN stores s ON pc.store_id = s.id
            INNER JOIN physical_count_details pcd ON pc.id = pcd.physical_count_id
            WHERE pc.status = 5 AND pcd.status = 1
            $where
            ORDER BY pc.id DESC, pcd.id ASC
        ";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: ' . mysqli_error($conn)
            ]);
            exit;
        }

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = [
                'id' => $row['physical_count_id'],
                'pc_code' => $row['pc_code'],
                'month' => $row['month'],
                'audit_date' => $row['audit_date'],
                'site_code' => $row['site_code'],
                'store_name' => $row['store_name'],
                'division' => $row['division'],
                'section_name' => $row['section_name'],
                'book_qty' => $row['book_qty'],
                'physical_qty' => $row['physical_qty'],
                'variance_qty' => $row['variance_qty'],
                'nature' => $row['nature'],
                'max_marks' => $row['max_marks'],
                'obtain_marks' => $row['obtain_marks']
            ];
        }

        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
        break;

    /*=====================================================
    SAVE SETTINGS (REMOVED - No longer needed)
    =====================================================*/
    case 'save_settings':
        echo json_encode([
            'status' => 'error',
            'message' => 'Settings management has been removed. Use CSV upload instead.'
        ]);
        break;

    /*=====================================================
    DELETE ROW (REMOVED - No longer needed)
    =====================================================*/
    case 'delete_row':
        echo json_encode([
            'status' => 'error',
            'message' => 'Delete operation is not available. Use the application interface to manage records.'
        ]);
        break;

    default:
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid action: ' . $action
        ]);
        break;
}

mysqli_close($conn);
?>