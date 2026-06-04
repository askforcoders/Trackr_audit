<?php
include '../includes/check.php';
include '../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_ids = $_POST['category_id'];
    $sub_categories = $_POST['sub_category'];
    $dttime=date("Y-m-d H:i:s");

    foreach ($sub_categories as $index => $subcat) {
        // $subcat = trim($sub_categories[$index]);

        if (!empty($category_ids) && !empty($subcat)) {
            $subcat = sanitize_input($conn, $subcat);

            $insert = "INSERT INTO `festive_checklist_subcategory`(`festive_checklist_category_id`, `subcategory_name`, `row_created_on`, `status`) VALUES ('$category_ids','$subcat','$dttime','1')";
            mysqli_query($conn, $insert);
        }
    }
mysqli_close($conn);
   header("location:../views/festive_checklist_subcategory.php");
   exit;
}
?>
