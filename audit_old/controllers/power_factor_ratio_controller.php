<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/check.php';
include '../includes/functions.php';

function generatePowerCode($conn)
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
    $prefix = 'PFR' . $financialYear;
    $query = mysqli_query($conn, "
        SELECT power_code
        FROM power_factor_ratio_master
        WHERE power_code LIKE '$prefix%'
        ORDER BY id DESC
        LIMIT 1
    ");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $lastCode = $row['power_code'];
        $lastNumber = (int) substr($lastCode, 7);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }
    $runningNumber = str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    return $prefix . $runningNumber;
}
// annual_loss,
  // '$annual_loss',
if ($_POST['action'] == 'save_data') {
    $audit_date = sanitize_input($conn, $_POST['audit_date']);
    $store_id = sanitize_input($conn, $_POST['store_id']);
    // $annual_loss = sanitize_input($conn, $_POST['annual_loss']);
    $power_code = generatePowerCode($conn);
    mysqli_query($conn, "
    INSERT INTO power_factor_ratio_master
    (
        power_code,
        audit_date,
        store_id,
            auditor_id,
            status
    )
    VALUES
    (
        '$power_code',
        '$audit_date',
        '$store_id',
        '$employee_code',
        '1'
    )
    ");

    $master_id = mysqli_insert_id($conn);
    // $bill_month = $_POST['bill_month'];
    $description = $_POST['description'];
    $unit_measurement = $_POST['unit_measurement'];
    $value = $_POST['value'];
    for ($i = 0; $i < count($description); $i++) {

        // $bill_month_val = sanitize_input($conn, $bill_month[$i]);
        $description_val = sanitize_input($conn, $description[$i]);
        $unit_measurement_val = sanitize_input($conn, $unit_measurement[$i]);
        $value_val = sanitize_input($conn, $value[$i]);
        
        // $bill_month_val
        // bill_month,
        mysqli_query($conn, "
        INSERT INTO power_factor_ratio_details
        (
            master_id,
            description,
            unit_measurement,
            value
        )
        VALUES
        (
            '$master_id',
            '$description_val',
            '$unit_measurement_val',
            '$value_val'
        )
        ");
    }
    echo 1;

} elseif ($_POST['action'] == 'save_settings') {
    $id = $_POST['id'];
    $description = $_POST['description'];
    $unit = $_POST['unit'];
    $sort_order = $_POST['sort_order'];
    for ($i = 0; $i < count($description); $i++) {
        $id_val = (int) $id[$i];
        $description_val = sanitize_input($conn, $description[$i]);
        $unit_val = sanitize_input($conn, $unit[$i]);
        $sort_order_val = sanitize_input($conn, $sort_order[$i]);

        if ($id_val == 0) {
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
                'power_factor_ratio',
                '$description_val',
                '$unit_val',
                '$sort_order_val',
                '1'
            )
            ");

        } else {
            mysqli_query($conn, "
            UPDATE audit_settings
            SET
                category_1='$description_val',
                category_2='$unit_val',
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