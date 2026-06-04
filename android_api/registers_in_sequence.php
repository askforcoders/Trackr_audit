<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // defines $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/*
    Optional filters:
      - status (default 1)
      - register_category (int, optional)
*/
$status = isset($_GET['status']) ? intval($_GET['status']) : 1;
$register_category = isset($_GET['register_category']) ? intval($_GET['register_category']) : 0;

$where = "status=1";
if ($status === 0 || $status === 1) { $where .= " AND status = $status"; }
if ($register_category > 0) { $where .= " AND register_category = $register_category"; }

// Fetch id, sequence_id, register_name in order
$sql = "SELECT id, sequence_id, register_name
        FROM registers
        WHERE $where
        ORDER BY sequence_id ASC, id ASC";

$result = mysqli_query($conn, $sql);
if (!$result) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = [
        "id"            => (int)$r['id'],
        "sequence_id"   => (int)$r['sequence_id'],
        "register_name" => $r['register_name']
    ];
}
mysqli_free_result($result);

// If you want only names, uncomment the next block:
// $names = array_map(function($x){ return $x['register_name']; }, $rows);
// json_out(true, ["names" => $names]);

json_out(true, ["rows" => $rows]);
