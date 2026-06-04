<?php
include '../includes/check.php';
include '../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['category_name'])) {
    $names = $_POST['category_name'];
    $successCount = 0;
     $now = date('Y-m-d H:i:s');

    foreach ($names as $name) {
        $name = sanitize_input($conn, $name);
        if (!empty($name)) {
            $sql = "INSERT INTO registers (register_category,register_name, file_name,icon, row_created_on, status) VALUES ('3','$name','NULL','NULL', NOW(), '0')";
            if (mysqli_query($conn, $sql)) {
                $successCount++;
            }
        }
    }
    echo "$successCount Category(ies) Added Successfully!";
    mysqli_close($conn);
}
?>
