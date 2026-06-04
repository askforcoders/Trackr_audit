<?php
include 'connection.php';
include '../../includes/functions.php';

// $generatorDate = date('Y-m-d'); // Today's Date

$current_store_id= sanitize_input($conn, $_POST['store_id']);

// Convert it to Y-m-d format
// $generatorDate = date('Y-m-d', strtotime($_POST['generator_date']));


$generatorDate =$_POST['generator_date'];

$sql = "SELECT COUNT(*) as cnt FROM `power_records` WHERE `store_id`='$current_store_id' AND `generator_date`='$generatorDate'";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);    

echo $row['cnt'];


if (isset($conn)) {
    mysqli_close($conn);
}

?>
