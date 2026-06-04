<?php
include 'connection.php'; 
include '../../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $po_no = sanitize_input($conn,$_POST['po_no']);

    $stmt = $conn->prepare("SELECT id FROM dsd_inward_records WHERE po_no = ?");
    if ($stmt) {
        $stmt->bind_param("s", $po_no);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "exists";
        } else {
            echo "ok";
        }

        $stmt->close();
    } else {
        echo "stmt_error";
    }

}

mysqli_close($conn);
?>