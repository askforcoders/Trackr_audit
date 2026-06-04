<?php
// Include database connection and authentication check
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Footfall</title>

    <?php include '../includes/header.php';
    include '../includes/navbar.php';
    ?>

    <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- jQuery
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- DataTables Bootstrap 4 integration -->
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>




</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Footfall Register</h1>
        </div>






        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Footfall Data Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Footfall View </a>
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
                $store_query = "SELECT zone, GROUP_CONCAT(id) AS store_ids FROM stores WHERE `status`='1' GROUP BY zone";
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
     DATE(verified_date_time) AS date, 
     HOUR(verified_date_time) AS hour, 
     COUNT(id) AS total_entries
 FROM footfall
 WHERE DATE(verified_date_time) BETWEEN '$week_start' AND '$week_end'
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
                <br>
                <h3 class="text-center">Footfall Records Heat Map for Current Week (Grouped by Zone)</h3>
                <br>
                <div class="table-responsive">
                    <table class="table table-bordered table-responsive table-sm table-hover text-center"
                        style="background-color:white;">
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
                                            $color = getHeatColor($value);
                                            // getHeatColor($value);
                                            echo "<td style='background-color:" . $color . "'>$value</td>";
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
                // Get the selected date range (defaults to today)
                $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
                $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : $start_date;

                // Get all stores (without using JOIN)
                $stores = mysqli_query($conn, "SELECT id, store_name FROM stores WHERE `status`='1'");
                ?>

<!-- <center> -->
                <!-- Date Selection Form -->
                <form method="GET">

   <div class="form-group row">
  <div class="col-md-4">
  <label for="start_date">Start Date:</label>
  <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" class="form-control">
  </div>
  <div class="col-md-4">
    <label for="end_date">End Date:</label>
  <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" class="form-control">
</div>
  <div class="col-md-4">
  <label for="">Filter : <br></label>  
  <button class="btn btn-secondary btn-block" type="submit">Filter</button>
</div>
</div>
                    

                    

                    
                </form>


                <!-- <script>   new DataTable('#footfallview');</script> -->

             
                <script>
    $(document).ready(function () {
        $('#footfallview').DataTable({
            "paging": true,            // Enable pagination
            "searching": true,         // Enable search
            "ordering": true,          // Enable column sorting
            "info": true,              // Show table info
            "lengthMenu": [10, 25,50,100,500], // Dropdown for items per page
            "language": {
                "search": "Filter records:", // Custom search label
            }
        });
    });
</script>
<style>
#footfallview.dataTable tbody td, 
#footfallview.dataTable thead th {
    padding: .3rem !important; /* Enforces .table-sm */
}
</style>

                <!-- </center> -->
<hr>
                <!-- Footfall Data Table -->
                <table class="table table-sm table-hover" id="footfallview">
    <thead>
        <tr>
            <th>#</th>
            <th>Store Name</th>
            <th>9AM-11AM</th>
            <th>11AM-12PM</th>
            <th>12PM-1PM</th>
            <th>1PM-2PM</th>
            <th>2PM-3PM</th>
            <th>3PM-4PM</th>
            <th>4PM-5PM</th>
            <th>5PM-6PM</th>
            <th>6PM-7PM</th>
            <th>7PM-8PM</th>
            <th>8PM-9PM</th>
            <th>9PM-10PM</th>
            <th>10PM-12AM</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $c = 1;
        if (mysqli_num_rows($stores) > 0) {
            while ($store = mysqli_fetch_assoc($stores)) {
                $store_id = $store['id'];
                $store_name = $store['store_name'];

                // Initialize slot data
                $footfall_data = array_fill(1, 13, 0);

                // Fetch footfall data for this store
                $footfall_query = "SELECT slot, SUM(customer_count) AS total_count 
                   FROM footfall 
                   WHERE store_id = $store_id AND date BETWEEN '$start_date' AND '$end_date'
                   GROUP BY slot";

                $footfall_result = mysqli_query($conn, $footfall_query);

                while ($footfall_row = mysqli_fetch_assoc($footfall_result)) {
                    $footfall_data[$footfall_row['slot']] = $footfall_row['total_count'];
                }

                // Display the row
                echo "<tr>";
                echo "<td>" . $c . "</td>";
                echo "<td>" . htmlspecialchars($store_name) . " (".$store_id.")</td>";
                for ($i = 1; $i <= 13; $i++) {
                    echo "<td>" . $footfall_data[$i] . "</td>";
                }
                echo "</tr>";

                $c++;
            }
        } else {
            echo "<tr><td colspan='16'>No data available for the selected date range.</td></tr>";
        }
        ?>
    </tbody>
</table>




            </div>




















































            <!-- end of tab content -->
        </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>


</body>

</html>