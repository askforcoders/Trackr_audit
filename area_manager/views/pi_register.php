<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - PI</title>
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
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">PI Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">PI Register Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">PI Register View </a>
            </li>
          
        </ul>

        <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
  <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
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
     DATE(created_at) AS date, 
     HOUR(created_at) AS hour, 
     COUNT(id) AS total_entries
 FROM pi_records
 WHERE DATE(created_at) BETWEEN '$week_start' AND '$week_end'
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
       <br> <h3 class="text-center">PI Register  Heat Map for Current Week (Grouped by Zone)</h3>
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



            <div class="tab-pane container-fluid fade " id="menu2">
                <br>

        <table class="table table-sm table-striped">
            <thead >
                <tr>
                    <th>#</th>
                    <th>Store Name</th>
                    <th>PI Date</th>
                    <th>Division</th>
                    <th>Section</th>
                    <th>Department</th>
                    <th>Fascia Number</th>
                    <th>Created By(S1)</th>
                    <th>Total Barcodes</th>
                    <!-- <th>Created At</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
             

$query = "SELECT r.id, r.store_id, s.store_name, r.pi_date, d.division_name, sec.section_name, dep.department_name,
                 r.fascia_number, r.s1_emp_code, r.created_at,
                 (SELECT COUNT(*) FROM pi_records_barcodes b WHERE b.record_id = r.id) AS total_barcodes
          FROM pi_records r
          JOIN stores s ON r.store_id = s.id
          JOIN pi_division d ON r.division_id = d.id
          JOIN pi_section sec ON r.section_id = sec.id
          JOIN pi_department dep ON r.department_id = dep.id  
          ORDER BY r.id DESC";



                $result = mysqli_query($conn, $query);
$c=1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$c}</td>
                             <td>{$row['store_name']}</td>
                                <td>{$row['pi_date']}</td>
                                <td>{$row['division_name']}</td>
                                <td>{$row['section_name']}</td>
                                <td>{$row['department_name']}</td>
                                <td>{$row['fascia_number']}</td>
                                <td>{$row['s1_emp_code']}</td>
                                <td><button class='btn btn-secondary view-barcodes' data-id='{$row['id']}' data-toggle='modal' data-target='#barcodeModal'>{$row['total_barcodes']} Barcode(s) Scanned</button></td>
                             
                              </tr>";

                              $c++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                }

                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    

    <!-- Barcode Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1" role="dialog" aria-labelledby="barcodeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barcodeModalLabel">Barcodes</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul id="barcode-list" class="list-group"></ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Bootstrap Datepicker
        // $('.datepicker').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // Fetch barcodes when "Total Barcodes" is clicked
        $(document).on('click', '.view-barcodes', function() {
            const recordId = $(this).data('id');
            $('#barcode-list').html('Loading...');

            $.ajax({
                url: '../controllers/ajax/ajax_get_pi_barcodes.php',
                type: 'GET',
                data: { record_id: recordId },
                success: function(data) {
                    const barcodes = JSON.parse(data);
                    $('#barcode-list').empty();
                    if (barcodes.length > 0) {
                        barcodes.forEach(barcode => {
                            $('#barcode-list').append(`<li class="list-group-item">${barcode}</li>`);
                        });
                    } else {
                        $('#barcode-list').html('<li class="list-group-item">No barcodes found</li>');
                    }
                }
            });
        });
    </script>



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





    // Attach an event listener to the form's submit event
    document.getElementById("submitAddBtn").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    






    // });
</script>
</html>