<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ---------- Read & sanitize params ---------- */
$store_id             = isset($_GET['store_id']) ? intval($_GET['store_id']) : 0;
$sending_date         = isset($_GET['sending_date']) ? mysqli_real_escape_string($conn, $_GET['sending_date']) : '';
$reason_grt           = isset($_GET['reason_grt']) ? mysqli_real_escape_string($conn, $_GET['reason_grt']) : '';
$location_name        = isset($_GET['location_name']) ? mysqli_real_escape_string($conn, $_GET['location_name']) : '';
$transfer_doc_number  = isset($_GET['transfer_doc_number']) ? mysqli_real_escape_string($conn, $_GET['transfer_doc_number']) : '';
$transfer_doc_date    = isset($_GET['transfer_doc_date']) ? mysqli_real_escape_string($conn, $_GET['transfer_doc_date']) : '';
$ewaybill_no          = isset($_GET['ewaybill_no']) ? mysqli_real_escape_string($conn, $_GET['ewaybill_no']) : '';
$sent_by              = isset($_GET['sent_by']) ? mysqli_real_escape_string($conn, $_GET['sent_by']) : '';
$sender_details       = isset($_GET['sender_details']) ? mysqli_real_escape_string($conn, $_GET['sender_details']) : '';
$total_packets        = isset($_GET['total_packets']) ? intval($_GET['total_packets']) : 0;
$total_qty            = isset($_GET['total_qty']) ? intval($_GET['total_qty']) : 0;
$remark               = isset($_GET['remark']) ? mysqli_real_escape_string($conn, $_GET['remark']) : '';
$s1                   = isset($_GET['s1']) ? mysqli_real_escape_string($conn, $_GET['s1']) : '';
$now                  = date('Y-m-d H:i:s');

/* ---------- Echo mode (debug) ---------- */
/* Use: ...&echo=1 to return the params and skip insert */
if (isset($_GET['echo']) && ($_GET['echo'] === '1' || strtolower($_GET['echo']) === 'true')) {
    $params = [
        "store_id"            => $store_id,
        "sending_date"        => $sending_date,
        "reason_grt"          => $reason_grt,
        "location_name"       => $location_name,
        "transfer_doc_number" => $transfer_doc_number,
        "transfer_doc_date"   => $transfer_doc_date,
        "ewaybill_no"         => $ewaybill_no,
        "sent_by"             => $sent_by,
        "sender_details"      => $sender_details,
        "total_packets"       => $total_packets,
        "total_qty"           => $total_qty,
        "remark"              => $remark,
        "s1"                  => $s1,
        "now"                 => $now
    ];

    // Also show which required fields are missing/empty
    $required = ['store_id','sending_date','reason_grt','location_name','transfer_doc_number','transfer_doc_date','ewaybill_no','sent_by','sender_details','total_packets','total_qty','s1'];
    $missing = [];
    foreach ($required as $k) {
        if (!isset($_GET[$k]) || trim($_GET[$k]) === '' || ($k==='store_id' && $store_id===0)) {
            $missing[] = $k;
        }
    }

    json_out(true, [
        "params"  => $params,
        "missing" => $missing,
        "raw"     => $_GET
    ]);
}

/* ---------- Normal insert flow ---------- */
$sql = "INSERT INTO grt_records
(store_id,sending_date,reason_grt,location_name,transfer_doc_number,transfer_doc_date,ewaybill_no,sent_by,sender_details,total_packets,total_qty,remark,s1_employee_name,s1_date_time,status)
VALUES
($store_id,'$sending_date','$reason_grt','$location_name','$transfer_doc_number','$transfer_doc_date','$ewaybill_no','$sent_by','$sender_details',$total_packets,$total_qty,'$remark','$s1','$now','1')";

$ok = mysqli_query($conn, $sql);
if (!$ok) {
    json_out(false, null, "DB_INSERT_FAILED: " . mysqli_error($conn), 500);
}

$id = mysqli_insert_id($conn);
json_out(true, ["created" => true, "id" => $id]);
