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
     - store_id (int) → last N for this store, else all stores
     - limit (int)    → number of rows to return (default 25, min 1, max 200)
*/

$store_id = isset($_GET['store_id']) ? intval($_GET['store_id']) : 0;
$emp_id = isset($_GET['emp_id']) ? intval($_GET['emp_id']) : 0;


$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;
if ($limit <= 0) { $limit = 25; }
if ($limit > 200) { $limit = 200; }  // hard cap to be safe

$where = ($store_id > 0) ? "store_id = $store_id" : "1";

/* Fetch last N by newest id */
$sql = "SELECT `id`, `store_id`, `sending_date`, `reason_grt`, `location_name`,
               `transfer_doc_number`, `transfer_doc_date`, `ewaybill_no`, `sent_by`,
               `sender_details`, `total_packets`, `total_qty`, `remark`,
               `s1_employee_name`, `s1_date_time`, `s2_emp_code`, `s2_created_on`,
               `edited_by`, `edited_on`, `status`
        FROM `grt_records`
        WHERE $where
        ORDER BY `id` DESC
        LIMIT $limit";

$res = mysqli_query($conn, $sql);
if (!$res) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

$rows = [];
while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; }
mysqli_free_result($res);

json_out(true, ["count" => count($rows), "rows" => $rows]);
