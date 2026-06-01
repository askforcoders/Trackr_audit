<?php
ob_clean();
header("Content-Type: application/json; charset=utf-8");
include '../includes/check.php';        // session, $employee_code etc.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["ok"=>false, "error"=>"Invalid request"]);
    exit;
}

$action = $_POST['action'] ?? '';
if ($action !== "create_survey") {
    echo json_encode(["ok"=>false, "error"=>"Invalid action"]);
    exit;
}

// --- Collect inputs ---
$auditor_id       = mysqli_real_escape_string($conn, $_POST['auditor_id'] ?? '');
$audit_date_input = $_POST['audit_date'] ?? '';
$team_member_name = mysqli_real_escape_string($conn, $_POST['team_member_name'] ?? '');
$store_id         = (int)($_POST['store_id'] ?? 0);
$dept_id          = (int)($_POST['dept_id'] ?? 0);

// Convert dd-mm-YYYY to YYYY-mm-dd
if ($audit_date_input) {
    $audit_date = date("Y-m-d", strtotime(str_replace("/", "-", $audit_date_input)));
} else {
    $audit_date = date("Y-m-d");
}

// Generate unique audit_id (e.g. Audit00025)
$res = mysqli_query($conn, "SELECT MAX(id) as max_id FROM audit_servey");
$row = mysqli_fetch_assoc($res);
$nextId = (int)$row['max_id'] + 1;
$audit_id = "AUDT" . str_pad($nextId, 5, "0", STR_PAD_LEFT);

// Insert into audit_servey
$sql = "INSERT INTO audit_servey 
        (audit_date, auditor_id, store_id, dept_id, audit_id, team_member_name, row_created_on, status) 
        VALUES 
        ('$audit_date', '$auditor_id', '$store_id', '$dept_id', '$audit_id', '$team_member_name', NOW(), 3)";

if (mysqli_query($conn, $sql)) {
    $survey_id = mysqli_insert_id($conn);
    echo json_encode([
        "ok"        => true,
        "survey_id" => $survey_id,
        "dept_id"   => $dept_id,
        "audit_id"  => $audit_id
    ]);
} else {
    echo json_encode([
        "ok"    => false,
        "error" => "DB Error: " . mysqli_error($conn)
    ]);
}
