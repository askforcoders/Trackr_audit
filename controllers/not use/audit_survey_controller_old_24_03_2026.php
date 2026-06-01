<?php
ob_clean();
header("Content-Type: application/json; charset=utf-8");
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok" => false, "error" => "Invalid request"]);
    exit;
}

$mode = $_POST['mode'] ?? '';

/* -----------------------------    
   MODE 1: INIT SURVEY + SAVE FIRST QUESTION
--------------------------------*/
if ($mode === "init") {
    $auditor_id       = mysqli_real_escape_string($conn, $_POST['auditor_id'] ?? '');
    $audit_date_input = $_POST['audit_date'] ?? '';
    $team_member_name = trim(mysqli_real_escape_string($conn, $_POST['team_member_name'] ?? ''));
    $store_id         = (int)($_POST['store_id'] ?? 0);
    $dept_id          = (int)($_POST['dept_id'] ?? 0);

    // Convert dd-mm-YYYY to YYYY-mm-dd
    $audit_date = $audit_date_input 
        ? date("Y-m-d", strtotime(str_replace("/", "-", $audit_date_input)))
        : date("Y-m-d");

    // 1) Insert header row
    $sql = "INSERT INTO audit_servey 
            (audit_date, auditor_id, store_id, dept_id, team_member_name, row_created_on, status) 
            VALUES 
            ('$audit_date', '$auditor_id', '$store_id', '$dept_id', '$team_member_name', NOW(), 3)";
    if (!mysqli_query($conn, $sql)) {
        echo json_encode(["ok"=>false,"error"=>mysqli_error($conn)]); exit;
    }

    $survey_id = mysqli_insert_id($conn);
    $audit_id  = "AUDT" . str_pad($survey_id, 5, "0", STR_PAD_LEFT);
    mysqli_query($conn, "UPDATE audit_servey SET audit_id='$audit_id' WHERE id=$survey_id");

    // Save first question answer if provided
    // $question_id = (int)($_POST['question_id'] ?? 0);
    // if ($question_id > 0) {
    //     saveAnswer($conn, $survey_id, $_POST);
    // }

    echo json_encode(["ok"=>true, "survey_id"=>$survey_id, "audit_id"=>$audit_id, "dept_id"=>$dept_id]);
    exit;
}

/* -----------------------------
   MODE 2: SAVE QUESTION ANSWER
--------------------------------*/
elseif ($mode === "answer") {
    $survey_id = (int)($_POST['survey_id'] ?? 0);
    if ($survey_id <= 0) { echo json_encode(["ok"=>false,"error"=>"Missing survey_id"]); exit; }

    $ok = saveAnswer($conn, $survey_id, $_POST);
    echo json_encode(["ok"=>$ok, "message"=>"Answer saved"]);
    exit;
}

/* -----------------------------
   MODE 3: FINISH SURVEY
--------------------------------*/
elseif ($mode === "finish") {

$survey_id = (int)($_POST['survey_id'] ?? 0);
    if ($survey_id <= 0) {
        echo json_encode(["ok"=>false,"error"=>"Missing survey_id"]); 
        exit;
    }

    // Save last question too
    $ok = saveAnswer($conn, $survey_id, $_POST);

    if ($ok) {
        $new_status = (int)($_POST['status'] ?? 1); // 1=Completed
        mysqli_query($conn, "UPDATE audit_servey SET status=$new_status WHERE id=$survey_id");

        echo json_encode(["ok"=>true, "message"=>"Last answer saved & survey completed"]);
    } else {
        echo json_encode(["ok"=>false, "error"=>"Could not save last answer"]);
    }
    exit;



}

else {
    echo json_encode(["ok"=>false,"error"=>"Invalid mode"]);
    exit;
}

/* -----------------------------
   HELPER FUNCTION: Save Answer
--------------------------------*/




function saveAnswer($conn, $survey_id, $data){
    $question_id   = (int)($data['question_id'] ?? 0);
    $observation   = sanitize_input($conn, $data['observation'] ?? '');
    $repetitive    = sanitize_input($conn, $data['repetitive_observation'] ?? '');
    $marks         = (int)($data['marks'] ?? 0);
    $ho_dependency = sanitize_input($conn, $data['ho_dependency'] ?? 'No');
    $remark        = sanitize_input($conn, $data['optional_remark'] ?? '');
    $sm_remark     = sanitize_input($conn, $data['sm_remark'] ?? '');

    // collect new uploads
    $fileArr = [];
    if (!empty($_FILES['attachments']['name'][0])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

        foreach ($_FILES['attachments']['name'] as $k => $fname) {
            if ($_FILES['attachments']['error'][$k] !== UPLOAD_ERR_OK) continue;

            $tmp = $_FILES['attachments']['tmp_name'][$k];
            $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','pdf','doc','docx','xls','xlsx']; // expand if needed
            if(!in_array($ext, $allowed)) continue;

            $safeName = preg_replace('/[^a-zA-Z0-9_\.-]/','_', pathinfo($fname, PATHINFO_FILENAME));
            $newName = time()."_{$safeName}.{$ext}";

            if (move_uploaded_file($tmp, $uploadDir.$newName)) {
                $fileArr[] = $newName;
            }
        }
    }

    // fetch existing files if already answered
    $existingFiles = "";
    $chk = mysqli_query($conn, "SELECT file_name FROM audit_servey_details WHERE audit_survey_id=$survey_id AND question_id=$question_id LIMIT 1");
    if ($row = mysqli_fetch_assoc($chk)) {
        $existingFiles = $row['file_name'];
    }

    // merge old + new
    $allFiles = array_filter(array_merge(
        $existingFiles ? explode(",", $existingFiles) : [],
        $fileArr
    ));
    $file_name = implode(",", $allFiles);

    $sql = "INSERT INTO audit_servey_details 
            (audit_survey_id, question_id, observation, repetitive_observation, marks, file_name, ho_dependency, remark, sm_remark, row_created_on, status) 
            VALUES 
            ('$survey_id','$question_id','$observation','$repetitive','$marks','$file_name','$ho_dependency','$remark','$sm_remark',NOW(),1)
            ON DUPLICATE KEY UPDATE 
                observation=VALUES(observation),
                repetitive_observation=VALUES(repetitive_observation),
                marks=VALUES(marks),
                file_name=VALUES(file_name),
                ho_dependency=VALUES(ho_dependency),
                remark=VALUES(remark),
                sm_remark=VALUES(sm_remark),
                status=VALUES(status)";

    return mysqli_query($conn, $sql);
}

