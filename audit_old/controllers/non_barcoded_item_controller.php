<?php
include '../includes/check.php';
include '../includes/functions.php';
function generateManualCode($conn)
{
    $currentMonth = date('m');
    $currentYear = date('y');
    if ($currentMonth >= 4) {
        $fyStart = $currentYear;
        $fyEnd = $currentYear + 1;
    } else {
        $fyStart = $currentYear - 1;
        $fyEnd = $currentYear;
    }
    $financialYear = sprintf('%02d%02d', $fyStart, $fyEnd);
    $prefix = 'MNBI' . $financialYear;

    $query = mysqli_query($conn, "
        SELECT manual_code
        FROM non_barcoded_item_master
        WHERE manual_code LIKE '$prefix%'
        ORDER BY id DESC
        LIMIT 1
    ");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $lastCode = $row['manual_code'];
        $lastNumber = (int) substr($lastCode, 8);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }
    $runningNumber = str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    return $prefix . $runningNumber;
}
if ($_POST['action'] == 'save_data') {

    $main_id = $_POST['main_id'] ?? 0;

    $audit_date = sanitize_input($conn, $_POST['audit_date']);
    $store_id = sanitize_input($conn, $_POST['store_id']);

    $total_sample = sanitize_input($conn, $_POST['total_sample']);
    $total_gap = sanitize_input($conn, $_POST['total_gap']);
    $net_variance = sanitize_input($conn, $_POST['net_variance']);
    $compliance = sanitize_input($conn, $_POST['compliance']);
    $score = sanitize_input($conn, $_POST['score']);

    /* ✅ IMPORTANT: FIX STATUS ALWAYS */
    $status = isset($_POST['status']) ? sanitize_input($conn, $_POST['status']) : 1;

    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $gaps_noted = $_POST['gaps_noted'];

    /* =========================
       UPDATE MASTER
    ========================== */

    if ($main_id > 0) {

        mysqli_query($conn, "
            UPDATE non_barcoded_item_master
            SET
                audit_date='$audit_date',
                store_id='$store_id',
                total_sample='$total_sample',
                total_gap='$total_gap',
                net_variance='$net_variance',
                compliance='$compliance',
                score='$score',
                status='$status'
            WHERE id='$main_id'
        ");

        $master_id = $main_id;

    } else {

        $manual_code = generateManualCode($conn);

        mysqli_query($conn, "
            INSERT INTO non_barcoded_item_master
            (
                manual_code,
                audit_date,
                store_id,
                total_sample,
                total_gap,
                net_variance,
                compliance,
                score,
                auditor_id,
                status
            )
            VALUES
            (
                '$manual_code',
                '$audit_date',
                '$store_id',
                '$total_sample',
                '$total_gap',
                '$net_variance',
                '$compliance',
                '$score',
                '$employee_code',
                '$status'
            )
        ");

        $master_id = mysqli_insert_id($conn);
    }

    /* =========================
       DETAILS (NO DELETE)
    ========================== */

    for ($i = 0; $i < count($division); $i++) {

        $division_val = sanitize_input($conn, $division[$i]);
        $section_val = sanitize_input($conn, $section[$i]);
        $department_val = sanitize_input($conn, $department[$i]);
        $sample_val = sanitize_input($conn, $sample_checked[$i]);
        $gap_val = sanitize_input($conn, $gaps_noted[$i]);

        $sample = (float) $sample_checked[$i];
        $gap = (float) $gaps_noted[$i];

        $rowCompliance = ($sample > 0)
            ? (100 - (($gap / $sample) * 100))
            : 0;

        /* POSITION BASED UPDATE (SAFE) */
        $check = mysqli_query($conn, "
            SELECT id
            FROM non_barcoded_item_details
            WHERE master_id='$master_id'
            ORDER BY id ASC
            LIMIT $i,1
        ");

        $row = mysqli_fetch_assoc($check);

        if (!empty($row['id'])) {

            mysqli_query($conn, "
                UPDATE non_barcoded_item_details
                SET
                    division='$division_val',
                    section='$section_val',
                    department='$department_val',
                    sample_checked='$sample_val',
                    gaps_noted='$gap_val',
                    compliance='$rowCompliance',
                    score='$score'
                WHERE id='{$row['id']}'
            ");

        } else {

            mysqli_query($conn, "
                INSERT INTO non_barcoded_item_details
                (
                    master_id,
                    division,
                    section,
                    department,
                    sample_checked,
                    gaps_noted,
                    compliance,
                    score
                )
                VALUES
                (
                    '$master_id',
                    '$division_val',
                    '$section_val',
                    '$department_val',
                    '$sample_val',
                    '$gap_val',
                    '$rowCompliance',
                    '$score'
                )
            ");
        }
    }

    echo 1;
}elseif ($_POST['action'] == 'save_settings') {

    $id = $_POST['id'];

    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $sort_order = $_POST['sort_order'];

    for ($i = 0; $i < count($division); $i++) {

        $id_val = (int) $id[$i];

        $division_val = sanitize_input($conn, $division[$i]);
        $section_val = sanitize_input($conn, $section[$i]);
        $department_val = sanitize_input($conn, $department[$i]);
        $sample_checked_val = sanitize_input($conn, $sample_checked[$i]);
        $sort_order_val = sanitize_input($conn, $sort_order[$i]);

        if ($id_val == 0) {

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
                'non_barcoded_item',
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

} elseif ($_POST['action'] == 'delete_row') {
    $id = sanitize_input($conn, $_POST['id']);
    mysqli_query($conn, "
    UPDATE audit_settings
    SET status='0'
    WHERE id='$id'
    ");

    echo 1;

}

?>