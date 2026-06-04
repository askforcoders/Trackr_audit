<?php
include 'connection.php';
include '../../includes/functions.php'; // ✅ for getAuditStatusBadge()

// Datatables request params
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc/desc
$searchValue = $_POST['search']['value']; // Search value
$user_category = sanitize_input($conn, strtolower($_POST['user_category']) ?? '');
$employee_code = sanitize_input($conn, strtolower($_POST['employee_code']) ?? '');

## Column names map (must match DataTable "data" keys below)
$columns = ['id', 'audit_id', 'store_name', 'audit_date', 'dept_name', 'row_created_on', 'status', 'actions'];

// Search
$searchQuery = "AND a.status<>0";
if (!empty($employee_code) && $user_category ==='auditor' ) {
    $searchQuery .= " AND a.auditor_id = '$employee_code'";
}
if ($searchValue != '') {
    $searchQuery = " AND (s.store_name LIKE '%" . $searchValue . "%' 
                        OR d.name LIKE '%" . $searchValue . "%' 
                        OR a.audit_id LIKE '%" . $searchValue . "%')";
}

// Total number of records without filtering
$sel = mysqli_query($conn, "SELECT COUNT(*) AS allcount FROM audit_servey a 
                           LEFT JOIN stores s ON s.id=a.store_id 
                           LEFT JOIN departments d ON d.id=a.dept_id WHERE a.status<> 0");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

// Total number of records with filtering
$sel = mysqli_query($conn, "SELECT COUNT(*) AS allcount FROM audit_servey a 
                           LEFT JOIN stores s ON s.id=a.store_id 
                           LEFT JOIN departments d ON d.id=a.dept_id
                           WHERE 1 " . $searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

// Fetch records
$empQuery = "SELECT a.id, a.audit_id,a.auditor_id,a.team_member_name, s.store_name, d.name AS dept_name, 
                    a.audit_date, a.row_created_on, a.status, a.dept_id
             FROM audit_servey a
             LEFT JOIN stores s ON s.id=a.store_id
             LEFT JOIN departments d ON d.id=a.dept_id
             WHERE  1 " . $searchQuery . "
             ORDER BY " . $columns[$columnIndex] . " " . $columnSortOrder . " 
             LIMIT " . $row . "," . $rowperpage;

$empRecords = mysqli_query($conn, $empQuery);
$data = [];
$counter = $row + 1;

while ($row = mysqli_fetch_assoc($empRecords)) {
    // Status badge
    $statusBadge = getAuditStatusBadge($row['status']);

    // Action buttons
    if ($row['status'] == 3 && $user_category === 'audit admin') {
        $actions = "<span class='badge badge-warning' p-4 style='cursor:default;'>Resume Draft</span>";
    } elseif ($row['status'] == 3 && $user_category === 'auditor') {
        $actions = "<a href='audit_draft_edit.php?id=" . $row['id'] . "' class='badge badge-warning'>Resume Draft</a>";
    } else {
        $actions = "<a href='audit_survey_details.php?id=" . $row['id'] . "' class='btn btn-sm btn-danger'>View</a>";
    }


    //   if ($userCategory === 'auditor') {
    // $delete = " <a href='../controllers/audit_survey_details_delete.php?id=" . $row['id'] . "' 
    //                  class='btn btn-sm btn-outline-danger' 
    //                  onclick=\"return confirm('Are you sure you want to delete this audit?')\">Delete</a>";
    // }

    $delete = " 
    
    <img src='../img/cancel.png' width='20px' data-id=" . $row['id'] . "
                     class='delete_survey'  style='cursor:pointer;'> ";
 

    $auditor_name = fetch_employeename_via_employee_code($conn, $row['auditor_id']);
    $team_member_name = $row['team_member_name'] ?? '';
    $row['dept_name'] = $row['dept_id'] == 999 ? 'ALL' : $row['dept_name'];



    $data[] = [
        "id" => $counter,
        "audit_id" => $row['audit_id'],
        "store_name" => $row['store_name'],
        "audit_date" => date('d-m-Y', strtotime($row['audit_date'])),
        // "dept_name" => $row['dept_name'],
        "row_created_on" => date('d M Y h:i A', strtotime($row['row_created_on'])),
        "status" => $statusBadge,
        "actions" => $actions,
        "delete" => $delete,
        "auditor_name" => $auditor_name,
        "team_member_name" => $team_member_name,
    ];
    $counter++;
}

// Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);
