<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

$mode = $_POST['mode'] ?? '';


function update_physical_count_category_status($conn, $audit_category_status_id, $physical_count_id) {
    // Get completed items count
    $completed_query = mysqli_query($conn, "
        SELECT COUNT(*) as completed_items
        FROM physical_count_details 
        WHERE physical_count_id = '$physical_count_id' 
        AND physical_qty IS NOT NULL 
        AND physical_qty > 0
    ");
    $completed_data = mysqli_fetch_assoc($completed_query);
    $completed_items = (int) $completed_data['completed_items'];
    
    // Get total items from audit_settings
    $total_q_query = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM audit_settings 
        WHERE status='1' AND category='Physical_count'
    ");
    $total_q_data = mysqli_fetch_assoc($total_q_query);
    $total_items = (int) $total_q_data['total'];
    
    // Calculate progress percentage
    $progress_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    
    // Determine status
    $category_status = 'In Progress';
    if ($completed_items == $total_items && $total_items > 0) {
        $category_status = 'Completed';
    }
    
    // Calculate category score
    $category_score = ($total_items > 0) ? round(($completed_items / $total_items) * 100, 2) : 0;
    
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
    
    return ['completed' => $completed_items, 'total' => $total_items, 'percentage' => $progress_percentage];
}



if ($mode === 'save_draft' || $mode === 'submit_category') {
    
    $physical_count_id = (int) ($_POST['physical_count_id'] ?? 0);
    $audit_date = parse_date($_POST['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
    $store_id = (int) ($_POST['store_id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;
    
    // Update physical_count master
    $update_master = mysqli_query($conn, "
        UPDATE physical_count 
        SET audit_date = '$audit_date',
            auditor_id = '$auditor_id',
            store_id = '$store_id',
            status = '$status'
        WHERE id = '$physical_count_id'
    ");
    
    if (!$update_master) {
        $_SESSION['error_msg'] = "Failed to update physical count: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    // Get form data
    $divisions = $_POST['division'] ?? [];
    $sections = $_POST['section_name'] ?? [];
    $book_qtys = $_POST['book_qty'] ?? [];
    $physical_qtys = $_POST['physical_qty'] ?? [];
    $variance_qtys = $_POST['variance_qty'] ?? [];
    
    // Delete existing details
    mysqli_query($conn, "DELETE FROM physical_count_details WHERE physical_count_id = '$physical_count_id'");
    
    foreach ($divisions as $index => $division) {
        $division = sanitize_input($conn, $division);
        $section = sanitize_input($conn, $sections[$index] ?? '');
        $book_qty = (float) ($book_qtys[$index] ?? 0);
        $physical_qty = (float) ($physical_qtys[$index] ?? 0);
        $variance_qty = (float) ($variance_qtys[$index] ?? 0);
        
        mysqli_query($conn, "
            INSERT INTO physical_count_details 
            (physical_count_id, division, section_name, book_qty, physical_qty, variance_qty, status)
            VALUES 
            ('$physical_count_id', '$division', '$section', '$book_qty', '$physical_qty', '$variance_qty', '$status')
        ");
    }
    
    // Update audit_category_status with proper counts
    $category_update = update_physical_count_category_status($conn, $audit_category_status_id, $physical_count_id);
    
    // Update audit_master
    $master_update = update_audit_master($conn, $audit_master_id);
    
    // if ($mode === 'submit_category') {
    //     // Check if all items are completed for this category
    //     $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
    //         SELECT status FROM audit_category_status WHERE id = '$audit_category_status_id'
    //     "));
        
    //     if ($category_check['status'] == 'Completed') {
    //         $_SESSION['success_msg'] = "Physical Count submitted successfully!";
    //     } else {
    //         $_SESSION['warning_msg'] = "Physical Count saved but not all items are completed. Please complete all items to submit.";
    //         header('Location: ../views/physical_count.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);
    //         exit;
    //     }
        
    //     header('Location: ../views/audit_view.php?id=' . $audit_master_id);
    //     exit;
    // }
    
    // // Save draft
    // $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " items completed)";
    // header('Location: ../views/physical_count.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);
    // exit;


if ($mode === 'save_draft') {

    $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " items completed)";

    header('Location: ../views/physical_count_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);

    exit;
}


if ($mode === 'submit_category') {

    // Check category completion
    $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT status 
        FROM audit_category_status 
        WHERE id = '$audit_category_status_id'
    "));

    if ($category_check['status'] == 'Completed') {

        $_SESSION['success_msg'] = "Physical Count submitted successfully!";

        header('Location: ../views/audit_view.php?id=' . $audit_master_id);

        exit;

    } else {

        $_SESSION['warning_msg'] = "Physical Count saved but not all items are completed.";

        header('Location: ../views/physical_count_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);

        exit;
    }
}


}

$_SESSION['error_msg'] = "Invalid request";
header('Location: ../views/dashboard.php');
exit;


























// ob_start();
// include '../includes/check.php';
// include '../includes/functions.php';

// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     header('Location: ../views/dashboard.php');
//     exit;
// }

// $mode = $_POST['mode'] ?? '';

// if ($mode === 'save_draft' || $mode === 'submit_category') {
    
//     $physical_count_id = (int) ($_POST['physical_count_id'] ?? 0);
//     $audit_date = !empty($_POST['audit_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['audit_date']))) : date('Y-m-d');
//     $auditor_id = mysqli_real_escape_string($conn, $_POST['auditor_id'] ?? '');
//     $store_id = (int) ($_POST['store_id'] ?? 0);
//     $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
//     $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
//     $status = ($mode === 'save_draft') ? 3 : 1;
    
//     // Update physical_count master
//     mysqli_query($conn, "
//         UPDATE physical_count 
//         SET audit_date = '$audit_date',
//             auditor_id = '$auditor_id',
//             store_id = '$store_id',
//             status = '$status'
//         WHERE id = '$physical_count_id'
//     ");
    
//     // Get form data
//     $divisions = $_POST['division'] ?? [];
//     $sections = $_POST['section_name'] ?? [];
//     $book_qtys = $_POST['book_qty'] ?? [];
//     $physical_qtys = $_POST['physical_qty'] ?? [];
//     $variance_qtys = $_POST['variance_qty'] ?? [];
    
//     // Delete existing details
//     mysqli_query($conn, "DELETE FROM physical_count_details WHERE physical_count_id = '$physical_count_id'");
    
//     // Insert new details
//     foreach ($divisions as $index => $division) {
//         $division = mysqli_real_escape_string($conn, $division);
//         $section = mysqli_real_escape_string($conn, $sections[$index] ?? '');
//         $book_qty = (float) ($book_qtys[$index] ?? 0);
//         $physical_qty = (float) ($physical_qtys[$index] ?? 0);
//         $variance_qty = (float) ($variance_qtys[$index] ?? 0);
        
//         mysqli_query($conn, "
//             INSERT INTO physical_count_details 
//             (physical_count_id, division, section_name, book_qty, physical_qty, variance_qty, status)
//             VALUES 
//             ('$physical_count_id', '$division', '$section', '$book_qty', '$physical_qty', '$variance_qty', '$status')
//         ");
//     }
    
//     // =============================================
//     // UPDATE audit_category_status for Physical Count
//     // =============================================
    
//     // Get completed items count
//     $completed_query = mysqli_query($conn, "
//         SELECT COUNT(*) as completed_items
//         FROM physical_count_details 
//         WHERE physical_count_id = '$physical_count_id' 
//         AND physical_qty IS NOT NULL 
//         AND physical_qty > 0
//     ");
//     $completed_data = mysqli_fetch_assoc($completed_query);
//     $completed_items = (int) $completed_data['completed_items'];
    
//     // Get total items from audit_settings
//     $total_q_query = mysqli_query($conn, "
//         SELECT COUNT(*) as total 
//         FROM audit_settings 
//         WHERE status='1' AND category = 'Physical_count'
//     ");
//     $total_q_data = mysqli_fetch_assoc($total_q_query);
//     $total_items = (int) $total_q_data['total'];
    
//     // Calculate progress percentage
//     $progress_percentage = ($total_items > 0) ? round(($completed_items / $total_items) * 100) : 0;
    
//     // Determine status
//     $category_status = 'In Progress';
//     if ($completed_items == $total_items && $total_items > 0) {
//         $category_status = 'Completed';
//     }
    
//     // Calculate category score
//     $category_score = ($total_items > 0) ? round(($completed_items / $total_items) * 100, 2) : 0;
    
//     // Update audit_category_status
//     mysqli_query($conn, "
//         UPDATE audit_category_status 
//         SET completed_questions = '$completed_items',
//             total_questions = '$total_items',
//             category_score = '$category_score',
//             progress_percentage = '$progress_percentage',
//             status = '$category_status',
//             last_updated = NOW()
//         WHERE id = '$audit_category_status_id'
//     ");
    
//     // =============================================
//     // UPDATE audit_master
//     // =============================================
    
//     // Get category status counts
//     $stats_query = mysqli_query($conn, "
//         SELECT 
//             COUNT(*) as total_categories,
//             SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_categories,
//             SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress_categories,
//             SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_categories
//         FROM audit_category_status 
//         WHERE audit_id = '$audit_master_id'
//     ");
//     $stats = mysqli_fetch_assoc($stats_query);
    
//     $total_categories = (int) $stats['total_categories'];
//     $completed_categories = (int) $stats['completed_categories'];
//     $in_progress_categories = (int) $stats['in_progress_categories'];
//     $pending_categories = (int) $stats['pending_categories'];
    
//     // Calculate overall progress percentage
//     $overall_progress = ($total_categories > 0) ? round(($completed_categories / $total_categories) * 100) : 0;
    
//     // Determine master status
//     $master_status = 'Pending';
//     if ($completed_categories == $total_categories && $total_categories > 0) {
//         $master_status = 'Completed';
//     } elseif ($completed_categories > 0 || $in_progress_categories > 0) {
//         $master_status = 'In Progress';
//     }
    
//     // Update audit_master
//     mysqli_query($conn, "
//         UPDATE audit_master 
//         SET completed_categories = '$completed_categories',
//             in_progress_categories = '$in_progress_categories',
//             pending_categories = '$pending_categories',
//             progress_percentage = '$overall_progress',
//             status = '$master_status',
//             updated_on = NOW()
//         WHERE id = '$audit_master_id'
//     ");
    
//     if ($mode === 'submit_category') {
//         $_SESSION['success_msg'] = "Physical Count submitted successfully!";
//         header('Location: ../views/audit_view.php?id=' . $audit_master_id);
//         exit;
//     }
    
//     // Save draft
//     $_SESSION['success_msg'] = "Draft saved successfully! (" . $completed_items . "/" . $total_items . " items completed)";
//     header('Location: ../views/physical_count.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id . '&store_id=' . $store_id);
//     exit;
// }

// $_SESSION['error_msg'] = "Invalid request";
// header('Location: ../views/dashboard.php');
// exit;
?>