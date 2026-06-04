<?php
//  include '../includes/check.php';

//  include '../includes/functions.php';

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $id = $_POST['id'];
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

//     // Update stores table
//     $update_store = "UPDATE stores SET 
//         store_name='$store_name',
//         site_code='$site_code',
//         address='$address',
//         pincode='$pincode',
//         region='$region',
//         zone='$zone',
//         store_mail_id='$store_mail_id',
//         store_mobile_number='$store_mobile_number' 
//         WHERE id='$id'";

//     // Update store_user table
//     $update_user = "UPDATE store_user SET 
//         username='$username', 
//         password='$password' 
//         WHERE store_id='$id'";



// echo $update_store."----------".$update_user;

//    mysqli_query($conn, $update_store);

//    mysqli_query($conn, $update_user);

// //    header("Location: ../views/store.php");
// }

?>
<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $id = sanitize_input($conn, $_POST['id']);
    $store_name = sanitize_input($conn, $_POST['store_name']);
    $site_code = sanitize_input($conn, $_POST['site_code']);
    $address = sanitize_input($conn, $_POST['address']);
    $pincode = sanitize_input($conn, $_POST['pincode']);
    $region = sanitize_input($conn, $_POST['region']);
    $zone = sanitize_input($conn, $_POST['zone']);
    $store_type = sanitize_input($conn, $_POST['store_type']);
    $doo = sanitize_input($conn, $_POST['doo']);
    $store_mail_id = sanitize_input($conn, $_POST['store_mail_id']);
    $area = sanitize_input($conn, $_POST['area']);
    $store_grade_23_24 = sanitize_input($conn, $_POST['store_grade_23_24']);
    $latitude = sanitize_input($conn, $_POST['latitude']);
    $longitude = sanitize_input($conn, $_POST['longitude']);
    $districts = sanitize_input($conn, $_POST['districts']);
    $city = sanitize_input($conn, $_POST['city']);
    $state = sanitize_input($conn, $_POST['state']);
    $tier = sanitize_input($conn, $_POST['tier']);
    $store_nature = sanitize_input($conn, $_POST['store_nature']);
    $type = sanitize_input($conn, $_POST['type']);
    $store_mail_id = sanitize_input($conn, $_POST['store_mail_id']);
    $store_mobile_number = sanitize_input($conn, $_POST['store_mobile_number']);
    $rm = sanitize_input($conn, $_POST['rm']);
    $rm_mail_id = sanitize_input($conn, $_POST['rm_mail_id']);
    $rm_mobile_number = sanitize_input($conn, $_POST['rm_mobile_number']);
    $rom = sanitize_input($conn, $_POST['rom']);
    $rom_mail_id = sanitize_input($conn, $_POST['rom_mail_id']);
    $rom_mobile_number = sanitize_input($conn, $_POST['rom_mobile_number']);
    $zbh_name = sanitize_input($conn, $_POST['zbh_name']);
    $zbh_mail = sanitize_input($conn, $_POST['zbh_mail']);
    $zbh_mob_no = sanitize_input($conn, $_POST['zbh_mob_no']);
    $zcoe_name = sanitize_input($conn, $_POST['zcoe_name']);
    $zcoe_mail = sanitize_input($conn, $_POST['zcoe_mail']);
    $zcoe_mob_no = sanitize_input($conn, $_POST['zcoe_mob_no']);
    $zhr_name = sanitize_input($conn, $_POST['zhr_name']);
    $zhr_mail = sanitize_input($conn, $_POST['zhr_mail']);
    $zhr_mob_no = sanitize_input($conn, $_POST['zhr_mob_no']);

    // Optional: hash password instead of saving plain text
    // $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // All additional fields (sanitize if they exist in POST)
    $zonal_maintenance_name = sanitize_input($conn, $_POST['zonal_maintenance_name'] ?? '');
    $zonal_maintenance_email = sanitize_input($conn, $_POST['zonal_maintenance_email'] ?? '');
    $zonal_maintenance_no = sanitize_input($conn, $_POST['zonal_maintenance_no'] ?? '');
    $ho_maintenance_name = sanitize_input($conn, $_POST['ho_maintenance_name'] ?? '');
    $ho_maintenance_email = sanitize_input($conn, $_POST['ho_maintenance_email'] ?? '');
    $ho_maintenance_no = sanitize_input($conn, $_POST['ho_maintenance_no'] ?? '');
    $zonal_security_support_name = sanitize_input($conn, $_POST['zonal_security_support_name'] ?? '');
    $zonal_security_support_email_id = sanitize_input($conn, $_POST['zonal_security_support_email_id'] ?? '');
    $zonal_security_support_number = sanitize_input($conn, $_POST['zonal_security_support_number'] ?? '');
    $ho_security_support_name = sanitize_input($conn, $_POST['ho_security_support_name'] ?? '');
    $ho_security_support_email_id = sanitize_input($conn, $_POST['ho_security_support_email_id'] ?? '');
    $ho_security_support_number = sanitize_input($conn, $_POST['ho_security_support_number'] ?? '');
    $zonal_marketing_support_name = sanitize_input($conn, $_POST['zonal_marketing_support_name'] ?? '');
    $zonal_marketing_support_email_id = sanitize_input($conn, $_POST['zonal_marketing_support_email_id'] ?? '');
    $zonal_marketing_support_number = sanitize_input($conn, $_POST['zonal_marketing_support_number'] ?? '');
    $l1_ho_marketing_support_name = sanitize_input($conn, $_POST['l1_ho_marketing_support_name'] ?? '');
    $l1_ho_marketing_support_email_id = sanitize_input($conn, $_POST['l1_ho_marketing_support_email_id'] ?? '');
    $l1_ho_marketing_support_number = sanitize_input($conn, $_POST['l1_ho_marketing_support_number'] ?? '');
    $l2_ho_marketing_support_name = sanitize_input($conn, $_POST['l2_ho_marketing_support_name'] ?? '');
    $l2_ho_marketing_support_email_id = sanitize_input($conn, $_POST['l2_ho_marketing_support_email_id'] ?? '');
    $l2_ho_marketing_support_number = sanitize_input($conn, $_POST['l2_ho_marketing_support_number'] ?? '');
    $zonal_accountant_name = sanitize_input($conn, $_POST['zonal_accountant_name'] ?? '');
    $zonal_accountant_email = sanitize_input($conn, $_POST['zonal_accountant_email'] ?? '');
    $zonal_accountant_number = sanitize_input($conn, $_POST['zonal_accountant_number'] ?? '');
    $ho_account_support_name = sanitize_input($conn, $_POST['ho_account_support_name'] ?? '');
    $ho_account_support_email_id = sanitize_input($conn, $_POST['ho_account_support_email_id'] ?? '');
    $ho_account_support_number = sanitize_input($conn, $_POST['ho_account_support_number'] ?? '');
    $region_vm_name = sanitize_input($conn, $_POST['region_vm_name'] ?? '');
    $region_vm_email_id = sanitize_input($conn, $_POST['region_vm_email_id'] ?? '');
    $region_vm_number = sanitize_input($conn, $_POST['region_vm_number'] ?? '');
    $zonal_it_support_name = sanitize_input($conn, $_POST['zonal_it_support_name'] ?? '');
    $zonal_it_support_email = sanitize_input($conn, $_POST['zonal_it_support_email'] ?? '');
    $zonal_it_support_number = sanitize_input($conn, $_POST['zonal_it_support_number'] ?? '');
    $row_created_on = sanitize_input($conn, $_POST['row_created_on'] ?? '');
    $active_date_time = sanitize_input($conn, $_POST['active_date_time'] ?? '');
    $inactive_date_time = sanitize_input($conn, $_POST['inactive_date_time'] ?? '');
    // $status = sanitize_input($conn, $_POST['status'] ?? '');
    // Build UPDATE query for `stores` table

    $update_store = "UPDATE stores SET
        store_name = '$store_name',
        site_code = '$site_code',
        address = '$address',
        pincode = '$pincode',
        region = '$region',
        zone = '$zone',
        store_type = '$store_type',
        doo = '$doo',
        area ='$area',
        store_grade_23_24 ='$store_grade_23_24',
        latitude = '$latitude',
        longitude = '$longitude',
        districts = '$districts',
        city = '$city',
        state = '$state',
        tier = '$tier',
        store_nature = '$store_nature',
        type = '$type',
        store_mail_id = '$store_mail_id',
        store_mobile_number = '$store_mobile_number',
        rm = '$rm',
        rm_mail_id = '$rm_mail_id',
        rm_mobile_number = '$rm_mobile_number',
        rom = '$rom',
        rom_mail_id = '$rom_mail_id',
        rom_mobile_number = '$rom_mobile_number',
        zbh_name = '$zbh_name',
        zbh_mail = '$zbh_mail',
        zbh_mob_no = '$zbh_mob_no',
        zcoe_name = '$zcoe_name',
        zcoe_mail = '$zcoe_mail',
        zcoe_mob_no = '$zcoe_mob_no',
        zhr_name = '$zhr_name',
        zhr_mail = '$zhr_mail',
        zhr_mob_no = '$zhr_mob_no',
        zonal_maintenance_name = '$zonal_maintenance_name',
        zonal_maintenance_email = '$zonal_maintenance_email',
        zonal_maintenance_no = '$zonal_maintenance_no',
        ho_maintenance_name = '$ho_maintenance_name',
        ho_maintenance_email = '$ho_maintenance_email',
        ho_maintenance_no = '$ho_maintenance_no',
        zonal_security_support_name = '$zonal_security_support_name',
        zonal_security_support_email_id = '$zonal_security_support_email_id',
        zonal_security_support_number = '$zonal_security_support_number',
        ho_security_support_name = '$ho_security_support_name',
        ho_security_support_email_id = '$ho_security_support_email_id',
        ho_security_support_number = '$ho_security_support_number',
        zonal_marketing_support_name = '$zonal_marketing_support_name',
        zonal_marketing_support_email_id = '$zonal_marketing_support_email_id',
        zonal_marketing_support_number = '$zonal_marketing_support_number',
        l1_ho_marketing_support_name = '$l1_ho_marketing_support_name',
        l1_ho_marketing_support_email_id = '$l1_ho_marketing_support_email_id',
        l1_ho_marketing_support_number = '$l1_ho_marketing_support_number',
        l2_ho_marketing_support_name = '$l2_ho_marketing_support_name',
        l2_ho_marketing_support_email_id = '$l2_ho_marketing_support_email_id',
        l2_ho_marketing_support_number = '$l2_ho_marketing_support_number',
        zonal_accountant_name = '$zonal_accountant_name',
        zonal_accountant_email = '$zonal_accountant_email',
        zonal_accountant_number = '$zonal_accountant_number',
        ho_account_support_name = '$ho_account_support_name',
        ho_account_support_email_id = '$ho_account_support_email_id',
        ho_account_support_number = '$ho_account_support_number',
        region_vm_name = '$region_vm_name',
        region_vm_email_id = '$region_vm_email_id',
        region_vm_number = '$region_vm_number',
        zonal_it_support_name = '$zonal_it_support_name',
        zonal_it_support_email = '$zonal_it_support_email',
        zonal_it_support_number = '$zonal_it_support_number',
        row_created_on = '$row_created_on',
        active_date_time = '$active_date_time',
        inactive_date_time = '$inactive_date_time'
        WHERE id = '$id'";

    // Update store_user table
    // $update_user = "UPDATE store_user SET
    //     username = '$username',
    //     password = '$password'
    //     WHERE store_id = '$id'";

    // Execute queries
    $result_store = mysqli_query($conn, $update_store);
    // $result_user = mysqli_query($conn, $update_user);


    if ($result_store) {
        echo $update_store;
        // Success
        header("Location: ../views/store_new.php?msg=updated");
        exit;
    } else {
        echo "Error updating store: " . mysqli_error($conn);
        echo "<br>SQL: $update_store";
        echo "<br>SQL: $update_user";
    }
}
?>