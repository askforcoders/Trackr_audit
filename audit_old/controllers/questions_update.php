<?php
// include '../includes/check.php';
// include '../includes/functions.php';

// $id = sanitize_input($conn, $_POST['id_E']);
// $dept_id_y = sanitize_input($conn, $_POST['dept_id_E']);
// $key_activity_y = sanitize_input($conn, $_POST['key_activity_E']);
// $audit_parameter_y = sanitize_input($conn, $_POST['audit_parameter_E']);
// $maximum_marks_y = sanitize_input($conn, $_POST['maximum_marks_E']);
// $ho_dependency_y = sanitize_input($conn, $_POST['dependency_E'] ?? '');
// $remark_y = sanitize_input($conn, $_POST['optional_remark_E'] ?? '');
// $co = date('Y-m-d H:i:s');


// NEW CODE START 01-08-2025 
// Step 1: Check if this ID exists
// $sql_check = "SELECT COUNT(*) AS cnt FROM `audit_servey_details` WHERE question_id = '$id'";
// $result_check = mysqli_query($conn, $sql_check);

// if ($result_check) {
//     $row = mysqli_fetch_assoc($result_check);
//     $count = $row['cnt'];

//     if ($count > 0) {
// Step 2: Update old record status = 0
// $sql_update_old = "UPDATE questions SET status = '0' WHERE id = '$id'";
// if (mysqli_query($conn, $sql_update_old)) {
// Step 3: Insert new version (new ID auto-generated)
//         $sql_insert = "INSERT INTO questions 
//             (dept_id, key_activity, audit_parameter, maximum_marks, row_created_on, status)
//             VALUES 
//             ('$dept_id_y', '$key_activity_y', '$audit_parameter_y', '$maximum_marks_y', '$co', '1')";
//         mysqli_query($conn, $sql_insert);
//     }
// } else 
// {
// $sql_update = "UPDATE questions SET
//     dept_id = '$dept_id_y',
//     key_activity = '$key_activity_y',
//     audit_parameter = '$audit_parameter_y',
//     maximum_marks = '$maximum_marks_y'
// WHERE id = '$id'";
// mysqli_query($conn, $sql_update);
//     }

// } else {
//     echo "Error checking record: " . mysqli_error($conn);
// }

// mysqli_close($conn);
// header("Location: ../views/audit_parameters.php");
// exit;


// NEW CODE END 01-08-2025 
// 2. Check if a new file was uploaded

// if (!empty($_FILES['attachments_E']['name'])) {
//     $original_name = $_FILES['attachments_E']['name'];
//     $tmp_name = $_FILES['attachments_E']['tmp_name'];
//     $unique_name = uniqid() . "_" . preg_replace("/[^A-Za-z0-9.\-_]/", "_", $original_name);
//     $upload_dir = "../img/audit_file/";
//     $target_path = $upload_dir . $unique_name;

//     if (move_uploaded_file($tmp_name, $target_path)) {
//         $new_file_name = $unique_name;

//         // Delete old file if exists
//         if (!empty($old_file_name)) {
//             $old_path = $upload_dir . $old_file_name;
//             if (file_exists($old_path)) {
//                 unlink($old_path);
//             }
//         }
//     } else {
//         echo "Failed to upload new file.";
//         exit;
//     }
// } else {
//     // No new file uploaded → keep the old file
//     $new_file_name = $old_file_name;
// }

// 3. Update query

// $sql_update = "UPDATE questions SET
//     dept_id = '$dept_id_y',
//     key_activity = '$key_activity_y',
//     audit_parameter = '$audit_parameter_y',
//     maximum_marks = '$maximum_marks_y',
//     -- file_name = '$new_file_name',
//     -- ho_dependency = '$ho_dependency_y',
//     -- remark = '$remark_y',
//     row_created_on = '$co',
//     status = '1'
// WHERE id = '$id'";

// if (mysqli_query($conn, $sql_update)) {
//     echo "Record updated!";
// } else {
//     echo "Update failed: " . mysqli_error($conn);
// }
// header('Location: ../views/audit_parameters.php');
// echo $sql_update;
// exit;
?>



<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/check.php';
include '../includes/functions.php';
$id = sanitize_input($conn, $_POST['id_E']);
$dept_id_y = sanitize_input($conn, $_POST['dept_id_E']);
$key_activity_y = sanitize_input($conn, $_POST['key_activity_E']);
$audit_parameter_y = sanitize_input($conn, $_POST['audit_parameter_E']);
// $maximum_marks_y = sanitize_input($conn, $_POST['maximum_marks_E']);
$label_texts = $_POST['label_text_E'] ?? [];
$scores = $_POST['score_E'] ?? [];
$co = date('Y-m-d H:i:s');


/* =========================================
   CREATE RATING JSON
========================================= */

$rating_array = [];
foreach ($label_texts as $k => $label_text) {
    $rating_array[] = [
        'label_text' => sanitize_input($conn, $label_text),
        'score' => sanitize_input($conn, $scores[$k] ?? '')

    ];
}
$rating_json = json_encode($rating_array);


/* =========================================
   CHECK QUESTION USED IN SURVEY
========================================= */

$sql_check = "SELECT COUNT(*) AS cnt
FROM audit_servey_details
WHERE question_id = '$id'";
$result_check = mysqli_query($conn, $sql_check);

if ($result_check) {
    $row = mysqli_fetch_assoc($result_check);
    $count = $row['cnt'];

    /* =========================================
       IF USED IN SURVEY
       CREATE NEW VERSION
    ========================================= */
//  -- maximum_marks,
    //  -- '$maximum_marks_y',
    // if ($count > 0) {

        // OLD RECORD INACTIVE
        // $sql_update_old = "UPDATE questions_audit
        // SET status = '0'
        // WHERE id = '$id'";
        
        // $sql_update_old = "UPDATE questions_audit
        // SET status = '0'
        // WHERE id = '$id'";
        
        // mysqli_query($conn, $sql_update_old);
        // INSERT NEW RECORD
    //     $sql_insert = "INSERT INTO questions_audit
    //     (
    //         dept_id,
    //         key_activity,
    //         audit_parameter,
           
    //         rating,
    //         row_created_on,
    //         status
    //     )
    //     VALUES
    //     (
    //         '$dept_id_y',
    //         '$key_activity_y',
    //         '$audit_parameter_y',
       
    //         '$rating_json',
    //         '$co',
    //         '1'
    //     )";

    //     mysqli_query($conn, $sql_insert);

    // }

    /* =========================================
       NORMAL UPDATE
    ========================================= */ 
    // else {
        $sql_update = "UPDATE questions_audit SET
        dept_id = '$dept_id_y',
        key_activity = '$key_activity_y',
        audit_parameter = '$audit_parameter_y',
        maximum_marks = '$maximum_marks_y',
        rating = '$rating_json'
        WHERE id = '$id'";
        mysqli_query($conn, $sql_update);
    // }

} else {
    echo "Error checking record : " . mysqli_error($conn);
    exit;
}
mysqli_close($conn);
header("Location: ../views/audit_parameters.php");

exit;

?>