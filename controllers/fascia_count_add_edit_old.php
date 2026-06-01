<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

$mode = $_POST['mode'] ?? '';
// function parse_date()
// {

// }

//////////////////////////////////////////////////////
// FUNCTION TO UPDATE FASCIA COUNT CATEGORY STATUS
//////////////////////////////////////////////////////
function update_fascia_count_category_status($conn, $audit_category_status_id, $fascia_count_id) {
    // Get completed items count (where actual_fascia is filled)
    $completed_query = mysqli_query($conn, "
        SELECT COUNT(*) as completed_items
        FROM fascia_count_details 
        WHERE fascia_count_id = '$fascia_count_id' 
        AND actual_fascia IS NOT NULL 
        AND actual_fascia > 0
    ");
    $completed_data = mysqli_fetch_assoc($completed_query);
    $completed_items = (int) $completed_data['completed_items'];
    
    // Get total items from audit_settings
    $total_q_query = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM audit_settings 
        WHERE status='1' AND category='fascia_count'
    ");
    $total_q_data = mysqli_fetch_assoc($total_q_query);
    $total_items = (int) $total_q_data['total'];
    
    // Calculate progress percentage
    $progress_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    
    // Calculate category score based on marks
    $score_query = mysqli_query($conn, "
        SELECT SUM(max_marks) as total_max, SUM(obtained_marks) as total_obtained
        FROM fascia_count_details 
        WHERE fascia_count_id = '$fascia_count_id'
    ");
    $score_data = mysqli_fetch_assoc($score_query);
    $total_max = (float) $score_data['total_max'];
    $total_obtained = (float) $score_data['total_obtained'];
    $category_score = ($total_max > 0) ? round(($total_obtained / $total_max) * 100, 2) : 0;
    
    // Determine status
    $category_status = 'In Progress';
    if ($completed_items == $total_items && $total_items > 0) {
        $category_status = 'Completed';
    }
    
    // Update audit_category_status
    mysqli_query($conn, "
        UPDATE audit_category_status 
        SET completed_questions = '$completed_items',
            total_questions = '$total_items',
            category_score = '$category_score',
            progress_percentage = '$progress_percentage',
            status = '$category_status',
            last_updated = NOW()
        WHERE id = '$audit_category_status_id'
    ");
    
    return [
        'completed' => $completed_items, 
        'total' => $total_items, 
        'percentage' => $progress_percentage,
        'score' => $category_score
    ];
}


// ===============Below Function already Declared=========================================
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
    
//     $total_categories = 0;
//     $completed_categories = 0;
//     $in_progress_categories = 0;
//     $pending_categories = 0;
//     $total_progress = 0;
//     $total_score = 0;
    
//     while ($cat = mysqli_fetch_assoc($categories_query)) {
//         $total_categories++;
//         $total_progress += $cat['progress_percentage'];
//         $total_score += $cat['category_score'];
        
//         if ($cat['status'] == 'Completed') {
//             $completed_categories++;
//         } elseif ($cat['status'] == 'In Progress') {
//             $in_progress_categories++;
//         } else {
//             $pending_categories++;
//         }
//     }
    
//     $overall_progress = ($total_categories > 0) ? round($total_progress / $total_categories, 2) : 0;
//     $overall_score = ($total_categories > 0) ? round($total_score / $total_categories, 2) : 0;
    
//     $master_status = 'Pending';
//     if ($completed_categories == $total_categories && $total_categories > 0) {
//         $master_status = 'Completed';
//     } elseif ($completed_categories > 0 || $in_progress_categories > 0) {
//         $master_status = 'In Progress';
//     }
    
//     mysqli_query($conn, "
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
//     ");
    
//     return [
//         'total_categories' => $total_categories,
//         'completed_categories' => $completed_categories,
//         'overall_progress' => $overall_progress,
//         'master_status' => $master_status
//     ];
// }

//////////////////////////////////////////////////////
// SAVE DRAFT OR SUBMIT CATEGORY
//////////////////////////////////////////////////////

if ($mode === 'save_draft' || $mode === 'submit_category') {
    $fascia_count_id = (int) ($_POST['fascia_count_id'] ?? 0);
    $audit_date = parse_date($_POST['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
    $store_id = (int) ($_POST['store_id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;
    
    // Update fascia_count master
    $update_master = mysqli_query($conn, "
        UPDATE fascia_count 
        SET audit_date = '$audit_date',
            auditor_id = '$auditor_id',
            store_id = '$store_id',
            status = '$status'
        WHERE id = '$fascia_count_id'
    ");
    
    if (!$update_master) {
        $_SESSION['error_msg'] = "Failed to update fascia count: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    // Get form data
    $division_groups = $_POST['division_group'] ?? [];
    $divisions = $_POST['division'] ?? [];
    $plan_fascia = $_POST['plan_fascia'] ?? [];
    $actual_fascia = $_POST['actual_fascia'] ?? [];
    $variance_percent = $_POST['variance_percent'] ?? [];
    $max_marks = $_POST['max_marks'] ?? [];
    $marks = $_POST['marks'] ?? [];
    
    // Delete existing details
    mysqli_query($conn, "DELETE FROM fascia_count_details WHERE fascia_count_id = '$fascia_count_id'");
    
    foreach ($division_groups as $index => $division_group) {
        $division_group = sanitize_input($conn, $division_group);
        $division = sanitize_input($conn, $divisions[$index] ?? '');
        $plan = (float) ($plan_fascia[$index] ?? 0);
        $actual = (float) ($actual_fascia[$index] ?? 0);
        $variance = (float) ($variance_percent[$index] ?? 0);
        $max = (float) ($max_marks[$index] ?? 10);
        $obtained = (float) ($marks[$index] ?? 0);
        
        mysqli_query($conn, "
            INSERT INTO fascia_count_details 
            (fascia_count_id, division_group, division_name, plan_fascia, actual_fascia, 
             variance_percent, max_marks, obtained_marks, status)
            VALUES 
            ('$fascia_count_id', '$division_group', '$division', '$plan', '$actual', 
             '$variance', '$max', '$obtained', '$status')
        ");
    }
    
    // Update audit_category_status with proper counts
    $category_update = update_fascia_count_category_status($conn, $audit_category_status_id, $fascia_count_id);
    
    // Update audit_master
    $master_update = update_audit_master($conn, $audit_master_id);
    
    if ($mode === 'submit_category') {
        // Check if all items are completed for this category
        $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT status FROM audit_category_status WHERE id = '$audit_category_status_id'
        "));
        
        if ($category_check['status'] == 'Completed') {
            $_SESSION['success_msg'] = "Fascia Count submitted successfully! Score: " . $category_update['score'] . "%";
        } else {
            $_SESSION['warning_msg'] = "Fascia Count saved but not all items are completed. Please complete all items to submit.";
            header('Location: ../views/fascia_count_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);
            exit;
        }
        
        header('Location: ../views/audit_view.php?id=' . $audit_master_id);
        exit;
    }
    
    // Save draft
    $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " items completed)";
    header('Location: ../views/fascia_count_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id . '&fascia_count_id=' . $fascia_count_id);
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
    mysqli_query($conn, "DELETE FROM fascia_count_details WHERE fascia_count_id = '$id'");
    
    // Delete main record
    mysqli_query($conn, "DELETE FROM fascia_count WHERE id = '$id'");
    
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
    $division_groups = $_POST['division_group'] ?? [];
    $divisions = $_POST['division'] ?? [];
    $sequences = $_POST['sequence'] ?? [];
    
    for ($i = 0; $i < count($division_groups); $i++) {
        $id = (int) ($ids[$i] ?? 0);
        $group = sanitize_input($conn, $division_groups[$i]);
        $div = sanitize_input($conn, $divisions[$i]);
        $seq = (int) ($sequences[$i] ?? 0);
        
        if ($id == 0) {
            mysqli_query($conn, "
                INSERT INTO audit_settings
                (category, category_1, category_2, sequence_no, status)
                VALUES
                ('fascia_count', '$group', '$div', '$seq', '1')
            ");
        } else {
            mysqli_query($conn, "
                UPDATE audit_settings
                SET category_1 = '$group', category_2 = '$div', sequence_no = '$seq'
                WHERE id = '$id'
            ");
        }
    }
    
    $_SESSION['success_msg'] = "Settings saved successfully!";
    header('Location: ../views/fascia_count_setting.php');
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