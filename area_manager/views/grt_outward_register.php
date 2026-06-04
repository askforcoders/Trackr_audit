<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Outward GRT</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>


    <style>
    .chart-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Outward GRT Register</h1>
        </div>











        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home"> GRT Outward Register Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">GRT Outward Register View </a>
            </li>
        </ul>

        <div class="tab-content">












        <div class="tab-pane container-fluid active" id="home">


<?php

 // Define time slots (9 AM - 11 PM)
 $time_slots = range(9, 23);
 // Get the start of the current week (Monday)
 $week_start = date('Y-m-d', strtotime('monday  this week'));
 $week_end = date('Y-m-d', strtotime('sunday  this week'));

 // Generate current week's dates
 $dates = [];
 $start = strtotime($week_start);
 $end = strtotime($week_end);
 while ($start <= $end) {
     $dates[] = date('Y-m-d', $start);
     $start = strtotime('+1 day', $start);
 }

 // Fetch store IDs grouped by zone
 $store_query = "SELECT zone, GROUP_CONCAT(id) AS store_ids FROM stores GROUP BY zone";
 $store_result = mysqli_query($conn, $store_query);
 $store_groups = [];
 while ($row = mysqli_fetch_assoc($store_result)) {
     $store_groups[$row['zone']] = explode(',', $row['store_ids']);
 }

 // Initialize data array with default values (0 entries for all time slots, dates, and store groups)
 $data = [];
 foreach ($store_groups as $zone => $store_group) {
     foreach ($time_slots as $slot) {
         foreach ($dates as $date) {
             $data[$zone][$slot][$date] = 0;
         }
     }
 }

 // Fetch alteration records for each zone for the current week
 foreach ($store_groups as $zone => $store_group) {
     $store_list = implode(',', $store_group);

     $query = "
 SELECT 
     DATE(s1_date_time) AS date, 
     HOUR(s1_date_time) AS hour, 
     COUNT(id) AS total_entries
 FROM grt_records
 WHERE DATE(s1_date_time) BETWEEN '$week_start' AND '$week_end'
 AND store_id IN ($store_list)
 GROUP BY date, hour
 ORDER BY date, hour;
";

     $result = mysqli_query($conn, $query);
     if (!$result) {
         die("Query failed: " . mysqli_error($conn));
     }

     while ($row = mysqli_fetch_assoc($result)) {
         $data[$zone][$row['hour']][$row['date']] = $row['total_entries'];
     }
 }


 function getHeatColor($footfall)
 {
     // // Define heat categories
     if ($footfall >= 400) {
         return "#91171f"; // Red
     } elseif ($footfall >= 250) {
         return "#ac4d4a"; // Orange
     } elseif ($footfall >= 100) {
         return "#cf908a"; // Blue
     } else {
         return "#e4bbb8"; // Green
     }
      // Define heat categories
     //  if ($footfall >= 400) {
     //      echo "<td style='background-color: #91171f; color:#fff'>$footfall</td>";
     // } elseif ($footfall >= 250) {
     //      echo "<td style='background-color: #ac4d4a'>$footfall</td>";
     // } elseif ($footfall >= 100) {
     //      echo "<td style='background-color: #cf908a'>$footfall</td>";
     // } else {
     //      echo "<td style='background-color: #e4bbb8'>$footfall</td>";
     // }
 }


?>
       <br> <h3 class="text-center">GRT Outward Register Records Heat Map for Current Week (Grouped by Zone)</h3>
                <br>
                <div class="table-responsive">
                    <table class="table table-bordered table-responsive table-sm table-hover text-center" style="background-color:white;">
                        <thead class="thead-dark">
                            <tr>
                                <?php foreach ($store_groups as $zone => $store_group) {
                                    echo "<th colspan='" . (count($dates) + 1) . "'>$zone</th>";
                                    // echo "<th colspan='" . (count($dates) + 1) . "'>$zone (Stores: " . implode(',', $store_group) . ")</th>";
                                } ?>
                            </tr>
                            <tr>
                                <?php foreach ($store_groups as $zone => $store_group) {
                                    echo "<th>Time Slot</th>";
                                    foreach ($dates as $date) {
                                        $sdate = date("d/m/y", strtotime($date));
                                        echo "<th>$sdate " . date("D", strtotime($date)) . "</th>";
                                    }
                                } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($time_slots as $slot) { ?>
                                <tr>
                                    <?php foreach ($store_groups as $zone => $store_group) {
                                        echo "<td class='font-weight-bold'>" . sprintf("%02d:00-%02d:00", $slot, $slot + 1) . "</td>";
                                        foreach ($dates as $date) {
                                            $value = isset($data[$zone][$slot][$date]) ? $data[$zone][$slot][$date] : 0;
                                            $color =getHeatColor($value);
                                            // getHeatColor($value);
                                            echo "<td style='background-color:".$color."'>$value</td>";
                                            // echo "<td>" . getHeatColor($value) . "</td>";
                                        }
                                    } ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>


<div class="tab-pane container-fluid fade" id="menu2">
    <br> 
    <?php 
    
    // $sql = "SELECT * FROM grt_records WHERE store_id='$current_store_id' AND `status`='2' ORDER BY s2_created_on DESC";

    $sql = "SELECT grt.*, s.store_name 
        FROM grt_records grt
        LEFT JOIN stores s ON grt.store_id = s.id
        WHERE  grt.status = '2' 
        ORDER BY grt.s2_created_on DESC";



$result = mysqli_query($conn, $sql);

?>

<table class="table table-sm table-bordered table-responsive table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Sending Date</th>
                <th>Reason for GRT</th>
                <th>Location Name</th>
                <th>Transfer Doc Number</th>
                <th>Transfer Doc Date</th>
                <th>e-Waybill No</th>
                <th>Sent By</th>
                <th>Sender Details</th>
                <th>Total Packets</th>
                <th>Total Qty</th>
                <th>Remark</th>
                <th>Created By(S1)</th>
                <th>S2</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;

                    $id=$row["id"];
                    echo "<tr>
                            <td>{$c}</td>
                              <td>{$row['store_name']}</td>
                            <td>".date('d-m-Y', strtotime($row['sending_date']))."</td>
                            <td>{$row['reason_grt']}</td>
                            <td>{$row['location_name']}</td>
                            <td>{$row['transfer_doc_number']}</td>
                            <td>".date('d-m-Y', strtotime($row['transfer_doc_date']))."</td>
                            <td>{$row['ewaybill_no']}</td>
                            <td>{$row['sent_by']}</td>
                            <td>{$row['sender_details']}</td>
                            <td>{$row['total_packets']}</td>
                            <td>{$row['total_qty']}</td>
                            <td>{$row['remark']}</td>
                            <td>{$row['s1_employee_name']}</td>
                            <td>{$row['s2_emp_code']}</td>                 
                        </tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='14' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
  </div>


    </main>


    <?php
include '../includes/footer.php';
?>






