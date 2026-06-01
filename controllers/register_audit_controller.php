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
// FUNCTION TO UPDATE REGISTER AUDIT CATEGORY STATUS
//////////////////////////////////////////////////////
function update_register_audit_category_status($conn, $audit_category_status_id, $register_audit_id) {
    // Get completed items count (where maintained is selected)
    $completed_query = mysqli_query($conn, "
        SELECT COUNT(*) as completed_items
        FROM register_audit_details 
        WHERE register_audit_id = '$register_audit_id' 
        AND maintained IS NOT NULL 
        AND maintained != ''
    ");
    $completed_data = mysqli_fetch_assoc($completed_query);
    $completed_items = (int) $completed_data['completed_items'];
    
    // Get total items from audit_settings
    $total_q_query = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM audit_settings 
        WHERE status='1' AND category='audit_register'
    ");
    $total_q_data = mysqli_fetch_assoc($total_q_query);
    $total_items = (int) $total_q_data['total'];
    
    // Calculate progress percentage
    $progress_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    
    // Calculate category score (percentage of maintained items that are 'Yes')
    $score_query = mysqli_query($conn, "
        SELECT 
            SUM(CASE WHEN maintained = 'Yes' THEN 1 ELSE 0 END) as maintained_count,
            COUNT(*) as total_count
        FROM register_audit_details 
        WHERE register_audit_id = '$register_audit_id'
        AND maintained IS NOT NULL 
        AND maintained != ''
    ");
    $score_data = mysqli_fetch_assoc($score_query);
    $maintained_count = (int) $score_data['maintained_count'];
    $total_count = (int) $score_data['total_count'];
    $category_score = ($total_count > 0) ? round(($maintained_count / $total_count) * 100, 2) : 0;
    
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
        'maintained_count' => $maintained_count
    ];
}

//////////////////////////////////////////////////////
// FUNCTION TO UPDATE AUDIT MASTER
//////////////////////////////////////////////////////
// function update_audit_master($conn, $audit_master_id) {
//     // Get all category statuses for this audit
//     $categories_query = mysqli_query($conn, "
//         SELECT 
//             status,
//             progress_percentage,
//             category_score
//         FROM audit_category_status
//         WHERE audit_master_id = '$audit_master_id'
//     ");
    
//     if (!$categories_query) {
//         error_log("Failed to fetch categories: " . mysqli_error($conn));
//         return false;
//     }
    
//     $total_categories = 0;
//     $completed_categories = 0;
//     $in_progress_categories = 0;
//     $pending_categories = 0;
//     $total_progress = 0;
    
//     while ($cat = mysqli_fetch_assoc($categories_query)) {
//         $total_categories++;
//         $total_progress += (float) $cat['progress_percentage'];
        
//         if ($cat['status'] == 'Completed') {
//             $completed_categories++;
//         } elseif ($cat['status'] == 'In Progress') {
//             $in_progress_categories++;
//         } else {
//             $pending_categories++;
//         }
//     }
    
//     $overall_progress = ($total_categories > 0) ? round($total_progress / $total_categories, 2) : 0;
    
//     $master_status = 'Pending';
//     if ($completed_categories == $total_categories && $total_categories > 0) {
//         $master_status = 'Completed';
//     } elseif ($completed_categories > 0 || $in_progress_categories > 0) {
//         $master_status = 'In Progress';
//     }
    
//     // Update audit_master with only existing columns
//     $update_query = "
//         UPDATE audit_master 
//         SET 
//             total_categories = '$total_categories',
//             completed_categories = '$completed_categories',
//             in_progress_categories = '$in_progress_categories',
//             pending_categories = '$pending_categories',
//             progress_percentage = '$overall_progress',
//             status = '$master_status',
//             updated_on = NOW()
//         WHERE id = '$audit_master_id'
//     ";
    
//     if (!mysqli_query($conn, $update_query)) {
//         error_log("Failed to update audit master: " . mysqli_error($conn));
//         return false;
//     }
    
//     return [
//         'total_categories' => $total_categories,
//         'completed_categories' => $completed_categories,
//         'in_progress_categories' => $in_progress_categories,
//         'pending_categories' => $pending_categories,
//         'overall_progress' => $overall_progress,
//         'master_status' => $master_status
//     ];
// }

//////////////////////////////////////////////////////
// SAVE DRAFT OR SUBMIT CATEGORY
//////////////////////////////////////////////////////
if ($mode === 'save_draft' || $mode === 'submit_category') {
    
    $register_audit_id = (int) ($_POST['register_audit_id'] ?? 0);
    $audit_date = parse_date($_POST['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
    $store_id = (int) ($_POST['store_id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;
    
    // Update register_audit master
    $update_master = mysqli_query($conn, "
        UPDATE register_audit 
        SET audit_date = '$audit_date',
            auditor_id = '$auditor_id',
            store_id = '$store_id',
            status = '$status'
        WHERE id = '$register_audit_id'
    ");
    
    if (!$update_master) {
        $_SESSION['error_msg'] = "Failed to update register audit: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    // Get form data
    $register_reports = $_POST['register_report'] ?? [];
    $maintained_array = $_POST['maintained'] ?? [];
    $reason_array = $_POST['reason'] ?? [];
    $setting_ids = $_POST['setting_id'] ?? [];
    
    // Delete existing details
    mysqli_query($conn, "DELETE FROM register_audit_details WHERE register_audit_id = '$register_audit_id'");
    
    // Validation for submit mode
    if ($mode === 'submit_category') {
        $isValid = true;
        foreach ($maintained_array as $index => $maintained) {
            if (empty($maintained)) {
                $isValid = false;
                break;
            }
            if ($maintained == 'No') {
                $reason = $reason_array[$index] ?? '';
                if (empty(trim($reason))) {
                    $isValid = false;
                    break;
                }
            }
        }
        
        if (!$isValid) {
            $_SESSION['error_msg'] = "Please fill all required fields. Reason is mandatory when 'No' is selected.";
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }
    
    foreach ($register_reports as $index => $register_report) {
        $register_report = sanitize_input($conn, $register_report);
        $maintained = sanitize_input($conn, $maintained_array[$index] ?? '');
        $reason = sanitize_input($conn, $reason_array[$index] ?? '');
        $setting_id = (int) ($setting_ids[$index] ?? 0);
        
        // Skip if maintained is empty (for draft mode)
        if (empty($maintained) && $mode === 'save_draft') {
            continue;
        }
        
        // For submit mode with 'No', ensure reason is provided
        if ($maintained == 'No' && empty($reason)) {
            continue;
        }
        
        $insert_query = "
            INSERT INTO register_audit_details 
            (register_audit_id, question_id, register_report, maintained, non_maintenance_reason, status)
            VALUES 
            ('$register_audit_id', '$setting_id', '$register_report', '$maintained', '$reason', '$status')
        ";
        
        if (!mysqli_query($conn, $insert_query)) {
            error_log("Failed to insert detail: " . mysqli_error($conn));
        }
    }
    
    // Update audit_category_status with proper counts
    $category_update = update_register_audit_category_status($conn, $audit_category_status_id, $register_audit_id);
    
    // Update audit_master
    $master_update = update_audit_master($conn, $audit_master_id);
    
    if ($mode === 'submit_category') {
        // Check if all items are completed for this category
        $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT status FROM audit_category_status WHERE id = '$audit_category_status_id'
        "));
        
        if ($category_check && $category_check['status'] == 'Completed') {
            $_SESSION['success_msg'] = "Register Audit submitted successfully! Compliance Score: " . $category_update['score'] . "%";
        } else {
            $_SESSION['warning_msg'] = "Register Audit saved but not all items are completed. Please complete all items to submit.";
            header('Location: ../views/audit_view.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
            exit;
        }
        
        header('Location: ../views/audit_view.php?id=' . $audit_master_id);
        exit;
    }
    
    // Save draft
    $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " items completed)";
    header('Location: ../views/register_audit_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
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
    mysqli_query($conn, "DELETE FROM register_audit_details WHERE register_audit_id = '$id'");
    
    // Delete main record
    mysqli_query($conn, "DELETE FROM register_audit WHERE id = '$id'");
    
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
    $register_reports = $_POST['register_report'] ?? [];
    $types = $_POST['type'] ?? [];
    $info_classifications = $_POST['information_classification'] ?? [];
    $responsibles = $_POST['responsible'] ?? [];
    $reference_sops = $_POST['reference_sop'] ?? [];
    $remarks = $_POST['remarks'] ?? [];
    $replenishments = $_POST['replenishment'] ?? [];
    $sequences = $_POST['sequence_no'] ?? [];
    
    for ($i = 0; $i < count($register_reports); $i++) {
        $id = (int) ($ids[$i] ?? 0);
        $register_report = sanitize_input($conn, $register_reports[$i] ?? '');
        $type = sanitize_input($conn, $types[$i] ?? '');
        $info_classification = sanitize_input($conn, $info_classifications[$i] ?? '');
        $responsible = sanitize_input($conn, $responsibles[$i] ?? '');
        $reference_sop = sanitize_input($conn, $reference_sops[$i] ?? '');
        $remark = sanitize_input($conn, $remarks[$i] ?? '');
        $replenishment = sanitize_input($conn, $replenishments[$i] ?? '');
        $seq = (int) ($sequences[$i] ?? 0);
        
        if ($id == 0) {
            mysqli_query($conn, "
                INSERT INTO audit_settings
                (category, category_1, category_2, category_3, category_4, category_5, category_6, category_7, sequence_no, status)
                VALUES
                ('audit_register', '$register_report', '$type', '$info_classification', '$responsible', '$reference_sop', '$remark', '$replenishment', '$seq', '1')
            ");
        } else {
            mysqli_query($conn, "
                UPDATE audit_settings
                SET 
                    category_1 = '$register_report',
                    category_2 = '$type',
                    category_3 = '$info_classification',
                    category_4 = '$responsible',
                    category_5 = '$reference_sop',
                    category_6 = '$remark',
                    category_7 = '$replenishment',
                    sequence_no = '$seq'
                WHERE id = '$id'
            ");
        }
    }
    
    $_SESSION['success_msg'] = "Settings saved successfully!";
    header('Location: ../views/register_audit_setting.php');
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
// DEFAULT: INVALID REQUEST
//////////////////////////////////////////////////////
$_SESSION['error_msg'] = "Invalid request";
header('Location: ../views/dashboard.php');
exit;
?>