<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok" => false, "error" => "Invalid request method"]);
    exit;
}

$mode = $_POST['mode'] ?? '';

function normalize_post_array($value)
{
    if (is_array($value)) {
        return $value;
    }
    if ($value === null || $value === '') {
        return [];
    }
    return [$value];
}



function parse_date($value)
{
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

function create_or_update_survey($conn, $survey_id, $data)
{
    $audit_date = parse_date($data['audit_date'] ?? '');
    $auditor_id = sanitize_input($conn, $data['auditor_id'] ?? '');
    $team_member_name = sanitize_input($conn, $data['team_member_name'] ?? '');
    $store_id = (int) ($data['store_id'] ?? 0);
    $dept_id = (int) ($data['dept_id'] ?? 0);
    $audit_master_id = (int) ($data['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($data['audit_category_status_id'] ?? 0);
    $status = (int) ($data['status'] ?? 3);

    if ($survey_id > 0) {
        $sql = "UPDATE audit_scorecard SET audit_date='$audit_date', auditor_id='$auditor_id', store_id='$store_id', dept_id='$dept_id', team_member_name='$team_member_name', audit_master_id='$audit_master_id', audit_category_status_id='$audit_category_status_id', status='$status' WHERE id='$survey_id'";
        if (!mysqli_query($conn, $sql)) {
            return [ 'ok' => false, 'error' => 'Survey update failed: ' . mysqli_error($conn) ];
        }
        return [ 'ok' => true, 'survey_id' => $survey_id ];
    }

    $res = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM audit_scorecard");
    $row = mysqli_fetch_assoc($res);
    $nextId = (int) ($row['max_id'] ?? 0) + 1;
    $audit_id = 'AUDT' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

    $sql = "INSERT INTO audit_scorecard (audit_date, auditor_id, store_id, dept_id, audit_id, team_member_name, audit_master_id, audit_category_status_id, row_created_on, status) VALUES ('$audit_date', '$auditor_id', '$store_id', '$dept_id', '$audit_id', '$team_member_name', '$audit_master_id', '$audit_category_status_id', NOW(), '$status')";
    if (!mysqli_query($conn, $sql)) {
        return [ 'ok' => false, 'error' => 'Survey insert failed: ' . mysqli_error($conn) ];
    }

    $survey_id = mysqli_insert_id($conn);
    mysqli_query($conn, "UPDATE audit_scorecard SET audit_id='$audit_id' WHERE id='$survey_id'");
    return [ 'ok' => true, 'survey_id' => $survey_id ];
}

function upload_files_for_question($question_id)
{
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileField = 'attachments_' . $question_id;
    $inputFiles = null;

    if (isset($_FILES[$fileField]) && !empty($_FILES[$fileField]['name'][0])) {
        $inputFiles = $_FILES[$fileField];
    } elseif (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
        $inputFiles = $_FILES['attachments'];
    }

    if ($inputFiles === null) {
        return [];
    }

    $uploaded = [];
    foreach ($inputFiles['name'] as $key => $name) {
        if (empty($name) || $inputFiles['error'][$key] !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmpName = $inputFiles['tmp_name'][$key];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        if (!in_array($ext, $allowed)) {
            continue;
        }

        $safeBase = preg_replace('/[^A-Za-z0-9_-]/', '_', pathinfo($name, PATHINFO_FILENAME));
        $newName = time() . '_' . $question_id . '_' . $safeBase . '.' . $ext;
        if (move_uploaded_file($tmpName, $uploadDir . $newName)) {
            $uploaded[] = $newName;
        }
    }

    return $uploaded;
}

function save_survey_detail($conn, $survey_id, $question_id, $data, $status)
{
    $survey_id = (int) $survey_id;
    $question_id = (int) $question_id;
    if ($survey_id <= 0 || $question_id <= 0) {
        return [ 'success' => false, 'error' => 'Invalid survey_id or question_id' ];
    }

    $observation = sanitize_input($conn, $data['observation'] ?? '');
    $repetitive = sanitize_input($conn, $data['repetitive_observation'] ?? '');
    $rating_full = sanitize_input($conn, $data['rating_section'] ?? '');
    $ho_dependency = sanitize_input($conn, $data['ho_dependency'] ?? 'No');
    $remark = sanitize_input($conn, $data['optional_remark'] ?? '');

    // Parse rating field: format is "label|score"
    $marks = 0;
    $marks_reason = '';
    if (!empty($rating_full) && strpos($rating_full, '|') !== false) {
        $parts = explode('|', $rating_full);
        $marks_reason = sanitize_input($conn, trim($parts[0]));
        $marks = (int) trim($parts[1]);
    } else {
        $marks_reason = $rating_full;
    }

    $uploaded_files = upload_files_for_question($question_id);
    $file_name = implode(',', $uploaded_files);

    $existing = mysqli_query($conn, "SELECT id, file_name FROM audit_scorecard_details WHERE audit_survey_id='$survey_id' AND question_id='$question_id' LIMIT 1");
    $exists = mysqli_num_rows($existing) > 0;
// rating='$rating_full',
    if ($exists) {
        $sql = "UPDATE audit_scorecard_details SET observation='$observation', repetitive_observation='$repetitive',  marks='$marks', marks_reason='$marks_reason', file_name='$file_name', ho_dependency='$ho_dependency', remark='$remark', row_created_on=NOW(), status='$status' WHERE audit_survey_id='$survey_id' AND question_id='$question_id'";
    } else {
        $sql = "INSERT INTO audit_scorecard_details (audit_survey_id, question_id, observation, repetitive_observation, marks, marks_reason, file_name, ho_dependency, remark, row_created_on, status) VALUES ('$survey_id', '$question_id', '$observation', '$repetitive',  '$marks', '$marks_reason', '$file_name', '$ho_dependency', '$remark', NOW(), '$status')";
    }

    if (!mysqli_query($conn, $sql)) {
        return [ 'success' => false, 'error' => mysqli_error($conn) ];
    }

    return [ 'success' => true, 'updated' => $exists ];
}

function collect_answers()
{
    $question_ids = normalize_post_array($_POST['question_id'] ?? []);
    $observations = normalize_post_array($_POST['observation'] ?? []);
    $repetitives = normalize_post_array($_POST['repetitive_observation'] ?? []);
    $ratings = normalize_post_array($_POST['rating_section'] ?? []);
    $ho_deps = normalize_post_array($_POST['ho_dependency'] ?? []);
    $remarks = normalize_post_array($_POST['optional_remark'] ?? []);

    $answers = [];
    foreach ($question_ids as $index => $qid) {
        $qid = (int) $qid;
        if ($qid <= 0) {
            continue;
        }

        $answers[$qid] = [
            'question_id' => $qid,
            'observation' => $observations[$index] ?? '',
            'repetitive_observation' => $repetitives[$index] ?? '',
            'rating_section' => $ratings[$index] ?? '',
            'ho_dependency' => $ho_deps[$index] ?? 'No',
            'optional_remark' => $remarks[$index] ?? ''
        ];
    }

    // If only a single question was posted with scalar names
    if (empty($answers) && isset($_POST['question_id'])) {
        $qid = (int) $_POST['question_id'];
        if ($qid > 0) {
            $answers[$qid] = [
                'question_id' => $qid,
                'observation' => $_POST['observation'] ?? '',
                'repetitive_observation' => $_POST['repetitive_observation'] ?? '',
                'rating_section' => $_POST['rating_section'] ?? '',
                'ho_dependency' => $_POST['ho_dependency'] ?? 'No',
                'optional_remark' => $_POST['optional_remark'] ?? ''
            ];
        }
    }

    return $answers;
}

function save_answers_batch($conn, $survey_id, $answers, $status)
{
    $saved = 0;
    $errors = [];
    foreach ($answers as $question_id => $answer_data) {
        $result = save_survey_detail($conn, $survey_id, $question_id, $answer_data, $status);
        if ($result['success']) {
            $saved++;
        } else {
            $errors[] = "Question $question_id: " . $result['error'];
        }
    }
    return [ 'saved' => $saved, 'errors' => $errors ];
}

if ($mode === 'save_draft' || $mode === 'submit_category') {
    $survey_id = (int) ($_POST['survey_id'] ?? 0);
    $status = ($mode === 'save_draft') ? 3 : 1;

    $survey_response = create_or_update_survey($conn, $survey_id, [
        'audit_date' => $_POST['audit_date'] ?? '',
        'auditor_id' => $_POST['auditor_id'] ?? '',
        'team_member_name' => $_POST['team_member_name'] ?? '',
        'store_id' => $_POST['store_id'] ?? 0,
        'dept_id' => $_POST['dept_id'] ?? 0,
        'audit_master_id' => $_POST['audit_master_id'] ?? 0,
        'audit_category_status_id' => $_POST['audit_category_status_id'] ?? 0,
        'status' => $status
    ]);

    if (!$survey_response['ok']) {
        echo json_encode(['ok' => false, 'error' => $survey_response['error']]);
        exit;
    }

    $survey_id = (int) $survey_response['survey_id'];
    $answers = collect_answers();
    $result = save_answers_batch($conn, $survey_id, $answers, $status);

    $audit_master_id = (int) ($_POST['audit_master_id'] ?? 0);
    $audit_category_status_id = (int) ($_POST['audit_category_status_id'] ?? 0);

    if ($mode === 'submit_category') {
        mysqli_query($conn, "UPDATE audit_scorecard SET status = 1 WHERE id = '$survey_id'");
        
        // Calculate and update audit_category_status with marks data
        $marks_query = mysqli_query($conn, "
            SELECT COUNT(*) as total_questions, SUM(marks) as total_marks
            FROM audit_scorecard_details 
            WHERE audit_survey_id = '$survey_id'
        ");
        $marks_row = mysqli_fetch_assoc($marks_query);
        
        $total_questions = (int) $marks_row['total_questions'];
        $total_marks = (int) $marks_row['total_marks'];
        $completed_questions = $total_questions;
        $progress_percentage = ($total_questions > 0) ? round(($completed_questions / $total_questions) * 100) : 0;
        
        mysqli_query($conn, "
            UPDATE audit_category_status 
            SET completed_questions = '$completed_questions', 
                total_questions = '$total_questions',
                category_score = '$total_marks',
                progress_percentage = '$progress_percentage',
                status = 'Completed',
                submitted_on = NOW()
            WHERE id = '$audit_category_status_id'
        ");
        
        // Update audit_master progress
        $master_query = mysqli_query($conn, "
            SELECT 
                COUNT(*) as total_cats,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_cats,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as inprogress_cats
            FROM audit_category_status 
            WHERE audit_id = '$audit_master_id'
        ");
        $master_row = mysqli_fetch_assoc($master_query);
        
        $total_categories = (int) $master_row['total_cats'];
        $completed_categories = (int) $master_row['completed_cats'];
        $inprogress_categories = (int) $master_row['inprogress_cats'];
        $overall_progress = ($total_categories > 0) ? round(($completed_categories / $total_categories) * 100) : 0;
        
        mysqli_query($conn, "
            UPDATE audit_master 
            SET completed_categories = '$completed_categories',
                in_progress_categories = '$inprogress_categories',
                progress_percentage = '$overall_progress'
            WHERE id = '$audit_master_id'
        ");
        
        header('Location: ../views/audit_view.php?id=' . $audit_master_id);
        exit;
    }

    // Save draft returns to the same scorecard creation page
    header('Location: ../views/audit_scorecard_creation.php?audit_category_status_id=' . $audit_category_status_id . '&audit_master_id=' . $audit_master_id);
    exit;
}

echo json_encode(["ok" => false, "error" => "Invalid mode"]);
exit;
