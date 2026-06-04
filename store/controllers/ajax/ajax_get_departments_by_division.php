<?php
include 'connection.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
$departmentNames = [];

if (!empty($id)) {
    // Step 1: Get JSON department IDs from setting table
    $sql = "SELECT department 
            FROM fmcg_price_mismatch_division_department_controll_setting 
            WHERE id = '$id' AND status = '1'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $departments = json_decode($row['department'], true);

        $departmentIds = [];

        // Step 2: Flatten the array
        if (is_array($departments)) {
            foreach ($departments as $deptItem) {
                if (is_array($deptItem)) {
                    foreach ($deptItem as $subDept) {
                        $departmentIds[] = $subDept;
                    }
                } else {
                    $departmentIds[] = $deptItem;
                }
            }

            // Step 3: Clean and prepare for SQL
            $departmentIds = array_unique($departmentIds);
            $idList = implode(",", array_map('intval', $departmentIds));

            // Step 4: Fetch department names from pi_department
            $deptSql = "SELECT id,department_name FROM pi_department WHERE id IN ($idList)";
            $deptResult = mysqli_query($conn, $deptSql);

            while ($deptRow = mysqli_fetch_assoc($deptResult)) {
                // $departmentNames[] = $deptRow['department_name'];

                $departmentsOutput[] = [
                    "id" => $deptRow['id'],
                    "name" => $deptRow['department_name']
                ];

            }

            
        }
    }
}

// Step 5: Return JSON of department names
echo json_encode($departmentsOutput);
exit;

if (isset($conn)) {
    mysqli_close($conn);
}


?>
