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

/* ===== REQUIRED PARAMETERS ===== */
$required = [
    'store_id',
    'physical_count_date',
    'division_id',
    'section_id',
    'department_id',
    'total_damage_qty',
    'total_tester_qty',
    'total_good_qty',
    'physical_count_qty',
    'system_qty',
    'difference_qty',
    's1_emp_code'
];

foreach ($required as $r) {
    if (!isset($_GET[$r]) || trim($_GET[$r]) === '') {
        json_out(false,null,"MISSING_$r",422);
    }
}

/* ===== SANITIZE ===== */
$store_id            = intval($_GET['store_id']);
$physical_count_date = mysqli_real_escape_string($conn,$_GET['physical_count_date']);
$division_id         = intval($_GET['division_id']);
$section_id          = intval($_GET['section_id']);
$department_id       = intval($_GET['department_id']);

$total_damage_qty    = floatval($_GET['total_damage_qty']);
$total_tester_qty    = floatval($_GET['total_tester_qty']);
$total_good_qty      = floatval($_GET['total_good_qty']);

$physical_count_qty  = floatval($_GET['physical_count_qty']);
$system_qty          = floatval($_GET['system_qty']);
$difference_qty      = floatval($_GET['difference_qty']);

$s1_emp_code         = mysqli_real_escape_string($conn,$_GET['s1_emp_code']);

$fascia_number = "0";
$s1_created_on = date("Y-m-d H:i:s");

/* ===== OPTIONAL VALIDATION (RECOMMENDED) ===== */
$calculated_physical = $total_damage_qty + $total_tester_qty + $total_good_qty;
$calculated_diff     = $calculated_physical - $system_qty;

// tolerance for float difference
if (abs($calculated_physical - $physical_count_qty) > 0.01) {
    json_out(false,null,"INVALID_PHYSICAL_COUNT_QTY",422);
}

if (abs($calculated_diff - $difference_qty) > 0.01) {
    json_out(false,null,"INVALID_DIFFERENCE_QTY",422);
}

/* ===== INSERT ===== */
$sql = "
INSERT INTO global_count_records
(
    store_id,
    physical_count_date,
    division_id,
    section_id,
    department_id,
    fascia_number,
    physical_count_qty,
    system_qty,
    diffrence_qty,
    s1_emp_code,
    s1_created_on,
    status,
    total_damage_qty,
    total_tester_qty,
    total_good_qty
)
VALUES
(
    $store_id,
    '$physical_count_date',
    $division_id,
    $section_id,
    $department_id,
    '$fascia_number',
    $physical_count_qty,
    $system_qty,
    $difference_qty,
    '$s1_emp_code',
    '$s1_created_on',
    1,
    $total_damage_qty,
    $total_tester_qty,
    $total_good_qty
)
";

if (!mysqli_query($conn,$sql)) {
    json_out(false,null,"DB_INSERT_FAILED: ".mysqli_error($conn),500);
}

$insert_id = mysqli_insert_id($conn);

/* ===== RESPONSE ===== */
json_out(true,[
    "created" => true,
    "id" => $insert_id
]);