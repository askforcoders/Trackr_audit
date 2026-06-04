<?php 
include 'connection.php';

// DataTables request parameters
$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 0;
$limit = isset($_GET['length']) ? intval($_GET['length']) : 10;
$offset = isset($_GET['start']) ? intval($_GET['start']) : 0;

$search = isset($_GET['search']['value']) ? $_GET['search']['value'] : '';
$orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
$orderDir = isset($_GET['order'][0]['dir']) && in_array($_GET['order'][0]['dir'], ['asc', 'desc']) ? $_GET['order'][0]['dir'] : 'asc';

// Columns including new inactive_date_time
$columns = ['id', 'employee_code', 'name', 'designation', 'category', 'row_created_on', 'status', 'inactive_date_time'];
$orderCol = isset($columns[$orderColumnIndex]) ? $columns[$orderColumnIndex] : 'id';

// Search filter
$where = "";
$whereParts = [];
$whereParts = ["user_category_id = 3"]; // Always filter by user_category_id


if (!empty($search)) {
    $search = $conn->real_escape_string($search);

    if (strtolower($search) === 'active') {
        $whereParts[] = "`status` = 1";
    } elseif (strtolower($search) === 'inactive') {
        $whereParts[] = "`status` = 0";
    } else {
        $whereParts[] = "(`employee_code` LIKE '%$search%' OR `name` LIKE '%$search%' OR `designation` LIKE '%$search%' OR `category` LIKE '%$search%')";
    }
}


// ? This is important
$where = !empty($whereParts) ? 'WHERE ' . implode(' AND ', $whereParts) : '';



// Fetch paginated result
$sql = "SELECT * FROM employee_code $where ORDER BY $orderCol $orderDir LIMIT $offset, $limit";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {


    $row['status_of_employee']=$row['status'];
     // Save raw status before formatting
     $isActive = $row['status'] == 1;

     // Format status with color
     $row['status'] = $isActive
         ? '<span class="text-success font-weight-bold">Active</span>'
         : '<span class="text-danger font-weight-bold">Inactive</span>';


    // Format row_created_on
    if (!empty($row['row_created_on']) && $row['row_created_on'] != '0000-00-00 00:00:00') {
        $row['row_created_on'] = date("d-m-Y H:i", strtotime($row['row_created_on']));
    } else {
        $row['row_created_on'] = '-';
    }


   

    if ($isActive) {
        $row['inactive_date_time'] = '-';
    } else {
        $row['inactive_date_time'] = date("d-m-Y H:i", strtotime($row['inactive_date_time']));
    }


     $row['edit'] = "<span 
    class='editBtn btn btn-sm'
    data-id='{$row['id']}'
    data-code='{$row['employee_code']}'
    data-name='{$row['name']}'
    data-designation='{$row['designation']}'
    data-category='{$row['category']}'>
   <img src='../img/edit.png' height='25px'>
    </span>";

    $row['action'] = "<button class='btn btn-sm btn-danger statusBtn' 
                    data-id='{$row['id']}' 
                    data-status='{$row['status_of_employee']}'>
                    ⚡ Change Status
                 </button>";

    $data[] = $row;
}

// Count for pagination
$totalFiltered = $conn->query("SELECT COUNT(*) FROM employee_code $where")->fetch_row()[0];
$totalData = $conn->query("SELECT COUNT(*) FROM employee_code WHERE `user_category_id`='3'")->fetch_row()[0];

// Send to DataTables
echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalData,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);
?>
