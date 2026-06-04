<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $audit_date = mysqli_real_escape_string($conn, $_POST['festive_date']);
    $category_id = intval($_POST['category_id']);
    $sub_category_id = intval($_POST['sub_category_id']);
    $empcode = mysqli_real_escape_string($conn, $_POST['empcode']);


  
    if (!isset($_POST['answer']) || !is_array($_POST['answer'])) {
        echo "<div class='alert alert-danger'>No answers submitted.</div>";
        exit;
    }

    $insert_count = 0;
    foreach ($_POST['answer'] as $question_id => $selected_value) {
        $question_id = intval($question_id);
        $selected_value = intval($selected_value); 

        $insert_sql = "INSERT INTO festive_checklist_for_store 
        (`date`, `festive_checklist_id`, `question_id`,`answer`, `s1`, `s1_created_on`, `store_id`, `status`) 
        VALUES 
        ('$audit_date', '$category_id', '$question_id', '$selected_value','$empcode', NOW(), '$current_store_id','1')";

        if (mysqli_query($conn, $insert_sql)) {
            $insert_count++;
        }
    }

    if ($insert_count > 0) {
        echo "<div class='alert alert-success'>$insert_count record(s) inserted successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to insert answers.</div>";
    }
}
 header("Location: ../views/festive_checklist_for_store.php");
    
?>

