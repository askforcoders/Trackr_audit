

<?php
include '../includes/check.php';
include '../includes/functions.php';


// Get and sanitize non-array inputs
$month  = sanitize_input($conn, $_POST['month']);
$year   = sanitize_input($conn, $_POST['year']);
$remark = sanitize_input($conn, $_POST['remark']);
$link   = sanitize_input($conn, $_POST['link']);
$total   = sanitize_input($conn, $_POST['total']);
$ytd   = sanitize_input($conn, $_POST['ytd']);
// Get array inputs
$zones = $_POST['zone'];
$percentages = $_POST['percentage'];
$chatBoxes    = $_POST['chat_box'];
$chatBoxSerialized = mysqli_real_escape_string($conn, json_encode($chatBoxes));

$errors = [];

foreach ($zones as $i => $zone) {
    $zoneVal = sanitize_input($conn, $zone);
    $percentage = sanitize_input($conn, $percentages[$i]);

    // Build raw SQL query (core PHP style)
    $insert_sql = "INSERT INTO operation_dashboard (zone, percentage, month, year, remark, link,total,ytd,chat_box)
                   VALUES ('$zoneVal', '$percentage', '$month', '$year', '$remark', '$link','$total','$ytd','$chatBoxSerialized')";

    if (!mysqli_query($conn, $insert_sql)) {
        $errors[] = "Error inserting for zone $zoneVal: " . mysqli_error($conn);
    }
}

// Redirect or show error
if (empty($errors)) {
    header("Location: ../views/operational_dashboard_creation.php");
    exit;
} else {
    echo "The following errors occurred:<br>" . implode("<br>", $errors);
}


// $zones = $_POST['zone'];
// $percentages = $_POST['percentage'];
// $months = $_POST['month'];
// $years = $_POST['year'];
// $remarks = $_POST['remark'];
// $link = $_POST['link'];

// $errors = [];

// foreach ($zones as $i => $zone) {
//     $percentage = sanitize_input($conn,$percentages[$i]);
//     $month =sanitize_input($conn, $months[$i]);
//     $year = sanitize_input($conn,$years[$i]);
//     $remark =sanitize_input($conn, $remarks[$i]);
//         $linked =sanitize_input($conn, $link[$i]);

//     $insert_sql = "INSERT INTO operation_dashboard (zone, percentage, month, year, remark,link)
//                    VALUES (?, ?, ?, ?, ?,?)";
//     $stmt = $conn->prepare($insert_sql);
//     $stmt->bind_param("sisdss", $zone, $percentage, $month, $year, $remark,$linked);
//     $stmt->execute();
// }

// header("Location: ../views/operational_dashboard_creation.php");

?>


