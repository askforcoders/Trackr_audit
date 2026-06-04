<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

$mode = $_POST['mode'] ?? '';

//////////////////////////////////////////////////////
// FUNCTION TO UPDATE POWER FACTOR CATEGORY STATUS
//////////////////////////////////////////////////////
function update_power_factor_category_status($conn, $audit_category_status_id, $power_factor_id)
{
    // Get completed items count (where value is filled for non-readonly fields)
    $completed_query = mysqli_query($conn, "
        SELECT COUNT(*) as completed_items
        FROM power_factor_ratio_details pfd
        LEFT JOIN audit_settings ast ON ast.category_1 = pfd.description
        WHERE pfd.power_factor_id = '$power_factor_id' 
        AND pfd.value IS NOT NULL 
        AND pfd.value != ''
        AND pfd.value != 0
        AND ast.category = 'power_factor_ratio'
        AND (
            ast.category_1 != 'B (Kvarh)' AND
            ast.category_1 != 'A (Kwh)' AND
            ast.category_1 != 'Power Factor ratio (A/B)' AND
            ast.category_1 != 'Energy Lost (B-A)' AND
            ast.category_1 != 'PF Loss - Amount (in Rs.)'
        )
    ");
    $completed_data = mysqli_fetch_assoc($completed_query);
    $completed_items = (int) $completed_data['completed_items'];

    // Get total input items from audit_settings (excluding calculated fields)
    $total_q_query = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM audit_settings 
        WHERE status='1' AND category='power_factor_ratio'
        AND category_1 NOT IN ('B (Kvarh)', 'A (Kwh)', 'Power Factor ratio (A/B)', 'Energy Lost (B-A)', 'PF Loss - Amount (in Rs.)')
    ");
    $total_q_data = mysqli_fetch_assoc($total_q_query);
    $total_items = (int) $total_q_data['total'];

    // Calculate progress percentage
    $progress_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    // Calculate category score (based on PF Loss Amount or default)
    $score_query = mysqli_query($conn, "
        SELECT value 
        FROM power_factor_ratio_details 
        WHERE power_factor_id = '$power_factor_id' 
        AND description = 'PF Loss - Amount (in Rs.)'
    ");

    $score_data = mysqli_fetch_assoc($score_query);
    $pf_loss_amount = (float) ($score_data['value'] ?? 0);

    // Score calculation: Lower PF loss is better
    // Max score 100 for loss <= 1000, decreases as loss increases
    
    $category_score = 100;
    if ($pf_loss_amount > 1000) {
        $category_score = max(0, 100 - (($pf_loss_amount - 1000) / 100));
    }
    $category_score = round($category_score, 2);

    // Determine status
    $category_status = 'In Progress';
    if ($completed_items == $total_items && $total_items > 0) {
        $category_status = 'Completed';
    }

    // Update audit_category_status
    $update_query = "
        UPDATE audit_category_status 
        SET completed_questions = '$completed_items',
            total_questions = '$total_items',
            category_score = '$category_score',
            progress_percentage = '$progress_percentage',
            status = '$category_status',
            last_updated = NOW()
        WHERE id = '$audit_category_status_id'
    ";

    if (!mysqli_query($conn, $update_query)) {
        error_log("Failed to update category status: " . mysqli_error($conn));
    }

    return [
        'completed' => $completed_items,
        'total' => $total_items,
        'percentage' => $progress_percentage,
        'score' => $category_score,
        'pf_loss' => $pf_loss_amount
    ];
}

//////////////////////////////////////////////////////
// FUNCTION TO UPDATE AUDIT MASTER
//////////////////////////////////////////////////////
function update_audit_master($conn, $audit_master_id)
{
    // Get all category statuses for this audit
    $categories_query = mysqli_query($conn, "
        SELECT 
            status,
            progress_percentage,
            category_score
        FROM audit_category_status
        WHERE audit_master_id = '$audit_master_id'
    ");

    if (!$categories_query) {
        error_log("Failed to fetch categories: " . mysqli_error($conn));
        return false;
    }

    $total_categories = 0;
    $completed_categories = 0;
    $in_progress_categories = 0;
    $pending_categories = 0;
    $total_progress = 0;
    $total_score = 0;

    while ($cat = mysqli_fetch_assoc($categories_query)) {
        $total_categories++;
        $total_progress += (float) $cat['progress_percentage'];
        $total_score += (float) $cat['category_score'];

        if ($cat['status'] == 'Completed') {
            $completed_categories++;
        } elseif ($cat['status'] == 'In Progress') {
            $in_progress_categories++;
        } else {
            $pending_categories++;
        }
    }

    $overall_progress = ($total_categories > 0) ? round($total_progress / $total_categories, 2) : 0;
    $overall_score = ($total_categories > 0) ? round($total_score / $total_categories, 2) : 0;

    $master_status = 'Pending';
    if ($completed_categories == $total_categories && $total_categories > 0) {
        $master_status = 'Completed';
    } elseif ($completed_categories > 0 || $in_progress_categories > 0) {
        $master_status = 'In Progress';
    }

    // Update audit_master
    $update_query = "
        UPDATE audit_master 
        SET 
            total_categories = '$total_categories',
            completed_categories = '$completed_categories',
            in_progress_categories = '$in_progress_categories',
            pending_categories = '$pending_categories',
            progress_percentage = '$overall_progress',
            status = '$master_status',
            updated_on = NOW()
        WHERE id = '$audit_master_id'
    ";

    if (!mysqli_query($conn, $update_query)) {
        error_log("Failed to update audit master: " . mysqli_error($conn));
        return false;
    }

    return [
        'total_categories' => $total_categories,
        'completed_categories' => $completed_categories,
        'overall_progress' => $overall_progress,
        'master_status' => $master_status
    ];
}

//////////////////////////////////////////////////////
// SAVE DRAFT OR SUBMIT CATEGORY
//////////////////////////////////////////////////////
if ($mode === 'save_draft' || $mode === 'submit_category') {

    $power_factor_id = (int) ($_POST['power_factor_id'] ?? 0);
    $audit_date = parse_date($_POST['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
    $store_id = (int) ($_POST['store_id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;
    
    // Update power_factor_ratio master
    $update_master = mysqli_query($conn, "
        UPDATE power_factor_ratio 
        SET audit_date = '$audit_date',
            auditor_id = '$auditor_id',
            store_id = '$store_id',
            status = '$status'
        WHERE id = '$power_factor_id'
    ");

    if (!$update_master) {
        $_SESSION['error_msg'] = "Failed to update power factor ratio: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    // Get form data
    $descriptions = $_POST['description'] ?? [];
    $unit_measurements = $_POST['unit_measurement'] ?? [];
    $values = $_POST['value'] ?? [];
    $setting_ids = $_POST['setting_id'] ?? [];

    // Delete existing details
    mysqli_query($conn, "DELETE FROM power_factor_ratio_details WHERE power_factor_id = '$power_factor_id'");
    // Calculate all values first to ensure calculated fields are saved
    $calculated_values = [];

    // Get input values
    $capacitor_kvar = 0;
    $capacitor_running_hours = 0;
    $per_unit_rate = 0;
    $target_pf = 0;
    $recorded_pf = 0;

    foreach ($descriptions as $index => $description) {
        $value = (float) ($values[$index] ?? 0);
        switch ($description) {
            case 'Capacitor Kvar':
                $capacitor_kvar = $value;
                break;
            case 'Capacitor Running Hours':
                $capacitor_running_hours = $value;
                break;
            case 'Per Unit Rate (in Rs.)':
                $per_unit_rate = $value;
                break;
            case 'Target PF':
                $target_pf = $value;
                break;
            case 'Recorded PF':
                $recorded_pf = $value;
                break;
        }
    }

    // Calculate derived values
    $b_value = $capacitor_kvar * $capacitor_running_hours;
    $a_value = ($target_pf > 0) ? $b_value * (1 - ($recorded_pf / $target_pf)) : 0;
    $pf_ratio = ($b_value > 0) ? ($a_value / $b_value) * 100 : 0;
    $energy_lost = $b_value - $a_value;
    $pf_loss_amount = $energy_lost * $per_unit_rate;

    // Store calculated values
    $calculated_values['B (Kvarh)'] = $b_value;
    $calculated_values['A (Kwh)'] = $a_value;
    $calculated_values['Power Factor ratio (A/B)'] = $pf_ratio;
    $calculated_values['Energy Lost (B-A)'] = $energy_lost;
    $calculated_values['PF Loss - Amount (in Rs.)'] = $pf_loss_amount;

    // Validation for submit mode (only for input fields, not calculated)
    if ($mode === 'submit_category') {
        $isValid = true;
        $required_fields = ['Capacitor Kvar', 'Capacitor Running Hours', 'Per Unit Rate (in Rs.)', 'Target PF', 'Recorded PF'];

        foreach ($descriptions as $index => $description) {
            if (in_array($description, $required_fields)) {
                $value = (float) ($values[$index] ?? 0);
                if ($value <= 0) {
                    $isValid = false;
                    break;
                }
            }
        }

        if (!$isValid) {
            $_SESSION['error_msg'] = "Please fill all required fields with valid values.";
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }

    // Insert all details (input + calculated)
    foreach ($descriptions as $index => $description) {
        $description = sanitize_input($conn, $description);
        $unit = sanitize_input($conn, $unit_measurements[$index] ?? '');
        $setting_id = (int) ($setting_ids[$index] ?? 0);

        // Use calculated value if this is a calculated field, otherwise use input value
        if (isset($calculated_values[$description])) {
            $value = $calculated_values[$description];
        } else {
            $value = (float) ($values[$index] ?? 0);
        }

        $insert_query = "
            INSERT INTO power_factor_ratio_details 
            (power_factor_id, setting_id, description, unit_measurement, value, status)
            VALUES 
            ('$power_factor_id', '$setting_id', '$description', '$unit', '$value', '$status')
        ";

        if (!mysqli_query($conn, $insert_query)) {
            error_log("Failed to insert detail: " . mysqli_error($conn));
        }
    }

    // Update audit_category_status with proper counts
    $category_update = update_power_factor_category_status($conn, $audit_category_status_id, $power_factor_id);

    // Update audit_master
    $master_update = update_audit_master($conn, $audit_master_id);

    if ($mode === 'submit_category') {
        // Check if all items are completed for this category
        $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT status FROM audit_category_status WHERE id = '$audit_category_status_id'
        "));

        if ($category_check && $category_check['status'] == 'Completed') {
            $_SESSION['success_msg'] = "Power Factor Ratio submitted successfully! Score: " . $category_update['score'] . "%";
        } else {
            $_SESSION['warning_msg'] = "Power Factor Ratio saved but not all items are completed. Please complete all items to submit.";
            header('Location: ../views/power_factor_ratio.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
            exit;
        }

        header('Location: ../views/audit_view.php?id=' . $audit_master_id);
        exit;
    }

    // Save draft
    $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " items completed)";
    header('Location: ../views/power_factor_ratio.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
    exit;
}

//////////////////////////////////////////////////////
// DELETE AUDIT
//////////////////////////////////////////////////////
if ($mode === 'delete_audit') {
    $id = (int) ($_POST['id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);

    // Delete details first
    mysqli_query($conn, "DELETE FROM power_factor_ratio_details WHERE power_factor_id = '$id'");

    // Delete main record
    mysqli_query($conn, "DELETE FROM power_factor_ratio WHERE id = '$id'");

    // Reset audit category status
    if ($audit_category_status_id > 0) {
        mysqli_query($conn, "
            UPDATE audit_category_status
            SET
                status = 'Pending',
                completed_questions = 0,
                progress_percentage = 0,
                category_score = 0,
                started_on = NULL,
                submitted_on = NULL,
                last_updated = NOW()
            WHERE id = '$audit_category_status_id'
        ");

        if ($audit_master_id > 0) {
            update_audit_master($conn, $audit_master_id);
        }
    }

    $_SESSION['success_msg'] = "Draft deleted successfully!";
    header('Location: ../views/audit_view.php?id=' . $audit_master_id);
    exit;
}

//////////////////////////////////////////////////////
// SAVE SETTINGS
//////////////////////////////////////////////////////
if ($mode === 'save_settings') {
    $ids = $_POST['id'] ?? [];
    $descriptions = $_POST['description'] ?? [];
    $units = $_POST['unit_measurement'] ?? [];
    $sequences = $_POST['sequence_no'] ?? [];

    for ($i = 0; $i < count($descriptions); $i++) {
        $id = (int) ($ids[$i] ?? 0);
        $description = sanitize_input($conn, $descriptions[$i] ?? '');
        $unit = sanitize_input($conn, $units[$i] ?? '');
        $seq = (int) ($sequences[$i] ?? 0);

        if ($id == 0) {
            mysqli_query($conn, "
                INSERT INTO audit_settings
                (category, category_1, category_2, sequence_no, status)
                VALUES
                ('power_factor_ratio', '$description', '$unit', '$seq', '1')
            ");
        } else {
            mysqli_query($conn, "
                UPDATE audit_settings
                SET 
                    category_1 = '$description',
                    category_2 = '$unit',
                    sequence_no = '$seq'
                WHERE id = '$id'
            ");
        }
    }

    $_SESSION['success_msg'] = "Settings saved successfully!";
    header('Location: ../views/power_factor_ratio_setting.php');
    exit;
}

//////////////////////////////////////////////////////
// DELETE SETTINGS ROW
//////////////////////////////////////////////////////
if ($mode === 'delete_row') {
    $id = (int) ($_POST['id'] ?? 0);
    mysqli_query($conn, "DELETE FROM audit_settings WHERE id = '$id'");
    echo 1;
    exit;
}

//////////////////////////////////////////////////////
// UPDATE SINGLE RECORD (for edit modal)
//////////////////////////////////////////////////////
if ($mode === 'update_data') {
    $detail_id = (int) ($_POST['edit_detail_id'] ?? 0);
    $audit_date = parse_date($_POST['edit_audit_date'] ?? '');
    $store_id = (int) ($_POST['edit_store_id'] ?? 0);
    $description = sanitize_input($conn, $_POST['edit_description'] ?? '');
    $value = (float) ($_POST['edit_value'] ?? 0);

    // Get power_factor_id from detail
    $result = mysqli_query($conn, "SELECT power_factor_id FROM power_factor_ratio_details WHERE id = '$detail_id'");
    if ($row = mysqli_fetch_assoc($result)) {
        $power_factor_id = $row['power_factor_id'];
    } else {
        echo 0;
        exit;
    }

    // Update main table
    mysqli_query($conn, "
        UPDATE power_factor_ratio 
        SET audit_date = '$audit_date', 
            store_id = '$store_id' 
        WHERE id = '$power_factor_id'
    ");

    // Update detail
    mysqli_query($conn, "
        UPDATE power_factor_ratio_details 
        SET value = '$value'
        WHERE id = '$detail_id' AND power_factor_id = '$power_factor_id'
    ");

    // Recalculate all values if the updated field is an input field
    $input_fields = ['Capacitor Kvar', 'Capacitor Running Hours', 'Per Unit Rate (in Rs.)', 'Target PF', 'Recorded PF'];
    if (in_array($description, $input_fields)) {
        // Get all values
        $details_query = mysqli_query($conn, "
            SELECT description, value 
            FROM power_factor_ratio_details 
            WHERE power_factor_id = '$power_factor_id'
        ");

        $values = [];
        while ($det = mysqli_fetch_assoc($details_query)) {
            $values[$det['description']] = (float) $det['value'];
        }

        $capacitor_kvar = $values['Capacitor Kvar'] ?? 0;
        $capacitor_running_hours = $values['Capacitor Running Hours'] ?? 0;
        $per_unit_rate = $values['Per Unit Rate (in Rs.)'] ?? 0;
        $target_pf = $values['Target PF'] ?? 0;
        $recorded_pf = $values['Recorded PF'] ?? 0;

        // Calculate derived values
        $b_value = $capacitor_kvar * $capacitor_running_hours;
        $a_value = ($target_pf > 0) ? $b_value * (1 - ($recorded_pf / $target_pf)) : 0;
        $pf_ratio = ($b_value > 0) ? ($a_value / $b_value) * 100 : 0;
        $energy_lost = $b_value - $a_value;
        $pf_loss_amount = $energy_lost * $per_unit_rate;

        // Update calculated fields
        $calculated_updates = [
            'B (Kvarh)' => $b_value,
            'A (Kwh)' => $a_value,
            'Power Factor ratio (A/B)' => $pf_ratio,
            'Energy Lost (B-A)' => $energy_lost,
            'PF Loss - Amount (in Rs.)' => $pf_loss_amount
        ];

        foreach ($calculated_updates as $calc_desc => $calc_value) {
            mysqli_query($conn, "
                UPDATE power_factor_ratio_details 
                SET value = '$calc_value'
                WHERE power_factor_id = '$power_factor_id' AND description = '$calc_desc'
            ");
        }
    }

    echo 1;
    exit;
}

//////////////////////////////////////////////////////
// DEFAULT: INVALID REQUEST
//////////////////////////////////////////////////////
$_SESSION['error_msg'] = "Invalid request";
header('Location: ../views/dashboard.php');
exit;
?>