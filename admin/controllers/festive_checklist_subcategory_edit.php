<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = sanitize_input($conn, $_POST['edit_id']);
    $category_id = sanitize_input($conn, $_POST['edit_category_id']);
    $subcategory_name = sanitize_input($conn, $_POST['edit_subcategory_name']);

    if (!empty($id) && !empty($category_id) && !empty($subcategory_name)) {
        $subcategory_name = mysqli_real_escape_string($conn, $subcategory_name);

        $sql = "UPDATE festive_checklist_subcategory 
                SET festive_checklist_category_id='$category_id', 
                    subcategory_name='$subcategory_name' 
                WHERE id='$id'";
        mysqli_query($conn, $sql);
    }

    header("Location: ../views/festive_checklist_subcategory.php");
    exit;
}
?>
