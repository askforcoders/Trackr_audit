<?php
include '../includes/check.php';
include '../includes/functions.php';


$festive_date   = sanitize_input($conn, $_POST['festive_date'] ?? '');
$empcode        = sanitize_input($conn, $_POST['empcode'] ?? '');
$category_id    = intval($_POST['category_id'] ?? 0);
$question_ids   = $_POST['question_id'] ?? [];
$answers        = $_POST['answer'] ?? [];




// Step 1: Insert into festive_checklist_for_store (Main)
$sql_main = "INSERT INTO festive_checklist_for_store 
    (festive_category_id, festive_date,s1, s1_created_on, status, store_id)
    VALUES ('$category_id', '$festive_date','$empcode', NOW(), 1, '$current_store_id')";

mysqli_query($conn, $sql_main);
    $main_id = mysqli_insert_id($conn); // get the generated ID


// Step 2: Insert questions into festive_checklist_for_store_details
foreach ($question_ids as $qid) {
    $qid = intval($qid);
    $ans = isset($answers[$qid]) ? intval($answers[$qid]) : 0;


    echo "Q id". $qid." ANS - ".$ans ."<br>";
    $sql_detail = "INSERT INTO festive_checklist_for_store_details 
        (festive_checklist_for_store_id, question_id, answer, status)
        VALUES ('$main_id', '$qid', '$ans', 1)";
  mysqli_query($conn, $sql_detail);
 
  

}
header('Location: ../views/festive_checklist_for_store.php');
exit;
?>
