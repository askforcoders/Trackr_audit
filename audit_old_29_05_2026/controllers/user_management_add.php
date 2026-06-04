<?php
ob_start();
header("Content-Type: application/json; charset=utf-8");

include '../includes/check.php';  // ✅ ensure $conn exists
include '../includes/functions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function jsonResponse($ok, $message, $extra = []) {
    echo json_encode(array_merge([
        "ok" => $ok,
        "message" => $message
    ], $extra));
    exit;
}

if ($action === 'insert') {
    // INSERT EMPLOYEE
    $user_category_id = sanitize_input($conn, $_POST['user_category_id']);
    $employee_code    = sanitize_input($conn, $_POST['employee_code']);
    $name             = sanitize_input($conn, $_POST['name']);
    $designation      = sanitize_input($conn, $_POST['designation']);
    $category         = sanitize_input($conn, $_POST['category']);
    $email            = sanitize_input($conn, $_POST['email']);
    $mobile_no        = sanitize_input($conn, $_POST['mobile_no']);
    $row_created_on   = date("Y-m-d H:i:s");
    $status           = 1;

    // ✅ Check duplicate employee_code
    $exists = mysqli_query($conn, "SELECT id FROM employee_code WHERE employee_code = '$employee_code'");
    // if (mysqli_num_rows($exists) > 0) {
    //     jsonResponse(false, "Error: Employee Code already exists".$exists);
    // }

    if (mysqli_num_rows($exists) > 0) {
    $rows = [];
    while ($r = mysqli_fetch_assoc($exists)) {
        $rows[] = $r;
    }
    jsonResponse(false, "Duplicate found", ["rows" => $rows, "query" => "Emp Code".$employee_code]);

}

    // ✅ Check duplicate email in store_user
    if ($email !== '') {
        $emailCheck = mysqli_query($conn, "SELECT id FROM store_user WHERE username = '$email'");
        if (mysqli_num_rows($emailCheck) > 0) {
            jsonResponse(false, "Error: Email already exists");
        }
    }

    // ✅ Insert into employee_code
    $empSql = "INSERT INTO employee_code 
        (user_category_id, employee_code, name, designation, category, email, mobile_no, row_created_on, status) 
        VALUES ('$user_category_id', '$employee_code', '$name', '$designation', '$category', '$email', '$mobile_no', '$row_created_on', '$status')";
    if (!mysqli_query($conn, $empSql)) {
        jsonResponse(false, "DB Error (employee_code): " . mysqli_error($conn));
    }

    // ✅ Insert into store_user (default password = 101 hashed)

    $storeSql = "INSERT INTO store_user (user_category_id, username, password, employee_code, row_created_on, status) 
        VALUES ('$user_category_id', '$email', '101', '$employee_code', '$row_created_on', '$status')";
    if (!mysqli_query($conn, $storeSql)) {
        jsonResponse(false, "DB Error (store_user): " . mysqli_error($conn));
    }

    // $mysql=$user_category_id."-Code ".$employee_code."- designation ".$designation."- category".$category."- email".$email."-mobile_no ".$mobile_no."-row_created_on ".$row_created_on."- status".$status;
    //  jsonResponse(true, $mysql);
    jsonResponse(true, "User Added");
}

elseif ($action === 'edit') {

    $id              = sanitize_input($conn, $_POST['id']);
    $user_category_id= sanitize_input($conn, $_POST['user_category_id']);
    $employee_code   = sanitize_input($conn, $_POST['employee_code']);
    $name            = sanitize_input($conn, $_POST['name']);
    $designation     = sanitize_input($conn, $_POST['designation']);
    $category        = sanitize_input($conn, $_POST['category']);
    $email           = sanitize_input($conn, $_POST['email']);
    $mobile_no       = sanitize_input($conn, $_POST['mobile_no']);
    $edit_status     = sanitize_input($conn, $_POST['edit_status']);
    $new_password    = trim($_POST['password'] ?? '');

    // ✅ Get old record
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT employee_code, email FROM employee_code WHERE id='$id'"));
    if (!$old) {
        jsonResponse(false, "Error: User not found", ["query" => "SELECT employee_code, email FROM employee_code WHERE id='$id'"]);
    }
    $oldEmail = $old['email'];

    // ✅ Duplicate check for employee_code (if changed)
    $empCheckSql = "SELECT id FROM employee_code WHERE employee_code='$employee_code' AND id<>'$id'";
    $empCheck = mysqli_query($conn, $empCheckSql);
    if (mysqli_num_rows($empCheck) > 0) {
        $rows = [];
        while ($r = mysqli_fetch_assoc($empCheck)) {
            $rows[] = $r;
        }
        jsonResponse(false, "Duplicate employee_code found", ["rows" => $rows, "query" => $empCheckSql]);
    }

    // ✅ Email changed? check duplicate in store_user
    if ($email !== $oldEmail) {
        $dupCheckSql = "SELECT id FROM store_user WHERE username='$email' AND employee_code<>'$employee_code'";
        $dupCheck = mysqli_query($conn, $dupCheckSql);
        if (mysqli_num_rows($dupCheck) > 0) {
            $rows = [];
            while ($r = mysqli_fetch_assoc($dupCheck)) {
                $rows[] = $r;
            }
            jsonResponse(false, "Duplicate email found", ["rows" => $rows, "query" => $dupCheckSql]);
        }
    }

    // --- Step 1: Update employee_code table ---
    $empUpdate = "UPDATE employee_code 
        SET user_category_id = '$user_category_id',
            employee_code    = '$employee_code',
            name             = '$name',
            designation      = '$designation',
            category         = '$category',
            mobile_no        = '$mobile_no',
            status           = '$edit_status',
            email            = '$email'
        WHERE id = '$id'";
    if (!mysqli_query($conn, $empUpdate)) {
        jsonResponse(false, "DB Error (employee_code update): " . mysqli_error($conn), ["query" => $empUpdate]);
    }

    // --- Step 2: Update store_user table ---
    $updateFields = [];
    $updateFields[] = "user_category_id='$user_category_id'";
    $updateFields[] = "status='$edit_status'";
    if ($email !== $oldEmail) {
        $updateFields[] = "username='$email'";
    }
    if ($new_password !== '') {
        $hashed = $new_password;
        $updateFields[] = "password='$hashed'";
    }

    $sqlUpdateStore = "UPDATE store_user SET " . implode(", ", $updateFields) . " WHERE employee_code='$employee_code'";
    if (!mysqli_query($conn, $sqlUpdateStore)) {
        jsonResponse(false, "DB Error (store_user update): " . mysqli_error($conn), ["query" => $sqlUpdateStore]);
    }

    // ✅ Logout user if they changed their own email

    if ($email !== $oldEmail && isset($_SESSION['username']) && $_SESSION['username'] === $oldEmail) {
        session_destroy();
        jsonResponse(true, "User updated. Please login again.", ["logout" => true]);
    }

    jsonResponse(true, "User Details Updated", ["query" => $empUpdate, "store_update" => $sqlUpdateStore]);



    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // $id              = sanitize_input($conn, $_POST['id']);
    // $user_category_id= sanitize_input($conn, $_POST['user_category_id']);
    // $employee_code   = sanitize_input($conn, $_POST['employee_code']);
    // $name            = sanitize_input($conn, $_POST['name']);
    // $designation     = sanitize_input($conn, $_POST['designation']);
    // $category        = sanitize_input($conn, $_POST['category']);
    // $email           = sanitize_input($conn, $_POST['email']);
    // $mobile_no       = sanitize_input($conn, $_POST['mobile_no']);
    // $edit_status     = sanitize_input($conn, $_POST['edit_status']);
    // $new_password    = trim($_POST['password'] ?? '');

    // // ✅ Get old record
    // $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT employee_code, email FROM employee_code WHERE id='$id'"));
    // if (!$old) {
    //     jsonResponse(false, "Error: User not found");
    // }
    // $oldEmail = $old['email'];

    // // ✅ Email changed? check duplicate
    // if ($email !== $oldEmail) {
    //     $dupCheck = mysqli_query($conn, "SELECT id FROM store_user WHERE username='$email' AND employee_code<>'$employee_code'");
    //     if (mysqli_num_rows($dupCheck) > 0) {
    //         jsonResponse(false, "Error: Email already exists");
    //     }
    // }

    // // --- Step 1: Update employee_code table ---
    // $empUpdate = "UPDATE employee_code 
    //     SET user_category_id = '$user_category_id',
    //         employee_code    = '$employee_code',
    //         name             = '$name',
    //         designation      = '$designation',
    //         category         = '$category',
    //         mobile_no        = '$mobile_no',
    //         status           = '$edit_status',
    //         email            = '$email'
    //     WHERE id = '$id'";
    // if (!mysqli_query($conn, $empUpdate)) {
    //     jsonResponse(false, "DB Error (employee_code update): " . mysqli_error($conn));
    // }

    // // --- Step 2: Update store_user table ---
    // $updateFields = [];
    // $updateFields[] = "user_category_id='$user_category_id'";
    // $updateFields[] = "status='$edit_status'";
    // if ($email !== $oldEmail) {
    //     $updateFields[] = "username='$email'";
    // }
    // if ($new_password !== '') {
    //     $hashed = password_hash($new_password, PASSWORD_BCRYPT);
    //     $updateFields[] = "password='$hashed'";
    // }

    // $sqlUpdateStore = "UPDATE store_user SET " . implode(", ", $updateFields) . " WHERE employee_code='$employee_code'";
    // if (!mysqli_query($conn, $sqlUpdateStore)) {
    //     jsonResponse(false, "DB Error (store_user update): " . mysqli_error($conn));
    // }

    // // ✅ Logout user if they changed their own email
    // session_start();
    // if ($email !== $oldEmail && isset($_SESSION['username']) && $_SESSION['username'] === $oldEmail) {
    //     session_destroy();
    //     jsonResponse(true, "User updated. Please login again.", ["logout" => true]);
    // }

    // jsonResponse(true, "User Details Updated");











    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
}

elseif ($action === 'toggle_status') {
    $id     = sanitize_input($conn, $_GET['id']);
    $status = sanitize_input($conn, $_GET['status']); // 0 or 1

    mysqli_query($conn, "UPDATE employee_code SET status = '$status' WHERE id = '$id'");
    $row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email FROM employee_code WHERE id = '$id'"));
    $email = $row['email'];
    mysqli_query($conn, "UPDATE store_user SET status = '$status' WHERE username = '$email'");

    jsonResponse(true, "Status Updated");
}

else {
    jsonResponse(false, "Invalid action");
}
