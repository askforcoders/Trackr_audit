<?php
header('Content-Type: application/json');
include '../includes/check.php';
include '../includes/functions.php';

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 50;
// $search = $_POST['search']['value'] ?? '';

$from   = $_POST['from'] ?? date('Y-m-d');
$to     = $_POST['to'] ?? date('Y-m-d');
$region = $_POST['region'] ?? '';
$zone   = $_POST['zone'] ?? '';
$store  = $_POST['store'] ?? '';

// Step 1: Get store IDs
$store_query = "SELECT id FROM stores WHERE status = 1";
$conditions = [];

if ($region) $conditions[] = "region = '" . $conn->real_escape_string($region) . "'";
if ($zone)   $conditions[] = "zone = '" . $conn->real_escape_string($zone) . "'";
if ($store)  $conditions[] = "id = '" . $conn->real_escape_string($store) . "'";

if (!empty($conditions)) {
    $store_query .= " AND " . implode(" AND ", $conditions);
}

$store_result = mysqli_query($conn, $store_query);
$store_ids = [];
while ($row = mysqli_fetch_assoc($store_result)) {
    $store_ids[] = $row['id'];
}

if (empty($store_ids)) {
    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => []
    ]);
    exit;
}

$store_ids_in = implode(',', array_map('intval', $store_ids));

// Step 2: Build WHERE clause for main query
$where = "WHERE pr.store_id IN ($store_ids_in)";
$where .= " AND pr.pi_date BETWEEN ? AND ?";

// Step 4: Main data query with limit
$sql = "
SELECT 
   s.store_name,
   s.region AS `Region`,
   s.zone AS `Zone`,
   pr.pi_date, 
   d.division_name,
   sec.section_name, 
   dept.department_name, 
   pr.fascia_number, 
   prb.barcode, 
   pr.s1_emp_code,
   pr.created_at
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
LEFT JOIN stores s ON s.id = pr.store_id
LEFT JOIN pi_division d ON d.id = pr.division_id  
LEFT JOIN pi_section sec ON sec.id = pr.section_id  
LEFT JOIN pi_department dept ON dept.id = pr.department_id 
$where 
ORDER BY  pr.pi_date DESC,s.store_name ASC
LIMIT ?, ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $from, $to, $start, $length);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $emp_code = $row['s1_emp_code'];
    $row['S1 Name'] = singleRowFromTable($conn, "SELECT name FROM employee_code WHERE employee_code='$emp_code' AND user_category_id='3'", 'name');
    $row['pi_date'] = date('d-M-Y', strtotime($row['pi_date']));
    $row['created_at'] = dateForm($row['created_at']);
    $data[] = $row;
}

// Step 5: Count total records (no search)
$count_sql = "
SELECT COUNT(*) as total
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
$where
";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ss", $from, $to);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_rows = $count_result->fetch_assoc()['total'];

// Step 6: Count filtered records (with search)
$filtered_sql = "
SELECT COUNT(*) as total
FROM pi_records pr
INNER JOIN pi_records_barcodes prb ON prb.record_id = pr.id
LEFT JOIN stores s ON s.id = pr.store_id
LEFT JOIN pi_division d ON d.id = pr.division_id  
LEFT JOIN pi_section sec ON sec.id = pr.section_id  
LEFT JOIN pi_department dept ON dept.id = pr.department_id 
$where
";
$filtered_stmt = $conn->prepare($filtered_sql);
$filtered_stmt->bind_param("ss", $from, $to);
$filtered_stmt->execute();
$filtered_result = $filtered_stmt->get_result();
$filtered_rows = $filtered_result->fetch_assoc()['total'];

// Output to DataTable
echo json_encode([
    'draw' => intval($draw),
    'recordsTotal' => intval($total_rows),
    'recordsFiltered' => intval($filtered_rows),
    'data' => $data
]);
?>
