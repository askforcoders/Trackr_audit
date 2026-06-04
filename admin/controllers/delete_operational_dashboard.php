<?php
include '../includes/check.php'; 
include '../includes/functions.php';


if (!empty($_POST['id'])) {
    $ids = $_POST['id'];
    
    // convert into array if not already
    if (!is_array($ids)) {
        $ids = json_decode($ids, true);
    }

    // Prepare delete query
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("DELETE FROM `operation_dashboard` WHERE `id` IN ($placeholders)");

    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'No IDs received']);
}




// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
//     $id = intval($_POST['id']);

//     $query = "DELETE FROM operation_dashboard WHERE id = $id";

//     if (mysqli_query($conn, $query)) {
//         echo 'success';
//     } else {
//         echo 'Database Error: ' . mysqli_error($conn);
//     }
// } else {
//     echo 'Invalid Request';
// }
?>
