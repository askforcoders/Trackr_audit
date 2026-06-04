<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch and sanitize input values
    $id = intval($_POST['id_E']);
    $category_id = sanitize_input($conn, $_POST['category_id']);
    $subcategory_id = sanitize_input($conn, $_POST['sub_category_id']);
    $question = sanitize_input($conn, trim($_POST['edit_questions']));

    // Prepare update query
    $update_query = "UPDATE festive_checklist SET 
        festive_checklist_category_id = '$category_id',
        festive_checklist_subcategory_id = '$subcategory_id',
        question = '$question'
        WHERE id = '$id'";

    // Execute the query
    if (mysqli_query($conn, $update_query)) {
        // Optionally redirect
        header("Location: ../views/festive_checklist.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
mysqli_close($conn);
?>

