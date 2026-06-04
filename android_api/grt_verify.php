<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode(["ok"=>$ok,"data"=>$data,"error"=>$error], JSON_UNESCAPED_UNICODE);
    exit;
}

/* Required GET params */
if (!isset($_GET['s2']) || trim($_GET['s2'])==='') { json_out(false,null,"MISSING_s2",422); }
if (!isset($_GET['ids']) || trim($_GET['ids'])==='') { json_out(false,null,"MISSING_ids",422); }

$s2Esc   = mysqli_real_escape_string($conn, trim($_GET['s2']));
$ids_raw = trim($_GET['ids']);

/* Sanitize id list */
$ids = [];
foreach (explode(',', $ids_raw) as $v) {
    $n = intval($v);
    if ($n > 0) { $ids[] = $n; }
}
$ids = array_values(array_unique($ids));
if (empty($ids)) { json_out(false,null,"NO_VALID_IDS",422); }

$idList = implode(',', $ids);

/* Direct bulk update (no status/S1 checks) */
$sql = "
    UPDATE grt_records
    SET status = 2,
        s2_emp_code = '$s2Esc',
        s2_created_on = NOW()
    WHERE id IN ($idList)
";
$ok = mysqli_query($conn, $sql);
if (!$ok) { json_out(false,null,"DB_UPDATE_FAILED: ".mysqli_error($conn),500); }

json_out(true, [
    "updated_count" => mysqli_affected_rows($conn),
    "ids"           => $ids
]);
