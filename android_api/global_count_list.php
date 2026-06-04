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

/* ===== REQUIRED PARAM ===== */
if (!isset($_GET['status'])) {
    json_out(false,null,"STATUS_REQUIRED",422);
}

$status = intval($_GET['status']); // 1 or 2

/* ===== OPTIONAL FILTERS ===== */
$store_id  = isset($_GET['store_id']) ? intval($_GET['store_id']) : 0;
$from_date = $_GET['from_date'] ?? '';
$to_date   = $_GET['to_date'] ?? '';

/* ===== WHERE ===== */
$where = "WHERE g.status = $status";

/* STORE FILTER */
if ($store_id > 0) {
    $where .= " AND g.store_id = $store_id";
}

/* DATE FILTER */
if (!empty($from_date) && !empty($to_date)) {
    $where .= " AND DATE(g.physical_count_date) BETWEEN '$from_date' AND '$to_date'";
}

/* ===== QUERY ===== */
$sql = "
SELECT 
    g.id,
    g.store_id,
    g.physical_count_date,
    
    d.division_name,
    s.section_name,
    dep.department_name,
    
    g.total_damage_qty,
    g.total_tester_qty,
    g.total_good_qty,
    
    g.physical_count_qty,
    g.system_qty,
    g.diffrence_qty,
    
    g.s1_emp_code,
    g.s1_created_on,
    
    g.s2_emp_code,
    g.s2_created_on

FROM global_count_records g

LEFT JOIN pi_division d ON g.division_id = d.id
LEFT JOIN pi_section s ON g.section_id = s.id
LEFT JOIN pi_department dep ON g.department_id = dep.id

$where

ORDER BY g.id DESC
LIMIT 500
";

$res = mysqli_query($conn, $sql);

if (!$res) {
    json_out(false,null,"DB_ERROR: ".mysqli_error($conn),500);
}

/* ===== FORMAT ===== */
$data = [];

while ($row = mysqli_fetch_assoc($res)) {

    $data[] = [
        "id" => (int)$row['id'],
        "store_id" => (int)$row['store_id'],
        "date" => $row['physical_count_date'],

        "division" => $row['division_name'],
        "section" => $row['section_name'],
        "department" => $row['department_name'],

        "qty" => [
            "damage" => (float)$row['total_damage_qty'],
            "tester" => (float)$row['total_tester_qty'],
            "good" => (float)$row['total_good_qty'],
            "physical" => (float)$row['physical_count_qty'],
            "system" => (float)$row['system_qty'],
            "difference" => (float)$row['diffrence_qty']
        ],

        "s1" => [
            "emp_code" => $row['s1_emp_code'],
            "created_on" => $row['s1_created_on']
        ],

        "s2" => [
            "emp_code" => $row['s2_emp_code'],
            "created_on" => $row['s2_created_on']
        ]
    ];
}

/* ===== OUTPUT ===== */
json_out(true, [
    "status" => $status,
    "count" => count($data),
    "records" => $data
]);