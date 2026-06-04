<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok, $data=null, $error=null, $code=200){
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== REQUIRED INPUTS ===== */
if (
    !isset($_GET['product_ids']) ||
    trim($_GET['product_ids']) === '' ||
    !isset($_GET['s2_employee_code']) ||
    trim($_GET['s2_employee_code']) === ''
) {
    json_out(false, null, "MISSING_PARAMETERS", 422);
}

$productIdsRaw = $_GET['product_ids'];
$s2            = intval($_GET['s2_employee_code']);

$productIds = array_filter(array_map('intval', explode(',', $productIdsRaw)));

if (empty($productIds)) {
    json_out(false, null, "INVALID_PRODUCT_IDS", 422);
}

$idList = implode(',', $productIds);
$now    = date('Y-m-d H:i:s');

/* ===== FETCH PRODUCTS WITH S1 CHECK ===== */
$sqlFetch = "
SELECT 
    ep.id,
    ep.record_id,
    ep.s1,
    ep.status,
    er.s1 AS record_s1
FROM exchange_record_product_details ep
JOIN exchange_records er ON er.id = ep.record_id
WHERE ep.id IN ($idList)
";

$res = mysqli_query($conn, $sqlFetch);
if (!$res) {
    json_out(false, null, "DB_FETCH_FAILED: " . mysqli_error($conn), 500);
}

$blocked = [];
$allowed = [];

while ($row = mysqli_fetch_assoc($res)) {

    /* 🚫 Block if same person */
    if ((int)$row['s1'] === $s2) {
        $blocked[] = [
            "product_id" => $row['id'],
            "reason"     => "S1_AND_S2_CANNOT_BE_SAME"
        ];
        continue;
    }

    /* 🚫 Block already verified */
    if ((int)$row['status'] === 2) {
        $blocked[] = [
            "product_id" => $row['id'],
            "reason"     => "ALREADY_VERIFIED"
        ];
        continue;
    }

    $allowed[] = $row['id'];
}

if (empty($allowed)) {
    json_out(false, [
        "blocked" => $blocked
    ], "NO_ITEMS_ALLOWED_FOR_VERIFICATION", 409);
}

/* ===== UPDATE ALLOWED ITEMS ===== */
$allowedIds = implode(',', $allowed);

$sqlUpdate = "
UPDATE exchange_record_product_details
SET
    s2 = $s2,
    s2_created_on = '$now',
    status = 2
WHERE id IN ($allowedIds)
";

if (!mysqli_query($conn, $sqlUpdate)) {
    json_out(false, null, "DB_UPDATE_FAILED: " . mysqli_error($conn), 500);
}

/* ===== RESPONSE ===== */
json_out(true, [
    "verified_count" => count($allowed),
    "verified_ids"   => $allowed,
    "blocked"        => $blocked,
    "verified_by"    => $s2,
    "verified_on"    => $now
]);
