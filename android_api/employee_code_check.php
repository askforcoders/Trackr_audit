<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php');

function json_out($ok,$data=null,$error=null,$code=200){
    http_response_code($code);
    echo json_encode(["ok"=>$ok,"data"=>$data,"error"=>$error],JSON_UNESCAPED_UNICODE);
    exit;
}

// Required inputs
if(!isset($_GET['employee_code']) || trim($_GET['employee_code'])===''){
    json_out(false,null,"MISSING_employee_code",422);
}
if(!isset($_GET['operation']) || trim($_GET['operation'])===''){
    json_out(false,null,"MISSING_operation",422);
}

$emp = mysqli_real_escape_string($conn, trim($_GET['employee_code']));
$operation = strtolower(trim($_GET['operation'])); // view/edit/verify/insert/delete

// Allowed operations
$allowed_ops = ["view","edit","verify","insert","delete"];
if(!in_array($operation,$allowed_ops)){
    json_out(false,null,"INVALID_OPERATION",400);
}

// 1) FIND EMPLOYEE → GET DESIGNATION
$sql1 = "
    SELECT designation, status 
    FROM employee_code 
    WHERE employee_code = '$emp' 
    LIMIT 1
";
$res1 = mysqli_query($conn,$sql1);
if(!$res1){ json_out(false,null,"DB_QUERY_FAILED: ".mysqli_error($conn),500); }

if(mysqli_num_rows($res1)==0){
    json_out(false,["allowed"=>false],"EMPLOYEE_NOT_FOUND",404);
}

$row1 = mysqli_fetch_assoc($res1);
$designation = $row1['designation'];
mysqli_free_result($res1);

// 2) CHECK ACCESS MATRIX FOR THIS DESIGNATION
$sql2 = "
    SELECT `view`,`edit`,`verify`,`insert`,`delete`
    FROM access_matrix
    WHERE designation = '$designation' AND status = 1
    LIMIT 1
";
$res2 = mysqli_query($conn,$sql2);
if(!$res2){ json_out(false,null,"DB_QUERY_FAILED: ".mysqli_error($conn),500); }

if(mysqli_num_rows($res2)==0){
    json_out(true,["allowed"=>false],"NO_ACCESS_MATRIX_ENTRY");
}

$perm = mysqli_fetch_assoc($res2);
mysqli_free_result($res2);

// 3) CHECK PERMISSION
$allowed = intval($perm[$operation]) === 1;

// 4) RETURN RESULT
json_out(true,[
    "employee_code" => $emp,
    "designation"   => $designation,
    "operation"     => $operation,
    "allowed"       => $allowed
]);
