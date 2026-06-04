<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Scrap</title>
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

    input[type="text"],
    input[type="date"],
    input[type="number"],
    select {
        padding: 10px;
        /* width: 300px; Fixed width for consistency */
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        height: 45px;
        /* Fixed height to ensure consistent size */
        box-sizing: border-box;
        /* Ensures padding doesn't affect size */
    }

    .error {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }

    .digit-info {
        font-size: 14px;
        color: #555;
        margin-top: 5px;
    }



      /* Remove number input arrows */
      input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        /* Style for error indication */
        .error {
            border: 2px solid red;
            background-color: #ffe6e6;
        }



    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Scrap Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Scrap Register Dashboard</a>
            </li>
       
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Scrap Register View </a>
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
 FROM scrap_records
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
       <br> <h3 class="text-center">Scrap Records Heat Map for Current Week (Grouped by Zone)</h3>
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


            

<div class="tab-pane container-fluid fade" id="menu4">
                <br>
       

                <?php
    // $sql = "SELECT * FROM scrap_records where store_id='$current_store_id' AND `status`='3'  ORDER BY `id` DESC";
    $sql="SELECT 
    sr.*, 
    s.store_name
FROM 
    scrap_records sr
LEFT JOIN stores s 
    ON sr.store_id = s.id
WHERE  sr.status = '3'
ORDER BY 
    sr.id DESC";
    $result = mysqli_query($conn, $sql);
    ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                                    <th>Store Name</th>
                            <th>Date</th>
                <th>Vendor Name</th>
                <th>Vendor Phone</th>
                <th>Scrap Details</th>
                <!-- <th>Item Details</th> -->
                <th>POS Bill Number</th>
                <th>POS Bill Date</th>
            
                <th>Bill Qty</th>
                <th>Bill MRP</th>
                <th>Disc. Value</th>
                <th>Total Amount</th>
                            <th>Created By(S1)</th>
                            <th>Delivered By(S2)</th>
                            <th>Verified By(S3)</th>
                    
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            $c = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $id = $row['id'];
                    $store_id = $row['store_id'];
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                        echo "<td>" . $row['store_name'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['scrap_date'])) . "</td>";
                    echo "<td>" . $row['vendor_name'] . "</td>";
                    echo "<td>" . $row['vendor_phone_number'] . "</td>";
                    echo "<td>" . $row['scrap_details'] . "</td>";
                    // echo "<td>" . $row['item_details'] . "</td>";
                    echo "<td>" . $row['pos_bill_number'] . "</td>";
                   echo "<td>" . date('d-m-Y', strtotime($row['pos_bill_date'])) . "</td>";          
                    echo "<td>" . $row['bill_qty'] . "</td>";
                    echo "<td>" . $row['total_mrp_value'] . "</td>";
                    echo "<td>" . $row['total_discount_value'] . "</td>";
                    echo "<td>" . $row['final_bill_value'] . "</td>";
                    echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . $row['s2'] . "</td>";
                    echo "<td>" . $row['s3'] . "</td>";
                   
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
            </div>







         































































































        </div>
    </main>










    <?php include '../includes/footer.php'; ?>
</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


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



// to Use

// check_employee_code(empCode, function (err, data) {
//         if (err) {
//             console.error("Error occurred:", err);
          
//         } else {
//             console.log("Employee Code Validation Result:", data);
//         }
//     });








    document.addEventListener("DOMContentLoaded", function () {


        const buttonform = document.getElementById('add_scrap_btn');
        buttonform.disabled = true;


        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
        submitDeliveryBtn.disabled = true;



        const proceedButton = document.getElementById('proceedButton');
        proceedButton.disabled = true;
        


});





    // Attach an event listener to the form's submit event
    document.getElementById("add_scrap_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    
</script>
</html>