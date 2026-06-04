<?php
// Start output buffering to prevent premature output
ob_start();


// $config_string=array(
//     'servername' => "localhost", 
//     'username' => "u197631360_trackr", 
//     'password' => "#pM9|u6Q5", 
//     'dbname' => "u197631360_trackr" 
// );


$config_string=array(
    'servername' => "localhost", 
    'username' => "root", 
    'password' => "", 
    'dbname' => "track_r" 
);

date_default_timezone_set("Asia/Kolkata");

$servername=$config_string['servername'];
$username=$config_string['username'];
$password=$config_string['password'];
$database=$config_string['dbname'];

// Connect to MySQL
$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Define SQL queries with custom CSV names
$queries = [
    
    
    
     "alteration_report" => "SELECT s.store_name, ar.alteration_date, ar.bill_no, ar.item_name, ar.qty, ar.remark, ar.customer_name, ar.customer_mob_no, ar.expected_delivery_date, ar.delivery_date, ar.s1, ar.s2, ar.s3, ar.reason_for_delay FROM alteration_records ar JOIN stores s ON ar.store_id = s.id WHERE ar.store_id > 0 AND ar.store_id <> 507 ORDER BY s.store_name ASC,ar.alteration_date ASC",
     
          "Footfall_report" => "SELECT s.store_name, f.date, f.slot, CASE WHEN f.slot = 1 THEN 'Opening to 11 AM' WHEN f.slot = 2 THEN '11 AM to 12 PM' WHEN f.slot = 3 THEN '12 PM to 1 PM' WHEN f.slot = 4 THEN '1 PM to 2 PM' WHEN f.slot = 5 THEN '2 PM to 3 PM' WHEN f.slot = 6 THEN '3 PM to 4 PM' WHEN f.slot = 7 THEN '4 PM to 5 PM' WHEN f.slot = 8 THEN '5 PM to 6 PM' WHEN f.slot = 9 THEN '6 PM to 7 PM' WHEN f.slot = 10 THEN '7 PM to 8 PM' WHEN f.slot = 11 THEN '8 PM to 9 PM' WHEN f.slot = 12 THEN '9 PM to 10 PM' WHEN f.slot = 13 THEN '10 PM to Closing Slot' WHEN f.slot = 14 THEN 'Total Count Check Slot' WHEN f.slot = 15 THEN 'Overall Verification' END AS slot_label, f.customer_count, f.verified_by, f.verified_date_time FROM footfall AS f JOIN stores AS s ON s.id = f.store_id WHERE f.store_id > 0 AND f.store_id <> 507 ORDER BY f.store_id,f.date,f.slot ASC",
          
        "Generator_report" => "SELECT s.store_name, pr.generator_date, pr.store_opening_time, pr.store_closing_time, CAST(pr.gen_opening_meter_reading AS CHAR) AS gen_opening_meter_reading, CAST(pr.gen_closing_reading AS CHAR) AS gen_closing_reading, pr.dieselOpeningBalance, pr.diesel_purchased, pr.diesel_closing_balance, pr.dieselConsumed, pr.totalRunHours, pr.averageConsumptionPerHour, pr.last_servicing_date, pr.s1, pr.s2, pr.s3 FROM power_records pr JOIN stores s ON pr.store_id = s.id WHERE pr.store_id > 0 AND pr.store_id <> 507 ORDER BY s.store_name ASC,pr.generator_date ASC",
                    
                    
    "scrap_records_report" => "SELECT 
    s.store_name,
    sr.scrap_date,
    sr.vendor_name, 
    sr.vendor_phone_number, 
    sr.scrap_details,
    sr.pos_bill_number, 
    sr.pos_bill_date, 
    sr.bill_qty, 
    sr.total_mrp_value, 
    sr.total_discount_value, 
    sr.final_bill_value, 
    sr.s1,
    sr.s2, 
    sr.s3, 
    sr.security_name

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
ORDER BY 
    s.store_name,sr.scrap_date ASC",
    
    
    "lost_found_report" => "SELECT s.store_name, lf.lost_found_date, lf.item_name, lf.item_value, lf.found_by, lf.found_at_location, lf.claim_date, lf.claimed_by, lf.claimed_mobile_no, lf.claimed_remark, lf.s1, lf.s2, lf.s3 FROM lost_and_found_records lf JOIN stores s ON lf.store_id = s.id WHERE lf.status > 0 AND lf.store_id > 0 AND lf.store_id <> 507 ORDER BY s.store_name,lf.lost_found_date ASC",
    
    
    "key_report" => "SELECT s.store_name, kir.key_issuance_date, kir.key_issuance_time, kir.key_name, kir.reason, kir.key_issued_to, kir.key_issuer, kir.key_return_date, kir.key_return_time, kir.keyBag_Locked_or_sealed, kir.s1, kir.s2, kir.s3, kir.keyHandlerSignature FROM key_issuance_records kir JOIN stores s ON kir.store_id = s.id WHERE kir.store_id > 0 AND kir.store_id <> 507 ORDER BY s.store_name,kir.key_issuance_date ASC",
    
        
    "Hk_sg_report" => "SELECT s.store_name, hk.hk_date, hk.housekeeper_name, hk.aadhar_no, hk.designation, hk.agency_name, hk.valuable, hk.duty_in_time, hk.duty_out_time, TIMEDIFF(hk.duty_out_time, hk.duty_in_time) AS total_working_hrs, hk.s1, hk.s2, hk.s3 FROM housekeeping_records hk JOIN stores s ON hk.store_id = s.id WHERE hk.status > 0 AND hk.store_id > 0 AND hk.store_id <> 507 ORDER BY s.store_name ASC, hk.hk_date ASC",
    
    
        
    "GRT_report" => "SELECT s.store_name, gr.sending_date, gr.reason_grt, gr.location_name, gr.transfer_doc_number, gr.transfer_doc_date, gr.ewaybill_no, gr.sent_by, gr.sender_details, gr.total_packets, gr.total_qty, gr.remark, gr.s1_employee_name AS s1, gr.s2_emp_code AS s2 FROM grt_records gr JOIN stores s ON gr.store_id = s.id WHERE gr.status > 0 AND gr.store_id > 0 AND gr.store_id <> 507 ORDER BY s.store_name ASC,gr.sending_date ASC",
    
    
        
    "Electricity_report" => "SELECT s.store_name, emr.generator_date, emr.opening_electric_meter_reading_kwh, emr.opening_electric_meter_reading_kvah, emr.closing_electric_meter_reading_kwh, emr.closing_electric_meter_reading_kvah, emr.power_factor_reading, emr.store_opening_time, emr.store_closing_time, emr.s1, emr.s2, emr.s3 FROM electric_meter_records emr JOIN stores s ON emr.store_id = s.id WHERE emr.status > 0 AND emr.store_id > 0 AND emr.store_id <> 507 ORDER BY s.store_name ASC, emr.generator_date DESC",
    
    
     "Global_count_report" => "SELECT s.store_name, gcr.physical_count_date, d.division_name, sec.section_name, dept.department_name, gcr.fascia_number, gcr.total_damage_qty, gcr.total_tester_qty, gcr.total_good_qty, gcr.physical_count_qty, gcr.system_qty AS System_Qty, gcr.diffrence_qty AS Diffrence_Qty, gcr.s1_emp_code AS s1, gcr.s2_emp_code AS s2 FROM global_count_records gcr INNER JOIN stores s ON s.id = gcr.store_id INNER JOIN pi_division d ON d.id = gcr.division_id INNER JOIN pi_section sec ON sec.id = gcr.section_id INNER JOIN pi_department dept ON dept.id = gcr.department_id WHERE gcr.status > 0 AND gcr.store_id > 0 AND gcr.store_id <> 507 ORDER BY s.store_name ASC, gcr.physical_count_date DESC",
     
     
     
     
     "PI_report" => "SELECT 
    s.store_name,
    pr.pi_date, 
    d.division_name,
    sec.section_name, 
    dept.department_name, 
    pr.fascia_number, 
    prb.barcode, 
    pr.s1_emp_code
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
LEFT JOIN stores s ON s.id = pr.store_id
LEFT JOIN pi_division d ON d.id = pr.division_id  
LEFT JOIN pi_section sec ON sec.id = pr.section_id  
LEFT JOIN pi_department dept ON dept.id = pr.department_id WHERE  pr.store_id > 0 AND pr.store_id <> 507 ORDER BY s.store_name ASC, pr.pi_date DESC",
     
     
          
 "Visitor_report" => "SELECT s.store_name, vr.visitor_date, vr.visitor_name, vr.contact_number, vr.address, vr.purpose, vr.entry_time, vr.exit_time, vr.remarks, vr.s1, vr.s2, vr.s3 FROM visitor_records vr INNER JOIN stores s ON s.id = vr.store_id ORDER BY s.store_name ASC,vr.visitor_date DESC",
     
     
      "Exchange_report" => "SELECT s.store_name, er.exchange_date, er.bill_no, er.bill_date, er.credit_note, er.gate_pass, er.customer_mobile, er.sensor_tag, erpd.exchange_reason, erpd.barcode, erpd.division, erpd.exchange_qty, erpd.mrp, erpd.s1 AS s1, erpd.s2 FROM exchange_records er INNER JOIN exchange_record_product_details erpd ON erpd.record_id = er.id LEFT JOIN stores s ON s.id = er.store_id WHERE erpd.status > 0 AND er.store_id > 0 AND er.store_id <> 507 ORDER BY s.store_name ASC, er.exchange_date DESC",
     
     
         "GRC_report" => "SELECT s.store_name, grc.physical_receiving_date, grc.vehicle_no, grc.seal_no, grc.transporter_name, grc.lr_number, grc.document_no, grc.sender_detail, grc.total_packets, grc.total_qty_invoice, grc.s1, gre.grc_no, gre.grc_date, gre.total_packets_grc, gre.total_qty_grc, gre.rt_no, gre.rt_date, gre.rt_remark, gre.s2_emp_code, gre.s3_emp_code FROM grc_records AS grc LEFT JOIN grc_records_extention AS gre ON grc.id = gre.grc_records_id LEFT JOIN stores AS s ON s.id = grc.store_id WHERE grc.store_id > 0 AND grc.store_id <> 507 ORDER BY s.store_name ASC, grc.physical_receiving_date DESC",
         
         
        "DSD_Inward_report" => "SELECT COALESCE(s.store_name, 'Unknown') AS store_name, dsd.physical_receiving_date, dsd.ginesis_gate_entry_date, dsd.ginesis_gate_entry_number, dsd.lr_number, dsd.po_no, dsd.invoice_no, dsd.sender_detail, dsd.item_details, dsd.total_packets, dsd.total_qty_invoice, dsd.s1, ext.grc_no, ext.grc_date, ext.total_packets_grc, ext.total_qty_grc, ext.s2_emp_code, pi.pi_date, pi.pi_number, pi.total_pi_qty, pi.s3_emp_code, pi.s4_emp_code FROM dsd_inward_records AS dsd LEFT JOIN dsd_inward_records_extention AS ext ON dsd.id = ext.dsd_records_id LEFT JOIN dsd_inward_records_pi_extention AS pi ON dsd.id = pi.dsd_records_id LEFT JOIN stores AS s ON s.id = dsd.store_id WHERE dsd.store_id > 0 AND dsd.store_id <> 507 ORDER BY s.store_name ASC, dsd.physical_receiving_date DESC",
     
"Local_Procurement"=>"SELECT 
    s.store_name,
    lpr.purchase_date, 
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
    lpr.s2, 
    lpr.s3
  
FROM 
    local_procurement_records lpr
JOIN 
    stores s ON lpr.store_id = s.id WHERE  lpr.status > 0 AND lpr.store_id > 0 AND lpr.store_id <> 507 ORDER BY s.store_name ASC, lpr.purchase_date DESC",

    ];

// Directory to store CSV files
$csvDir = "csv_files";
// If directory exists, delete all files inside it
if (is_dir($csvDir)) {
    $files = glob($csvDir . '/*'); // Get all files in the directory
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file); // Delete file
        }
    }
} else {
    mkdir($csvDir, 0777, true); // Create directory if it doesn't exist
}

$csvFiles = [];

// Execute each query and export results to CSV
foreach ($queries as $filename => $sql) {
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $csvFile = "$csvDir/$filename.csv";
        $csvFiles[] = $csvFile;
        $fp = fopen($csvFile, "w");

        // Fetch column headers
        $fields = mysqli_fetch_fields($result);
        $header = [];
        foreach ($fields as $field) {
            $header[] = $field->name;
        }
        fputcsv($fp, $header);

        // Fetch data rows
        while ($row = mysqli_fetch_assoc($result)) {
            fputcsv($fp, $row);
        }

        fclose($fp);
        echo "<a href='$csvFile' download='$filename.csv'>Download $filename.csv</a><br>";
    } else {
        echo "Error executing query for $filename: " . mysqli_error($conn) . "<br>";
    }
}

// Close database connection
mysqli_close($conn);

// Generate a 'Download All' button if files exist
if (!empty($csvFiles)) {
    echo "<br><button  onclick='downloadAll()'>Download All CSV Files</button>";
    echo "<script>
        function downloadAll() {
            let files = " . json_encode($csvFiles) . ";
            files.forEach(file => {
                let a = document.createElement('a');
                a.href = file;
                a.download = file.split('/').pop();
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            });
        }
    </script>";
}

// End output buffering
ob_end_flush();
?>
