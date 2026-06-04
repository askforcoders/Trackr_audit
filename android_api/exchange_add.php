<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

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
    'exchange_date',
    'bill_no',
    'bill_date',
    'credit_note',
    'gate_pass',
    'customer_mobile',
    'store_id',
    's1_employee_code'
];

foreach ($required as $r) {
    if (!isset($_GET[$r]) || trim($_GET[$r]) === '') {
        json_out(false, null, "MISSING_$r", 422);
    }
}

/* ===== SANITIZE ===== */
$exchange_date   = mysqli_real_escape_string($conn, $_GET['exchange_date']);
$bill_no         = mysqli_real_escape_string($conn, $_GET['bill_no']);
$bill_date       = mysqli_real_escape_string($conn, $_GET['bill_date']);
$credit_note     = mysqli_real_escape_string($conn, $_GET['credit_note']);
$gate_pass       = mysqli_real_escape_string($conn, $_GET['gate_pass']);
$customer_mobile = mysqli_real_escape_string($conn, $_GET['customer_mobile']);
$sensor_tag      = isset($_GET['sensor_tag']) ? mysqli_real_escape_string($conn, $_GET['sensor_tag']) : '';
$store_id        = intval($_GET['store_id']);
$s1              = mysqli_real_escape_string($conn, $_GET['s1_employee_code']);

$now = date('Y-m-d H:i:s');

/* ===== INSERT MASTER ===== */
$sql = "
INSERT INTO exchange_records
(exchange_date, bill_no, bill_date, credit_note, gate_pass, customer_mobile, sensor_tag,
 store_id, s1, s1_created_on, status)
VALUES
('$exchange_date','$bill_no','$bill_date','$credit_note','$gate_pass',
 '$customer_mobile','$sensor_tag',$store_id,'$s1','$now',1)
";

if (!mysqli_query($conn, $sql)) {
    json_out(false, null, "DB_INSERT_FAILED: ".mysqli_error($conn), 500);
}

$record_id = mysqli_insert_id($conn);

/* ===== PRODUCTS (ARRAY VIA GET) =====
   Example:
   barcode[]=XXX&exchange_reason[]=YYY&division[]=ZZZ&exchange_qty[]=1&mrp[]=100
*/
if (!isset($_GET['barcode']) || !is_array($_GET['barcode'])) {
    json_out(false, null, "NO_PRODUCTS", 422);
}

foreach ($_GET['barcode'] as $i => $barcode) {

    $barcode = mysqli_real_escape_string($conn, strtoupper(trim($barcode)));
    if ($barcode === '') continue;

    $reason = mysqli_real_escape_string($conn, $_GET['exchange_reason'][$i] ?? '');
    $division = mysqli_real_escape_string($conn, $_GET['division'][$i] ?? '');
    $qty = intval($_GET['exchange_qty'][$i] ?? 0);
    $mrp = floatval($_GET['mrp'][$i] ?? 0);

    $sqlP = "
    INSERT INTO exchange_record_product_details
    (record_id, exchange_reason, barcode, division, exchange_qty, mrp,
     s1, s1_created_on, status)
    VALUES
    ($record_id,'$reason','$barcode','$division',$qty,$mrp,'$s1','$now',1)
    ";

    mysqli_query($conn, $sqlP);
}

json_out(true, [
    "created"   => true,
    "record_id"=> $record_id
]);
