<?php
include 'connection.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    
    $stmt = $conn->prepare("SELECT * FROM uploading_payment_tracker WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();

    if ($record) {
        echo json_encode(['success' => true, 'record' => $record]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}




if (isset($conn)) {
    mysqli_close($conn);
}

?>
