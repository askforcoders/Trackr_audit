<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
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
    'pi_date',
    'division',
    'section',
    'department',
    'store_id',
    's1_employee_code'
];

foreach ($required as $r) {
    if (!isset($_GET[$r]) || trim($_GET[$r]) === '') {
        json_out(false, null, "MISSING_$r", 422);
    }
}

/* ===== SANITIZE ===== */
$pi_date        = mysqli_real_escape_string($conn, $_GET['pi_date']);
$division       = intval($_GET['division']);
$section        = intval($_GET['section']);
$department     = intval($_GET['department']);
$fascia_number  = isset($_GET['fascia_number']) ? mysqli_real_escape_string($conn, $_GET['fascia_number']) : '';
$store_id       = intval($_GET['store_id']);
$s1             = mysqli_real_escape_string($conn, $_GET['s1_employee_code']);

$now = date('Y-m-d H:i:s');

/* ===== INSERT MASTER ===== */
$sql = "
INSERT INTO pi_records
(store_id, pi_date, division_id, section_id, department_id, fascia_number, s1_emp_code, created_at)
VALUES
($store_id,'$pi_date',$division,$section,$department,'$fascia_number','$s1','$now')
";

if (!mysqli_query($conn, $sql)) {
    json_out(false, null, "DB_INSERT_FAILED: ".mysqli_error($conn), 500);
}

$record_id = mysqli_insert_id($conn);

/* ===== BARCODES ARRAY ===== */
if (!isset($_GET['barcode']) || !is_array($_GET['barcode'])) {
    json_out(false, null, "NO_BARCODES", 422);
}

$total_barcodes = 0;

foreach ($_GET['barcode'] as $barcode) {

    $barcode = mysqli_real_escape_string($conn, strtoupper(trim($barcode)));

    if ($barcode === '') continue;

    $sqlB = "
    INSERT INTO pi_records_barcodes
    (record_id, barcode)
    VALUES
    ($record_id, '$barcode')
    ";

    mysqli_query($conn, $sqlB);

    $total_barcodes++;
}


/* ===== RESPONSE ===== */
json_out(true, [
    "created"        => true,
    "record_id"      => $record_id,
    "total_barcodes" => $total_barcodes
]);
?>