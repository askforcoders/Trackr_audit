
<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Generator (Fuel) </title>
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


<style>
    /* Remove number sliders (up/down arrows) */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield; /* For Firefox */
    }
</style>


</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Generator (Fuel) </h1>
        </div>
                










        <ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">Generator Dashboard</a>
  </li>  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu3">Generator View</a>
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
 FROM power_records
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
       <br> <h3 class="text-center">Generator (Fuel) Records Heat Map for Current Week (Grouped by Zone)</h3>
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



    
<div class="tab-pane container-fluid fade" id="menu3">
   



<?php

// $sql3 = "SELECT * FROM power_records WHERE  `status`='3' ORDER BY id DESC";
$sql3="SELECT 
    pr.*, 
    s.store_name
FROM 
    power_records pr
LEFT JOIN stores s 
    ON pr.store_id = s.id
WHERE 
    pr.status = '3' AND pr.store_id <> 0
ORDER BY 
    pr.id DESC";
$result3 = mysqli_query($conn, $sql3);



?>
<table class="table table-sm " id="example3">
    <thead>
        <tr>
            <th>#</th>
            <th>Store Name</th>
        <th>Generator Date</th>
                    <th>Store Opening Time</th>
                    <th>Store Closing Time</th>
                    <th>Gen. Opening Meter</th>
                    <th>Gen. Closing Meter</th>
                    <th>Diesel Opening Balance</th>      
                    <th>Diesel Closing Balance</th>                
                    <th>Diesel Purchased</th>
                    <th>Diesel Consumed</th>
                    <th>Total Run Hours</th>
                    <th>Avg. Consumption Per Hour</th>
                    <th>Last Servicing Date</th>
                    <th>S1</th>
                    <th>S2</th>
                    <th>S3</th>
        </tr>
    </thead>
    <tbody>
        <?php  $c=0; while ($row3 = mysqli_fetch_assoc($result3)) { $c++; ?>
        <tr>
               <td><?= $c; ?></td>
               <td><?= $row3['store_name']; ?></td>
               <td><?= date('d-m-Y', strtotime($row3['generator_date'])); ?></td>
            <td><?= date('H:i', strtotime($row3['store_opening_time'])); ?></td>
            <td><?= date('H:i', strtotime($row3['store_closing_time'])); ?></td>
            <td><?= $row3['gen_opening_meter_reading']; ?></td>
            <td><?= $row3['gen_closing_reading']; ?></td>
            <td><?= $row3['dieselOpeningBalance']; ?></td>
            <td><?= $row3['diesel_closing_balance']; ?></td>
            <td><?= $row3['diesel_purchased']; ?></td>
            <td><?= $row3['dieselConsumed']; ?></td>
            <td><?= $row3['totalRunHours']; ?></td>
            <td><?= $row3['averageConsumptionPerHour']; ?></td>
            <td><?= date('d-m-Y', strtotime($row3['last_servicing_date'])); ?></td>
            <td><?= $row3['s1']; ?></td>
            <td><?= $row3['s2']; ?></td>
            <td><?= $row3['s3']; ?></td>
         
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>


</div>



































</div>


            </main>
 

            <?php
include '../includes/footer.php';
?>

























      















































