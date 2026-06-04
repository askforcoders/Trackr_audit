<?php
 include '../includes/check.php';
 include '../includes/functions.php';


 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  

     // Sanitize basic inputs
    $month     = sanitize_input($conn, $_POST['month'] ?? '');
    $year      = sanitize_input($conn, $_POST['year'] ?? '');
    $link      = sanitize_input($conn, $_POST['link'] ?? '');
    $remark    = sanitize_input($conn, $_POST['remark'] ?? '');
    $total     = sanitize_input($conn, $_POST['total'] ?? '');

     // Sanitize chat_box array (max 5)
    $chatBoxRaw = $_POST['chat_box'] ?? [];
    $chatBox = [];
    for ($i = 0; $i < 5; $i++) {
        $chatBox[] = isset($chatBoxRaw[$i]) ? sanitize_input($conn, $chatBoxRaw[$i]) : '';
    }
    $chatBoxJson = json_encode($chatBox);

    // Sanitize and validate zones
    $zones = $_POST['zones'] ?? [];

    mysqli_begin_transaction($conn);



 try {
        foreach ($zones as $zoneData) {
            $id = isset($zoneData['id']) ? (int)$zoneData['id'] : 0;
            $percentage = isset($zoneData['percentage']) ? (float)$zoneData['percentage'] : 0;

            // Prepare the update query
            $stmt = mysqli_prepare($conn, "UPDATE operation_dashboard 
                SET percentage = ?, link = ?, remark = ?, total = ?, chat_box = ? 
                WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare failed: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param($stmt, "dssssi", $percentage, $link, $remark, $total, $chatBoxJson, $id);

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_commit($conn);
        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }




      // $month = $_POST['month'] ?? '';
    // $year = $_POST['year'] ?? '';
    // $link = $_POST['link'] ?? '';
    // $remark = $_POST['remark'] ?? '';
    // $total = $_POST['total'] ?? '';
    // $zones = $_POST['zones'] ?? [];

    
    // $conn->begin_transaction();

    // try {
    //     foreach ($zones as $zoneData) {
    //         $id = $zoneData['id'];
    //         $percentage = $zoneData['percentage'];

    //         // Update each zone's percentage, link, and remark
    //         $stmt = $conn->prepare("UPDATE operation_dashboard SET percentage = ?, link = ?, remark = ?,total=?,chat_box = ?  WHERE id = ?");
    //         $stmt->bind_param("dssii", $percentage, $link, $remark,$total, $id);
    //             mysqli_stmt_bind_param($stmt, "dssssi", $percentage, $link, $remark, $total, $chatBoxJson, $id);
    //         $stmt->execute();
    //     }

    //     $conn->commit();
    //     echo json_encode(['success' => true]);
    // } catch (Exception $e) {
    //     $conn->rollback();
    //     echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    // }
}


// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $id = sanitize_input($conn,$_POST['id']);
//     $zone = sanitize_input($conn,$_POST['zone']);
//     $month = sanitize_input($conn,$_POST['month']);
//     $year = sanitize_input($conn,$_POST['year']);
//     $percentage = sanitize_input($conn,$_POST['percentage']);
//     $remark = sanitize_input($conn,$_POST['remark']);
//     $link = sanitize_input($conn,$_POST['link']);

//     $sql = "UPDATE operation_dashboard SET 
//         zone = ?, 
//         month = ?, 
//         year = ?, 
//         percentage = ?, 
//         remark = ?, 
//         link = ? 
//         WHERE id = ?";

//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("sssissi", $zone, $month, $year, $percentage, $remark, $link, $id);

//     if ($stmt->execute()) {
//         echo "success";
//     } else {
//         echo "error";
//     }
// }
?>
