<?php
include 'connection.php';

$division_id = isset($_GET['division_id']) ? intval($_GET['division_id']) : 0;
$section_id = isset($_GET['section_id']) ? intval($_GET['section_id']) : 0;
$department_id = isset($_GET['department_id']) ? intval($_GET['department_id']) : 0;

// Base query
$sql = "SELECT 
            pd.id AS department_id,
            pd.department_name,
            ps.section_name,
            pdiv.division_name
        FROM 
            pi_department pd
        LEFT JOIN 
            pi_section ps ON pd.section_id = ps.id
        LEFT JOIN 
            pi_division pdiv ON pd.division_id = pdiv.id
        WHERE 
            pd.status = 1";

// Add filters conditionally
if ($division_id > 0) {
    $sql .= " AND pd.division_id = $division_id";
}
if ($section_id > 0) {
    $sql .= " AND pd.section_id = $section_id";
}
if ($department_id > 0) {
    $sql .= " AND pd.id = $department_id";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['division_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['section_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department_name']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No records found.</td></tr>";
}
?>
