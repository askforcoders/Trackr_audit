<?php
include '../includes/check.php';
include '../includes/functions.php';

// Get selected region and zone from AJAX request
$selectedRegion = isset($_GET['region']) ? $_GET['region'] : '';
$selectedZone = isset($_GET['zone']) ? $_GET['zone'] : '';

// Fetch regions (for initial load)
$queryRegions = "SELECT DISTINCT region FROM stores WHERE `status`='1' AND `region` IS NOT NULL ORDER BY region ASC";
$resultRegions = mysqli_query($conn, $queryRegions);
$regions = [];
while ($row = mysqli_fetch_assoc($resultRegions)) {
    $regions[] = $row['region'];
}

// Fetch zones and stores based on selected region and zone
$zones = [];
$stores = [];

if (!empty($selectedRegion) && empty($selectedZone)) {
    // If region is selected but no zone
    $queryZones = "SELECT DISTINCT zone FROM stores WHERE `status`='1' AND region = '$selectedRegion' ORDER BY zone ASC";
    $queryStores = "SELECT DISTINCT id, store_name FROM stores WHERE `status`='1' AND region = '$selectedRegion' ORDER BY store_name ASC";
} elseif (!empty($selectedRegion) && !empty($selectedZone)) {
    // If both region and zone are selected
    $queryZones = "SELECT DISTINCT zone FROM stores WHERE `status`='1' AND region = '$selectedRegion' ORDER BY zone ASC";
    $queryStores = "SELECT DISTINCT id, store_name FROM stores WHERE `status`='1' AND region = '$selectedRegion' AND zone = '$selectedZone' ORDER BY store_name ASC";
} else {
    // Default: Load all zones and stores
    $queryZones = "SELECT DISTINCT zone FROM stores WHERE `status`='1' AND `zone` IS NOT NULL ORDER BY zone ASC";
    $queryStores = "SELECT DISTINCT id, store_name FROM stores WHERE `status`='1' AND `store_name` IS NOT NULL ORDER BY store_name ASC";
}

// Execute Queries
$resultZones = mysqli_query($conn, $queryZones);
$resultStores = mysqli_query($conn, $queryStores);

while ($row = mysqli_fetch_assoc($resultZones)) {
    $zones[] = $row['zone'];
}

while ($row = mysqli_fetch_assoc($resultStores)) {
    $stores[] = ["id" => $row['id'], "name" => $row['store_name']];
}

// Return JSON Response
echo json_encode(["regions" => $regions, "zones" => $zones, "stores" => $stores]);

mysqli_close($conn);
?>
