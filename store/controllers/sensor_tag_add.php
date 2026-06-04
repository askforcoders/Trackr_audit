<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $scrapDate = sanitize_input($conn, $_POST['scrapDate'] ?? '');
    $empcode1 = sanitize_input($conn, $_POST['empcode1'] ?? '');
    $questions = $_POST['q'] ?? [];
    $created_on = date("Y-m-d H:i:s");

    if (empty($scrapDate) || empty($empcode1) || empty($questions)) {
        die("Required fields are missing.");
    }

    // Insert into sensor_tag_main
    $insert_main_sql = "INSERT INTO sensor_tag_main (sensor_tag_date,store_id, s1, s1_created_on, status)
     VALUES ('$scrapDate','$current_store_id', '$empcode1', '$created_on', '1')";
    if (mysqli_query($conn, $insert_main_sql)) {
        $sensor_tag_id = mysqli_insert_id($conn);
    } else {
        die("Error inserting into sensor_tag_main: " . mysqli_error($conn));
    }

    // Insert answers
    foreach ($questions as $question_id => $answer) {
        $question_id = (int) $question_id;
        $answer = sanitize_input($conn, $answer);
        $insert_answer_sql = "INSERT INTO sensor_tag_answers (sensor_tag_id, question_id, answer, `s1`, `s1_created_on`, status)
              VALUES ('$sensor_tag_id', '$question_id', '$answer', '$empcode1', '$created_on', '1')";
        mysqli_query($conn, $insert_answer_sql);
    }
        // echo "Sensor Tag data saved successfully.";
   header("location:../views/sensor_tag.php");
}
?>