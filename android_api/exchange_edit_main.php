<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode([
        "ok"=>$ok,
        "data"=>$data,
        "error"=>$error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== REQUIRED ===== */
$required = [
    'record_id',
    'exchange_date',
    'bill_no',
    'bill_date',
    'credit_note',
    'gate_pass',
    'customer_mobile',
    'edited_by'
];

foreach ($required as $r) {
    if (!isset($_GET[$r]) || trim($_GET[$r])==='') {
        json_out(false,null,"MISSING_$r",422);
    }
}

/* ===== SANITIZE ===== */
$record_id       = intval($_GET['record_id']);
$exchange_date   = mysqli_real_escape_string($conn,$_GET['exchange_date']);
$bill_no         = mysqli_real_escape_string($conn,$_GET['bill_no']);
$bill_date       = mysqli_real_escape_string($conn,$_GET['bill_date']);
$credit_note     = mysqli_real_escape_string($conn,$_GET['credit_note']);
$gate_pass       = mysqli_real_escape_string($conn,$_GET['gate_pass']);
$customer_mobile = mysqli_real_escape_string($conn,$_GET['customer_mobile']);
$sensor_tag      = isset($_GET['sensor_tag']) ? mysqli_real_escape_string($conn,$_GET['sensor_tag']) : '';
$edited_by       = intval($_GET['edited_by']);
$edited_on       = date('Y-m-d H:i:s');

/* ===== UPDATE ===== */
$sql = "
UPDATE exchange_records SET
    exchange_date   = '$exchange_date',
    bill_no         = '$bill_no',
    bill_date       = '$bill_date',
    credit_note     = '$credit_note',
    gate_pass       = '$gate_pass',
    customer_mobile = '$customer_mobile',
    sensor_tag      = '$sensor_tag',
    edited_by       = $edited_by,
    edited_on       = '$edited_on'
WHERE id = $record_id
";

if (!mysqli_query($conn,$sql)) {
    json_out(false,null,"DB_UPDATE_FAILED: ".mysqli_error($conn),500);
}

json_out(true,[
    "updated"=>true,
    "record_id"=>$record_id
]);
