<?php
// Full Report Generator + Mailer
umask(0000); // Very important for CentOS permission issue

// require '../includes/check.php';
// require '../includes/functions.php';
// require '../../../phpmailer/PHPMailer/src/Exception.php';
// require '../../../phpmailer/PHPMailer/src/PHPMailer.php';
// require '../../../phpmailer/PHPMailer/src/SMTP.php';




require '/opt/lampp/htdocs/track_r/config/config.php';


  date_default_timezone_set("Asia/Kolkata");

  $servername=$config_string['servername'];
  $username=$config_string['username'];
  $password=$config_string['password'];
  $dbname=$config_string['dbname'];


  $conn=mysqli_connect($servername,$username,$password,$dbname);


require '/opt/lampp/htdocs/track_r/admin/includes/functions.php';
require '/opt/lampp/htdocs/phpmailer/PHPMailer/src/Exception.php';
require '/opt/lampp/htdocs/phpmailer/PHPMailer/src/PHPMailer.php';
require '/opt/lampp/htdocs/phpmailer/PHPMailer/src/SMTP.php';



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Setup base export directory
$baseExportDir = __DIR__ . '/exports/exception_reports/';
if (!is_dir($baseExportDir)) {
    mkdir($baseExportDir, 0777, true);
    chmod($baseExportDir, 0777);
}

// Clean folders older than 7 days
foreach (glob($baseExportDir . '*', GLOB_ONLYDIR) as $dir) {
    if (is_dir($dir) && filemtime($dir) < time() - 7 * 86400) {
        array_map('unlink', glob("$dir/*"));
        rmdir($dir);
    }
}

// Start new export folder
$timestamp = date('Ymd_His');
$exportPath = $baseExportDir . $timestamp . '/';
mkdir($exportPath, 0777, true);
chmod($exportPath, 0777);

// Load employee mapping
$emp_sql = "SELECT employee_code, name FROM employee_code WHERE user_category_id = 3";
$emp_result = $conn->query($emp_sql);
$emp_map = [];
while ($emp = $emp_result->fetch_assoc()) {
    $emp_map[$emp['employee_code']] = $emp['name'];
}

// (Load your full $reports array here exactly as you shared above)

// Master reports array
$reports = [
    // Key Issuance Report 
    
        [
        'report_name' => 'key_issuance_report',
        'query' => "
            SELECT
                kir.key_issuance_date AS `Date`,
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
    
                MAX(CASE WHEN kir.key_name = 'opening_key' THEN kir.key_issued_to END) AS `Opening Issued To`,
                MAX(CASE WHEN kir.key_name = 'opening_key' THEN kir.key_issuer END) AS `Opening Issuer`,
                MAX(CASE WHEN kir.key_name = 'closing_key' THEN kir.key_issued_to END) AS `Closing Issued To`,
                MAX(CASE WHEN kir.key_name = 'closing_key' THEN kir.key_issuer END) AS `Closing Issuer`,
                MAX(CASE WHEN kir.key_name IN ('safe_tijori_key', 'tijori key', 'safe/tijori key') THEN kir.key_issued_to END) AS `Safe Issued To`,
                MAX(CASE WHEN kir.key_name IN ('safe_tijori_key', 'tijori key', 'safe/tijori key') THEN kir.key_issuer END) AS `Safe Issuer`,
    kir.s1, kir.s2, kir.s3,
                MIN(kir.s1_created_on) AS `S1 Created On`,
                MIN(kir.s2_created_on) AS `S2 Created On`,
                MIN(kir.s3_created_on) AS `S3 Created On`
            FROM key_issuance_records kir
            JOIN stores s ON kir.store_id = s.id
            WHERE kir.store_id > 0 AND kir.store_id <> 507 AND kir.key_issuance_date <> '0000-00-00'
            GROUP BY kir.key_issuance_date, kir.store_id
            ORDER BY kir.key_issuance_date DESC
        ",
    
        'post_process' => function (&$row) use ($emp_map) {
            // Map S1/S2/S3 names
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
            $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
    
            // Calculate compliance
            $entryFields = [
                'Opening Issued To', 'Opening Issuer',
                'Closing Issued To', 'Closing Issuer',
                'Safe Issued To', 'Safe Issuer'
            ];
            $actual = 0;
            foreach ($entryFields as $field) {
                if (!empty($row[$field])) {
                    $actual++;
                }
            }
            $row['Total Entry'] = 6;
            $row['Actual Entries'] = $actual;
            $row['Compliance %'] = round(($actual / 6) * 100, 2);
        }
    ],
    
    // STRAT 
    // PI Report
        [
        'report_name' => 'pi_report',
        'query' => "
            SELECT 
                pr.pi_date, 
                s.region AS Region,
                s.zone AS Zone,
                s.store_name,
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
            LEFT JOIN pi_department dept ON dept.id = pr.department_id 
            WHERE pr.store_id > 0 AND pr.store_id <> 507 AND pr.pi_date <> '0000-00-00'
            ORDER BY pr.pi_date DESC,s.store_name ASC
        ",
    
        'post_process' => function (&$row) use ($conn, $emp_map) {
            // Map S1 Name
            $row['S1 Name'] = $emp_map[$row['s1_emp_code']] ?? '-';
    
            // Format Dates
            $row['pi_date'] = date('d-M-Y', strtotime($row['pi_date']));
            $row['created_at'] = formatTimestamp($row['created_at']);
        }
    ],
    // Global Count Report
    [
        'report_name' => 'global_count_report',
        'query' => "
            SELECT 
                gcr.physical_count_date AS `Date`,
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
                SUM(gcr.total_damage_qty) AS `Total Damage`,
                SUM(gcr.total_tester_qty) AS `Total Tester`,
                SUM(gcr.total_good_qty) AS `Total Good`,
                SUM(gcr.physical_count_qty) AS `Physical Count`,
                SUM(gcr.system_qty) AS `System Qty`,
                SUM(gcr.diffrence_qty) AS `Difference`,
                 gcr.s1_emp_code,
                gcr.s2_emp_code,
                MIN(gcr.s1_created_on) AS `S1 Created On`,
                MIN(gcr.s2_created_on) AS `S2 Created On`
            FROM global_count_records gcr
            JOIN stores s ON gcr.store_id = s.id
            WHERE gcr.store_id > 0 AND gcr.store_id <> 507 AND gcr.physical_count_date <> '0000-00-00'
            GROUP BY gcr.physical_count_date, gcr.store_id
            ORDER BY gcr.physical_count_date, s.store_name ASC
        ",
    
        'post_process' => function (&$row) use ($emp_map) {
            $row['S1 Name'] = $emp_map[$row['s1_emp_code']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2_emp_code']] ?? '-';
    
            // Format datetime for S1 and S2 Created On
            $row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
            $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);
        }
    ],
    
    
    // Scrap Report
        [
        'report_name' => 'scrap_report',
        'query' => "
            SELECT
                scrap.scrap_date AS `Date`,
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
    
                SUM(CASE WHEN scrap.scrap_details = 'Regular Scrap Items' THEN scrap.final_bill_value ELSE 0 END) AS regular_scrap_total,
                SUM(CASE WHEN scrap.scrap_details = 'Non-Apps Damage' THEN scrap.final_bill_value ELSE 0 END) AS non_apps_damage_total,
                SUM(CASE WHEN scrap.scrap_details = 'FMCG D&amp;E' THEN scrap.final_bill_value ELSE 0 END) AS fmcg_de_total,
                SUM(CASE WHEN scrap.scrap_details = 'TSO Damage' THEN scrap.final_bill_value ELSE 0 END) AS tso_damage_total,
    
                COUNT(scrap.id) AS total_submissions,
                SUM(CASE WHEN DATE(scrap.s1_created_on) = DATE(scrap.scrap_date) THEN 1 ELSE 0 END) AS same_date_submissions,
                SUM(CASE WHEN DATE(scrap.s1_created_on) > DATE(scrap.scrap_date) THEN 1 ELSE 0 END) AS back_date_submissions,
    
                ROUND(
                    100 * SUM(CASE WHEN DATE(scrap.s1_created_on) = DATE(scrap.scrap_date) THEN 1 ELSE 0 END) /
                    NULLIF(COUNT(scrap.id), 0),
                0) AS compliance_percentage,
    scrap.s1,
                scrap.s2,
                scrap.s3,
                MIN(scrap.s1_created_on) AS `S1 Created On`,
                MIN(scrap.s2_created_on) AS `S2 Created On`,
                MIN(scrap.s3_created_on) AS `S3 Created On`
            FROM scrap_records scrap
            JOIN stores s ON scrap.store_id = s.id
            WHERE scrap.store_id > 0 AND scrap.store_id <> 507 AND scrap.scrap_date <> '0000-00-00'
            GROUP BY scrap.scrap_date, scrap.store_id
            ORDER BY scrap.scrap_date ASC
        ",
    
        'post_process' => function (&$row) use ($emp_map) {
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
            $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
        }
    ],
    
    // Lost & Found Report 
        [
        'report_name' => 'lost_and_found_report',
        'query' => "
            SELECT
                lost_found.lost_found_date AS `Date`,
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
                COUNT(*) AS total_lost_found_reported,
                COUNT(CASE WHEN DATE(lost_found.claim_date) = DATE(lost_found.lost_found_date) THEN 1 END) AS total_claimed_on_same_date,
                lost_found.s1,
                lost_found.s2,
                lost_found.s3,
                MIN(lost_found.s1_created_on) AS `S1 Created On`,
                MIN(lost_found.s2_created_on) AS `S2 Created On`,
                MIN(lost_found.s3_created_on) AS `S3 Created On`
            FROM lost_and_found_records lost_found
            JOIN stores s ON lost_found.store_id = s.id
            WHERE lost_found.store_id > 0 AND lost_found.store_id <> 507 AND lost_found.lost_found_date <> '0000-00-00'
            GROUP BY lost_found.lost_found_date, lost_found.store_id
            ORDER BY lost_found.lost_found_date ASC
        ",
    
        'post_process' => function (&$row) use ($emp_map) {
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
            $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
        }
    ],
        // Housekeeping Report
    [
        'report_name' => 'housekeeping_report',
        'query' => "
            SELECT
                hk.hk_date AS `Date`,
               
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
                SUM(CASE WHEN LOWER(hk.designation) = 'house keeping' THEN 1 ELSE 0 END) AS nos_hk_present,
                SUM(CASE WHEN LOWER(hk.designation) = 'security guard' THEN 1 ELSE 0 END) AS nos_sg_present,
                SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 1 ELSE 0 END) AS total_present,
    
                9 AS min_work_hr,
                SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 * 60 ELSE 0 END) AS expected_work_minutes,
                SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) AS actual_work_minutes,
    
                SUM(TIMESTAMPDIFF(MINUTE, hk.duty_in_time, hk.duty_out_time)) - 
                SUM(CASE WHEN LOWER(hk.designation) IN ('house keeping', 'security guard') THEN 9 * 60 ELSE 0 END) AS working_hr_deficit_minutes,
    
                COUNT(hk.id) AS total_submissions,
                SUM(CASE WHEN DATE(hk.s1_created_on) = DATE(hk.hk_date) THEN 1 ELSE 0 END) AS same_date_submissions,
                SUM(CASE WHEN DATE(hk.s1_created_on) > DATE(hk.hk_date) THEN 1 ELSE 0 END) AS back_date_submissions,
    
                ROUND(
                    100 * SUM(CASE WHEN DATE(hk.s1_created_on) = DATE(hk.hk_date) THEN 1 ELSE 0 END) / 
                    NULLIF(COUNT(hk.id), 0), 0
                ) AS compliance_percentage,
     hk.s1, hk.s2, hk.s3,
                MIN(hk.s1_created_on) AS `S1 Created On`,
                MIN(hk.s2_created_on) AS `S2 Created On`,
                MIN(hk.s3_created_on) AS `S3 Created On`
            FROM housekeeping_records hk
            JOIN stores s ON hk.store_id = s.id
            WHERE hk.store_id > 0 AND hk.store_id <> 507 AND hk.hk_date <> '0000-00-00'
            GROUP BY hk.hk_date, hk.store_id
            ORDER BY hk.hk_date DESC
        ",
    
        'post_process' => function (&$row) use ($conn, $emp_map) {
            // Employee names mapping (faster using your existing emp_map)
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
            $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
    
            // Convert work minutes into hr:min format (you already have formatMinutesToHrMin())
            $row['expected_work_hr'] = formatMinutesToHrMin($row['expected_work_minutes']);
            $row['actual_work_hr'] = formatMinutesToHrMin($row['actual_work_minutes']);
            $row['working_hr_deficit'] = formatMinutesToHrMin($row['working_hr_deficit_minutes']);
    
            // S1 Created On formatting
            $row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
            $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);
            $row['S3 Created On'] = formatTimestamp($row['S3 Created On']);
        }
    ],
    
    
    // Generator Report 
    [
        'report_name' => 'generator_report',
        'query' => "
            SELECT 
                pr.generator_date AS Date,
                s.store_name AS Store,
                s.region AS Region,
                s.zone AS Zone,
                pr.gen_opening_meter_reading AS `Opening Run Hour`,
                pr.gen_closing_reading AS `Closing Run Hour`,
                (pr.gen_closing_reading - pr.gen_opening_meter_reading) AS `Total Run Hour`,
                pr.dieselOpeningBalance AS `Opening Diesel`,
                pr.diesel_purchased AS `Diesel Purchased`,
                pr.diesel_closing_balance AS `Closing Diesel`,
                (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) AS `Total Diesel Consumed`,
                CASE 
                    WHEN (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 0 
                    THEN ROUND(
                        (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) / 
                        (pr.gen_closing_reading - pr.gen_opening_meter_reading), 2)
                    ELSE NULL 
                END AS `Diesel Consumed Per Hour`,
                pr.s1, pr.s1_date_time, pr.s2, pr.s2_date_time, pr.s3, pr.s3_date_time,
                CASE 
                    WHEN (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 10 
                         OR (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) > 80 
                         OR (
                            (pr.gen_closing_reading - pr.gen_opening_meter_reading) > 0 AND 
                            ( (pr.dieselOpeningBalance + pr.diesel_purchased - pr.diesel_closing_balance) / 
                              (pr.gen_closing_reading - pr.gen_opening_meter_reading)) < 8 
                         )
                    THEN 'Unusual Consumption'
                    WHEN pr.gen_closing_reading IS NULL OR pr.gen_opening_meter_reading IS NULL 
                         OR pr.dieselOpeningBalance IS NULL OR pr.diesel_purchased IS NULL 
                         OR pr.diesel_closing_balance IS NULL 
                    THEN 'No Data'
                    ELSE ''
                END AS pf_remark
            FROM power_records pr
            JOIN stores s ON pr.store_id = s.id
            WHERE pr.store_id > 0 AND pr.store_id <> 507 AND pr.generator_date <> '0000-00-00'
            ORDER BY pr.generator_date DESC, s.store_name ASC
        ",
    
        'post_process' => function(&$row) use ($emp_map) {
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
            $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
            $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
        }
    ],
    
    
    
    
    // Electricity Report 
        [
        'report_name' => 'electric_meter_report',
        'query' => "
            SELECT 
                emr.generator_date,
                s.store_name,
                s.region,
                s.zone,
                emr.opening_electric_meter_reading_kwh,
                emr.closing_electric_meter_reading_kwh,
                (emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) AS total_kwh,
                emr.opening_electric_meter_reading_kvah,
                emr.closing_electric_meter_reading_kvah,
                (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) AS total_kvah,
    
                CASE 
                    WHEN (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) = 0 THEN NULL
                    ELSE ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
                          (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100
                END AS pf,
    
                emr.s1, emr.s1_created_on, emr.s2, emr.s2_created_on, emr.s3, emr.s3_created_on,
    
                CASE 
                    WHEN (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah) = 0 THEN 'No Data'
                    WHEN ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
                          (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100 < 95 THEN 'PF Less than 95%'
                    WHEN ((emr.closing_electric_meter_reading_kwh - emr.opening_electric_meter_reading_kwh) / 
                          (emr.closing_electric_meter_reading_kvah - emr.opening_electric_meter_reading_kvah)) * 100 > 100 THEN 'PF above 100%'
                    ELSE '-' 
                END AS pf_remark
    
            FROM electric_meter_records emr
            JOIN stores s ON emr.store_id = s.id
            WHERE emr.generator_date <> '0000-00-00' AND emr.store_id > 0 AND emr.store_id <> 507
            ORDER BY emr.generator_date DESC",
        'post_process' => function(&$row) use ($emp_map) {
    
            $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
    $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
    $row['S3 Name'] = $emp_map[$row['s3']] ?? '-';
    
    
            // $row['s1_name'] = $emp_map[$row['s1']] ?? '-';
            // $row['s2_name'] = $emp_map[$row['s2']] ?? '-';
            // $row['s3_name'] = $emp_map[$row['s3']] ?? '-';
        }
    ],
    
        // EXCHANGE REPORT (with post-processing)
        [
            'report_name' => 'exchange_report',
            'query' => "SELECT
                er.exchange_date AS `Date`,
                
                s.store_name AS `Store`,
                s.region AS `Region`,
                s.zone AS `Zone`,
                COUNT(DISTINCT er.gate_pass) AS total_gate_passes,
                SUM(ep.exchange_qty) AS total_exchange_qty,
                SUM(ep.mrp) AS total_mrp_value,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Colour Fade' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_colour_fade,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Damage/Defective' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_damage_defective,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Offer Issue' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_offer_issue,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Colour Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_colour_exchange,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Size Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_size_exchange,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Wrong Billing' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_wrong_billing,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Oneclick Exchange' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_oneclick_exchange,
                ROUND(100 * SUM(CASE WHEN ep.exchange_reason = 'Other' THEN ep.exchange_qty ELSE 0 END) / NULLIF(SUM(ep.exchange_qty), 0), 2) AS percent_other,
            er.s1,
                ep.s2,
                MIN(er.s1_created_on) AS `S1 Created On`,
                MIN(ep.s2_created_on) AS `S2 Created On`
                FROM exchange_records er
                JOIN exchange_record_product_details ep ON er.id = ep.record_id
                JOIN stores s ON er.store_id = s.id WHERE er.store_id > 0 AND er.store_id <> 507 AND er.exchange_date <> '0000-00-00' 
                GROUP BY er.exchange_date, er.store_id
                ORDER BY er.exchange_date DESC",
    
            'post_process' => function(&$row) use ($emp_map) {
                $row['S1 Name'] = $emp_map[$row['s1']] ?? '-';
                $row['S2 Name'] = $emp_map[$row['s2']] ?? '-';
                $row['S1 Created On'] = formatTimestamp($row['S1 Created On']);
                $row['S2 Created On'] = formatTimestamp($row['S2 Created On']);
            }
        ],
    
        // ALTERATION REPORT (no post-processing needed)
        [
            'report_name' => 'alteration_report',
            'query' => "SELECT 
                ar.alteration_date AS report_date,
                s.store_name,
                s.region,
                s.zone,
                COUNT(ar.id) AS total_records_received,
                COALESCE(SUM(ar.qty), 0) AS total_qty_received,
                COALESCE(SUM(CASE WHEN ar.delivery_status = 2 THEN 1 ELSE 0 END), 0) AS no_of_alteration_delivered,
                COALESCE(SUM(CASE WHEN ar.delivery_status = 2 THEN ar.qty ELSE 0 END), 0) AS qty_of_alteration_delivered,
                COALESCE(SUM(CASE WHEN ar.status = 1 AND ar.delivery_status = 0 THEN 1 ELSE 0 END), 0) AS no_of_pending_delivery,
                COALESCE(SUM(CASE WHEN ar.status = 1 AND ar.delivery_status = 0 THEN ar.qty ELSE 0 END), 0) AS qty_pending_delivery,
                COALESCE(SUM(CASE WHEN ar.status = 2 AND (ar.s3 IS NULL OR ar.s3 = 0) THEN 1 ELSE 0 END), 0) AS s3_pending_verification
            FROM alteration_records ar
            JOIN stores s ON s.id = ar.store_id
            WHERE ar.store_id > 0 AND ar.store_id <> 507 AND ar.alteration_date <> '0000-00-00'
            GROUP BY ar.alteration_date, s.id
            ORDER BY ar.alteration_date DESC, s.store_name"
        ],
    
        // FOOTFALL REPORT (no post-processing needed)
        [
            'report_name' => 'footfall_report',
            'query' => "WITH FootfallSummary AS (
                SELECT f.date, f.store_id, f.slot, f.verified_by, SUM(f.customer_count) AS customer_count
                FROM footfall f
                GROUP BY f.date, f.store_id, f.slot
            ),
            TotalFootfall AS (
                SELECT store_id, date, SUM(customer_count) AS total_footfall
                FROM FootfallSummary
                WHERE slot BETWEEN 1 AND 13
                GROUP BY store_id, date
            ),
            HighFootfall AS (
                SELECT DISTINCT store_id, date
                FROM FootfallSummary
                WHERE slot BETWEEN 1 AND 13 AND customer_count > 499
            )
            SELECT 
                fs.date AS report_date,
                s.store_name,
                s.region,
                s.zone,
                MAX(CASE WHEN fs.slot = 1 THEN fs.customer_count ELSE NULL END) AS slot_1,
                MAX(CASE WHEN fs.slot = 2 THEN fs.customer_count ELSE NULL END) AS slot_2,
                MAX(CASE WHEN fs.slot = 3 THEN fs.customer_count ELSE NULL END) AS slot_3,
                MAX(CASE WHEN fs.slot = 4 THEN fs.customer_count ELSE NULL END) AS slot_4,
                MAX(CASE WHEN fs.slot = 5 THEN fs.customer_count ELSE NULL END) AS slot_5,
                MAX(CASE WHEN fs.slot = 6 THEN fs.customer_count ELSE NULL END) AS slot_6,
                MAX(CASE WHEN fs.slot = 7 THEN fs.customer_count ELSE NULL END) AS slot_7,
                MAX(CASE WHEN fs.slot = 8 THEN fs.customer_count ELSE NULL END) AS slot_8,
                MAX(CASE WHEN fs.slot = 9 THEN fs.customer_count ELSE NULL END) AS slot_9,
                MAX(CASE WHEN fs.slot = 10 THEN fs.customer_count ELSE NULL END) AS slot_10,
                MAX(CASE WHEN fs.slot = 11 THEN fs.customer_count ELSE NULL END) AS slot_11,
                MAX(CASE WHEN fs.slot = 12 THEN fs.customer_count ELSE NULL END) AS slot_12,
                MAX(CASE WHEN fs.slot = 13 THEN fs.customer_count ELSE NULL END) AS slot_13,
                COALESCE(tf.total_footfall, 0) AS total_footfall,
                CASE 
                    WHEN COUNT(fs.slot) >= 13 
                    THEN (SELECT ec.name FROM employee_code ec WHERE ec.employee_code = fs.verified_by LIMIT 1)
                    ELSE 'Not Verified'
                END AS verified_by,
                CASE 
                    WHEN MAX(CASE WHEN fs.slot BETWEEN 1 AND 13 THEN fs.customer_count ELSE 0 END) > 499 THEN 'High Footfall'
                    WHEN SUM(fs.customer_count) < 100 THEN 'Low Footfall'
                    ELSE '-'
                END AS alert_status,
                CASE 
                    WHEN COUNT(DISTINCT fs.slot) >= 13 THEN 'Complete'
                    WHEN COUNT(DISTINCT fs.slot) > 0 THEN 'Partial'
                    ELSE 'No Data'
                END AS remark
            FROM stores s
            LEFT JOIN FootfallSummary fs ON s.id = fs.store_id
            LEFT JOIN TotalFootfall tf ON s.id = tf.store_id AND fs.date = tf.date
            LEFT JOIN HighFootfall hf ON s.id = hf.store_id AND fs.date = hf.date
            WHERE fs.store_id > 0 AND fs.store_id <> 507 AND fs.date <> '0000-00-00'
            GROUP BY fs.date, s.id, s.store_name, s.region, s.zone, tf.total_footfall
            ORDER BY fs.date DESC, s.store_name ASC"
        ]
    
        // Add your remaining reports here in same format!
    ];

// Main export loop
$generatedFiles = [];
foreach ($reports as $report) {
    $res = mysqli_query($conn, $report['query']);
    if (!$res) continue;

    // $csvPath = $exportPath . "{$report['report_name']}_$timestamp.csv";
    // $fp = fopen($csvPath, 'w');
    // if (!$fp) continue;

    // $headerPrinted = false;
    // while ($row = mysqli_fetch_assoc($res)) {
    //     if (isset($report['post_process']) && is_callable($report['post_process'])) {
    //         $report['post_process']($row);
    //     }
    //     if (!$headerPrinted) {
    //         fputcsv($fp, array_keys($row));
    //         $headerPrinted = true;
    //     }
    //     fputcsv($fp, $row);
    // }
    // fclose($fp);
    // chmod($csvPath, 0777);
    // $generatedFiles[] = $csvPath;









$chunkSize = 500000;
$fileCount = 1;
$rowCount = 0;
$headerPrinted = false;

$csvPath = $exportPath . "{$report['report_name']}_{$timestamp}_part{$fileCount}.csv";
$fp = fopen($csvPath, 'w');
if (!$fp) continue;

while ($row = mysqli_fetch_assoc($res)) {
    if (isset($report['post_process']) && is_callable($report['post_process'])) {
        $report['post_process']($row);
    }

    if (!$headerPrinted) {
        fputcsv($fp, array_keys($row));
        $headerPrinted = true;
    }

    fputcsv($fp, $row);
    $rowCount++;

    if ($rowCount >= $chunkSize) {
        fclose($fp);
        chmod($csvPath, 0777);
        $generatedFiles[] = $csvPath;

        $fileCount++;
        $rowCount = 0;
        $headerPrinted = false;

        $csvPath = $exportPath . "{$report['report_name']}_{$timestamp}_part{$fileCount}.csv";
        $fp = fopen($csvPath, 'w');
        if (!$fp) break;
    }
}

if ($fp) {
    fclose($fp);
    chmod($csvPath, 0777);
    $generatedFiles[] = $csvPath;
}







}

// Zip everything
$zipName = "weekly_reports_$timestamp.zip";
$zipPath = $exportPath . $zipName;

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
    foreach ($generatedFiles as $file) {
        $zip->addFile($file, basename($file));
    }
    $zip->close();
}
chmod($zipPath, 0777);

// "manas.mantri@vmartretail.com",
$emails = ["askforcoders@gmail.com"];

// $emails = [
//     "askforcoders@gmail.com",
//     "alokkumar.tiwari@vmartretail.com",
//     "amar.nayak@vmartretail.com",
//     "amit.dixit@vmartretail.com",
//     "amit.singh@vmart.co.in",
//     "amitesh.kumar@vmartretail.com",
//     "avik.mukherjee@vmartretail.com",
//     "balamurugan@vmartretail.com",
//     "bhogendra@vmartretail.com",
//     "ganesh.chaudhari@vmartretail.com",
//     "gaurav.gaur@vmartretail.com",
//     "jasmeet.singh@vmart.co.in",
//     "kaushik.kumar@vmartretail.com",
//     "kiron.kolay@vmartretail.com",
//     "manishkumar.singh@vmartretail.com",
//     "manoj.kumar@vmartretail.com",
//     "nishantkumar@vmartretail.com",
//     "nithyananda.s@vmartretail.com",
//     "nitish.malik@vmartretail.com",
//     "Pankaj.singh@vmartretail.com",
//     "pramod.s@vmartretail.com",
//     "rajesh.singh@vmartretail.com",
//     "rajib.saha@vmartretail.com",
//     "Rajkumar@vmart.co.in",
//     "ramakrishna@vmartretail.com",
//     "riteshkumar@vmartretail.com",
//     "Sachin.Bhadekar@vmartretail.com",
//     "sandeep.nanda@vmart.co.in",
//     "sanjay.pandey@vmartretail.com",
//     "SANJEEV.TEOTIA@VMARTRETAIL.COM",
//     "Sathish.kumar@vmartretail.com",
//     "Shashi.ranjan@vmartretail.com",
//     "shyam.singh@vmartretail.com",
//     "siddharth.tiwari@vmartretail.com",
//     "sounderaraj@vmartretail.com",
//     "souvick.dey@vmartretail.com",
//     "sunil.verma@vmartretail.com",
//     "sunildutt.petwal@vmartretail.com",
//     "sunkanna.r@vmartretail.com",
//     "tarun.bera@vmartretail.com",
//     "umar.munirkhan@vmartretail.com",
//     "vikash.gupta@vmartretail.com",
//     "vinoth.kamu@vmartretail.com",
//     "arindom.roy@vmartretail.com",
//     "chetan.chawla@vmartretail.com",
//     "Mahendra.mishra@vmartretail.com",
//     "mukesh.kumar@vmartretail.com",
//     "shyamkumar.singh@vmartretail.com",
//     "debabrata.chatterjee@vmartretail.com",
//     "manoj.kumar@vmart.co.in",
//     "ravi.gouda@vmartretail.com",
//     "sunil.rajpal@vmartretail.com",
//     "vinoy.kumar@vmartretail.com",
//     "arun.tandon@vmartretail.com",
//     "manas.mantri@vmartretail.com",
//     "Abhishek.rc@vmart.co.in",
//     "akash.gupta@vmartretail.com",
//     "anubhav.gupta@vmartretail.com",
//     "heisnam.singh@vmartretail.com",
//     "mohankumarm@vmartretail.com",
//     "ramakanta.panigrahi@vmartretail.com",
//     "mansi.rajpoot@vmartretail.com",
//     "raman.mittal@vmartretail.com",
//     "abhishek.jha@vmart.co.in",
//     "giriraj@vmart.co.in",
//     "asit.baishnab@vmartretail.com",
//     "amit.sharma@vmartretail.com",
//     "amitkumar@vmartretail.com",
//     "mohammad.saim@vmartretail.com",
//     "deepak.mishra@vmart.co.in",
//     "deepak.k@vmartretail.com",
//     "anjani.singh@vmartretail.com",
//     "ranjeet.jha@vmart.co.in",
//     "prasanna.shetty@vmartretail.com",
//     "deepak.Yadav@vmartretail.com",
//     "joyanta.biswas@vmartretail.com",
//     "jnanakrushna.jena@vmartretail.com",
//     "varatharajan@vmartretail.com",
//     "veerendra.KN@vmartretail.com",
//     "vikash.kumar@vmart.co.in",
//     "navratan.jain@vmartretail.com",
//     "jagdish.chandra@vmartretail.com",
//     "ravi.kalra@vmartretail.com",
//     "nitin.kumar@vmartretail.com",
//     "manmohan.thakur@vmartretail.com",
//     "rupesh.tiwari@vmart.co.in",
//     "shahrukh.najmi@vmart.co.in"
// ];


$serverDomain = ($_SERVER['HTTPS'] ? 'https://' : 'http://') ."ereg.vmart.co.in";
$publicLink = "$serverDomain/track_r/exceptional_report_download.php?folder=$timestamp&file=$zipName";

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'trackr@vmart.co.in';
    $mail->Password = 'wuizlrcoqzvtgsmc';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('trackr@vmart.co.in', 'Exception Report');

    foreach ($emails as $to) {
        $mail->addAddress($to);
    }

    $mail->Subject = "Track-r Exception Report ZIP - $timestamp";
    $mail->isHTML(true);
    
    $mail->Body = "Hi,<br><br>
        The Exception Report ZIP has been generated.<br><br>
        <b>Click below to download:</b><br>
        <a href='$publicLink' target='_blank'>$publicLink</a><br><br>
        Or copy-paste this link in browser:<br>
<pre>$publicLink</pre><br>";

    $mail->send();
    echo "? Email successfully sent.";
} catch (Exception $e) {
    echo "? Email failed: {$mail->ErrorInfo}";
}
?>
