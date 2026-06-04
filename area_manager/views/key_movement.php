
<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Key Movement </title>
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
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Key Movement </h1>
        </div>
                





        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home"> Key Movement Dashboard</a>
            </li>
        
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Key Movement View </a>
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
     DATE(s1_created_on) AS date, 
     HOUR(s1_created_on) AS hour, 
     COUNT(id) AS total_entries
 FROM key_issuance_records
 WHERE DATE(s1_created_on) BETWEEN '$week_start' AND '$week_end'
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
       <br> <h3 class="text-center">Key Movement Records Heat Map for Current Week (Grouped by Zone)</h3>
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

// $sql = "SELECT * FROM key_issuance_records WHERE  `status`='3' ORDER BY id DESC";
$sql="SELECT 
    kir.*, 
    s.store_name
FROM 
    key_issuance_records kir
LEFT JOIN stores s 
    ON kir.store_id = s.id
WHERE 
    kir.status = '3'
ORDER BY 
    kir.id DESC";
$result = mysqli_query($conn, $sql);

?><BR>
  <table class="table table-bordered table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Key Issuance Date</th>
                <th>Key Issuance Time</th>
                <th>Key Name</th>
                <th>Reason for Issuance</th>
                <th>Key Issued To</th>
                <th>Key Issuer</th>
                <th>Created By(S1)</th>
                <th>Key Return Date</th>
                <th>Key Return Time</th>
                <th>Returned By(S2)</th>
                <th>Varified By(S3)</th>
                            </th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                // Output data for each row
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $key_movement_id=$row["id"];

                    $key_name="";
                    if($row['key_name']==="opening_key"){
                        $key_name="Open Key";
                    }elseif($row['key_name']==="closing_key"){
                        $key_name="Closing Key";
                    
                    }elseif($row['key_name']==="safe_tijori_key"){
                        $key_name="Safe/Tijori Key";
                    }else{
                        $key_name="";
                    }
                    
                    
                    $keyReason="";
                    
                    if($row['reason']==="store_opening"){
                        $reason="Store Opening ";
                    }elseif($row['reason']==="store_closing"){
                        $reason="Store Closing";
                    }else{
                        $reason="";
                    }
            

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . $row['store_name']. "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['key_issuance_date'])). "</td>";
                    echo "<td>" . date('H:i', strtotime($row['key_issuance_time'])) . "</td>";
                    echo "<td>" . $key_name . "</td>";
                    echo "<td>" . $reason . "</td>";
                    echo "<td>" . $row['key_issued_to'] . "</td>";
                    echo "<td>" . $row['key_issuer'] . "</td>";
                    echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['key_return_date'])) . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['key_return_time'])) . "</td>";
                    echo "<td>" . $row['s2'] . "</td>";
                    echo "<td>" . $row['s3'] . "</td>";
                    echo "</tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>




  </div>

</div>


            </main>








<?php include '../includes/footer.php';?>
        </body>

<script>

// PENDING DIV  SCRIPT START


function check_employee_code(empCode, callback) {
    $.ajax({
        type: "GET", // HTTP method
        url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
        data: { employee_code: empCode }, // Data to send (as a key-value object)
        cache: false, // Prevent caching
        success: function (data) { // Callback for successful response
            callback(null, data); // Pass data to the callback
        },
        error: function (xhr, status, error) { // Callback for errors
            console.error("Error: " + error);
            callback(error); // Pass error to the callback
        }
    });
}


// PENDING DIV  SCRIPT END
</script>

        </html>

   

























