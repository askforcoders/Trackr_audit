<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include '../includes/check.php';

include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {



  $id = sanitize_input($conn, $_POST['id']);
  $vehicle_no = sanitize_input($conn, $_POST['vehicle_no']);
  $sealNo = sanitize_input($conn, $_POST['sealNo']);
  $transporterName = sanitize_input($conn, $_POST['transporterName']);
  $lrNumber = sanitize_input($conn, $_POST['lrNo']);
  $documentNo = sanitize_input($conn, $_POST['documentNo']);
  $senderDetail = sanitize_input($conn, $_POST['senderDetail']);
  $totalPackets = sanitize_input($conn, $_POST['packetsCount']);
  $totalQtyInvoice = sanitize_input($conn, $_POST['totalQty']);
  $security_name = sanitize_input($conn, $_POST['security_name']);
  $aadhaar_no = sanitize_input($conn, $_POST['aadhaar_no']);
  $edited_by = sanitize_input($conn, $_POST['edited_by']);


 $grc_extention_id = sanitize_input($conn, $_POST['grc_extention_id']);
  $grc_no = sanitize_input($conn, $_POST['grc_no']);
  $grc_date = sanitize_input($conn, $_POST['grc_date']);
  $total_packets_grc = sanitize_input($conn, $_POST['total_packets_grc']);
  $total_qty_grc = sanitize_input($conn, $_POST['total_qty_grc']);
  $rt_no = sanitize_input($conn, $_POST['rt_no']);
  $rt_date = sanitize_input($conn, $_POST['rt_date']);
  $rt_remark = sanitize_input($conn, $_POST['rt_remark']);



 
  
  // ✅ Step 1: Fetch existing data
  $backupQuery = "
    INSERT INTO grc_edit (
      grc_id, store_id, physical_receiving_date, vehicle_no, seal_no, transporter_name,
      lr_number, document_no, sender_detail, total_packets, total_qty_invoice,
      is_doc_checked_by_security, security_name, security_adhar_no, edited_by,
      s1, s1_date_time, s2, s2_created_on, grc_status,
      extention_id, grc_records_id, grc_no, grc_date, total_packets_grc, total_qty_grc,
      rt_no, rt_date, rt_remark, s2_emp_code, ext_s2_time, extention_status
    )
    SELECT 
      t.id, t.store_id, t.physical_receiving_date, t.vehicle_no, t.seal_no, t.transporter_name,
      t.lr_number, t.document_no, t.sender_detail, t.total_packets, t.total_qty_invoice,
      t.is_doc_checked_by_security, t.security_name, t.security_adhar_no, t.edited_by,
      t.s1, t.s1_date_time, t.s2, t.s2_created_on,  t.status,
      g.id, g.grc_records_id, g.grc_no, g.grc_date, g.total_packets_grc, g.total_qty_grc,
      g.rt_no, g.rt_date, g.rt_remark, g.s2_emp_code, g.s2_date_time,  g.status
    FROM grc_records t
    LEFT JOIN grc_records_extention g ON t.id = g.grc_records_id
    WHERE t.id = '$id' AND g.id = '$grc_extention_id'";
  mysqli_query($conn, $backupQuery);

// echo  $backupQuery;



  $updateQuery = "UPDATE  grc_records  SET 
                    vehicle_no = '$vehicle_no',
                    seal_no = '$sealNo',
                    transporter_name = '$transporterName',
                    lr_number = '$lrNumber',
                    document_no = '$documentNo',
                    sender_detail = '$senderDetail',
                    total_packets = '$totalPackets',
                    total_qty_invoice = '$totalQtyInvoice',
                    security_name = '$security_name',
                    security_adhar_no = '$aadhaar_no',
                    edited_by = '$edited_by'
                    WHERE id = '$id'";
  mysqli_query($conn, $updateQuery);

  // echo $updateQuery."<br>";

  $sql1 = "UPDATE  grc_records_extention  SET 
grc_no='$grc_no',
grc_date='$grc_date',
total_packets_grc='$total_packets_grc',
total_qty_grc='$total_qty_grc',
rt_no='$rt_no',
rt_date='$rt_date',
rt_remark='$rt_remark'
WHERE id ='$grc_extention_id'";

  // echo $sql1."<br>";
  mysqli_query($conn, $sql1);


  
echo mysqli_error($conn);
}
mysqli_close($conn);
header("Location: ../views/grc.php");



?>