<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode(["ok"=>$ok,"data"=>$data,"error"=>$error],JSON_UNESCAPED_UNICODE);
    exit;
}

// ===== PAGINATION =====
$page  = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;

if ($page < 1)  $page = 1;
if ($limit <= 0) $limit = 25;
if ($limit > 200) $limit = 200;

$offset = ($page - 1) * $limit;

// ===== WHERE CONDITIONS =====
$whereParts = [];

// Store filter
if (isset($_GET['store_id']) && intval($_GET['store_id']) > 0) {
    $store_id = intval($_GET['store_id']);
    $whereParts[] = "store_id = $store_id";
}

// Single date filter → matches sending_date
if (isset($_GET['date']) && trim($_GET['date']) !== "") {
    $date = mysqli_real_escape_string($conn, $_GET['date']);
    $whereParts[] = "sending_date = '$date'";
}

// Date range filter
$haveStart = isset($_GET['start_date']) && trim($_GET['start_date']) !== "";
$haveEnd   = isset($_GET['end_date'])   && trim($_GET['end_date']) !== "";

if ($haveStart && $haveEnd) {
    $start = mysqli_real_escape_string($conn, $_GET['start_date']);
    $end   = mysqli_real_escape_string($conn, $_GET['end_date']);
    $whereParts[] = "sending_date BETWEEN '$start' AND '$end'";
} elseif ($haveStart) {
    $start = mysqli_real_escape_string($conn, $_GET['start_date']);
    $whereParts[] = "sending_date >= '$start'";
} elseif ($haveEnd) {
    $end = mysqli_real_escape_string($conn, $_GET['end_date']);
    $whereParts[] = "sending_date <= '$end'";
}

// Default WHERE = 1
$where = count($whereParts) > 0 ? implode(" AND ", $whereParts) : "1";

// ===== MAIN QUERY =====
$sql = "SELECT SQL_CALC_FOUND_ROWS *
        FROM grt_records
        WHERE $where
        ORDER BY id DESC
        LIMIT $limit OFFSET $offset";

$res = mysqli_query($conn, $sql);
if (!$res) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

// Collect rows
$rows = [];
while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; }
mysqli_free_result($res);

// Total rows
$totalRes = mysqli_query($conn, "SELECT FOUND_ROWS() AS total");
$totalRow = mysqli_fetch_assoc($totalRes);
$total = intval($totalRow['total']);
mysqli_free_result($totalRes);

// Pagination metadata
$totalPages = ceil($total / $limit);

// ===== OUTPUT =====
json_out(true, [
    "page"        => $page,
    "limit"       => $limit,
    "total_items" => $total,
    "total_pages" => $totalPages,
    "rows"        => $rows
]);
?>
