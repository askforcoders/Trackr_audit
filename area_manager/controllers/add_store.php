<?php
 include '../includes/check.php';

 include '../includes/functions.php';


 if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $store_name = $_POST['store_name'];
    $site_code = $_POST['site_code'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $region = $_POST['region'];
    $zone = $_POST['zone'];
    $store_mail_id = $_POST['store_mail_id'];
    $store_mobile_number = $_POST['store_mobile_number'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $row_created_on = date('Y-m-d H:i:s');
    // Insert into stores table
    $insert_store = "INSERT INTO stores (store_name, site_code, address, pincode, region, zone, store_mail_id, store_mobile_number,row_created_on,status) 
                     VALUES ('$store_name', '$site_code', '$address', '$pincode', '$region', '$zone', '$store_mail_id', '$store_mobile_number','$row_created_on','1')";
    
    if (mysqli_query($conn, $insert_store)) {
        $store_id = mysqli_insert_id($conn); // Get last inserted store ID

        // Insert into store_user table
        $insert_user = "INSERT INTO store_user (`user_category_id`,`store_id`, `username`, `password`,`row_created_on`,`status`)VALUES ('3','$store_id', '$username', '$password','$row_created_on','1')";
        
        if (!mysqli_query($conn, $insert_user)) {
           
            echo "Error: " . mysqli_error($conn);
        }
 
    }
}

header("Location: ../views/store.php");
?>



       
   <!-- header("Location: ../views/store.php"); -->


