<?php
header("Content-Type: application/json; charset=utf-8");
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok" => false, "error" => "Invalid request"]);
    exit;
}

// --- Sanitize Inputs ---
$audit_survey_id   = (int)($_POST['survey_id'] ?? 0);
$question_id       = (int)($_POST['question_id'] ?? 0);
$observation       = sanitize_input($conn, $_POST['observation'] ?? '');
$repetitive        = sanitize_input($conn, $_POST['repetitive_observation'] ?? '');
$marks             = (int)($_POST['marks'] ?? 0);
$ho_dependency     = sanitize_input($conn, $_POST['ho_dependency'] ?? 'No');
$remark            = sanitize_input($conn, $_POST['remark'] ?? '');
$sm_remark         = sanitize_input($conn, $_POST['sm_remark'] ?? '');

// --- File Upload ---
$file_name = "";
if (!empty($_FILES['attachments']['name'][0])) {
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileArr = [];
    foreach ($_FILES['attachments']['name'] as $k => $fname) {
        $tmp = $_FILES['attachments']['tmp_name'][$k];
        $newName = time() . "_" . basename($fname);
        if (move_uploaded_file($tmp, $uploadDir . $newName)) {
            $fileArr[] = $newName;
        }
    }
    $file_name = implode(",", $fileArr);
}

// --- Insert or Update ---
$sql = "INSERT INTO audit_servey_details 
        (audit_survey_id, question_id, observation, repetitive_observation, marks, file_name, ho_dependency, remark, sm_remark, row_created_on, status) 
        VALUES 
        ('$audit_survey_id','$question_id','$observation','$repetitive','$marks','$file_name','$ho_dependency','$remark','$sm_remark',NOW(),1)
        ON DUPLICATE KEY UPDATE 
            observation=VALUES(observation),
            repetitive_observation=VALUES(repetitive_observation),
            marks=VALUES(marks),
            file_name=VALUES(file_name),
            ho_dependency=VALUES(ho_dependency),
            remark=VALUES(remark),
            sm_remark=VALUES(sm_remark),
            status=VALUES(status)";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["ok" => true, "message" => "Answer saved"]);
} else {
    echo json_encode(["ok" => false, "error" => mysqli_error($conn)]);
}
