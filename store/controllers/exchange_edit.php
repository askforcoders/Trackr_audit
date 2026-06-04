<?php
    include '../includes/check.php';
    include '../includes/functions.php';
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $record_id = sanitize_input($conn, $_POST['record_id']);
        $exchangeDate = date('Y-m-d', strtotime(sanitize_input($conn, $_POST['exchangeDate'])));
        $billNo = strtoupper(sanitize_input($conn, $_POST['billNo']));
        $billDate = date('Y-m-d', strtotime(sanitize_input($conn, $_POST['billDate'])));
        $creditNote = strtoupper(sanitize_input($conn, $_POST['creditNote']));
        $gatePass = sanitize_input($conn, $_POST['gatePass']);
        $customerMobile = sanitize_input($conn, $_POST['customerMobile']);
        $sensor_tag = sanitize_input($conn, $_POST['sensor_tag']);
        $empcode1 = sanitize_input($conn, $_POST['empcode1']);

        // Begin transaction
        mysqli_begin_transaction($conn);

        try {
            // 1. Update the main exchange record
            $updateExchange = "UPDATE exchange_records SET
                exchange_date = '$exchangeDate',
                bill_no = '$billNo',
                bill_date = '$billDate',
                credit_note = '$creditNote',
                gate_pass = '$gatePass',
                customer_mobile = '$customerMobile',
                sensor_tag = '$sensor_tag',
                edited_by='$empcode1',
                edited_on=NOW()
                WHERE id = '$record_id'";

                echo $updateExchange."<br>";
                echo mysqli_error($conn);
            mysqli_query($conn, $updateExchange);

            // 2. Remove existing product details
            $deleteDetails = "DELETE FROM exchange_record_product_details WHERE record_id = '$record_id'";

            echo $deleteDetails;
            mysqli_query($conn, $deleteDetails);

            // 3. Re-insert product rows
            $barcodes = $_POST['barcode'];
            $reasons = $_POST['exchangeReason'];
            $divisions = $_POST['division'];
            $qtys = $_POST['exchangeQty'];
            $mrps = $_POST['mrp'];

            for ($i = 0; $i < count($barcodes); $i++) {
                $barcode = sanitize_input($conn, $barcodes[$i]);
                $reason = sanitize_input($conn, $reasons[$i]);
                $division = sanitize_input($conn, $divisions[$i]);
                $qty = floatval($qtys[$i]);
                $mrp = floatval($mrps[$i]);

                $insertItem = "INSERT INTO exchange_record_product_details (
                    record_id, barcode, exchange_reason, division, exchange_qty, mrp, s1, s1_created_on, status
                ) VALUES (
                    '$record_id', '$barcode', '$reason', '$division', '$qty', '$mrp', '$empcode1', NOW(), '1'
                )";

                echo $insertItem;
                mysqli_query($conn, $insertItem);
            }

            // // Commit
            mysqli_commit($conn);
            $_SESSION['success'] = "Exchange record updated successfully.";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = "Update failed: " . $e->getMessage();
        }

        header("Location: ../views/exchange.php");
        exit;
    } else {
        echo "Invalid request.";
    }

    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
    ?>
