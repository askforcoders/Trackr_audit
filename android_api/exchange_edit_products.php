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
if (!isset($_GET['record_id']) || !isset($_GET['action']) || !is_array($_GET['action'])) {
    json_out(false,null,"INVALID_REQUEST",422);
}

$record_id = intval($_GET['record_id']);
$s1        = isset($_GET['s1']) ? intval($_GET['s1']) : 0;
$now       = date('Y-m-d H:i:s');

/* ===== LOOP ACTIONS ===== */
foreach ($_GET['action'] as $i => $action) {

    $action = strtolower(trim($action));
    $item_id = intval($_GET['item_id'][$i] ?? 0);

    /* ===== ADD ===== */
    if ($action === 'add') {

        $barcode  = mysqli_real_escape_string($conn, strtoupper($_GET['barcode'][$i] ?? ''));
        $reason   = mysqli_real_escape_string($conn, $_GET['exchange_reason'][$i] ?? '');
        $division = mysqli_real_escape_string($conn, $_GET['division'][$i] ?? '');
        $qty      = intval($_GET['exchange_qty'][$i] ?? 0);
        $mrp      = floatval($_GET['mrp'][$i] ?? 0);

        if ($barcode === '') continue;

        $sql = "
        INSERT INTO exchange_record_product_details
        (record_id, exchange_reason, barcode, division, exchange_qty, mrp,
         s1, s1_created_on, status)
        VALUES
        ($record_id,'$reason','$barcode','$division',$qty,$mrp,
         $s1,'$now',1)
        ";
        mysqli_query($conn,$sql);
    }

    /* ===== UPDATE ===== */
    elseif ($action === 'update' && $item_id > 0) {

        $barcode  = mysqli_real_escape_string($conn, strtoupper($_GET['barcode'][$i] ?? ''));
        $reason   = mysqli_real_escape_string($conn, $_GET['exchange_reason'][$i] ?? '');
        $division = mysqli_real_escape_string($conn, $_GET['division'][$i] ?? '');
        $qty      = intval($_GET['exchange_qty'][$i] ?? 0);
        $mrp      = floatval($_GET['mrp'][$i] ?? 0);

        $sql = "
        UPDATE exchange_record_product_details SET
            exchange_reason = '$reason',
            barcode         = '$barcode',
            division        = '$division',
            exchange_qty    = $qty,
            mrp             = $mrp
        WHERE id = $item_id AND record_id = $record_id
        ";
        mysqli_query($conn,$sql);
    }

    /* ===== DELETE (SOFT) ===== */
    elseif ($action === 'delete' && $item_id > 0) {

        $sql = "
        UPDATE exchange_record_product_details
        SET status = 0
        WHERE id = $item_id AND record_id = $record_id
        ";
        mysqli_query($conn,$sql);
    }
}

json_out(true,[
    "updated"=>true,
    "record_id"=>$record_id
]);
