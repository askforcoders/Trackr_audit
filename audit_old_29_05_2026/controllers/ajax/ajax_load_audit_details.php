<?php
include 'connection.php';
include '../../includes/functions.php';
$audit_id = intval($_POST['audit_id'] ?? 0);

$sql = "SELECT a.*, s.store_name, d.name AS dept_name
        FROM audit_servey a
        LEFT JOIN stores s ON s.id = a.store_id
        LEFT JOIN departments d ON d.id = a.dept_id
        WHERE a.id = $audit_id";
$main = mysqli_fetch_assoc(mysqli_query($conn, $sql));

// Card header
echo "<div class='card mb-3'>
        <div class='card-header bg-primary text-white'>
          Audit Details for AUD{$main['id']}
        </div>
        <div class='card-body'>
          <div class='row mb-2'>
            <div class='col-md-6'><strong>Store:</strong> {$main['store_name']}</div>
            <div class='col-md-6'><strong>Auditor:</strong> {$main['auditor_id']}</div>
          </div>
          <div class='row mb-2'>
            <div class='col-md-6'><strong>Department:</strong> {$main['dept_name']}</div>
            <div class='col-md-6'><strong>Date:</strong> " . date('d M Y', strtotime($main['row_created_on'])) . "</div>
          </div>
        </div>
      </div>";

// Details table
$sql_q = "SELECT d.*, q.key_activity, q.audit_parameter
          FROM audit_servey_details d
          JOIN questions q ON q.id = d.question_id
          WHERE d.audit_survey_id = $audit_id";

$res_q = mysqli_query($conn, $sql_q);

echo "<table class='table table-bordered table-striped'>
        <thead class='thead-dark'>
          <tr>
            <th>Key Activity</th>
            <th>Audit Parameter</th>
            <th>Observation</th>
            <th>Marks</th>
          </tr>
        </thead>
        <tbody>";

while ($row = mysqli_fetch_assoc($res_q)) {
    echo "<tr>
            <td>{$row['key_activity']}</td>
            <td>{$row['audit_parameter']}</td>
            <td>{$row['observation']}</td>
            <td>{$row['marks']}</td>
          </tr>";
}
echo "</tbody></table>";
?>