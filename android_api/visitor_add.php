<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php');

function json_out($ok, $data=null, $error=null, $code=200){
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== REQUIRED FIELDS ===== */
$required = [
    'visitor_type',
    'visitorDate',
    'visitorName',
    'contactNumber',
    'purpose',
    'entryTime',
    'store_id',
    's1_employee_code'
];

foreach ($required as $r) {
    if (!isset($_GET[$r]) || trim($_GET[$r]) === '') {
        json_out(false, null, "MISSING_$r", 422);
    }
}

/* ===== SANITIZE ===== */
$visitor_type       = mysqli_real_escape_string($conn, $_GET['visitor_type']);
$visitor_type_data  = isset($_GET['visitor_type_data']) ? mysqli_real_escape_string($conn, $_GET['visitor_type_data']) : '';
$rm_rom_name        = isset($_GET['rm_rom_name']) ? mysqli_real_escape_string($conn, $_GET['rm_rom_name']) : '';
$visitorDate        = mysqli_real_escape_string($conn, $_GET['visitorDate']);
$visitorName        = mysqli_real_escape_string($conn, $_GET['visitorName']);
$contactNumber      = mysqli_real_escape_string($conn, $_GET['contactNumber']);
$address            = isset($_GET['address']) ? mysqli_real_escape_string($conn, $_GET['address']) : '';
$purpose            = mysqli_real_escape_string($conn, $_GET['purpose']);
$valuables          = isset($_GET['valuables']) ? mysqli_real_escape_string($conn, $_GET['valuables']) : '';
$entryTime          = mysqli_real_escape_string($conn, $_GET['entryTime']);
$store_id           = intval($_GET['store_id']);
$s1                 = mysqli_real_escape_string($conn, $_GET['s1_employee_code']);

$now = date('Y-m-d H:i:s');

/* ===== INSERT ===== */
$sql = "
INSERT INTO visitor_records
(visitor_type, visitor_type_data, rm_rom_name, valuables, visitor_date,
 visitor_name, contact_number, address, purpose, entry_time,
 s1, s1_created_on, status, store_id)
VALUES
('$visitor_type','$visitor_type_data','$rm_rom_name','$valuables','$visitorDate',
 '$visitorName','$contactNumber','$address','$purpose','$entryTime',
 '$s1','$now',1,$store_id)
";

if (!mysqli_query($conn, $sql)) {
    json_out(false, null, "DB_INSERT_FAILED: ".mysqli_error($conn), 500);
}

$record_id = mysqli_insert_id($conn);

/* ===== RESPONSE ===== */
json_out(true, [
    "created"   => true,
    "record_id" => $record_id
]);
?>