<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('connection.php'); // $conn

function json_out($ok, $data=null, $error=null, $code=200) {
    http_response_code($code);
    echo json_encode([
        "ok"    => $ok,
        "data"  => $data,
        "error" => $error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===== REQUIRED FIELDS ===== */
$required = ['username','password','otp','android_id'];
foreach ($required as $k) {
    if (!isset($_GET[$k]) || trim($_GET[$k])==='') {
        json_out(false, null, "MISSING_$k", 422);
    }
}

$username   = trim($_GET['username']);
$password   = trim($_GET['password']);
$otp        = trim($_GET['otp']);
$android_id = trim($_GET['android_id']);

$usernameEsc  = mysqli_real_escape_string($conn, $username);
$passwordEsc  = mysqli_real_escape_string($conn, $password);
$otpEsc       = mysqli_real_escape_string($conn, $otp);
$androidIdEsc = mysqli_real_escape_string($conn, $android_id);

/* ===== STEP 1: VERIFY USERNAME + PASSWORD ===== */
$sqlUser = "
    SELECT su.id, su.user_category_id, su.store_id, su.username, su.employee_code,
           s.store_name
    FROM store_user su
    LEFT JOIN stores s ON s.id = su.store_id
    WHERE su.username = '$usernameEsc' AND su.password = '$passwordEsc' AND su.status = 1
    LIMIT 1
";
$resUser = mysqli_query($conn, $sqlUser);
if (!$resUser) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}
if (mysqli_num_rows($resUser) === 0) {
    json_out(false, null, "INVALID_CREDENTIALS", 401);
}
$user = mysqli_fetch_assoc($resUser);
mysqli_free_result($resUser);

$store_id       = (int)$user['store_id'];
$employee_code  = $user['employee_code'];
$store_name     = $user['store_name'];

/* ===== STEP 2: VERIFY OTP ===== */
$sqlOtp = "
    SELECT id, otp, is_verified,
           TIMESTAMPDIFF(MINUTE, created_on, NOW()) AS age_min
    FROM android_otp
    WHERE email = '$usernameEsc'
    ORDER BY id DESC
    LIMIT 1
";
$resOtp = mysqli_query($conn, $sqlOtp);
if (!$resOtp) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}
if (mysqli_num_rows($resOtp) === 0) {
    json_out(false, null, "NO_OTP_FOUND", 404);
}
$otpRow = mysqli_fetch_assoc($resOtp);
mysqli_free_result($resOtp);

$otpId      = (int)$otpRow['id'];
$dbOtp      = $otpRow['otp'];
$isVerified = (int)$otpRow['is_verified'];
$ageMin     = (int)$otpRow['age_min'];

if ($isVerified === 1) {
    json_out(false, null, "ALREADY_VERIFIED", 409);
}
if ($ageMin >= 5) {
    json_out(false, null, "OTP_EXPIRED", 410);
}
if ($dbOtp !== $otpEsc) {
    json_out(false, null, "INVALID_OTP", 400);
}

/* ===== STEP 3: MARK OTP VERIFIED ===== */
mysqli_query($conn, "UPDATE android_otp SET is_verified = 1 WHERE id = $otpId");

/* ===== STEP 4: REGISTER DEVICE ===== */
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
$ipEsc = mysqli_real_escape_string($conn, $ip_address);

/* Check if already registered for this username+device */
$sqlChk = "
    SELECT id FROM android_device_registration
    WHERE email = '$usernameEsc' AND android_id = '$androidIdEsc'
    LIMIT 1
";
$resChk = mysqli_query($conn, $sqlChk);
if (!$resChk) {
    json_out(false, null, "DB_QUERY_FAILED: " . mysqli_error($conn), 500);
}

if (mysqli_num_rows($resChk) > 0) {
    $r = mysqli_fetch_assoc($resChk);
    $regId = (int)$r['id'];
    mysqli_free_result($resChk);

    $upd = "UPDATE android_device_registration 
            SET otp_row_id=$otpId, employee_code='$employee_code', status=1, last_seen=NOW() 
            WHERE id=$regId";
    if (!mysqli_query($conn, $upd)) {
        json_out(false, null, "DB_UPDATE_FAILED: ".mysqli_error($conn),500);
    }

    json_out(true, [
        "registered"=>true,
        "updated"=>true,
        "registration_id"=>$regId,
        "username"=>$username,
        "store_id"=>$store_id,
        "store_name"=>$store_name
    ]);

} else {
    mysqli_free_result($resChk);

    $ins = "INSERT INTO android_device_registration
            (email, employee_code, otp_row_id, android_id, ip_address, registered_at, last_seen, status)
            VALUES
            ('$usernameEsc','$employee_code',$otpId,'$androidIdEsc','$ipEsc',NOW(),NOW(),1)";
    if (!mysqli_query($conn,$ins)){
        json_out(false,null,"DB_INSERT_FAILED: ".mysqli_error($conn),500);
    }
    $regId = mysqli_insert_id($conn);

    json_out(true, [
        "registered"=>true,
        "created"=>true,
        "registration_id"=>$regId,
        "username"=>$username,
        "store_id"=>$store_id,
        "store_name"=>$store_name
    ]);
}
