<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

include('connection.php');

function json_out($ok, $data=null, $error=null, $code=200){
    http_response_code($code);
    echo json_encode([
        "ok"=>$ok,
        "data"=>$data,
        "error"=>$error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== REQUIRED ===== */
if (!isset($_GET['store_id']) || $_GET['store_id'] == '') {
    json_out(false, null, "MISSING_store_id", 422);
}

$store_id = intval($_GET['store_id']);
$where = "WHERE p.store_id = $store_id";

/* ===== DATE FILTER LOGIC ===== */

// 🔹 Single date
if (!empty($_GET['pi_date'])) {
    $pi_date = mysqli_real_escape_string($conn, $_GET['pi_date']);
    $where .= " AND DATE(p.pi_date) = '$pi_date'";
}

// 🔹 Date range
elseif (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $from_date = mysqli_real_escape_string($conn, $_GET['from_date']);
    $to_date   = mysqli_real_escape_string($conn, $_GET['to_date']);
    $where .= " AND DATE(p.pi_date) BETWEEN '$from_date' AND '$to_date'";
}

/* ===== QUERY ===== */
$sql = "
SELECT 
    p.id AS record_id,
    p.pi_date,
    p.division_id,
    p.section_id,
    p.department_id,
    p.fascia_number,
    p.created_at,
    b.barcode
FROM pi_records p
LEFT JOIN pi_records_barcodes b 
    ON p.id = b.record_id
$where
ORDER BY p.id DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    json_out(false, null, "DB_ERROR: ".mysqli_error($conn), 500);
}

/* ===== GROUPING ===== */
$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    $record_id = $row['record_id'];

    if (!isset($data[$record_id])) {
        $data[$record_id] = [
            "record_id"     => $record_id,
            "pi_date"       => $row['pi_date'],
            "division_id"   => $row['division_id'],
            "section_id"    => $row['section_id'],
            "department_id" => $row['department_id'],
            "fascia_number" => $row['fascia_number'],
            "created_at"    => $row['created_at'],
            "barcodes"      => []
        ];
    }

    if (!empty($row['barcode'])) {
        $data[$record_id]["barcodes"][] = $row['barcode'];
    }
}

/* ===== RESET INDEX ===== */
$data = array_values($data);

/* ===== EMPTY CHECK ===== */
if (empty($data)) {
    json_out(true, [], "NO_DATA_FOUND");
}

json_out(true, $data);
?>