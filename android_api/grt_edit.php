<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');

include('connection.php'); // $conn

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode(["ok"=>$ok,"data"=>$data,"error"=>$error],JSON_UNESCAPED_UNICODE);
    exit;
}

// Accept POST or GET
$required = ['id','s1','reason_grt','location_name','transfer_doc_number','transfer_doc_date',
             'ewaybill_no','sent_by','sender_details','total_packets','total_qty','remark','edited_by'];

foreach ($required as $k) {
    if (!isset($_REQUEST[$k]) || trim($_REQUEST[$k]) === '') {
        json_out(false,null,"MISSING_$k",422);
    }
}

$id                 = intval($_REQUEST['id']);
$s1                 = mysqli_real_escape_string($conn, $_REQUEST['s1']);
$edited_by          = mysqli_real_escape_string($conn, $_REQUEST['edited_by']);
$edited_on          = date('Y-m-d H:i:s');

$reason_grt         = mysqli_real_escape_string($conn, $_REQUEST['reason_grt']);
$location_name      = mysqli_real_escape_string($conn, $_REQUEST['location_name']);
$transfer_doc_number= mysqli_real_escape_string($conn, $_REQUEST['transfer_doc_number']);
$transfer_doc_date  = mysqli_real_escape_string($conn, $_REQUEST['transfer_doc_date']);
$ewaybill_no        = mysqli_real_escape_string($conn, $_REQUEST['ewaybill_no']);
$sent_by            = mysqli_real_escape_string($conn, $_REQUEST['sent_by']);
$sender_details     = mysqli_real_escape_string($conn, $_REQUEST['sender_details']);
$total_packets      = intval($_REQUEST['total_packets']);
$total_qty          = intval($_REQUEST['total_qty']);
$remark             = mysqli_real_escape_string($conn, $_REQUEST['remark']);

/* 🚫 NEW RULE CHECK: s1 and edited_by cannot be same */
if ($s1 === $edited_by) {
    json_out(false, null, "S1_AND_EDITED_BY_CANNOT_BE_SAME", 403);
}

/* STEP 1️⃣: Fetch existing record */
$q1 = "SELECT * FROM grt_records WHERE id = $id LIMIT 1";
$resOld = mysqli_query($conn,$q1);
if (!$resOld) json_out(false,null,"DB_QUERY_FAILED: ".mysqli_error($conn),500);
if (mysqli_num_rows($resOld)==0) json_out(false,null,"RECORD_NOT_FOUND",404);
$old = mysqli_fetch_assoc($resOld);
mysqli_free_result($resOld);

/* STEP 2️⃣: Insert old record into history */
$q2 = "INSERT INTO grt_records_edit_history
       (grt_record_id, store_id, sending_date, reason_grt, location_name,
        transfer_doc_number, transfer_doc_date, ewaybill_no, sent_by,
        sender_details, total_packets, total_qty, remark, s1_employee_name,
        s1_date_time, s2_emp_code, s2_created_on, edited_by, edited_on, status)
       VALUES
       (
         {$old['id']},
         {$old['store_id']},
         '".mysqli_real_escape_string($conn,$old['sending_date'])."',
         '".mysqli_real_escape_string($conn,$old['reason_grt'])."',
         '".mysqli_real_escape_string($conn,$old['location_name'])."',
         '".mysqli_real_escape_string($conn,$old['transfer_doc_number'])."',
         '".mysqli_real_escape_string($conn,$old['transfer_doc_date'])."',
         '".mysqli_real_escape_string($conn,$old['ewaybill_no'])."',
         '".mysqli_real_escape_string($conn,$old['sent_by'])."',
         '".mysqli_real_escape_string($conn,$old['sender_details'])."',
         ".intval($old['total_packets']).",
         ".intval($old['total_qty']).",
         '".mysqli_real_escape_string($conn,$old['remark'])."',
         '".mysqli_real_escape_string($conn,$old['s1_employee_name'])."',
         '".mysqli_real_escape_string($conn,$old['s1_date_time'])."',
         '".mysqli_real_escape_string($conn,$old['s2_emp_code'])."',
         '".mysqli_real_escape_string($conn,$old['s2_created_on'])."',
         '$edited_by',
         '$edited_on',
         ".intval($old['status'])."
       )";

if (!mysqli_query($conn,$q2)){
    json_out(false,null,"DB_HISTORY_INSERT_FAILED: ".mysqli_error($conn),500);
}

/* STEP 3️⃣: Update main table */
$q3 = "UPDATE grt_records SET
        reason_grt='$reason_grt',
        location_name='$location_name',
        transfer_doc_number='$transfer_doc_number',
        transfer_doc_date='$transfer_doc_date',
        ewaybill_no='$ewaybill_no',
        sent_by='$sent_by',
        sender_details='$sender_details',
        total_packets=$total_packets,
        total_qty=$total_qty,
        remark='$remark',
        s1_employee_name='$s1',
        edited_by='$edited_by',
        edited_on='$edited_on'
       WHERE id=$id";

if (!mysqli_query($conn,$q3)){
    json_out(false,null,"DB_UPDATE_FAILED: ".mysqli_error($conn),500);
}

/* SUCCESS */
json_out(true,[
    "updated"=>true,
    "record_id"=>$id,
    "edited_by"=>$edited_by,
    "edited_on"=>$edited_on
]);
