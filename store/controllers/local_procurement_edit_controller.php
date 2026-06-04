<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $id = mysqli_real_escape_string($conn, $_POST['id'] ?? '');

        // Fetch record details
        if ($action == "fetch") {
            $query = "SELECT * FROM local_procurement_records WHERE id = '$id'";
            $result = mysqli_query($conn, $query);
            if ($result) {
                $data = mysqli_fetch_assoc($result);
                echo json_encode($data);
            } else {
                echo "error: " . mysqli_error($conn);
            }
            exit;
        }

        // Update record with edit history backup
        if ($action == "update") {
            // Sanitize input
            $purchase_bill_no = mysqli_real_escape_string($conn, $_POST['purchase_bill_no'] ?? '');
            $item_name = mysqli_real_escape_string($conn, $_POST['item_name'] ?? '');
            $item_value = mysqli_real_escape_string($conn, $_POST['item_value'] ?? '');
            $procurement_reason = mysqli_real_escape_string($conn, $_POST['procurement_reason'] ?? '');
            $brought_by_name = mysqli_real_escape_string($conn, $_POST['brought_by_name'] ?? '');
            $brought_by_mobile = mysqli_real_escape_string($conn, $_POST['brought_by_mobile'] ?? '');
            $approver_name = mysqli_real_escape_string($conn, $_POST['approver_name'] ?? '');
            $claimed_by_name = mysqli_real_escape_string($conn, $_POST['claimed_by_name'] ?? '');
            $claim_date = mysqli_real_escape_string($conn, $_POST['claim_date'] ?? '');
            $edited_by = mysqli_real_escape_string($conn, $_POST['edited_by'] ?? '');
            $edited_on = date('Y-m-d H:i:s');

            // Backup old data before updating (Insert into `local_procurement_records_edit_history`)
            $backup_query = "INSERT INTO local_procurement_records_edit_history 
                (local_procurement_id, purchase_date, item_name, item_value, purchase_bill_no, 
                procurement_reason, brought_by_name, brought_by_mobile, approver_name, claimed_by_name, claim_date, 
                s1, s2, edited_by, s1_created_on, s2_created_on, edited_on, store_id, status) 
                SELECT id, purchase_date, item_name, item_value, purchase_bill_no, 
                procurement_reason, brought_by_name, brought_by_mobile, approver_name, claimed_by_name, claim_date, 
                s1, s2, '$edited_by', s1_created_on, s2_created_on, '$edited_on', store_id, status 
                FROM local_procurement_records WHERE id = '$id'";

            if (!mysqli_query($conn, $backup_query)) {
                echo "error: " . mysqli_error($conn);
                exit();
            }

            // Update record in `local_procurement_records`
            $update_query = "UPDATE local_procurement_records SET 
                purchase_bill_no = '$purchase_bill_no',
                item_name = '$item_name',
                item_value = '$item_value',
                procurement_reason = '$procurement_reason',
                brought_by_name = '$brought_by_name',
                brought_by_mobile = '$brought_by_mobile',
                approver_name = '$approver_name',
                claimed_by_name = '$claimed_by_name',
                claim_date = '$claim_date',
                edited_by = '$edited_by',
                edited_on = '$edited_on'
                WHERE id = '$id'";

            if (mysqli_query($conn, $update_query)) {
                echo "success";
            } else {
                echo "error: " . mysqli_error($conn);
            }
            exit;
        }
    }
}

echo "Invalid Request";


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
