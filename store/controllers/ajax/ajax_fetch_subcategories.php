<?php
include 'connection.php';
if (isset($_POST['category_id'])) {
    $categoryId = $_POST['category_id'];

    // Sanitize input
    $categoryId = mysqli_real_escape_string($conn, $categoryId);

    $query = "SELECT id, subcategory_name FROM festive_checklist_subcategory 
              WHERE festive_checklist_category_id = '$categoryId' AND status = '1'";

    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='" . $row['id'] . "'>" . $row['subcategory_name'] . "</option>";
    }
}
?>
