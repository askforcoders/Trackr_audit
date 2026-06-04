<?php
ob_start();



include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Dash Data</title>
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
            <h1 class="pageHeading h2">Dash Data</h1>
        </div>

<?php
// Define time slots (9 AM - 11 PM)
$time_slots = range(9, 23);
// Get the start of the current week (Monday)
$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime('sunday this week'));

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
        FROM alteration_records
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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alteration Entries Report</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center">Alteration Entries for Current Week (Grouped by Zone)</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-sm table-hover text-center">
            <thead class="thead-dark">
                <tr>
                    <?php foreach ($store_groups as $zone => $store_group) {
                        echo "<th colspan='" . (count($dates) + 1) . "'>$zone (Stores: " . implode(',', $store_group) . ")</th>";
                    } ?>
                </tr>
                <tr>
                    <?php foreach ($store_groups as $zone => $store_group) {
                        echo "<th>Time Slot</th>";
                        foreach ($dates as $date) {
                            echo "<th>$date ".date("D", strtotime($date))."</th>";
                        }
                    } ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($time_slots as $slot) { ?>
                    <tr>
                        <?php foreach ($store_groups as $zone => $store_group) {
                            echo "<td class='font-weight-bold'>" . sprintf("%02d:00 - %02d:00", $slot, $slot + 1) . "</td>";
                            foreach ($dates as $date) {
                                $value = isset($data[$zone][$slot][$date]) ? $data[$zone][$slot][$date] : 0;
                                echo "<td>$value</td>";
                            }
                        } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
mysqli_close($conn);
?>

<!-- 

checking sql


SELECT COUNT(id) AS total_entries FROM alteration_records WHERE 
DATE(s1_created_on) = '2025-02-20' AND 
HOUR(s1_created_on) = 19 AND 
store_id IN (68,69,70,72,73,74,75,76,79,80); 




Bihar zone  store ids
302,321,414,413,410,150,149,324,325,319,420,317,427,47,253,160,51,52,53,55,326,407,329,387,362,363,117,377,376,374,113,97,390,361,80,337,111,358,359,360,90,91,112,434,212,16,375,236,257,472,22,250,239,251,17,181,444,54,439,37,300,436,171,220,68,222,301

SELECT COUNT(id) AS total_entries FROM alteration_records WHERE DATE(s1_created_on) = '2025-02-20' AND HOUR(s1_created_on) = 13 AND store_id IN (302,321,414,413,410,150,149,324,325,319,420,317,427,47,253,160,51,52,53,55,326,407,329,387,362,363,117,377,376,374,113,97,390,361,80,337,111,358,359,360,90,91,112,434,212,16,375,236,257,472,22,250,239,251,17,181,444,54,439,37,300,436,171,220,68,222,301);


-->