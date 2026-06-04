<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../includes/check.php';
include '../includes/functions.php';

$co = date('Y-m-d H:i:s');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    /* =========================================================
       ADD QUESTION
    ========================================================= */
    case 'add':

        $dept_id_x = sanitize_input($conn, $_POST['dept_id']);

        $key_activities = $_POST['key_activity'] ?? [];
        $audit_parameters = $_POST['audit_parameter'] ?? [];
        $label_texts = $_POST['label_text'] ?? [];
        $scores = $_POST['score'] ?? [];

        foreach ($key_activities as $index => $key_activity) {

            $row_id = $index + 1;

            $ka = sanitize_input($conn, $key_activity);
            $ap = sanitize_input($conn, $audit_parameters[$index] ?? '');

            /* =========================
               CREATE RATING JSON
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
                rating,
                row_created_on,
                status
            )
            VALUES
            (
                '$dept_id_x',
                '$ka',
                '$ap',
                '$rating_json',
                '$co',
                '1'
            )";

            mysqli_query($conn, $sql);
        }

        header('Location: ../views/audit_parameters.php');

        break;

    /* =========================================================
       UPDATE QUESTION
    ========================================================= */
    case 'edit':

        $id = sanitize_input($conn, $_POST['id_E']);

        $dept_id_y = sanitize_input($conn, $_POST['dept_id_E']);
        $key_activity_y = sanitize_input($conn, $_POST['key_activity_E']);
        $audit_parameter_y = sanitize_input($conn, $_POST['audit_parameter_E']);

        $label_texts = $_POST['label_text_E'] ?? [];
        $scores = $_POST['score_E'] ?? [];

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

            $sql_update = "UPDATE questions_audit SET
                dept_id = '$dept_id_y',
                key_activity = '$key_activity_y',
                audit_parameter = '$audit_parameter_y',
                rating = '$rating_json'
                WHERE id = '$id'";

            mysqli_query($conn, $sql_update);
            header('Location: ../views/audit_parameters.php');
        }

        break;

    /* =========================================================
       DELETE QUESTION
    ========================================================= */
    case 'delete':

        $id = sanitize_input($conn, $_GET['id']);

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
               IF USED THEN CANNOT DELETE
            ========================================= */

            if ($count > 0) {
                header('Location: ../views/audit_parameters.php?msg=already_used');
                exit;

            } else {

                /* =========================================
                   DELETE RECORD
                ========================================= */

                $sql_delete = "DELETE FROM questions_audit
                WHERE id = '$id'";

                if (mysqli_query($conn, $sql_delete)) {

                    header('Location: ../views/audit_parameters.php?msg=deleted');
                    exit;

                } else {

                    echo "Delete Error : " . mysqli_error($conn);
                    exit;
                }
            }

        } 

        break;

    /* =========================================================
       INVALID ACTION
    ========================================================= */
    default:

        echo "Invalid Action";
        exit;
}
?>