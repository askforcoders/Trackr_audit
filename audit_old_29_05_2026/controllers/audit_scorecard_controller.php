<?php

include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/dashboard.php');
    exit;
}

$mode = $_POST['mode'] ?? '';

function parse_date($value) {
    if (empty($value)) {
        return date('Y-m-d');
    }
    $value = str_replace('/', '-', trim($value));
    $ts = strtotime($value);
    if ($ts === false || $ts === -1) {
        return date('Y-m-d');
    }
    return date('Y-m-d', $ts);
}

function upload_files_for_question($question_id) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileField = 'attachments_' . $question_id;
    
    if (!isset($_FILES[$fileField]) || empty($_FILES[$fileField]['name'][0])) {
        return '';
    }

    $uploaded = [];
    foreach ($_FILES[$fileField]['name'] as $key => $name) {
        if (empty($name) || $_FILES[$fileField]['error'][$key] !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmpName = $_FILES[$fileField]['tmp_name'][$key];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        
        if (!in_array($ext, $allowed)) {
            continue;
        }

        $newName = time() . '_' . $question_id . '_' . rand(1000, 9999) . '.' . $ext;
        
        if (move_uploaded_file($tmpName, $uploadDir . $newName)) {
            $uploaded[] = $newName;
        }
    }

    return implode(',', $uploaded);
}

function update_audit_category_status($conn, $audit_category_status_id, $survey_id, $dept_id) {
    // Get answered questions count and total marks for this survey
    $answered_query = mysqli_query($conn, "
        SELECT 
            COUNT(*) as completed_questions,
            SUM(marks) as category_score
        FROM audit_scorecard_details 
        WHERE audit_scorecard_id = '$survey_id' 
        AND status IN (1, 3)
        AND observation != '' 
        AND repetitive_observation != '' 
        AND marks > 0
        AND remark != ''
    ");
    $answered_data = mysqli_fetch_assoc($answered_query);
    $completed_questions = (int) $answered_data['completed_questions'];
    $category_score = (int) $answered_data['category_score'];
    
    // Get total questions for this department
    $total_q_query = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM questions_audit 
        WHERE dept_id = '$dept_id' AND status = 1
    ");
    $total_q_data = mysqli_fetch_assoc($total_q_query);
    $total_questions = (int) $total_q_data['total'];
    
    // Calculate progress percentage
    $progress_percentage = ($total_questions > 0) ? round(($completed_questions / $total_questions) * 100) : 0;
    
    // Determine status
    $category_status = 'In Progress';
    if ($completed_questions == $total_questions && $total_questions > 0) {
        $category_status = 'Completed';
    }
    
    // Update audit_category_status
    $update = mysqli_query($conn, "
        UPDATE audit_category_status 
        SET completed_questions = '$completed_questions',
            total_questions = '$total_questions',
            category_score = '$category_score',
            progress_percentage = '$progress_percentage',
            status = '$category_status',
            last_updated = NOW()
        WHERE id = '$audit_category_status_id'
    ");
    
    return ['completed' => $completed_questions, 'total' => $total_questions, 'percentage' => $progress_percentage];
}

function update_audit_master($conn, $audit_master_id) {
    // Get category status counts
    $stats_query = mysqli_query($conn, "
        SELECT 
            COUNT(*) as total_categories,
            SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_categories,
            SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress_categories,
            SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending_categories
        FROM audit_category_status 
        WHERE audit_id = '$audit_master_id'
    ");
    $stats = mysqli_fetch_assoc($stats_query);
    
    $total_categories = (int) $stats['total_categories'];
    $completed_categories = (int) $stats['completed_categories'];
    $in_progress_categories = (int) $stats['in_progress_categories'];
    $pending_categories = (int) $stats['pending_categories'];
    
    // Calculate overall progress percentage
    $overall_progress = ($total_categories > 0) ? round(($completed_categories / $total_categories) * 100) : 0;
    
    // Determine master status
    $master_status = 'Pending';
    if ($completed_categories == $total_categories && $total_categories > 0) {
        $master_status = 'Completed';
    } elseif ($completed_categories > 0 || $in_progress_categories > 0) {
        $master_status = 'In Progress';
    }
    
    // Update audit_master
    $update = mysqli_query($conn, "
        UPDATE audit_master 
        SET completed_categories = '$completed_categories',
            in_progress_categories = '$in_progress_categories',
            pending_categories = '$pending_categories',
            progress_percentage = '$overall_progress',
            status = '$master_status',
            updated_on = NOW()
        WHERE id = '$audit_master_id'
    ");
    
    return ['completed' => $completed_categories, 'total' => $total_categories, 'percentage' => $overall_progress];
}

if ($mode === 'save_draft' || $mode === 'submit_category') {
    
    $survey_id = (int) ($_POST['survey_id'] ?? 0);
    $audit_date = parse_date($_POST['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
    $team_member_name = sanitize_input($conn, $_POST['team_member_name'] ?? '');
    $store_id = (int) ($_POST['store_id'] ?? 0);
    $dept_id = (int) ($_POST['dept_id'] ?? 0);
    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;
    
    // Update audit_scorecard
    $update_survey = mysqli_query($conn, "
        UPDATE audit_scorecard 
        SET audit_date = '$audit_date',
            auditor_id = '$auditor_id',
            team_member_name = '$team_member_name',
            store_id = '$store_id',
            status = '$status'
        WHERE id = '$survey_id'
    ");
    
    if (!$update_survey) {
        $_SESSION['error_msg'] = "Failed to update survey: " . mysqli_error($conn);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    // Get question IDs and answers
    $question_ids = $_POST['question_id'] ?? [];
    $observations = $_POST['observation'] ?? [];
    $repetitives = $_POST['repetitive_observation'] ?? [];
    $ratings = $_POST['rating_section'] ?? [];
    $ho_dependencies = $_POST['ho_dependency'] ?? [];
    $remarks = $_POST['optional_remark'] ?? [];
    
    foreach ($question_ids as $index => $question_id) {
        $question_id = (int) $question_id;
        $observation = sanitize_input($conn, $observations[$index] ?? '');
        $repetitive = sanitize_input($conn, $repetitives[$index] ?? '');
        $rating_full = sanitize_input($conn, $ratings[$index] ?? '');
        $ho_dependency = sanitize_input($conn, $ho_dependencies[$index] ?? 'No');
        $remark = sanitize_input($conn, $remarks[$index] ?? '');
        
        // Parse rating to get marks and marks_reason
        $marks = 0;
        $marks_reason = '';
        if (!empty($rating_full) && strpos($rating_full, '|') !== false) {
            $parts = explode('|', $rating_full);
            $marks_reason = sanitize_input($conn, trim($parts[0]));
            $marks = (int) trim($parts[1]);
        } else {
            $marks_reason = $rating_full;
        }
        
        // Upload files
        $file_name = upload_files_for_question($question_id);
        
        // Check if record exists
        $check_query = mysqli_query($conn, "
            SELECT id, file_name FROM audit_scorecard_details 
            WHERE audit_scorecard_id = '$survey_id' AND question_id = '$question_id'
        ");
        
        if (mysqli_num_rows($check_query) > 0) {
            // Get existing file name if no new files uploaded
            if (empty($file_name)) {
                $existing = mysqli_fetch_assoc($check_query);
                $file_name = $existing['file_name'] ?? '';
            }
            
            $update_detail = mysqli_query($conn, "
                UPDATE audit_scorecard_details 
                SET observation = '$observation',
                    repetitive_observation = '$repetitive',
                    marks = '$marks',
                    marks_reason = '$marks_reason',
                    file_name = '$file_name',
                    ho_dependency = '$ho_dependency',
                    remark = '$remark',
                    status = '$status'
                WHERE audit_scorecard_id = '$survey_id' AND question_id = '$question_id'
            ");
        } else {
            // Insert new record
            $update_detail = mysqli_query($conn, "
                INSERT INTO audit_scorecard_details 
                (audit_scorecard_id, question_id, observation, repetitive_observation, marks, marks_reason, file_name, ho_dependency, remark, status)
                VALUES 
                ('$survey_id', '$question_id', '$observation', '$repetitive', '$marks', '$marks_reason', '$file_name', '$ho_dependency', '$remark', '$status')
            ");
        }
    }
    
    // Update audit_category_status with proper counts
    $category_update = update_audit_category_status($conn, $audit_category_status_id, $survey_id, $dept_id);
    
    // Update audit_master
    $master_update = update_audit_master($conn, $audit_master_id);
    
    if ($mode === 'submit_category') {
        // Check if all questions are completed for this category
        $category_check = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT status FROM audit_category_status WHERE id = '$audit_category_status_id'
        "));
        
        if ($category_check['status'] == 'Completed') {
            $_SESSION['success_msg'] = "Category submitted successfully!";
        } else {
            $_SESSION['warning_msg'] = "Category saved but not all questions are completed. Please complete all questions to submit.";
            header('Location: ../views/audit_scorecard_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
            exit;
        }
        
        header('Location: ../views/audit_view.php?id=' . $audit_master_id);
        exit;
    }
    
    // Save draft
    $_SESSION['success_msg'] = "Draft saved successfully! (" . $category_update['completed'] . "/" . $category_update['total'] . " questions completed)";
    header('Location: ../views/audit_scorecard_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
    exit;
}

$_SESSION['error_msg'] = "Invalid request";
header('Location: ../views/dashboard.php');
exit;


























// ob_clean();
// include '../includes/check.php';
// include '../includes/functions.php';

// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     header('Location: ../views/dashboard.php');
//     exit;
// }

// $mode = $_POST['mode'] ?? '';

// function parse_date($value) {
//     if (empty($value)) {
//         return date('Y-m-d');
//     }
//     $value = str_replace('/', '-', trim($value));
//     $ts = strtotime($value);
//     if ($ts === false || $ts === -1) {
//         return date('Y-m-d');
//     }
//     return date('Y-m-d', $ts);
// }

// function upload_files_for_question($question_id) {
//     $uploadDir = '../uploads/';
//     if (!is_dir($uploadDir)) {
//         mkdir($uploadDir, 0777, true);
//     }

//     $fileField = 'attachments_' . $question_id;
    
//     if (!isset($_FILES[$fileField]) || empty($_FILES[$fileField]['name'][0])) {
//         return '';
//     }

//     $uploaded = [];
//     foreach ($_FILES[$fileField]['name'] as $key => $name) {
//         if (empty($name) || $_FILES[$fileField]['error'][$key] !== UPLOAD_ERR_OK) {
//             continue;
//         }

//         $tmpName = $_FILES[$fileField]['tmp_name'][$key];
//         $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
//         $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        
//         if (!in_array($ext, $allowed)) {
//             continue;
//         }

//         $newName = time() . '_' . $question_id . '_' . rand(1000, 9999) . '.' . $ext;
        
//         if (move_uploaded_file($tmpName, $uploadDir . $newName)) {
//             $uploaded[] = $newName;
//         }
//     }

//     return implode(',', $uploaded);
// }

// if ($mode === 'save_draft' || $mode === 'submit_category') {
    
//     $survey_id = (int) ($_POST['survey_id'] ?? 0);
//     $audit_date = parse_date($_POST['audit_date'] ?? '');
//     $auditor_id = sanitize_input($conn, $_POST['auditor_id'] ?? '');
//     $team_member_name = sanitize_input($conn, $_POST['team_member_name'] ?? '');
//     $store_id = (int) ($_POST['store_id'] ?? 0);
//     $dept_id = (int) ($_POST['dept_id'] ?? 0);
//     $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
//     $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);
//     $status = ($mode === 'save_draft') ? 3 : 1;
    
//     // Update audit_scorecard
//     $update_survey = mysqli_query($conn, "
//         UPDATE audit_scorecard 
//         SET audit_date = '$audit_date',
//             auditor_id = '$auditor_id',
//             team_member_name = '$team_member_name',
//             store_id = '$store_id',
//             status = '$status'
//         WHERE id = '$survey_id'
//     ");
    
//     if (!$update_survey) {
//         $_SESSION['error_msg'] = "Failed to update survey: " . mysqli_error($conn);
//         header('Location: ' . $_SERVER['HTTP_REFERER']);
//         exit;
//     }
    
//     // Get question IDs and answers
//     $question_ids = $_POST['question_id'] ?? [];
//     $observations = $_POST['observation'] ?? [];
//     $repetitives = $_POST['repetitive_observation'] ?? [];
//     $ratings = $_POST['rating_section'] ?? [];
//     $ho_dependencies = $_POST['ho_dependency'] ?? [];
//     $remarks = $_POST['optional_remark'] ?? [];
    
//     $saved_count = 0;
    
//     foreach ($question_ids as $index => $question_id) {
//         $question_id = (int) $question_id;
//         $observation = sanitize_input($conn, $observations[$index] ?? '');
//         $repetitive = sanitize_input($conn, $repetitives[$index] ?? '');
//         $rating_full = sanitize_input($conn, $ratings[$index] ?? '');
//         $ho_dependency = sanitize_input($conn, $ho_dependencies[$index] ?? 'No');
//         $remark = sanitize_input($conn, $remarks[$index] ?? '');
        
//         // Parse rating to get marks and marks_reason
//         $marks = 0;
//         $marks_reason = '';
//         if (!empty($rating_full) && strpos($rating_full, '|') !== false) {
//             $parts = explode('|', $rating_full);
//             $marks_reason = sanitize_input($conn, trim($parts[0]));
//             $marks = (int) trim($parts[1]);
//         } else {
//             $marks_reason = $rating_full;
//         }
        
//         // Upload files
//         $file_name = upload_files_for_question($question_id);
        
//         // Check if record exists
//         $check_query = mysqli_query($conn, "
//             SELECT id FROM audit_scorecard_details 
//             WHERE audit_scorecard_id = '$survey_id' AND question_id = '$question_id'
//         ");
        
//         if (mysqli_num_rows($check_query) > 0) {
//             // Update existing record - preserve existing files if no new files uploaded
//             if (empty($file_name)) {
//                 $existing = mysqli_fetch_assoc($check_query);
//                 $get_files = mysqli_query($conn, "SELECT file_name FROM audit_scorecard_details WHERE audit_scorecard_id = '$survey_id' AND question_id = '$question_id'");
//                 $existing_file = mysqli_fetch_assoc($get_files);
//                 $file_name = $existing_file['file_name'] ?? '';
//             }
            
//             $update_detail = mysqli_query($conn, "
//                 UPDATE audit_scorecard_details 
//                 SET observation = '$observation',
//                     repetitive_observation = '$repetitive',
//                     marks = '$marks',
//                     marks_reason = '$marks_reason',
//                     file_name = '$file_name',
//                     ho_dependency = '$ho_dependency',
//                     remark = '$remark',
//                     status = '$status'
//                 WHERE audit_scorecard_id = '$survey_id' AND question_id = '$question_id'
//             ");
//         } else {
//             // Insert new record
//             $update_detail = mysqli_query($conn, "
//                 INSERT INTO audit_scorecard_details 
//                 (audit_scorecard_id, question_id, observation, repetitive_observation, marks, marks_reason, file_name, ho_dependency, remark, status)
//                 VALUES 
//                 ('$survey_id', '$question_id', '$observation', '$repetitive', '$marks', '$marks_reason', '$file_name', '$ho_dependency', '$remark', '$status')
//             ");
//         }
        
//         if ($update_detail) {
//             $saved_count++;
//         }
//     }
    
//     if ($mode === 'submit_category') {
//         // Calculate total marks for this category
//         $marks_query = mysqli_query($conn, "
//             SELECT SUM(marks) as total_marks, COUNT(*) as total_questions
//             FROM audit_scorecard_details 
//             WHERE audit_scorecard_id = '$survey_id' AND status = 1
//         ");
//         $marks_data = mysqli_fetch_assoc($marks_query);
//         $total_marks = (int) $marks_data['total_marks'];
//         $total_answered = (int) $marks_data['total_questions'];
        
//         // Get total questions for this department
//         $total_q_query = mysqli_query($conn, "
//             SELECT COUNT(*) as total 
//             FROM questions_audit 
//             WHERE dept_id = '$dept_id' AND status = 1
//         ");
//         $total_q_data = mysqli_fetch_assoc($total_q_query);
//         $total_questions = (int) $total_q_data['total'];
        
//         $progress_percentage = ($total_questions > 0) ? round(($total_answered / $total_questions) * 100) : 0;
        
//         // Update audit_category_status
//         mysqli_query($conn, "
//             UPDATE audit_category_status 
//             SET status = 'Completed',
//                 completed_questions = '$total_answered',
//                 total_questions = '$total_questions',
//                 category_score = '$total_marks',
//                 progress_percentage = '$progress_percentage',
//                 submitted_on = NOW()
//             WHERE id = '$audit_category_status_id'
//         ");
        
//         // Update audit_master progress
//         $master_query = mysqli_query($conn, "
//             SELECT 
//                 COUNT(*) as total_cats,
//                 SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_cats,
//                 SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as inprogress_cats
//             FROM audit_category_status 
//             WHERE audit_id = '$audit_master_id'
//         ");
//         $master_row = mysqli_fetch_assoc($master_query);
        
//         $total_categories = (int) $master_row['total_cats'];
//         $completed_categories = (int) $master_row['completed_cats'];
//         $inprogress_categories = (int) $master_row['inprogress_cats'];
//         $overall_progress = ($total_categories > 0) ? round(($completed_categories / $total_categories) * 100) : 0;
        
//         mysqli_query($conn, "
//             UPDATE audit_master 
//             SET completed_categories = '$completed_categories',
//                 in_progress_categories = '$inprogress_categories',
//                 progress_percentage = '$overall_progress',
//                 status = CASE 
//                     WHEN completed_categories + 1 >= total_categories THEN 'Completed'
//                     ELSE 'In Progress'
//                 END
//             WHERE id = '$audit_master_id'
//         ");
        
//         $_SESSION['success_msg'] = "Category submitted successfully!";
//         header('Location: ../views/audit_view.php?id=' . $audit_master_id);
//         exit;
//     }
    
//     // Save draft
//     $_SESSION['success_msg'] = "Draft saved successfully!";
//     header('Location: ../views/audit_scorecard_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
//     exit;
// }

// // Invalid mode
// $_SESSION['error_msg'] = "Invalid request";
// header('Location: ../views/audit_list.php');
// exit;
?>


<?php




























// ob_start();
// include '../includes/check.php';
// include '../includes/functions.php';
// // include '../includes/connection.php';

// if($_POST['mode'] != 'save_draft')
// {
//     die("Invalid Request");
// }

// $audit_date               = mysqli_real_escape_string($conn,$_POST['audit_date']);
// $team_member_name         = mysqli_real_escape_string($conn,$_POST['team_member_name']);
// $auditor_id               = mysqli_real_escape_string($conn,$_POST['auditor_id']);
// $store_id                 = mysqli_real_escape_string($conn,$_POST['store_id']);
// $audit_master_id          = mysqli_real_escape_string($conn,$_POST['audit_master_id']);
// $audit_category_status_id = mysqli_real_escape_string($conn,$_POST['audit_category_status_id']);


// echo $audit_date."-".$team_member_name."-".$auditor_id."-".$store_id."-".$audit_master_id."-".$audit_category_status_id;
// echo "<br>";
// $audit_date = date('Y-m-d', strtotime(str_replace('/','-',$audit_date)));

// $checkMasterSQL = "
// SELECT *
// FROM audit_scorecard
// WHERE audit_master_id= '$audit_master_id'
// ";

// $checkMasterQuery = mysqli_query($conn,$checkMasterSQL);

// if(!$checkMasterQuery)
// {
//     die(mysqli_error($conn));
// }

// if(mysqli_num_rows($checkMasterQuery) > 0)
// {
//     $masterData = mysqli_fetch_assoc($checkMasterQuery);
//     $audit_scorecard_id = $masterData['id'];

//     $updateMasterSQL = "
//     UPDATE audit_scorecard
//     SET
//         audit_date       = '$audit_date',
//         auditor_id       = '$auditor_id',
//         store_id         = '$store_id',
//         team_member_name = '$team_member_name',
//         status           = '0'
//     WHERE id = '$audit_scorecard_id'
//     ";
// echo $updateMasterSQL;
//     mysqli_query($conn,$updateMasterSQL);

//     if(mysqli_error($conn))
//     {
//         die(mysqli_error($conn));
//     }
// }
// else
// {
//     $insertMasterSQL = "
//     INSERT INTO audit_scorecard
//     (
//         audit_date,
//         auditor_id,
//         store_id,
//         audit_master_id,
//         audit_category_status_id,
//         team_member_name,
//         row_created_on,
//         status
//     )
//     VALUES
//     (
//         '$audit_date',
//         '$auditor_id',
//         '$store_id',
//         '$audit_master_id',
//         '$audit_category_status_id',
//         '$team_member_name',
//         NOW(),
//         '1'
//     )
//     ";

//     echo $insertMasterSQL;  

//     mysqli_query($conn,$insertMasterSQL);

//     if(mysqli_error($conn))
//     {
//         die(mysqli_error($conn));
//     }

//     $audit_scorecard_id = mysqli_insert_id($conn);
// }

// $question_id            = $_POST['question_id'];
// $observation            = $_POST['observation'];
// $repetitive_observation = $_POST['repetitive_observation'];
// $rating_section         = $_POST['rating_section'];
// $ho_dependency          = $_POST['ho_dependency'];
// $optional_remark        = $_POST['optional_remark'];

// for($i=0; $i<count($question_id); $i++)
// {
//     $qid      = mysqli_real_escape_string($conn,$question_id[$i]);
//     $obs      = mysqli_real_escape_string($conn,$observation[$i]);
//     $rep_obs  = mysqli_real_escape_string($conn,$repetitive_observation[$i]);
//     $rating   = mysqli_real_escape_string($conn,$rating_section[$i]);
//     $ho_dep   = mysqli_real_escape_string($conn,$ho_dependency[$i]);
//     $remark   = mysqli_real_escape_string($conn,$optional_remark[$i]);

//     $rating_label = '';
//     $rating_score = 0;

//     if(!empty($rating))
//     {
//         $explode_rating = explode('|',$rating);
//         $rating_label = $explode_rating[0] ?? '';
//         $rating_score = $explode_rating[1] ?? 0;
//     }

//     $uploaded_files = [];

//     if(isset($_FILES['attachments_'.$qid]))
//     {
//         $files = $_FILES['attachments_'.$qid];

//         for($f=0; $f<count($files['name']); $f++)
//         {
//             if(!empty($files['name'][$f]))
//             {
//                 $file_name = time().'_'.$files['name'][$f];

//                 move_uploaded_file(
//                     $files['tmp_name'][$f],
//                     "../uploads/audit_scorecard/".$file_name
//                 );

//                 $uploaded_files[] = $file_name;
//             }
//         }
//     }

//     $file_string = implode(',',$uploaded_files);


//     //////////////////////////////////////////////////////
// // QUESTION STATUS
// //////////////////////////////////////////////////////

// $question_status = 0;

// if(
//     !empty($obs) &&
//     !empty($rep_obs) &&
//     !empty($rating)
// )
// {
//     $question_status = 1;
// }
// else
// {
//     $question_status = 0;
// }




//     $checkDetailSQL = "
//     SELECT *
//     FROM audit_scorecard_details
//     WHERE audit_scorecard_id = '$audit_scorecard_id'
//     AND question_id = '$qid'
//     ";
// echo $checkDetailSQL;
//     $checkDetailQuery = mysqli_query($conn,$checkDetailSQL);

//     if(!$checkDetailQuery)
//     {
//         die(mysqli_error($conn));
//     }

//     if(mysqli_num_rows($checkDetailQuery) > 0)
//     {
//         $detailData = mysqli_fetch_assoc($checkDetailQuery);

//         if(empty($file_string))
//         {
//             $file_string = $detailData['file_name'];
//         }

//         $updateDetailSQL = "
//         UPDATE audit_scorecard_details
//         SET
//             observation            = '$obs',
//             repetitive_observation = '$rep_obs',
//             marks_reason           = '$rating_label',
//             marks                  = '$rating_score',
//             ho_dependency          = '$ho_dep',
//             remark                 = '$remark',
//             file_name              = '$file_string',
//             status                 = '$question_status'
//         WHERE audit_scorecard_id = '$audit_scorecard_id'
//         AND question_id = '$qid'
//         ";


//         echo $updateDetailSQL;  
//         mysqli_query($conn,$updateDetailSQL);

//         if(mysqli_error($conn))
//         {
//             die(mysqli_error($conn));
//         }
//     }
//     else
//     {
//         $insertDetailSQL = "
//         INSERT INTO audit_scorecard_details
//         (
//             audit_scorecard_id,
//             question_id,
//             observation,
//             repetitive_observation,
//             marks_reason,
//             marks,
//             ho_dependency,
//             remark,
//             file_name,
//             row_created_on,
//             status
//         )
//         VALUES
//         (
//             '$audit_scorecard_id',
//             '$qid',
//             '$obs',
//             '$rep_obs',
//             '$rating_label',
//             '$rating_score',
//             '$ho_dep',
//             '$remark',
//             '$file_string',
//             NOW(),
//             '$question_status'
//         )
//         ";

//         echo $insertDetailSQL;

//         mysqli_query($conn,$insertDetailSQL);

//         if(mysqli_error($conn))
//         {
//             die(mysqli_error($conn));
//         }
//     }
// }

// $_SESSION['success'] = "Draft Saved Successfully";

// header("Location: ".$_SERVER['HTTP_REFERER']);
// exit;

?>