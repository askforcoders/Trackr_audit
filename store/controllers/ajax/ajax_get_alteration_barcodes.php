<?php
include 'connection.php';


if (isset($_GET['record_id'])) {
    $record_id = intval($_GET['record_id']);
    $query = "SELECT barcode FROM alteration_records_barcodes WHERE `record_id` = $record_id AND `status`='1'";
    $result = mysqli_query($conn, $query);

    $barcodes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $barcodes[] = $row['barcode'];
    }

    echo json_encode($barcodes);
}

mysqli_close($conn);
?>
