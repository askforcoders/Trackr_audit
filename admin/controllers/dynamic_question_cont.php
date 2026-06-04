<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'] ?? '';

// 👉 Fetch for DataTables
if ($action === 'server_fetch') {
    $columns = ['id', 'question_text', 'input_type', 'input_limit', 'condition_type', 'condition_value', 'status'];

    $start = intval($_POST['start']);
    $length = intval($_POST['length']);
    $searchValue = mysqli_real_escape_string($conn, $_POST['search']['value']);
    $orderColIndex = $_POST['order'][0]['column'];
    $orderCol = $columns[$orderColIndex];
    $orderDir = $_POST['order'][0]['dir'];

    // Total records
    $totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sensor_tag_questions");
    $totalData = mysqli_fetch_assoc($totalRes)['total'];

    // Filtered data
    $where = "WHERE `status`<>'0'";
    if ($searchValue !== '') {
        $where .= " AND (question_text LIKE '%$searchValue%' OR input_type LIKE '%$searchValue%' OR condition_type LIKE '%$searchValue%')";
    }

    $filteredRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sensor_tag_questions $where");
    $filteredCount = mysqli_fetch_assoc($filteredRes)['total'];

    $sql = "SELECT * FROM sensor_tag_questions $where ORDER BY $orderCol $orderDir LIMIT $start, $length";
    $query = mysqli_query($conn, $sql);
$c=0;
    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
      $c++;
    //    $statusText = $row['status'] == 1 ? 'Active' : 'Inactive';

                // Labeled switch
      if ($row['status'] == 1) {
    $statusText = '<span class="badge badge-success">Active</span>';
} else {
    $statusText = '<span class="badge badge-danger">Inactive</span>';
}
      $row['sl_no'] = $c;

      $row['status'] = $statusText;

                        $row['action'] = "<span class='editBtn' onclick='editQuestion({$row['id']})'>
                    <img src='../img/edit.png' width='25px'>
                    </span>";
                      $data[] = $row;
    }


    echo json_encode([
        "draw" => intval($_POST['draw']),
        "recordsTotal" => $totalData,
        "recordsFiltered" => $filteredCount,
        "data" => $data
    ]);
    exit;
}


// 👉 Get single question
if ($action == 'get') {
    $id = intval($_POST['id']);
    $res = mysqli_query($conn, "SELECT * FROM sensor_tag_questions WHERE id = $id");
    echo json_encode(mysqli_fetch_assoc($res));
    exit;
}

// 👉 Save (Insert or Update)
if ($action == 'save') {
    $id = intval($_POST['id'] ?? 0);
    $question_text = mysqli_real_escape_string($conn, $_POST['question_text']);
    $question_set_no=$_POST['question_set_no'];
    $input_type = $_POST['input_type'];
    $input_limit = intval($_POST['input_limit']);
    $condition_type = $_POST['condition_type'];
    $condition_value = mysqli_real_escape_string($conn, $_POST['condition_value']);
     $status = $_POST['status'];

    if ($id == 0) {
        // Insert
        $stmt = $conn->prepare("INSERT INTO sensor_tag_questions (question_set_no,question_text, input_type, input_limit, condition_type, condition_value,status) VALUES ('1',?, ?, ?, ?, ?,?)");
        $stmt->bind_param("ssisss", $question_text, $input_type, $input_limit, $condition_type, $condition_value,$status);
        $stmt->execute();
        echo "✅ Question Added.";
    } else {
        // Update
        $stmt = $conn->prepare("UPDATE sensor_tag_questions SET question_text=?, input_type=?, input_limit=?, condition_type=?, condition_value=?,status=? WHERE id=?");
        $stmt->bind_param("ssisssi", $question_text, $input_type, $input_limit, $condition_type, $condition_value,$status, $id);
        $stmt->execute();
        // echo "✅ Question Updated.";

    //     $checkAnswer = $conn->prepare("SELECT COUNT(*) as count FROM sensor_tag_answers WHERE question_id = ?");
    // $checkAnswer->bind_param("i", $id);
    // $checkAnswer->execute();
    // $result = $checkAnswer->get_result();
    // $row = $result->fetch_assoc();

    // $isAnswered = $row['count'] > 0;

    // if ($isAnswered) {
    //     // Step 2: Fetch existing question data
    //     $stmtOld = $conn->prepare("SELECT * FROM sensor_tag_questions WHERE id = ?");
    //     $stmtOld->bind_param("i", $id);
    //     $stmtOld->execute();
    //     $oldResult = $stmtOld->get_result();
    //     $oldData = $oldResult->fetch_assoc();

    //     // Step 3: Check if any field other than status has changed
    //     $changed = (
    //         $oldData['question_text'] !== $question_text ||
    //         $oldData['input_type'] !== $input_type ||
    //         (int)$oldData['input_limit'] !== (int)$input_limit ||
    //         $oldData['condition_type'] !== $condition_type ||
    //         $oldData['condition_value'] !== $condition_value
    //     );

    //     if ($changed) {
    //         // ✅ Changes found in editable fields → mark old as inactive and insert new
    //         $conn->begin_transaction();

    //         try {
    //             // Mark old question inactive
    //             $updateOld = $conn->prepare("UPDATE sensor_tag_questions SET status = 0 WHERE id = ?");
    //             $updateOld->bind_param("i", $id);
    //             $updateOld->execute();

    //             // Insert new question
    //             $insertNew = $conn->prepare("INSERT INTO sensor_tag_questions (question_set_no, question_text, input_type, input_limit, condition_type, condition_value, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    //             $insertNew->bind_param("ississi", $question_set_no, $question_text, $input_type, $input_limit, $condition_type, $condition_value, $status);
    //             $insertNew->execute();

    //             $conn->commit();
    //             echo "✅ Old question deactivated and new question created with ID: " . $insertNew->insert_id;
    //         } catch (Exception $e) {
    //             $conn->rollback();
    //             echo "❌ Error occurred: " . $e->getMessage();
    //         }
    //     } else {
    //         //  Only status changed → just update the status
    //         $updateStatus = $conn->prepare("UPDATE sensor_tag_questions SET status = ? WHERE id = ?");
    //         $updateStatus->bind_param("ii", $status, $id);
    //         $updateStatus->execute();
    //         echo "✅ Status Updated Only.";
    //     }
    // } else {
    //     // ✅ Question not used yet → safe to update directly
    //     $stmt = $conn->prepare("UPDATE sensor_tag_questions SET question_text=?, input_type=?, input_limit=?, condition_type=?, condition_value=?, status=? WHERE id=?");
    //     $stmt->bind_param("ssisssi", $question_text, $input_type, $input_limit, $condition_type, $condition_value, $status, $id);
    //     $stmt->execute();
    //     echo "✅ Question Updated.";
    // }

    }
    exit;
}

// 👉 Delete
if ($action == 'delete') {
    $id = intval($_POST['id']);
    mysqli_query($conn, "DELETE FROM sensor_tag_questions WHERE id = $id");
    echo "✅ Question Deleted.";
    exit;
}

echo "❌ Invalid action.";

?>
