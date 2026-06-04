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

/* ===== REQUIRED ===== */
if (
    !isset($_GET['record_ids']) ||
    trim($_GET['record_ids']) === '' ||
    !isset($_GET['s2_emp_code']) ||
    trim($_GET['s2_emp_code']) === ''
) {
    json_out(false,null,"MISSING_PARAMETERS",422);
}

$recordIdsRaw = $_GET['record_ids'];
$s2 = intval($_GET['s2_emp_code']);

$recordIds = array_filter(array_map('intval', explode(',', $recordIdsRaw)));

if (empty($recordIds)) {
    json_out(false,null,"INVALID_RECORD_IDS",422);
}

$idList = implode(',', $recordIds);
$now = date('Y-m-d H:i:s');

/* ===== FETCH RECORDS ===== */
$sqlFetch = "
SELECT id, s1_emp_code, status
FROM global_count_records
WHERE id IN ($idList)
";

$res = mysqli_query($conn, $sqlFetch);

if (!$res) {
    json_out(false,null,"DB_FETCH_FAILED: ".mysqli_error($conn),500);
}

$allowed = [];
$blocked = [];

while ($row = mysqli_fetch_assoc($res)) {

    $record_id = $row['id'];
    $s1 = $row['s1_emp_code'];
    $status = intval($row['status']);

    /* 🚫 Block: S1 = S2 */
    if ($s1 == $s2) {
        $blocked[] = [
            "record_id" => $record_id,
            "reason" => "S1_AND_S2_CANNOT_BE_SAME"
        ];
        continue;
    }

    /* 🚫 Block: Already checked */
    if ($status == 2) {
        $blocked[] = [
            "record_id" => $record_id,
            "reason" => "ALREADY_VERIFIED"
        ];
        continue;
    }

    $allowed[] = $record_id;
}

/* ===== NO VALID RECORDS ===== */
if (empty($allowed)) {
    json_out(false, [
        "blocked" => $blocked
    ], "NO_RECORDS_ALLOWED", 409);
}

/* ===== UPDATE ===== */
$allowedIds = implode(',', $allowed);

$sqlUpdate = "
UPDATE global_count_records
SET
    s2_emp_code = '$s2',
    s2_created_on = '$now',
    status = 2
WHERE id IN ($allowedIds)
";

if (!mysqli_query($conn, $sqlUpdate)) {
    json_out(false,null,"DB_UPDATE_FAILED: ".mysqli_error($conn),500);
}

/* ===== RESPONSE ===== */
json_out(true, [
    "verified_count" => count($allowed),
    "verified_ids" => $allowed,
    "blocked" => $blocked,
    "verified_by" => $s2,
    "verified_on" => $now
]);