<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode([
        "ok"=>$ok,
        "data"=>$data,
        "error"=>$error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== CASE 1: NO PARAM → DIVISION LIST ===== */
if (!isset($_GET['division_id']) && !isset($_GET['section_id'])) {

    $sql = "
    SELECT id, division_name
    FROM pi_division
    ORDER BY division_name ASC
    ";

    $res = mysqli_query($conn, $sql);

    if (!$res) {
        json_out(false,null,"DB_ERROR: ".mysqli_error($conn),500);
    }

    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }

    json_out(true, [
        "type" => "division",
        "count" => count($rows),
        "rows" => $rows
    ]);
}


/* ===== CASE 2: DIVISION → SECTIONS ===== */
elseif (isset($_GET['division_id']) && intval($_GET['division_id']) > 0) {

    $division_id = intval($_GET['division_id']);

    $sql = "
    SELECT id, section_name
    FROM pi_section
    WHERE division_id = $division_id
    ORDER BY section_name ASC
    ";

    $res = mysqli_query($conn, $sql);

    if (!$res) {
        json_out(false,null,"DB_ERROR: ".mysqli_error($conn),500);
    }

    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }

    json_out(true, [
        "type" => "section",
        "count" => count($rows),
        "rows" => $rows
    ]);
}


/* ===== CASE 3: SECTION → DEPARTMENTS ===== */
elseif (isset($_GET['section_id']) && intval($_GET['section_id']) > 0) {

    $section_id = intval($_GET['section_id']);

    $sql = "
    SELECT id, department_name
    FROM pi_department
    WHERE section_id = $section_id
    ORDER BY department_name ASC
    ";

    $res = mysqli_query($conn, $sql);

    if (!$res) {
        json_out(false,null,"DB_ERROR: ".mysqli_error($conn),500);
    }

    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }

    json_out(true, [
        "type" => "department",
        "count" => count($rows),
        "rows" => $rows
    ]);
}


/* ===== INVALID ===== */
else {
    json_out(false,null,"INVALID_REQUEST",422);
}