<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // provides $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// input
if (!isset($_GET['android_id']) || trim($_GET['android_id']) === '') {
    json_out(false, null, "MISSING_android_id", 422);
}
$androidId = mysqli_real_escape_string($conn, trim($_GET['android_id']));

// check existence
$sql = "SELECT id FROM android_device_registration
        WHERE android_id = '$androidId' AND status = 1
        LIMIT 1";
$res = mysqli_query($conn, $sql);
if (!$res) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

$exists = (mysqli_num_rows($res) > 0);
mysqli_free_result($res);

// return just "yes" or "no"
json_out(true, $exists ? "yes" : "no");
