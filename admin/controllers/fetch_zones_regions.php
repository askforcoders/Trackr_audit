<?php
include '../includes/check.php';
include '../includes/functions.php';

// Get selected zone and region from AJAX request
$selectedZone = isset($_GET['zone']) ? sanitize_input($conn, $_GET['zone']) : '';
$selectedRegion = isset($_GET['region']) ? sanitize_input($conn, $_GET['region']) : '';


// Fetch all available zones (initial load)
$queryZone = "SELECT DISTINCT zone FROM stores WHERE `status`='1' AND `zone` IS NOT NULL ORDER BY zone ASC";
$resultZone = mysqli_query($conn, $queryZone);
$zones = [];
while ($row = mysqli_fetch_assoc($resultZone)) {
    $zones[] = $row['zone'];
}

// Initialize result arrays
$regions = [];
$stores = [];

// Logic: If zone is selected
if (!empty($selectedZone) && empty($selectedRegion)) {
    // Get regions for selected zone
    $queryRegions = "SELECT DISTINCT region FROM stores WHERE `status`='1' AND zone = '$selectedZone' ORDER BY region ASC";
    $queryStores = "SELECT id, store_name FROM stores WHERE `status`='1' AND zone = '$selectedZone' ORDER BY store_name ASC";
} elseif (!empty($selectedZone) && !empty($selectedRegion)) {
    // Get regions for zone (optional), and stores filtered by both
    $queryRegions = "SELECT DISTINCT region FROM stores WHERE `status`='1' AND zone = '$selectedZone' ORDER BY region ASC";
    $queryStores = "SELECT id, store_name FROM stores WHERE `status`='1' AND region = '$selectedRegion' AND zone = '$selectedZone' ORDER BY store_name ASC";
} else {
    // If no zone selected, don't run region/store queries
    echo json_encode(["regions" => [], "zones" => $zones, "stores" => []]);
    mysqli_close($conn);
    exit;
}

// Execute region query
$resultRegions = mysqli_query($conn, $queryRegions);
while ($row = mysqli_fetch_assoc($resultRegions)) {
    $regions[] = $row['region'];
}

// Execute store query
$resultStores = mysqli_query($conn, $queryStores);
while ($row = mysqli_fetch_assoc($resultStores)) {
    $stores[] = ["id" => $row['id'], "name" => $row['store_name']];
}

// Return JSON response
echo json_encode([
    "regions" => $regions,
    "zones" => $zones,
    "stores" => $stores
]);

mysqli_close($conn);
?>
