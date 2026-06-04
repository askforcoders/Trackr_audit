<?php
ob_clean();
error_reporting(0);
ini_set('display_errors', 0);

include '../includes/check.php';
include '../includes/functions.php';

$month = $_POST['month'] ?? '';
$year = $_POST['year'] ?? '';
$ytd = $_POST['ytd'] ?? ''; // default YTD = No

if ($month !== '' && $year !== '') {
    if ($ytd === '0') {

            $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM operation_dashboard WHERE month = ? AND year = ?");
            $stmt->bind_param("si", $month, $year);
        } else {
            $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM operation_dashboard WHERE month = ? AND year = ? AND ytd = '1' ");
            $stmt->bind_param("si", $month, $year);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        echo ($row['cnt'] > 0) ? "1" : "0";
    }






















// 12-06-2025
// if ($month != '' && $year != '') {
//     $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM operation_dashboard WHERE month = ? AND year = ?");
//     $stmt->bind_param("si", $month, $year);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $row = $result->fetch_assoc();

//     if ($row['cnt'] > 0) {
//         echo 1;
//     }else{
//         echo 0;
//     }
// }
// exit;


// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $month = $_POST['month'] ?? '';
//     $year = $_POST['year'] ?? '';
//     $zone = $_POST['zone'] ?? '';

//     if ($month && $year && $zone) {
//         $stmt = $conn->prepare("SELECT COUNT(*) FROM operation_dashboard WHERE month = ? AND year = ? AND zone = ?");
//         $stmt->bind_param("sss", $month, $year, $zone);
//         $stmt->execute();
//         $stmt->bind_result($count);
//         $stmt->fetch();
//         echo $count > 0 ? "exists" : "ok";
//     } else {
//         echo "invalid";
//     }
// }
?>


