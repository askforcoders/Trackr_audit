<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize all inputs
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    $division = sanitize_input($conn, $_POST['division_ids']);
    list($division_id, $setting_id) = explode("|", $division);

    $department = sanitize_input($conn, $_POST['department_ids']);
    $barcode = sanitize_input($conn, $_POST['barcode']);

    $product_written_price = isset($_POST['product_written_price']) ? floatval($_POST['product_written_price']) : 0;
    $system_price = isset($_POST['system_price']) ? floatval($_POST['system_price']) : 0;
    $difference = $system_price - $product_written_price;

    $edited_by_emp_code = sanitize_input($conn, $_POST['edited_by_emp_code']);


    // Build the update query
    $sql = "UPDATE fmcg_price_mismatch SET 
                division = '$division_id',
                department = '$department',
                barcode = '$barcode',
                product_written_price = '$product_written_price',
                system_price = '$system_price',
                difference = '$difference',
                edited_by = '$edited_by_emp_code'
            WHERE id = '$id'";
// echo $sql;
    if (mysqli_query($conn, $sql)) {
        echo mysqli_error($conn);
        echo "Record updated successfully.";
        echo $sql;
        header("Location: ../views/fmcg_price_mismatch.php"); // Uncomment for redirect
        exit;
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>

