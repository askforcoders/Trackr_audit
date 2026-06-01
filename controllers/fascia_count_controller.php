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

function generateFasciaCountCode($conn, $month)
{
    $dateObj = DateTime::createFromFormat('Y-m', $month);
    if (!$dateObj) {
        $dateObj = new DateTime($month);
    }
    $year = $dateObj->format('y');
    $monthNum = $dateObj->format('m');
    $prefix = "FAS" . $year . $monthNum;

    $query = "SELECT MAX(CAST(SUBSTRING(fascia_count_code, 8) AS UNSIGNED)) as max_seq 
              FROM fascia_count 
              WHERE fascia_count_code LIKE '" . mysqli_real_escape_string($conn, $prefix) . "%'";

    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $next_seq = ($row['max_seq'] ?? 0) + 1;
    return $prefix . str_pad($next_seq, 4, '0', STR_PAD_LEFT);
}


$action = isset($_POST['action'])
    ? $_POST['action']
    : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {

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

            if (!isset($_FILES['fascia_file']) || $_FILES['fascia_file']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Please select CSV file. Error code: ' . ($_FILES['fascia_file']['error'] ?? 'No file')
                ]);
                exit;
            }

            $file_name = $_FILES['fascia_file']['name'];
            $file_tmp = $_FILES['fascia_file']['tmp_name'];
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

            while (($row = fgetcsv($handle)) !== false) {
                $row_count++;
                error_log("Processing row $row_count: " . print_r($row, true));

                if (count($row) < 5) {
                    $invalid_rows++;
                    error_log("Row $row_count has insufficient columns: " . count($row));
                    continue;
                }

                $site_code = sanitize_input($conn, trim($row[0]));
                $store_name = sanitize_input($conn, trim($row[1]));
                $division_group = sanitize_input($conn, trim($row[2]));
                $division_name = sanitize_input($conn, trim($row[3]));
                $plan_fascia = sanitize_input($conn, trim($row[4]));

                if (empty($site_code) || empty($store_name) || empty($division_group) || empty($division_name)) {
                    $invalid_rows++;
                    error_log("Row $row_count has empty required fields");
                    continue;
                }

                // Check if this site_code already processed in current upload
                if (isset($processed_site_codes[$site_code])) {
                    $duplicate_sitecode_in_same_month++;
                    $skipped++;
                    error_log("Duplicate site_code '$site_code' found in same upload - allowing with same timestamp");
                    // Continue to insert since same timestamp is allowed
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

                // Check if site_code exists with DIFFERENT timestamp (this should NOT be allowed)
                // First, check if any record exists with different timestamp
                $different_timestamp_query = "SELECT id, row_created_on
                                   FROM fascia_count
                                   WHERE category_id = 3
                                   AND month = '$month'
                                   AND site_code = '$site_code'
                                   AND store_id = $store_id
                                   AND status = 5
                                   AND row_created_on != '$upload_timestamp'";
                $different_timestamp_result = mysqli_query($conn, $different_timestamp_query);

                if (mysqli_num_rows($different_timestamp_result) > 0) {
                    $existing_row = mysqli_fetch_assoc($different_timestamp_result);
                    $duplicate_sitecode_in_same_month++;
                    $skipped++;
                    error_log("Site code '$site_code' already exists for month '$month' with DIFFERENT timestamp - NOT ALLOWED. Existing timestamp: " . $existing_row['row_created_on'] . " | Current timestamp: $upload_timestamp");
                    continue;
                }

                // Check if site_code already exists with SAME timestamp (this IS allowed)
                $same_timestamp_query = "SELECT id, row_created_on
                                   FROM fascia_count
                                   WHERE category_id = 3
                                   AND month = '$month'
                                   AND site_code = '$site_code'
                                   AND store_id = $store_id
                                   AND status = 5
                                   AND row_created_on = '$upload_timestamp'";
                $same_timestamp_result = mysqli_query($conn, $same_timestamp_query);

                if (mysqli_num_rows($same_timestamp_result) > 0) {
                    // Same timestamp found - this is allowed, get the existing ID
                    $existing_row = mysqli_fetch_assoc($same_timestamp_result);
                    $fascia_count_id = $existing_row['id'];
                    error_log("Site code '$site_code' already exists with SAME timestamp - ALLOWED. Using existing fascia_count_id: $fascia_count_id");

                    // Mark as processed
                    $processed_site_codes[$site_code] = $fascia_count_id;

                    // Insert the detail records only
                    // Insert all division rows for this site_code
                    $current_site_rows = array();
                    $current_site_rows[] = array(
                        'division_group' => $division_group,
                        'division_name' => $division_name,
                        'plan_fascia' => $plan_fascia
                    );

                    // Look ahead in the CSV for more rows with same site_code
                    $temp_position = ftell($handle);
                    while (($next_row = fgetcsv($handle)) !== false) {
                        $next_site_code = sanitize_input($conn, trim($next_row[0]));
                        if ($next_site_code == $site_code) {
                            $current_site_rows[] = array(
                                'division_group' => sanitize_input($conn, trim($next_row[2])),
                                'division_name' => sanitize_input($conn, trim($next_row[3])),
                                'plan_fascia' => sanitize_input($conn, trim($next_row[4]))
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
                        $duplicate_query = "SELECT id
                                            FROM fascia_count_details
                                            WHERE fascia_count_id = $fascia_count_id
                                            AND LOWER(TRIM(division_group)) = LOWER(TRIM('{$site_row['division_group']}'))
                                            AND LOWER(TRIM(division_name)) = LOWER(TRIM('{$site_row['division_name']}'))
                                            AND LOWER(TRIM(plan_fascia)) = LOWER(TRIM('{$site_row['plan_fascia']}'))";
                        $duplicate_result = mysqli_query($conn, $duplicate_query);

                        if (mysqli_num_rows($duplicate_result) > 0) {
                            $skipped++;
                            error_log("Duplicate detail found for site_code: $site_code, division: {$site_row['division_name']}");
                            continue;
                        }

                        $detail_timestamp = date('Y-m-d H:i:s');
                        $detail_query = "INSERT INTO fascia_count_details
                                        (fascia_count_id, division_group, division_name, plan_fascia, 
                                         actual_fascia, variance_percent, max_marks, obtained_marks, 
                                         status, row_created_on)
                                        VALUES ($fascia_count_id, '{$site_row['division_group']}', '{$site_row['division_name']}', '{$site_row['plan_fascia']}', 
                                                '0', '0', '0', '0', '1', '$detail_timestamp')";

                        if (mysqli_query($conn, $detail_query)) {
                            $inserted++;
                            error_log("Successfully inserted detail for site_code: $site_code, division: {$site_row['division_name']}");
                        } else {
                            $invalid_rows++;
                            error_log("Failed to insert detail: " . mysqli_error($conn));
                        }
                    }

                    continue; // Skip the main insertion since we already handled it
                }

                // No existing record with any timestamp - proceed with new insertion
                // Insert into fascia_count
                $fascia_count_code = generateFasciaCountCode($conn, $month);

                $insert_query = "INSERT INTO fascia_count
                                (fascia_count_code, category_id, site_code, store_id, month, status, row_created_on)
                                VALUES ('$fascia_count_code', 3, '$site_code', $store_id, '$month', 5, '$upload_timestamp')";

                if (!mysqli_query($conn, $insert_query)) {
                    error_log("Failed to insert into fascia_count: " . mysqli_error($conn));
                    $invalid_rows++;
                    continue;
                }
                $fascia_count_id = mysqli_insert_id($conn);

                // Mark this site_code as processed
                $processed_site_codes[$site_code] = $fascia_count_id;

                // Insert all division rows for this site_code
                $current_site_rows = array();
                $current_site_rows[] = array(
                    'division_group' => $division_group,
                    'division_name' => $division_name,
                    'plan_fascia' => $plan_fascia
                );

                // Look ahead in the CSV for more rows with same site_code
                $temp_position = ftell($handle);
                while (($next_row = fgetcsv($handle)) !== false) {
                    $next_site_code = mysqli_real_escape_string($conn, trim($next_row[0]));
                    if ($next_site_code == $site_code) {
                        $current_site_rows[] = array(
                            'division_group' => sanitize_input($conn, trim($next_row[2])),
                            'division_name' => sanitize_input($conn, trim($next_row[3])),
                            'plan_fascia' => sanitize_input($conn, trim($next_row[4]))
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
                    $duplicate_query = "SELECT id
                                        FROM fascia_count_details
                                        WHERE fascia_count_id = $fascia_count_id
                                        AND LOWER(TRIM(division_group)) = LOWER(TRIM('{$site_row['division_group']}'))
                                        AND LOWER(TRIM(division_name)) = LOWER(TRIM('{$site_row['division_name']}'))
                                        AND LOWER(TRIM(plan_fascia)) = LOWER(TRIM('{$site_row['plan_fascia']}'))";
                    $duplicate_result = mysqli_query($conn, $duplicate_query);

                    if (mysqli_num_rows($duplicate_result) > 0) {
                        $skipped++;
                        error_log("Duplicate found for site_code: $site_code, division: {$site_row['division_name']}");
                        continue;
                    }

                    $detail_timestamp = date('Y-m-d H:i:s');
                    $detail_query = "INSERT INTO fascia_count_details
                                    (fascia_count_id, division_group, division_name, plan_fascia, 
                                     actual_fascia, variance_percent, max_marks, obtained_marks, 
                                     status, row_created_on)
                                    VALUES ($fascia_count_id, '{$site_row['division_group']}', '{$site_row['division_name']}', '{$site_row['plan_fascia']}', 
                                            '0', '0', '0', '0', '1', '$detail_timestamp')";
                    if (mysqli_query($conn, $detail_query)) {
                        $inserted++;
                        error_log("Successfully inserted row for site_code: $site_code, division: {$site_row['division_name']}");
                    } else {
                        $invalid_rows++;
                        error_log("Failed to insert into fascia_count_details: " . mysqli_error($conn));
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
                $message .= " $duplicate_sitecode_in_same_month duplicate site codes with different timestamps skipped.";
            }

            echo json_encode([
                'status' => 'success',
                'message' => $message,
                'debug' => [
                    'rows_processed' => $row_count,
                    'inserted' => $inserted,
                    'skipped' => $skipped,
                    'invalid' => $invalid_rows,
                    'duplicate_site_codes' => $duplicate_sitecode_in_same_month,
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

    case 'get_store_group_data':
        $month = isset($_GET['month'])
            ? mysqli_real_escape_string($conn, trim($_GET['month']))
            : '';

        $where = "";
        if (!empty($month)) {
            $where = " AND fc.month = '$month' ";
        }

        $sql = "
            SELECT
                fc.id AS fascia_count_id,
                fc.fascia_count_code,
                fc.month,
                fc.site_code,
                fc.row_created_on AS fascia_count_created_on,
                s.store_name,
                fcd.id AS detail_id,
                fcd.division_group,
                fcd.division_name,
                fcd.plan_fascia,
                fcd.actual_fascia,
                fcd.variance_percent,
                fcd.max_marks,
                fcd.obtained_marks,
                fcd.row_created_on AS detail_created_on
            FROM fascia_count fc
            INNER JOIN stores s ON fc.store_id = s.id
            INNER JOIN fascia_count_details fcd ON fc.id = fcd.fascia_count_id
            WHERE fc.status = 5 AND fcd.status = 1
            $where
            ORDER BY fc.id DESC, fcd.id ASC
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
            $data[] = $row;
        }

        echo json_encode([
            'status' => 'success',
            'data' => $data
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