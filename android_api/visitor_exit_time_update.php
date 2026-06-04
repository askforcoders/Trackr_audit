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
    ]);
    exit;
}

/* ===== REQUIRED ===== */
if (!isset($_GET['id']) || $_GET['id'] == '') {
    json_out(false, null, "MISSING_id", 422);
}

if (!isset($_GET['s2_employee_code']) || $_GET['s2_employee_code'] == '') {
    json_out(false, null, "MISSING_s2_employee_code", 422);
}

$id = intval($_GET['id']);
$s2 = intval($_GET['s2_employee_code']);

/* ===== EXIT TIME ===== */
$exit_time = isset($_GET['exit_time']) && $_GET['exit_time'] != ''
    ? $_GET['exit_time']
    : date('H:i:s');

$now = date('Y-m-d H:i:s');

/* ===== CHECK RECORD ===== */
$check = mysqli_query($conn, "SELECT exit_time FROM visitor_records WHERE id=$id");

if (mysqli_num_rows($check) == 0) {
    json_out(false, null, "INVALID_ID", 404);
}

$row = mysqli_fetch_assoc($check);

/* ===== PREVENT DOUBLE EXIT ===== */
if (!empty($row['exit_time'])) {
    json_out(false, null, "ALREADY_EXITED", 409);
}

/* ===== UPDATE ===== */
$sql = "
UPDATE visitor_records SET
exit_time = '$exit_time',
s2 = $s2,
s2_created_on = '$now'
WHERE id = $id
";

if (!mysqli_query($conn, $sql)) {
    json_out(false, null, mysqli_error($conn), 500);
}

/* ===== RESPONSE ===== */
json_out(true, [
    "updated"   => true,
    "id"        => $id,
    "exit_time" => $exit_time
]);
?>