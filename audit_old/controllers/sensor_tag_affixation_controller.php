<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_POST['action'] == 'save_data') {

    $audit_date = sanitize_input($conn, $_POST['audit_date']);
    $store_id = sanitize_input($conn, $_POST['store_id']);
    $total_sample = sanitize_input($conn, $_POST['total_sample']);
    $total_gap = sanitize_input($conn, $_POST['total_gap']);
    $net_variance = sanitize_input($conn, $_POST['net_variance']);
    $compliance = sanitize_input($conn, $_POST['compliance']);
    $score = sanitize_input($conn, $_POST['score']);
    function generateSensorCode($conn)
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
        $prefix = 'STA' . $financialYear;
        $query = mysqli_query($conn, "
        SELECT sensor_code
        FROM sensor_tag_affixation_master
        WHERE sensor_code LIKE '$prefix%'
        ORDER BY id DESC
        LIMIT 1
    ");

        if (mysqli_num_rows($query) > 0) {
            $row = mysqli_fetch_assoc($query);
            $lastCode = $row['sensor_code'];
            // Extract running number after STA2627
            $lastNumber = (int) substr($lastCode, 7);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        $runningNumber = str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        return $prefix . $runningNumber;
    }

    $sensor_code = generateSensorCode($conn);

    mysqli_query($conn, "
    INSERT INTO sensor_tag_affixation_master
    (
        sensor_code,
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
        '$sensor_code',
        '$audit_date',
        '$store_id',
        '$total_sample',
        '$total_gap',
        '$net_variance',
        '$compliance',
        '$score',
        '$employee_code',
        '1'
    )
    ");

    $master_id = mysqli_insert_id($conn);
    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $sample_checked = $_POST['sample_checked'];
    $gaps_noted = $_POST['gaps_noted'];

    for ($i = 0; $i < count($division); $i++) {
        $division_val = sanitize_input($conn, $division[$i]);
        $section_val = sanitize_input($conn, $section[$i]);
        $department_val = sanitize_input($conn, $department[$i]);

        $sample_val = sanitize_input($conn, $sample_checked[$i]);
        $gap_val = sanitize_input($conn, $gaps_noted[$i]);

        $sample = (float) $sample_checked[$i];
        $gap = (float) $gaps_noted[$i];

        $rowCompliance = 0;

        if ($sample > 0) {

            $rowCompliance = 100 - (($gap / $sample) * 100);

        }

        mysqli_query($conn, "
        INSERT INTO sensor_tag_affixation_details
        (
            master_id,
            division,
            section,
            department,
            sample_checked,
            gaps_noted,
            compliance
        )
        VALUES
        (
            '$master_id',
            '$division_val',
            '$section_val',
            '$department_val',
            '$sample_val',
            '$gap_val',
            '$rowCompliance'
        )
        ");

    }

    echo 1;

}elseif($_POST['action'] == 'save_settings') {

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
elseif ($_POST['action'] == 'delete_row') {
    $id = sanitize_input($conn, $_POST['id']);
    mysqli_query($conn, "
    UPDATE audit_settings
    SET status='0'
    WHERE id='$id'
    ");

    echo 1;

}
?>