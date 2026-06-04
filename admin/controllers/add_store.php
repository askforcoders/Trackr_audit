<?php
//  include '../includes/check.php';

//  include '../includes/functions.php';


//  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $store_name = $_POST['store_name'];
//     $site_code = $_POST['site_code'];
//     $address = $_POST['address'];
//     $pincode = $_POST['pincode'];
//     $region = $_POST['region'];
//     $zone = $_POST['zone'];
//     $store_mail_id = $_POST['store_mail_id'];
//     $store_mobile_number = $_POST['store_mobile_number'];
//     $username = $_POST['username'];
//     $password = $_POST['password'];
//     $row_created_on = date('Y-m-d H:i:s');
//     // Insert into stores table
//     $insert_store = "INSERT INTO stores (store_name, site_code, address, pincode, region, zone, store_mail_id, store_mobile_number,row_created_on,status) 
//                      VALUES ('$store_name', '$site_code', '$address', '$pincode', '$region', '$zone', '$store_mail_id', '$store_mobile_number','$row_created_on','1')";
    
//     if (mysqli_query($conn, $insert_store)) {
//         $store_id = mysqli_insert_id($conn); // Get last inserted store ID

//         // Insert into store_user table
//         $insert_user = "INSERT INTO store_user (`user_category_id`,`store_id`, `username`, `password`,`row_created_on`,`status`)VALUES ('3','$store_id', '$username', '$password','$row_created_on','1')";
        
//         if (!mysqli_query($conn, $insert_user)) {
           
//             echo "Error: " . mysqli_error($conn);
//         }
 
//     }
// }

// header("Location: ../views/store.php");
?>   
   <!-- header("Location: ../views/store.php"); -->


   <?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch all form fields safely
    $fields = [
        'store_name',
        'site_code',
        'address',
        'pincode',
        'region',
        'zone',
        'store_type',
        'doo',
        'area',
        'store_grade_23_24',
        'latitude',
        'longitude',
        'districts',
        'city',
        'state',
        'tier',
        'store_nature',
        'type',
        'store_mail_id',
        'store_mobile_number',
        'rm',
        'rm_mail_id',
        'rm_mobile_number',
        'rom',
        'rom_mail_id',
        'rom_mobile_number',
        'zbh_name',
        'zbh_mail',
        'zbh_mob_no',
        'zcoe_name',
        'zcoe_mail',
        'zcoe_mob_no',
        'zhr_name',
        'zhr_mail',
        'zhr_mob_no',
        'zonal_maintenance_name',
        'zonal_maintenance_email',
        'zonal_maintenance_no',
        'ho_maintenance_name',
        'ho_maintenance_email',
        'ho_maintenance_no',
        'zonal_security_support_name',
        'zonal_security_support_email_id',
        'zonal_security_support_number',
        'ho_security_support_name',
        'ho_security_support_email_id',
        'ho_security_support_number',
        'zonal_marketing_support_name',
        'zonal_marketing_support_email_id',
        'zonal_marketing_support_number',
        'l1_ho_marketing_support_name',
        'l1_ho_marketing_support_email_id',
        'l1_ho_marketing_support_number',
        'l2_ho_marketing_support_name',
        'l2_ho_marketing_support_email_id',
        'l2_ho_marketing_support_number',
        'zonal_accountant_name',
        'zonal_accountant_email',
        'zonal_accountant_number',
        'ho_account_support_name',
        'ho_account_support_email_id',
        'ho_account_support_number',
        'region_vm_name',
        'region_vm_email_id',
        'region_vm_number',
        'zonal_it_support_name',
        'zonal_it_support_email',
        'zonal_it_support_number',
        'status'
    ];

    // Build values array
    $values = [];
    foreach ($fields as $field) {
        $val = isset($_POST[$field]) ? sanitize_input($conn, $_POST[$field]) : '';
        $values[$field] = $val;
    }

    // Additional fields not in form but required:
    $row_created_on = date('Y-m-d H:i:s');
    

    // Build INSERT query
    $columns_sql = implode(", ", array_map(function($f) {
        return "`$f`";
    }, array_keys($values)));

    $values_sql = implode(", ", array_map(function($v) {
        return "'" . $v . "'";
    }, array_values($values)));

    $insert_store = "
        INSERT INTO `stores` 
        ($columns_sql, `row_created_on`)
        VALUES 
        ($values_sql, '$row_created_on')
    ";

    if (mysqli_query($conn, $insert_store)) {
        $store_id = mysqli_insert_id($conn);
   

        // Handle user insert into store_user table
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $insert_user = "
            INSERT INTO store_user
            (`user_category_id`, `store_id`, `username`, `password`, `row_created_on`, `status`)
            VALUES 
            ('3', '$store_id', '$username', '$password', '$row_created_on', '1')
        ";

        if (!mysqli_query($conn, $insert_user)) {
            echo "Error inserting user: " . mysqli_error($conn);
            exit;
        }
    } else {
        echo "Error inserting store: " . mysqli_error($conn);
        exit;
    }
}

header("Location: ../views/store_new.php");
exit;
?>