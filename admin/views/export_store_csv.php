<?php
ob_start();

include '../includes/check.php';
include '../includes/functions.php';


// Set headers to force download of CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=store_export.csv');

$output = fopen('php://output', 'w');


$region = $_GET['region'] ?? '';
$zone = $_GET['zone'] ?? '';
$store_id = $_GET['store_id'] ?? '';

$where = "WHERE s.status = 1";

if (!empty($region)) {
    $where .= " AND s.region = '" . mysqli_real_escape_string($conn, $region) . "'";
}
if (!empty($zone)) {
    $where .= " AND s.zone = '" . mysqli_real_escape_string($conn, $zone) . "'";
}
if (!empty($store_id)) {
    $where .= " AND s.id = '" . intval($store_id) . "'";
}



// Column headers
$headers = [
    'store_name', 'site_code', 'address', 'pincode', 'region', 'zone', 'store_type', 'doo', 'area',
    'store_grade_23_24', 'latitude', 'longitude', 'districts', 'city', 'state', 'tier', 'store_nature', 'type',
    'store_mail_id', 'store_mobile_number', 'rm', 'rm_mail_id', 'rm_mobile_number',
    'rom', 'rom_mail_id', 'rom_mobile_number', 'zbh_name', 'zbh_mail', 'zbh_mob_no',
    'zcoe_name', 'zcoe_mail', 'zcoe_mob_no', 'zhr_name', 'zhr_mail', 'zhr_mob_no',
    'zonal_maintenance_name', 'zonal_maintenance_email', 'zonal_maintenance_no',
    'ho_maintenance_name', 'ho_maintenance_email', 'ho_maintenance_no',
    'zonal_security_support_name', 'zonal_security_support_email_id', 'zonal_security_support_number',
    'ho_security_support_name', 'ho_security_support_email_id', 'ho_security_support_number',
    'zonal_marketing_support_name', 'zonal_marketing_support_email_id', 'zonal_marketing_support_number',
    'l1_ho_marketing_support_name', 'l1_ho_marketing_support_email_id', 'l1_ho_marketing_support_number',
    'l2_ho_marketing_support_name', 'l2_ho_marketing_support_email_id', 'l2_ho_marketing_support_number',
    'zonal_accountant_name', 'zonal_accountant_email', 'zonal_accountant_number',
    'ho_account_support_name', 'ho_account_support_email_id', 'ho_account_support_number',
    'region_vm_name', 'region_vm_email_id', 'region_vm_number',
    'zonal_it_support_name', 'zonal_it_support_email', 'zonal_it_support_number',
    'username', 'password', 'status'
];

fputcsv($output, $headers);

// Fetch data
$query = "
    SELECT 
        s.*, 
        su.username, 
        su.password
    FROM 
        stores s 
    LEFT JOIN 
        store_user su ON su.store_id = s.id AND su.user_category_id = 3
  $where
";
$result = mysqli_query($conn, $query);

// Output rows
while ($row = mysqli_fetch_assoc($result)) {
    $csv_row = [];
    foreach ($headers as $col) {
        $csv_row[] = $row[$col] ?? ''; // ensure missing columns don't break it
    }
    fputcsv($output, $csv_row);
}

fclose($output);
exit;




?>