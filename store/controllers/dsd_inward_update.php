<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = sanitize_input($conn, $_POST['id']);
    // $physical_receiving_date = sanitize_input($conn,$_POST['physicalReceivingDate']);
    $ginesis_gate_entry_date = sanitize_input($conn, $_POST['ginesis_gate_entry_date']);
    $ginesis_gate_entry_number = sanitize_input($conn, $_POST['ginesis_gate_entry_number']);
    $lr_number = sanitize_input($conn, $_POST['lrNo']);
    $po_no = sanitize_input($conn, $_POST['PoNo']);
    $invoice_no = sanitize_input($conn, $_POST['invoiceNumber']);
    $sender_detail = sanitize_input($conn, $_POST['senderDetail']);
    $item_details = sanitize_input($conn, $_POST['itemDetails']);
    $total_packets = sanitize_input($conn, $_POST['packetsCount']);
    $total_qty_invoice = sanitize_input($conn, $_POST['totalQty']);
    $security_name = sanitize_input($conn, $_POST['security_name']);
    $aadhaar_no = sanitize_input($conn, $_POST['aadhaar_no']);
    $edited_by = sanitize_input($conn, $_POST['edited_by']);

    $extention_id = sanitize_input($conn, $_POST['extention_id']);
    $grc_no = sanitize_input($conn, $_POST['grc_no']);
    $grc_date = sanitize_input($conn, $_POST['grc_date']);
    $total_packets_grc = sanitize_input($conn, $_POST['total_packets_grc']);
    $total_qty_grc = sanitize_input($conn, $_POST['total_qty_grc']);

    // PI Table inputs
    $pi_extention_id = sanitize_input($conn, $_POST['pi_extention_id']);
    $pi_date = sanitize_input($conn, $_POST['pi_date']);
    $pi_number = sanitize_input($conn, $_POST['pi_number']);
    $total_pi_qty = sanitize_input($conn, $_POST['total_pi_qty']);

    $insertQuery = "
        INSERT INTO dsd_inward_edit ( 
            dsd_id, store_id, physical_receiving_date, ginesis_gate_entry_date, ginesis_gate_entry_number,
            lr_number, po_no, invoice_no, sender_detail, item_details, total_packets,
            total_qty_invoice, security_name,aadhaar_no, s1, edited_by, s1_date_time,
            s2, s2_created_on, status,
            grc_no, grc_date, total_packets_grc, total_qty_grc, s2_emp_code, s2_date_time, grc_status,
            pi_date, pi_number, total_pi_qty, s3_emp_code, s3_date_time, pi_status
        )
        SELECT 
            r.id, r.store_id, r.physical_receiving_date, r.ginesis_gate_entry_date, r.ginesis_gate_entry_number,
            r.lr_number, r.po_no, r.invoice_no, r.sender_detail, r.item_details, r.total_packets,
            r.total_qty_invoice, r.security_name, r.aadhar_no, r.s1, r.edited_by, r.s1_date_time,
            r.s2, r.s2_created_on, r.status,
            e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time, e.status,
            p.pi_date, p.pi_number, p.total_pi_qty, p.s3_emp_code, p.s3_date_time, p.status
        FROM dsd_inward_records r
        LEFT JOIN dsd_inward_records_extention e ON r.id = e.dsd_records_id
        LEFT JOIN dsd_inward_records_pi_extention p ON r.id = p.dsd_records_id
        WHERE r.id = '$id' AND e.id = '$extention_id' AND p.id = '$pi_extention_id'";
        mysqli_query($conn, $insertQuery);

    $updateQuery = "UPDATE  dsd_inward_records  SET 
                    ginesis_gate_entry_date = '$ginesis_gate_entry_date',
                    ginesis_gate_entry_number = '$ginesis_gate_entry_number',
                    lr_number = '$lr_number',
                    po_no = '$po_no',
                    invoice_no = '$invoice_no',
                    sender_detail = '$sender_detail',
                    item_details = '$item_details',
                    total_packets = '$total_packets',
                    total_qty_invoice = '$total_qty_invoice',
                    security_name = '$security_name',
                    aadhar_no = '$aadhaar_no',
                    edited_by = '$edited_by'
                    WHERE id = '$id'";
    mysqli_query($conn, $updateQuery);

    $sql2 = "UPDATE dsd_inward_records_extention SET 
            grc_no = '$grc_no',
            grc_date = '$grc_date',
            total_packets_grc = '$total_packets_grc',
            total_qty_grc = '$total_qty_grc'
            WHERE id = '$extention_id'";
    mysqli_query($conn, $sql2);


    $sql3 = "UPDATE dsd_inward_records_pi_extention SET 
            pi_date = '$pi_date',
            pi_number = '$pi_number',
            total_pi_qty = '$total_pi_qty'
            WHERE id = '$pi_extention_id'";
    mysqli_query($conn, $sql3);



    if (mysqli_affected_rows($conn) >= 0) {
        echo json_encode(["status" => "success", "message" => "Record updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating record."]);
    }
}
header("Location: ../views/dsd_inward_register.php");
// ?>