<?php
ob_clean();
header("Content-Type: application/json; charset=utf-8");
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok" => false, "error" => "Invalid request method"]);
    exit;
}

$mode = $_POST['mode'] ?? '';

/* -----------------------------    
   MODE 1: INIT SURVEY + SAVE FIRST QUESTION
--------------------------------*/
if ($mode == "init") {
    $auditor_id = sanitize_input($conn, $_POST['auditor_id']);
    $audit_date = date("Y-m-d", strtotime($_POST['audit_date']));
    $team = sanitize_input($conn, $_POST['team_member_name']);
    $store_id = (int) $_POST['store_id'];
    // $dept_id = (int)$_POST['dept_id'];

    // Check if survey already exists for this combination (optional)
    $check_sql = "SELECT id FROM audit_servey 
                  WHERE audit_date = '$audit_date' 
                  AND auditor_id = '$auditor_id' 
                  AND store_id = '$store_id' 
                  AND status = 3 
                  ORDER BY id DESC LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $row = mysqli_fetch_assoc($check_result);
        $survey_id = $row['id'];
    } else {
        $sql = "INSERT INTO audit_servey
                (audit_date, auditor_id, store_id, team_member_name, row_created_on, status)
                VALUES
                ('$audit_date', '$auditor_id', '$store_id', '$team', NOW(), 3)";

        if (mysqli_query($conn, $sql)) {
            $survey_id = mysqli_insert_id($conn);
            $audit_id = "AUDT" . str_pad($survey_id, 5, "0", STR_PAD_LEFT);
            mysqli_query($conn, "UPDATE audit_servey SET audit_id='$audit_id' WHERE id=$survey_id");
        } else {
            echo json_encode([
                "ok" => false,
                "error" => "Failed to create survey: " . mysqli_error($conn)
            ]);
            exit;
        }
    }

    echo json_encode([
        "ok" => true,
        "survey_id" => $survey_id
    ]);
    exit;
}

/* -----------------------------
   MODE 2: SAVE SINGLE QUESTION ANSWER
--------------------------------*/
if ($mode == "answer") {
    $survey_id = (int) ($_POST['survey_id'] ?? 0);
    $question_id = (int) ($_POST['question_id'] ?? 0);
    if ($survey_id <= 0 || $question_id <= 0) {
        echo json_encode([
            "ok" => false,
            "error" => "Invalid survey_id or question_id"
        ]);
        exit;
    }

    // Prepare data for single question
    $answer_data = [
        'question_id' => $question_id,
        'observation' => $_POST['observation'] ?? '',
        'repetitive_observation' => $_POST['repetitive_observation'] ?? '',
        // 'marks' => $_POST['marks'] ?? 0,
        'rating' => $_POST['rating_section'] ?? '',
        'ho_dependency' => $_POST['ho_dependency'] ?? 'No',
        'optional_remark' => $_POST['optional_remark'] ?? '',
        'sm_remark' => $_POST['sm_remark'] ?? ''
    ];

    $result = saveAnswer($conn, $survey_id, $answer_data, $question_id);

    if ($result['success']) {
        echo json_encode([
            "ok" => true,
            "message" => "Answer saved successfully",
            "survey_id" => $survey_id,
            "question_id" => $question_id,
            "files" => $result['files']
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "error" => $result['error']
        ]);
    }
    exit;
}

/* -----------------------------
   MODE 3: FINISH SURVEY (Save last question and mark complete)
--------------------------------*/
if ($mode === "finish") {
    $survey_id = (int) ($_POST['survey_id'] ?? 0);
    $question_id = (int) ($_POST['question_id'] ?? 0);

    if ($survey_id <= 0) {
        echo json_encode(["ok" => false, "error" => "Missing survey_id"]);
        exit;
    }

    // Save the last question if provided
    if ($question_id > 0) {
        $answer_data = [
            'question_id' => $question_id,
            'observation' => $_POST['observation'] ?? '',
            'repetitive_observation' => $_POST['repetitive_observation'] ?? '',
            // 'marks' => $_POST['marks'] ?? 0,
            'rating' => $_POST['rating_section'] ?? '',
            'ho_dependency' => $_POST['ho_dependency'] ?? 'No',
            'optional_remark' => $_POST['optional_remark'] ?? '',
            'sm_remark' => $_POST['sm_remark'] ?? ''
        ];

        $result = saveAnswer($conn, $survey_id, $answer_data, $question_id);

        if (!$result['success']) {
            echo json_encode([
                "ok" => false,
                "error" => "Could not save last answer: " . $result['error']
            ]);
            exit;
        }
    }

    // Update survey status to completed (1)
    $new_status = (int) ($_POST['status'] ?? 1);
    $update_sql = "UPDATE audit_servey SET status = $new_status WHERE id = $survey_id";

    if (mysqli_query($conn, $update_sql)) {
        echo json_encode([
            "ok" => true,
            "message" => "Survey completed successfully",
            "survey_id" => $survey_id
        ]);
    } else {
        echo json_encode([
            "ok" => false,
            "error" => "Failed to update survey status: " . mysqli_error($conn)
        ]);
    }
    exit;
}

/* -----------------------------
   MODE 4: FINAL SUBMIT (Save all answers at once)
--------------------------------*/
if ($mode == "final_submit") {
    $survey_id = (int) ($_POST['survey_id'] ?? 0);
    $answers = $_POST['answers'] ?? [];


    // If survey doesn't exist, create it first
    if ($survey_id <= 0) {
        $auditor_id = mysqli_real_escape_string($conn, $_POST['auditor_id'] ?? '');
        $audit_date = !empty($_POST['audit_date']) ? date("Y-m-d", strtotime($_POST['audit_date'])) : date('Y-m-d');
        $team = mysqli_real_escape_string($conn, $_POST['team_member_name'] ?? '');
        $store_id = (int) ($_POST['store_id'] ?? 0);
        // $dept_id = (int)($_POST['dept_id'] ?? 0);

        $sql = "INSERT INTO audit_servey
                (audit_date, auditor_id, store_id,team_member_name, row_created_on, status)
                VALUES
                ('$audit_date', '$auditor_id', '$store_id', '$team', NOW(), 3)";

        if (mysqli_query($conn, $sql)) {
            $survey_id = mysqli_insert_id($conn);
            $audit_id = "AUDT" . str_pad($survey_id, 5, "0", STR_PAD_LEFT);
            mysqli_query($conn, "UPDATE audit_servey SET audit_id='$audit_id' WHERE id='$survey_id'");
        } else {
            echo json_encode([
                "ok" => false,
                "error" => "Survey create failed: " . mysqli_error($conn)
            ]);
            exit;
        }
    }

    // Save all answers
    $success_count = 0;
    $errors = [];

    if (!empty($answers)) {
        foreach ($answers as $qid => $data) {
            if (!is_array($data))
                continue;

            $question_id = (int) $qid;
            if ($question_id <= 0)
                continue;

            // Prepare answer data
            $answer_data = [
                'observation' => $data['observation'] ?? '',
                'repetitive_observation' => $data['repetitive_observation'] ?? '',
                // 'marks' => $data['marks'] ?? 0,
                'rating' => $data['rating_section'] ?? '',
                'ho_dependency' => $data['ho_dependency'] ?? 'No',
                'optional_remark' => $data['optional_remark'] ?? '',
                'sm_remark' => $data['sm_remark'] ?? ''
            ];

            $result = saveAnswer($conn, $survey_id, $answer_data, $question_id);

            if ($result['success']) {
                $success_count++;
            } else {
                $errors[] = "Question $question_id: " . $result['error'];
            }
        }
    }

    // Update survey status to completed
    mysqli_query($conn, "UPDATE audit_servey SET status = 1 WHERE id = '$survey_id'");

    echo json_encode([
        "ok" => true,
        "survey_id" => $survey_id,
        "answers_saved" => $success_count,
        "total_answers" => count($answers),
        "errors" => $errors
    ]);
    exit;
}

// Invalid mode
echo json_encode([
    "ok" => false,
    "error" => "Invalid mode: " . $mode
]);
exit;

/* ---------------------------------------
   FUNCTION: SAVE ANSWER (UPDATED)
   - Checks if record exists and updates instead of insert
   - Handles file uploads properly
   - Returns detailed result array
----------------------------------------*/
function saveAnswer($conn, $survey_id, $data, $question_id)
{

    // Sanitize inputs
    $survey_id = (int) $survey_id;
    $question_id = (int) $question_id;

    if ($survey_id <= 0 || $question_id <= 0) {
        return [
            'success' => false,
            'error' => 'Invalid survey_id or question_id'
        ];
    }

    $observation = mysqli_real_escape_string($conn, $data['observation'] ?? '');
    $repetitive = mysqli_real_escape_string($conn, $data['repetitive_observation'] ?? '');
    // $marks = (int)($data['marks'] ?? 0);
    $rating = mysqli_real_escape_string($conn, $data['rating'] ?? '');
    $ho_dependency = mysqli_real_escape_string($conn, $data['ho_dependency'] ?? 'No');
    $remark = mysqli_real_escape_string($conn, $data['optional_remark'] ?? '');
    $sm_remark = mysqli_real_escape_string($conn, $data['sm_remark'] ?? '');

    $uploadDir = "../img/audit_file/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    /* ---------------- FILE INPUT DETECTION ---------------- */
    $input = "";
    $file_field_name = "attachments_" . $question_id;

    // Check for question-specific file input first, then general attachments
    if (isset($_FILES[$file_field_name]) && !empty($_FILES[$file_field_name]['name'][0])) {
        $input = $file_field_name;
    } elseif (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
        $input = "attachments";
    }

    /* ---------------- GET EXISTING RECORD ---------------- */
    $existingFiles = [];
    $record_exists = false;

    $chk = mysqli_query($conn, "
        SELECT id, file_name 
        FROM audit_servey_details 
        WHERE audit_survey_id = '$survey_id' 
        AND question_id = '$question_id' 
        LIMIT 1
    ");

    if ($row = mysqli_fetch_assoc($chk)) {
        $record_exists = true;
        if (!empty($row['file_name'])) {
            $existingFiles = explode(",", $row['file_name']);
        }
    }

    /* ---------------- HANDLE FILE UPLOADS ---------------- */
    $newFiles = [];
    $uploaded_files = [];

    if ($input != "") {
        // Upload new files
        foreach ($_FILES[$input]['name'] as $k => $fname) {
            if ($_FILES[$input]['error'][$k] !== UPLOAD_ERR_OK) {
                continue;
            }

            $tmp = $_FILES[$input]['tmp_name'][$k];
            $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
            // $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx','csv', 'xls', 'xlsx'];
            $allowed = [];

            if (!in_array($ext, $allowed)) {
                continue;
            }

            // Create safe filename
            $safeName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', pathinfo($fname, PATHINFO_FILENAME));
            $newName = time() . "_" . $question_id . "_" . $safeName . "." . $ext;

            if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                $newFiles[] = $newName;
                $uploaded_files[] = $newName;
            }
        }

        // Only delete old files if new files were successfully uploaded
        if (!empty($newFiles)) {
            foreach ($existingFiles as $old) {
                if (!empty($old)) {
                    $oldPath = $uploadDir . $old;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }
            $finalFiles = $newFiles;
        } else {
            // If no new files uploaded, keep existing files
            $finalFiles = $existingFiles;
        }
    } else {
        // No new files, keep existing files
        $finalFiles = $existingFiles;
    }

    $file_name = implode(",", array_filter($finalFiles));

    /* ---------------- INSERT OR UPDATE ---------------- */
    if ($record_exists) {
        // Update existing record
        $sql = "UPDATE audit_servey_details SET
                observation = '$observation',
                repetitive_observation = '$repetitive',
                
                rating = '$rating',
                file_name = '$file_name',
                ho_dependency = '$ho_dependency',
                remark = '$remark',
                sm_remark = '$sm_remark',
                row_created_on = NOW(),
                status = 1
                WHERE audit_survey_id = '$survey_id' 
                AND question_id = '$question_id'";
    } else {
        // Insert new record
        $sql = "INSERT INTO audit_servey_details
                (audit_survey_id, question_id, observation, repetitive_observation, rating, file_name,ho_dependency, remark, sm_remark, row_created_on, status)
                VALUES
                ('$survey_id', '$question_id', '$observation', '$repetitive', '$rating', '$file_name', '$ho_dependency', '$remark', '$sm_remark', NOW(), 1)";
    }

    if (mysqli_query($conn, $sql)) {
        return [
            'success' => true,
            'files' => $uploaded_files,
            'record_exists' => $record_exists,
            'action' => $record_exists ? 'updated' : 'inserted'
        ];
    } else {
        return [
            'success' => false,
            'error' => mysqli_error($conn)
        ];
    }
}
?>