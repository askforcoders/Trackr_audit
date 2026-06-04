<?php
include 'connection.php';
include '../../includes/functions.php';

// For direct run testing
// if (php_sapi_name() !== 'cli') { // Not running from CLI
//     if (!isset($_POST['sensotTagDate'])) {
//         $_POST['sensotTagDate'] = date('d-m-Y'); // today's date
//     }
//     if (!isset($_POST['current_store_id'])) {
//         $_POST['current_store_id'] = 507; // put your store ID here
//     }
// }



$selectedDate = $_POST['sensotTagDate'] ?? date('d-m-Y');
$formattedDate = DateTime::createFromFormat('d-m-Y', $selectedDate)->format('Y-m-d');

$current_store_id = $_POST['current_store_id'];
// DataTables params
$draw = intval($_POST['draw'] ?? 1);
$start = intval($_POST['start'] ?? 0);
$length = intval($_POST['length'] ?? 10);

// Fetch dynamic questions
$questions = [];
$qRes = mysqli_query($conn, "SELECT id, question_text FROM sensor_tag_questions WHERE question_set_no = 1 ORDER BY id ASC");
while ($q = mysqli_fetch_assoc($qRes)) {
    $questions[$q['id']] = $q['question_text'];
}
$qCount = count($questions);

// Count total rows
$countSql = "
    SELECT COUNT(*) as total
    FROM sensor_tag_issuance i
    LEFT JOIN sensor_tag_main m ON i.sensor_tag_id = m.id AND m.status = 3
    WHERE i.status = 3 AND DATE(m.sensor_tag_date) = '$formattedDate'  AND m.store_id='$current_store_id'
";
$countRes = mysqli_query($conn, $countSql);
$totalRecords = (int) mysqli_fetch_assoc($countRes)['total'];

// Fetch all answers separately
$answers = [];
$aRes = mysqli_query($conn, "SELECT sensor_tag_id, question_id, answer FROM sensor_tag_answers WHERE status = 1");
while ($a = mysqli_fetch_assoc($aRes)) {
    $answers[$a['sensor_tag_id']][$a['question_id']] = $a['answer'];
}

// Main paginated data AND m.store_id='$current_store_id'
$sql = "
    SELECT 
        i.sensor_tag_id,
        i.tag_packet_issued_to_whom,
        i.tag_packet_issued_count,
        i.pin_packet_issued_count,
        i.s2, i.s3,
        i.s2_created_on, i.s3_created_on,
        m.sensor_tag_date,
        m.store_id,
        m.s1, m.s1_created_on,
        e_emp.name AS emp_name,
        e_s1.name AS s1_name,
        e_s2.name AS s2_name,
        e_s3.name AS s3_name
    FROM sensor_tag_issuance i
    LEFT JOIN sensor_tag_main m ON i.sensor_tag_id = m.id
    LEFT JOIN employee_code e_emp ON i.tag_packet_issued_to_whom = e_emp.employee_code
    LEFT JOIN employee_code e_s1 ON m.s1 = e_s1.employee_code
    LEFT JOIN employee_code e_s2 ON i.s2 = e_s2.employee_code
    LEFT JOIN employee_code e_s3 ON i.s3 = e_s3.employee_code
    WHERE i.status = 3 AND DATE(m.sensor_tag_date) = '$formattedDate' AND m.store_id='$current_store_id'
    ORDER BY m.sensor_tag_date DESC,i.id DESC 
    LIMIT $start, $length
";

$res = mysqli_query($conn, $sql);
$data = [];
$c = $start + 1;

while ($row = mysqli_fetch_assoc($res)) {
    $tag_id = $row['sensor_tag_id'];

    $line = [];
    $line[] = $c++;
    $line[] = date('d-m-Y', strtotime($row['sensor_tag_date']));
    $line[] = htmlspecialchars($row['emp_name'] ?: 'Not in Master') . " ({$row['tag_packet_issued_to_whom']})";
    // $line[] = htmlspecialchars($row['tag_packet_issued_to_whom']);
    $line[] = htmlspecialchars($row['tag_packet_issued_count']);
    $line[] = htmlspecialchars($row['pin_packet_issued_count']);

// FALSE TEST
// $line[] = $row['store_id']."(store_id)";



    foreach ($questions as $qid => $qtext) {
        $line[] = htmlspecialchars($answers[$tag_id][$qid] ?? '-');
    }

    $line[] = htmlspecialchars($row['s1_name']);
    $line[] = date('d-m-Y h:i A', strtotime($row['s1_created_on']));
    $line[] = htmlspecialchars($row['s2_name']);
    $line[] = date('d-m-Y h:i A', strtotime($row['s2_created_on']));
    $line[] = htmlspecialchars($row['s3_name']);
    $line[] = date('d-m-Y h:i A', strtotime($row['s3_created_on']));

    $data[] = $line;
}

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
]);




// if (!empty($data)) {
//     echo "<table border='1' cellpadding='5' cellspacing='0'>";
//     foreach ($data as $row) {
//         echo "<tr>";
//         foreach ($row as $cell) {
//             echo "<td>{$cell}</td>";
//         }
//         echo "</tr>";
//     }
//     echo "</table>";
// } else {
//     echo "No data found for {$formattedDate} and store ID {$_POST['current_store_id']}";
// }



?>

<?php
