<?php
include '../includes/check.php';
include '../includes/functions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'insert') {
    // INSERT EMPLOYEE
    $user_category_id = sanitize_input($conn, $_POST['user_category_id']);
    $employee_code = sanitize_input($conn, $_POST['employee_code']);
    $name = sanitize_input($conn, $_POST['name']);
    $designation = sanitize_input($conn, $_POST['designation']);
    $category = sanitize_input($conn, $_POST['category']);
    $email = sanitize_input($conn, $_POST['email']);
    $mobile_no = sanitize_input($conn, $_POST['mobile_no']);
    // $store_id = sanitize_input($conn, $_POST['store_id']);
    $row_created_on = date("Y-m-d H:i:s");
    $status = 1;

    $exists = mysqli_query($conn, "SELECT id FROM `employee_code` WHERE `employee_code` = '$employee_code'");
    if (mysqli_num_rows($exists) > 0) {
        echo "Error: Employee Code already exists";
        exit;
    }


  // ✅ Check duplicate email in store_user
    $emailCheck = mysqli_query($conn, "SELECT id FROM `store_user` WHERE `username` = '$email'");
    if (mysqli_num_rows($emailCheck) > 0) {
        echo "Error: Email already exists";
        exit;
    }


    mysqli_query($conn, "INSERT INTO `employee_code` (user_category_id, employee_code, name, designation, category, email, mobile_no, row_created_on, status)
        VALUES ('$user_category_id', '$employee_code', '$name', '$designation', '$category', '$email', '$mobile_no', '$row_created_on', '$status')");

    mysqli_query($conn, "INSERT INTO `store_user` (user_category_id,  username, password, employee_code,row_created_on, status)
        VALUES ('$user_category_id', '$email', '101', '$employee_code','$row_created_on', '$status')");
        
        echo mysqli_error($conn);

    // echo "User Added";
    
}elseif ($action == 'edit') {
    // EDIT EMPLOYEE
    $id             = sanitize_input($conn, $_POST['id']);
    $user_category_id = sanitize_input($conn, $_POST['user_category_id']);
    $employee_code  = sanitize_input($conn, $_POST['employee_code']);
    $name           = sanitize_input($conn, $_POST['name']);
    $designation    = sanitize_input($conn, $_POST['designation']);
    $category       = sanitize_input($conn, $_POST['category']);
    $email          = sanitize_input($conn, $_POST['email']);
    $mobile_no      = sanitize_input($conn, $_POST['mobile_no']);
    $edit_status    = sanitize_input($conn, $_POST['edit_status']);
    $new_password   = trim($_POST['password'] ?? ''); // optional new password

    // ✅ Get old data first
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT employee_code,email FROM employee_code WHERE id='$id'"));
    if (!$old) {
         echo json_encode([
            "ok" => false,
            "logout" => false,
            "message" => "Error: User not found"
        ]);
        exit;
    }
    $oldEmail = $old['email'];

    // ✅ If email changed → check duplicate BEFORE update
    if ($email !== $oldEmail) {
        $dupCheck = mysqli_query($conn, "SELECT id FROM store_user WHERE username='$email' AND employee_code<>'$employee_code'");
        if (mysqli_num_rows($dupCheck) > 0) {
            // echo "Error: Email already exists";
            // exit; // 🚫 stop before any update


            echo json_encode([
                "ok" => false,
                "logout" => false,
                "message" => "Error: Email already exists"
            ]);
            exit; // 🚫 stop before any update


        }
    }

    // --- Step 1: Update employee_code table ---
    mysqli_query($conn, "UPDATE employee_code 
        SET user_category_id = '$user_category_id',
            employee_code    = '$employee_code',
            name             = '$name',
            designation      = '$designation',
            category         = '$category',
            mobile_no        = '$mobile_no',
            status           = '$edit_status',
            email            = '$email'
        WHERE id = '$id'");

    // --- Step 2: Handle store_user ---
    $updateFields = [];
    $updateFields[] = "user_category_id='$user_category_id'";
    $updateFields[] = "status='$edit_status'";
$usernameChanged = false;
    if ($email !== $oldEmail) {
        $updateFields[] = "username='$email'";
            $usernameChanged = true;
    }

    // ✅ If password provided → hash & update
    if ($new_password !== '') {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $updateFields[] = "password='$new_password'";
    }

    $sqlUpdateStore = "UPDATE store_user SET " . implode(", ", $updateFields) . " WHERE employee_code='$employee_code'";
    mysqli_query($conn, $sqlUpdateStore);




    if ($usernameChanged && isset($username) && $username === $oldEmail) {
        // Current logged-in user changed his own username → force logout
        session_destroy();
        // echo "User updated. Please login again."; 

         echo json_encode([
            "ok" => true,
            "logout" => true,
            "message" => "User updated. Please login again."
        ]);
        exit;

            }

echo json_encode([
        "ok" => true,
        "logout" => false,
        "message" => "User Details Updated"
    ]);


    // echo "User Details Updated";
}


elseif ($action == 'toggle_status') {
    // ACTIVATE / INACTIVATE
    $id = sanitize_input($conn, $_GET['id']);
    $status = sanitize_input($conn, $_GET['status']); // 0 or 1

    mysqli_query($conn, "UPDATE employee_code SET status = '$status' WHERE id = '$id'");

    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email FROM employee_code WHERE id = '$id'"));
    $email = $row['email'];

    mysqli_query($conn, "UPDATE store_user SET status = '$status' WHERE username = '$email'");

    echo "Status Updated";
}

else {
    echo "Invalid action";
}
