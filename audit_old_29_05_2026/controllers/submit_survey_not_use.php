<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['store_id']) && isset($_POST['dept_id'])) {

        $audit_date = sanitize_input($conn, $_POST['audit_date']);
        $auditor_id = sanitize_input($conn, $_POST['auditor_name']);
        $store_id = sanitize_input($conn, $_POST['store_id']);
        $dept_id = sanitize_input($conn, $_POST['dept_id']);
        $team_member_name = sanitize_input($conn, $_POST['team_member_name']);
        // $audit_id = 2; // static initially

        $row_created_on = date('Y-m-d H:i:s');
        $status = 3; // Draft
        // Insert into audit_servey
        $sql = "INSERT INTO audit_servey 
                (audit_date,auditor_id,store_id, dept_id, audit_id,team_member_name, row_created_on, status)
                VALUES
                ('$audit_date','$auditor_id','$store_id', '$dept_id', '$audit_id','$team_member_name','$row_created_on', '$status')";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("Insert failed: " . mysqli_error($conn));
        }

        // Get inserted id
        $new_id = mysqli_insert_id($conn);

        // Generate auditor code
        $auditor_code = "Audit" . str_pad($new_id, 5, "0", STR_PAD_LEFT);

        // Update row
        $sql_update = "UPDATE audit_servey 
                       SET audit_id = '$auditor_code' 
                       WHERE id = '$new_id'";
        mysqli_query($conn, $sql_update);


        $audit_survey_id = $new_id;

       if (
    isset($_POST['question_id']) &&
    isset($_POST['answer']) &&
    isset($_POST['marks'])
) {
    $question_ids = $_POST['question_id'];
    $answers = $_POST['answer'];
    $marks_arr = $_POST['marks'];
    $dependency = $_POST['dependency'];
    $optional_remark = $_POST['optional_remark'];
    $sm_remark = $_POST['sm_remark'];
    $repetitive_observation = $_POST['repetitive_observation'];
    
    foreach ($question_ids as $index => $qid) {
        $question_id = sanitize_input($conn, $qid);
        $observation = sanitize_input($conn, $answers[$index]);
        $marks = sanitize_input($conn, $marks_arr[$index]);
        $dp = sanitize_input($conn, $dependency[$index] ?? '');
        $ap = sanitize_input($conn, $optional_remark[$index] ?? '');
        $smRemark = sanitize_input($conn,$sm_remark[$index] ?? '');
        $repetitiveObservation = sanitize_input($conn, $repetitive_observation[$index] ?? '');
        $created_on = date('Y-m-d H:i:s');

        $uploaded_files = [];

        if (!empty($_FILES['attachments']['name'][$index])) {
            foreach ($_FILES['attachments']['name'][$index] as $key => $original_name) {
                if (!empty($original_name)) {
                    $tmp_name = $_FILES['attachments']['tmp_name'][$index][$key];
                    $unique_name = uniqid() . "_" . preg_replace("/[^A-Za-z0-9.\-_]/", "_", $original_name);
                    $upload_dir = "../img/audit_file/";
                    $target_path = $upload_dir . $unique_name;

                    if (move_uploaded_file($tmp_name, $target_path)) {
                        $uploaded_files[] = $unique_name;
                        echo "File uploaded for question $index → $unique_name<br>";
                    } else {
                        echo "Failed to upload file for question $index, file: $original_name<br>";
                    }
                }
            }
        }

        // JSON encode filenames if any
        $files_json = json_encode($uploaded_files);

        $sql_detail = "INSERT INTO audit_servey_details
            (audit_survey_id, question_id, observation, marks,remark,sm_remark,repetitive_observation,file_name, ho_dependency, row_created_on, status)
            VALUES
            ('$audit_survey_id', '$question_id', '$observation', '$marks', '$ap','$smRemark','$repetitiveObservation','$files_json','$dp','$created_on','1')";

        $res_detail = mysqli_query($conn, $sql_detail);
        if (!$res_detail) {
            die("Insert into audit_servey_details failed: " . mysqli_error($conn));
        }
    }
}
        header("Location: ../views/audit_reports.php");
        exit;
        
    } else {
        echo "Store or department missing!";
    }
}

mysqli_close($conn);
?>