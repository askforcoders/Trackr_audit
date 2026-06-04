<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report = $_POST['report_name'] ?? '';
    $from = $_POST['from_date'] ?? '';
    $to = $_POST['to_date'] ?? '';


    $from_date = date('Y-m-d', strtotime($from));
    $to_date = date('Y-m-d', strtotime($to));
    $diff = (strtotime($to_date) - strtotime($from_date)) / (60 * 60 * 24);

    if ($diff < 0 || $diff > 31) {
        die("Invalid date range. Max 31 days allowed.");
    }




    ///////////////////////////////////////03-07-2025 START ///////////////////////

  $region = isset($_POST['region']) ? trim($_POST['region']) : '';
    $zone = isset($_POST['zone']) ? trim($_POST['zone']) : '';

    $whereClauses = [];

    if ($region !== '') {
        $safeRegion = mysqli_real_escape_string($conn, $region);
        $whereClauses[] = "s.region = '$safeRegion'";
    }

    if ($zone !== '') {
        $safeZone = mysqli_real_escape_string($conn, $zone);
        $whereClauses[] = "s.zone = '$safeZone'";
    }

    $filterSql = '';
    if (!empty($whereClauses)) {
        $filterSql = ' AND ' . implode(' AND ', $whereClauses);
    }


///////////////////////////////////////03-07-2025 END ///////////////////////


header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename={$report}_$from_date-to-$to_date.csv");
header("Pragma: no-cache");
header("Expires: 0");



    $queries = [
        "alteration_report" => 
        "SELECT s.store_name, ar.alteration_date, ar.bill_no, ar.item_name, ar.qty, ar.remark, ar.customer_name, ar.customer_mob_no, ar.expected_delivery_date, ar.delivery_date, ar.s1,ar.s1_created_on, ar.s2,ar.s2_created_on, ar.s3,ar.s3_created_on, ar.reason_for_delay FROM alteration_records ar JOIN stores s ON ar.store_id = s.id WHERE ar.store_id > 0 AND ar.store_id <> 507 AND ar.alteration_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC,ar.alteration_date ASC",


         "footfall_report" => "SELECT s.store_name, f.date, f.slot, CASE WHEN f.slot = 1 THEN 'Opening to 11 AM' WHEN f.slot = 2 THEN '11 AM to 12 PM' WHEN f.slot = 3 THEN '12 PM to 1 PM' WHEN f.slot = 4 THEN '1 PM to 2 PM' WHEN f.slot = 5 THEN '2 PM to 3 PM' WHEN f.slot = 6 THEN '3 PM to 4 PM' WHEN f.slot = 7 THEN '4 PM to 5 PM' WHEN f.slot = 8 THEN '5 PM to 6 PM' WHEN f.slot = 9 THEN '6 PM to 7 PM' WHEN f.slot = 10 THEN '7 PM to 8 PM' WHEN f.slot = 11 THEN '8 PM to 9 PM' WHEN f.slot = 12 THEN '9 PM to 10 PM' WHEN f.slot = 13 THEN '10 PM to Closing Slot' WHEN f.slot = 14 THEN 'Total Count Check Slot' WHEN f.slot = 15 THEN 'Overall Verification' END AS slot_label, f.customer_count, f.verified_by, f.verified_date_time FROM footfall AS f JOIN stores AS s ON s.id = f.store_id WHERE f.store_id > 0 AND f.store_id <> 507 AND f.date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY f.store_id,f.date,f.slot ASC",

        "exchange_report" =>"SELECT s.store_name, er.exchange_date, er.bill_no, er.bill_date, er.credit_note, er.gate_pass, er.customer_mobile, er.sensor_tag, erpd.exchange_reason, erpd.barcode, erpd.division, erpd.exchange_qty, erpd.mrp, erpd.s1 AS s1, erpd.s1_created_on, erpd.s2, erpd.s2_created_on FROM exchange_records er INNER JOIN exchange_record_product_details erpd ON erpd.record_id = er.id LEFT JOIN stores s ON s.id = er.store_id WHERE erpd.status > 0 AND er.store_id > 0 AND er.store_id <> 507 AND er.exchange_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC, er.exchange_date DESC",


           "generator_report" => "SELECT s.store_name, pr.generator_date, pr.store_opening_time, pr.store_closing_time, CAST(pr.gen_opening_meter_reading AS CHAR) AS gen_opening_meter_reading, CAST(pr.gen_closing_reading AS CHAR) AS gen_closing_reading, pr.dieselOpeningBalance, pr.diesel_purchased, pr.diesel_closing_balance, pr.dieselConsumed, pr.totalRunHours, pr.averageConsumptionPerHour, pr.last_servicing_date, pr.s1, pr.s1_date_time, pr.s2,pr.s2_date_time, pr.s3,pr.s3_date_time FROM power_records pr JOIN stores s ON pr.store_id = s.id WHERE pr.store_id > 0 AND pr.store_id <> 507 AND pr.generator_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC,pr.generator_date ASC",


                    
   "scrap_records_report" => "SELECT 
   s.store_name,
   sr.scrap_date,
   sr.vendor_name, 
   sr.vendor_phone_number, 
   sr.scrap_details,
   sr.item_details,
   sr.pos_bill_number, 
   sr.pos_bill_date, 
   sr.bill_qty, 
   sr.total_mrp_value, 
   sr.total_discount_value, 
   sr.final_bill_value, 
   sr.cashier_name, 
   sr.scarp_delivery_date, 
   sr.security_name,
   sr.s1,
   sr.s1_created_on,
   sr.s2, 
   sr.s2_created_on,
   sr.s3, 
   sr.s3_created_on
FROM 
   scrap_records sr
JOIN 
   stores s 
ON 
   sr.store_id = s.id
WHERE 
   sr.status > 0
   AND sr.store_id > 0
   AND sr.store_id <> 507
   AND sr.scrap_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
ORDER BY 
s.store_name,sr.scrap_date ASC",




 "grc_report" => "SELECT 
 s.store_name,
 grc.physical_receiving_date, 
 grc.vehicle_no,
 grc.seal_no,
 grc.transporter_name, 
 grc.lr_number, 
 grc.document_no, 
 grc.sender_detail,
 grc.total_packets, 
 grc.total_qty_invoice,
 grc.s1,
 grc.s1_date_time, 
 gre.grc_no, 
 gre.grc_date, 
 gre.total_packets_grc, 
 gre.total_qty_grc, 
 gre.rt_no, gre.rt_date, 
 gre.rt_remark, gre.s2_emp_code,gre.s2_date_time,
 gre.s3_emp_code,gre.s3_date_time
 FROM grc_records AS grc LEFT JOIN grc_records_extention AS gre ON grc.id = gre.grc_records_id LEFT JOIN stores AS s ON s.id = grc.store_id WHERE grc.store_id > 0 AND grc.store_id <> 507 AND grc.physical_receiving_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC, grc.physical_receiving_date DESC",



"local_procurement"=>"SELECT s.store_name,
   lpr.purchase_date, 
   lpr.type_of_entry, 
   lpr.item_name, 
   lpr.item_value, 
   lpr.purchase_bill_no, 
   lpr.procurement_reason, 
   lpr.brought_by_name, 
   lpr.brought_by_mobile, 
   lpr.approver_name, 
   lpr.claimed_by_name, 
   lpr.claim_date, 
   lpr.s1, 
   lpr.s1_created_on, 
   lpr.s2, 
   lpr.s2_created_on
FROM 
   local_procurement_records lpr
JOIN 
   stores s ON lpr.store_id = s.id WHERE  lpr.status > 0 AND lpr.store_id > 0 AND lpr.store_id <> 507
   AND lpr.purchase_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC, lpr.purchase_date DESC",


   "key_report" => "SELECT s.store_name, 
   kir.key_issuance_date, 
   kir.key_issuance_time, 
   kir.key_name, kir.reason, 
   kir.key_issued_to, 
   kir.key_issuer, 
   kir.key_return_date, 
   kir.key_return_time, 
   kir.keyBag_Locked_or_sealed, 
   kir.keyHandlerSignature,
   kir.keyIssuerSignature,
   kir.s1,kir.s1_created_on,
   kir.s2,kir.s2_created_on, 
   kir.s3,kir.s3_created_on
   FROM key_issuance_records kir JOIN stores s ON 
   kir.store_id = s.id WHERE kir.store_id > 0 AND 
   kir.store_id <> 507 
   AND kir.key_issuance_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name,kir.key_issuance_date ASC",

 "lost_found_report" => "SELECT s.store_name, 
 lf.lost_found_date, lf.item_name, 
 lf.item_value, lf.found_by, 
 lf.found_at_location, lf.claim_date, 
 lf.claimed_by, lf.claimed_mobile_no,
 lf.claimed_remark, lf.s1,lf.s1_created_on, 
 lf.s2,lf.s2_created_on, 
 lf.s3,lf.s3_created_on 
 FROM lost_and_found_records lf 
 JOIN stores s ON lf.store_id = s.id 
 WHERE lf.status > 0 AND lf.store_id > 0 AND lf.store_id <> 507 AND lf.lost_found_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name,lf.lost_found_date ASC",


"hk_sg_report" => "SELECT s.store_name, 
hk.hk_date, 
hk.is_security_present_or_not_for_hk,
hk.housekeeper_name, hk.aadhar_no, 
hk.designation, hk.agency_name,
hk.valuable, hk.duty_in_time, 
hk.duty_out_time, TIMEDIFF(hk.duty_out_time, hk.duty_in_time) AS total_working_hrs, 
hk.s1,hk.s1_created_on, 
hk.s2,hk.s2_created_on, 
hk.s3,hk.s3_created_on 
FROM housekeeping_records hk 
JOIN stores s ON hk.store_id = s.id
WHERE hk.status > 0 AND hk.store_id > 0 
AND hk.store_id <> 507 
AND hk.hk_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}}  ORDER BY s.store_name ASC, hk.hk_date ASC",


  "electricity_report" => "SELECT s.store_name, emr.generator_date, emr.opening_electric_meter_reading_kwh, emr.opening_electric_meter_reading_kvah, emr.closing_electric_meter_reading_kwh, emr.closing_electric_meter_reading_kvah, emr.power_factor_reading, emr.store_opening_time, emr.store_closing_time, emr.s1,emr.s1_created_on, emr.s2,emr.s2_created_on, emr.s3,emr.s3_created_on FROM electric_meter_records emr 
  JOIN stores s ON emr.store_id = s.id 
  WHERE emr.status > 0 AND emr.store_id > 0 
  AND emr.store_id <> 507 
  AND emr.generator_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
  ORDER BY s.store_name ASC, emr.generator_date DESC",



   "grt_report" => "SELECT s.store_name, gr.sending_date, gr.reason_grt, gr.location_name, gr.transfer_doc_number, gr.transfer_doc_date, gr.ewaybill_no, gr.sent_by, gr.sender_details, gr.total_packets, gr.total_qty, gr.remark, gr.s1_employee_name AS s1,gr.s1_date_time, gr.s2_emp_code AS s2,gr.s2_created_on FROM grt_records gr JOIN stores s ON gr.store_id = s.id WHERE gr.status > 0 AND gr.store_id > 0 AND gr.store_id <> 507 
   AND gr.sending_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
   ORDER BY s.store_name ASC,gr.sending_date ASC",

   
"pi_report" => "SELECT 
   s.store_name,
   pr.pi_date, 
   d.division_name,
   sec.section_name, 
   dept.department_name, 
   pr.fascia_number, 
   prb.barcode, 
   pr.s1_emp_code,
   pr.created_at
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
LEFT JOIN stores s ON s.id = pr.store_id
LEFT JOIN pi_division d ON d.id = pr.division_id  
LEFT JOIN pi_section sec ON sec.id = pr.section_id  
LEFT JOIN pi_department dept ON dept.id = pr.department_id WHERE  pr.store_id > 0 AND pr.store_id <> 507 
AND pr.pi_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
ORDER BY s.store_name ASC, pr.pi_date DESC",


 "dsd_inward_report" => "SELECT COALESCE(s.store_name, 'Unknown') AS store_name, dsd.physical_receiving_date, dsd.ginesis_gate_entry_date, dsd.ginesis_gate_entry_number, dsd.lr_number, dsd.po_no, dsd.invoice_no, dsd.sender_detail, dsd.item_details, dsd.total_packets, dsd.total_qty_invoice, dsd.s1,dsd.s1_date_time, ext.grc_no, ext.grc_date, ext.total_packets_grc, ext.total_qty_grc, ext.s2_emp_code,ext.s2_date_time, pi.pi_date, pi.pi_number, pi.total_pi_qty, pi.s3_emp_code,pi.s3_date_time, pi.s4_emp_code, pi.s4_created_on FROM dsd_inward_records AS dsd LEFT JOIN dsd_inward_records_extention AS ext ON dsd.id = ext.dsd_records_id LEFT JOIN dsd_inward_records_pi_extention AS pi ON dsd.id = pi.dsd_records_id LEFT JOIN stores AS s ON s.id = dsd.store_id WHERE dsd.store_id > 0 AND dsd.store_id <> 507 
 AND dsd.physical_receiving_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
 ORDER BY s.store_name ASC, dsd.physical_receiving_date DESC",




"visitor_report" => "SELECT s.store_name, 
vr.visitor_type,vr.visitor_type_data,
vr.visitor_date, vr.visitor_name, 
vr.contact_number, vr.address, 
vr.purpose, vr.valuables,vr.rm_rom_name, vr.entry_time, 
vr.exit_time, vr.remarks, 
vr.s1,vr.s1_created_on, 
vr.s2,vr.s2_created_on, 
vr.s3,vr.s3_created_on
FROM visitor_records vr INNER JOIN stores s 
ON s.id = vr.store_id 
AND vr.visitor_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
ORDER BY s.store_name ASC,vr.visitor_date DESC",


"global_count_report" => "SELECT s.store_name, 
gcr.physical_count_date, d.division_name, sec.section_name, 
dept.department_name, gcr.fascia_number, gcr.total_damage_qty, 
gcr.total_tester_qty, gcr.total_good_qty, gcr.physical_count_qty, 
gcr.system_qty AS System_Qty, gcr.diffrence_qty AS Diffrence_Qty, 
gcr.s1_emp_code AS s1,gcr.s1_created_on, gcr.s2_emp_code AS s2,gcr.s2_created_on
 FROM global_count_records gcr INNER JOIN stores s ON s.id = gcr.store_id
  INNER JOIN pi_division d ON d.id = gcr.division_id 
  INNER JOIN pi_section sec ON sec.id = gcr.section_id 
  INNER JOIN pi_department dept ON dept.id = gcr.department_id 
  WHERE gcr.status > 0 AND gcr.store_id > 0 AND gcr.store_id <> 507 
  AND gcr.physical_count_date BETWEEN '$from_date' AND '$to_date' {{extra_filters}} 
 ORDER BY s.store_name ASC, gcr.physical_count_date DESC"


    ];

    if (!isset($queries[$report])) {
        die("Invalid report type.");
    }


    $sql = str_replace('{{extra_filters}}', $filterSql, $queries[$report]);
   //  $sql = $queries[$report];
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Database Error: " . mysqli_error($conn));
    }

    // header("Content-Type: text/csv");
    // header("Content-Disposition: attachment; filename={$report}_$from_date-$to_date.csv");
    // header("Pragma: no-cache");
    // header("Expires: 0");

    
    $output = fopen("php://output", "w");

    $fields = mysqli_fetch_fields($result);
    $header = [];
    foreach ($fields as $field) {
        $header[] = $field->name;
    }
    fputcsv($output, $header);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}



?>
