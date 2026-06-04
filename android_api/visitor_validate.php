<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php');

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

/* ===== FETCH ===== */
$sqlFetch = "
SELECT id, s1, status, exit_time
FROM visitor_records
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
    $s1 = intval($row['s1']);
    $status = intval($row['status']);
    $exit_time = $row['exit_time'];

    /* 🚫 Rule 1: Same employee */
    if ($s1 == $s2) {
        $blocked[] = [
            "record_id" => $record_id,
            "reason" => "S1_AND_S2_CANNOT_BE_SAME"
        ];
        continue;
    }

    /* 🚫 Rule 2: Already exited */
    if (!empty($exit_time)) {
        $blocked[] = [
            "record_id" => $record_id,
            "reason" => "ALREADY_EXITED"
        ];
        continue;
    }

    /* 🚫 Rule 3: Invalid status */
    if ($status != 1) {
        $blocked[] = [
            "record_id" => $record_id,
            "reason" => "INVALID_STATUS"
        ];
        continue;
    }

    /* ✅ Allowed */
    $allowed[] = $record_id;
}

/* ===== RESPONSE ===== */
json_out(true, [
    "total_requested" => count($recordIds),
    "allowed_count" => count($allowed),
    "allowed_ids" => $allowed,
    "blocked_count" => count($blocked),
    "blocked" => $blocked,
    "checked_by" => $s2
]);
?>