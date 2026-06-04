<?php
ob_start(); // Start output buffering
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $missmatchDate = isset($_POST['missmatchDate']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['missmatchDate']))) : '';
    $emp_code = isset($_POST['empcode1']) ? trim($_POST['empcode1']) : '';


    // Array inputs
    $divisions = $_POST['division_ids'] ?? [];
    $departments = $_POST['department_id_add'] ?? [];
    $barcodes = $_POST['barcode'] ?? [];
    $product_written_prices = $_POST['product_written_price'] ?? [];
    $system_prices = $_POST['system_price'] ?? [];
    $differences = $_POST['difference'] ?? [];

    $created_on = date('Y-m-d H:i:s');
    $status = 1;


    // Loop through each row
    for ($i = 0; $i < count($barcodes); $i++) {
        $division_id = sanitize_input($conn, $divisions[$i]);
        $department_id = sanitize_input($conn, $departments[$i]);
        $barcode = sanitize_input($conn, $barcodes[$i]);
        $product_written_price = sanitize_input($conn, $product_written_prices[$i]);
        $system_price = sanitize_input($conn, $system_prices[$i]);
        $difference = sanitize_input($conn, $differences[$i]);

        $division=fetch_data($conn,'fmcg_price_mismatch_division_department_controll_setting','id',$division_id);
         $division_no = $division['division_id'];

        //    $division_namefetch =fetch_data($conn,'pi_department','department_name',$department_id);
        //    $department_no = $division_namefetch['id'];

        $query = "INSERT INTO `fmcg_price_mismatch` 
        (`price_mismatch_date`, `store_id`, `division`, `department`, `barcode`, `product_written_price`, `system_price`, `difference`, `s1`, `s1_created_on`, `status`) 
        VALUES 
        ('$missmatchDate', '$current_store_id', '$division_no', '$department_id', '$barcode', '$product_written_price', '$system_price', '$difference', '$emp_code', '$created_on', '$status')";
        // echo $query;

// echo $query."<br>";
        mysqli_query($conn, $query);

    }

    header("Location: ../views/fmcg_price_mismatch.php");
    exit;


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
}
?>