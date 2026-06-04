<?php
 include '../includes/check.php';

 include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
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

    // Update stores table
    $update_store = "UPDATE stores SET 
        store_name='$store_name',
        site_code='$site_code',
        address='$address',
        pincode='$pincode',
        region='$region',
        zone='$zone',
        store_mail_id='$store_mail_id',
        store_mobile_number='$store_mobile_number' 
        WHERE id='$id'";
    
    // Update store_user table
    $update_user = "UPDATE store_user SET 
        username='$username', 
        password='$password' 
        WHERE store_id='$id'";



echo $update_store."----------".$update_user;

   mysqli_query($conn, $update_store);
   
   mysqli_query($conn, $update_user);
       
//    header("Location: ../views/store.php");
}

?>