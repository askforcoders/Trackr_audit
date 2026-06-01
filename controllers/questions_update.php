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

    if ($count > 0) {

        // OLD RECORD INACTIVE
        $sql_update_old = "UPDATE questions_audit
        SET status = '0'
        WHERE id = '$id'";
        mysqli_query($conn, $sql_update_old);
        // INSERT NEW RECORD
        $sql_insert = "INSERT INTO questions_audit
        (
            dept_id,
            key_activity,
            audit_parameter,
            -- maximum_marks,
            rating,
            row_created_on,
            status
        )
        VALUES
        (
            '$dept_id_y',
            '$key_activity_y',
            '$audit_parameter_y',
            -- '$maximum_marks_y',
            '$rating_json',
            '$co',
            '1'
        )";

        mysqli_query($conn, $sql_insert);

    }

    /* =========================================
       NORMAL UPDATE
    ========================================= */ 
    else {
        $sql_update = "UPDATE questions_audit SET
        dept_id = '$dept_id_y',
        key_activity = '$key_activity_y',
        audit_parameter = '$audit_parameter_y',
        maximum_marks = '$maximum_marks_y',
        rating = '$rating_json'
        WHERE id = '$id'";
        mysqli_query($conn, $sql_update);
    }

} else {
    echo "Error checking record : " . mysqli_error($conn);
    exit;
}
mysqli_close($conn);
header("Location: ../views/audit_parameters.php");

exit;

?>