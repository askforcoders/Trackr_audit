<?php
include 'connection.php';

$columns = [
    'e.id', 'e.employee_code', 'e.name', 'e.designation', 'e.category',
    'e.email', 'e.mobile_no', 's.store_name', 'e.status'
];

$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];
$search = $_POST['search']['value'];

$where = " WHERE e.status IN (0,1) AND e.user_category_id IN (14,15)";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where .= " AND (
    e.employee_code LIKE '%$search%' OR 
    e.name LIKE '%$search%' OR 
    e.designation LIKE '%$search%' OR 
    e.category LIKE '%$search%' OR 
    e.email LIKE '%$search%' OR
    uc.user_category LIKE '%$search%')";
}

 $where.=" ORDER BY e.id DESC";
// $totalQuery = "SELECT COUNT(*) AS total FROM employee_code e LEFT JOIN store_user u ON e.email=u.username LEFT JOIN stores s ON u.store_id=s.id $where";

$totalQuery = "SELECT COUNT(*) AS total FROM employee_code e 
LEFT JOIN store_user u ON e.email = u.username 
LEFT JOIN stores s ON u.store_id = s.id 
LEFT JOIN user_category uc ON e.user_category_id = uc.id 
$where";


$totalRes = mysqli_query($conn, $totalQuery);
$total = mysqli_fetch_assoc($totalRes)['total'];



$dataQuery = "SELECT e.*,uc.user_category, u.store_id,u.username,u.password FROM employee_code e
LEFT JOIN store_user u ON e.email = u.username
LEFT JOIN user_category uc ON e.user_category_id = uc.id
$where
LIMIT $start, $length";
$dataRes = mysqli_query($conn, $dataQuery);

$data = [];
$count = $start + 1;
while ($row = mysqli_fetch_assoc($dataRes)) {
    $status_label = $row['status'] == 1 ? 'Active' : 'Inactive';
    $status_badge = $row['status'] == 1 ? 'success' : 'danger';


   $status= ($row['status'] == 1 ? 'Active' : 'Inactive');



    $data[] = [
        'sl_no' => $count++,
        'user_category' => $row['user_category'],
        'employee_code' => $row['employee_code'],
        'name' => $row['name'],
        'designation' => $row['designation'],
        'category' => $row['category'],
        'email' => $row['email'],
        'mobile_no' => $row['mobile_no'],
        'username' => $row['username'],
        'password' => $row['password'],
        'status' =>  "<span class='badge badge-$status_badge'>$status_label</span>",
        'action' => "<span class='editBtn'
            data-id='{$row['id']}'
            data-employee_code='{$row['employee_code']}'
            data-name='{$row['name']}'
            data-designation='{$row['designation']}'
            data-category='{$row['category']}'
            data-email='{$row['email']}'
            data-password='{$row['password']}'
            data-mobile='{$row['mobile_no']}'
            data-user_category_id='{$row['user_category_id']}',
            data-status='{$row['status']}',
        ><img src='../img/edit.png' width='20px'></span>"
    ];
    
}

echo json_encode([
    'draw' => intval($draw),
    'recordsTotal' => $total,
    'recordsFiltered' => $total,
    'data' => $data
]);
