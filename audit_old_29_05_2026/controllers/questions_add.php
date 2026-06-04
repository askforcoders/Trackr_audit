<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/check.php';
include '../includes/functions.php';

$co = date('Y-m-d H:i:s');

$dept_id_x = sanitize_input($conn, $_POST['dept_id']);

$key_activities = $_POST['key_activity'] ?? [];
$audit_parameters = $_POST['audit_parameter'] ?? [];
// $maximum_marks = $_POST['maximum_marks'] ?? [];
$label_texts = $_POST['label_text'] ?? [];
$scores = $_POST['score'] ?? [];

// print_r($_POST);
// exit;
foreach ($key_activities as $index => $key_activity) {

    $row_id = $index + 1;

    $ka = sanitize_input($conn, $key_activity);
    $ap = sanitize_input($conn, $audit_parameters[$index] ?? '');
    // $mm = sanitize_input($conn, $maximum_marks[$index] ?? '');

    /* =========================
       CREATE JSON
    ========================= */

    $rating_array = [];

    if (isset($label_texts[$row_id])) {

        foreach ($label_texts[$row_id] as $k => $label_text) {

            $rating_array[] = [
                'label_text' => sanitize_input($conn, $label_text),
                'score' => sanitize_input($conn, $scores[$row_id][$k] ?? '')
            ];
        }
    }

    $rating_json = json_encode($rating_array);

    $sql = "INSERT INTO questions_audit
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
                '$dept_id_x',
                '$ka',
                '$ap',
                -- '$mm',
                '$rating_json',
                '$co',
                '1'
            )";

    mysqli_query($conn, $sql);
}
header('Location: ../views/audit_parameters.php');
exit;
?>