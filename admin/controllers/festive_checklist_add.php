<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $sub_category_id = isset($_POST['sub_category_id']) ? (int)$_POST['sub_category_id'] : 0;
    $questions = isset($_POST['questions']) ? $_POST['questions'] : [];
    $created_on = date('Y-m-d H:i:s');
 
    if ($category_id > 0 && !empty($questions)) {

        foreach ($questions as $question) {
            $question = trim(sanitize_input($conn, $question));
            if ($question !== '') {
                $insert_sql = "INSERT INTO `festive_checklist`(`festive_checklist_category_id`, `festive_checklist_subcategory_id`, `question`, `row_created_on`,`status`) VALUES ('$category_id ','$sub_category_id','$question','$created_on','1')";
                mysqli_query($conn, $insert_sql);
            }
        }
        // echo "<script>alert('Questions added successfully!'); window.location.";
    } else {
        echo "<script>alert('Please select category and enter at least one question');</script>";
    }
    mysqli_close($conn);
    header("location:../views/festive_checklist.php");
}
?>
