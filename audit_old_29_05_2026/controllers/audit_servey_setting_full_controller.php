<?php
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'] ?? '';
$today_datetime = date('Y-m-d H:i:s');

if ($action == "insert") {
    $start_date  = sanitize_input($conn,$_POST['start_date']);
    $end_date    = sanitize_input($conn,$_POST['end_date']);
    $auditor_id  = sanitize_input($conn,$_POST['auditor_id']);
    $departments = implode(",", $_POST['department_id']);
    $status      = sanitize_input($conn,$_POST['status']);

    $sql = "INSERT INTO audit_schedule (start_date, end_date, auditor_id, department_id,created_on, status)
            VALUES ('$start_date','$end_date','$auditor_id','$departments', '$today_datetime','$status')";
    echo mysqli_query($conn, $sql) ? "success" : "error";

} elseif ($action == "update") {
    $id          = sanitize_input($conn,$_POST['id']);
    $start_date  = sanitize_input($conn,$_POST['start_date']);
    $end_date    = sanitize_input($conn,$_POST['end_date']);
    $auditor_id  = sanitize_input($conn,$_POST['auditor_id']);
    $departments = implode(",", $_POST['department_id']);
    $status      = sanitize_input($conn,$_POST['status']);

    $sql = "UPDATE audit_schedule SET 
              start_date='$start_date', 
              end_date='$end_date', 
              auditor_id='$auditor_id', 
              department_id='$departments', 
              status='$status'
            WHERE id='$id'";
    echo mysqli_query($conn, $sql) ? "success" : "error";

} elseif ($action == "delete") {
    $id = $_POST['id'];

    $result = mysqli_query($conn, "SELECT status FROM audit_schedule WHERE id='$id'");
    if ($row = mysqli_fetch_assoc($result)) {
        $currentStatus = $row['status'];
        $newStatus = 0;
        $sql = "UPDATE audit_schedule SET status='$newStatus' WHERE id='$id'";
        echo mysqli_query($conn, $sql) ? "success" : "error";
    } else {
        echo "not_found";
    }

} elseif ($action == "view") {

    // DataTables server-side params
    $draw   = intval($_POST['draw']);
    $start  = intval($_POST['start']);
    $length = intval($_POST['length']);
    $search = $_POST['search']['value'] ?? '';
$c=0;
    // Count total records
    $totalRecordsQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM audit_schedule WHERE status='1'");
    $totalRecords = mysqli_fetch_assoc($totalRecordsQuery)['total'];

    // Base query
    $sql = "SELECT * FROM audit_schedule WHERE status<>0"; 

    // Search filter
    if (!empty($search)) {
        $sql .= " AND (auditor_id LIKE '%$search%' 
                  OR department_id LIKE '%$search%' 
                  OR start_date LIKE '%$search%' 
                  OR end_date LIKE '%$search%')";
    }

    // Count filtered records
    $totalFilteredQuery = mysqli_query($conn, $sql);
    $totalFiltered = mysqli_num_rows($totalFilteredQuery);

    // Add LIMIT for pagination
    $sql .= " ORDER BY created_on DESC LIMIT $start, $length";
    $query = mysqli_query($conn, $sql);

    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
 
$c++;
  if ($row['status'] == 1) {
    $statusText = "<span class='badge badge-success'>Active</span>";
} elseif ($row['status'] == 2) {
    $statusText = "<span class='badge badge-warning'>Inactive</span>";
} elseif ($row['status'] == 0) {
    $statusText = "<span class='badge badge-danger'>Deleted</span>";
} else {
    $statusText = "<span class='badge badge-secondary'>Unknown</span>";
}

// $department_ids = $row['department_id']; // e.g. "2,5,7"

$ids = array_map('intval', explode(',', $row['department_id']));
$idList = implode(',', $ids);


$sql = "SELECT name FROM departments WHERE id IN ($idList)";
$result = mysqli_query($conn, $sql);

$names = [];
while ($d = mysqli_fetch_assoc($result)) {
    $names[] = $d['name'];
}
$department = implode(", ", $names);


        $actions = "
            <span class='editBtn'
                data-id='{$row['id']}'
                data-start_date='{$row['start_date']}'
                data-end_date='{$row['end_date']}'
                data-auditor_id='{$row['auditor_id']}'
                data-department_id='{$row['department_id']}'
                data-status='{$row['status']}'><img src='../img/edit.png' width='20px'></span>
            <span class='deleteBtn' data-id='{$row['id']}'><img src='../img/cancel.png' width='20px'></span>
        ";
// $row['id'],
        $data[] = [
            $c,
            $row['start_date'],
            $row['end_date'],
            fetch_employeename_via_employee_code($conn, $row['auditor_id']),
            $department,
            dateForm($row['created_on']),
            $statusText,
            $actions
        ];
    }

    // Return JSON
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => $totalRecords,
        "recordsFiltered" => $totalFiltered,
        "data" => $data
    ]);
    exit;
}
else {
    echo "invalid";
}
