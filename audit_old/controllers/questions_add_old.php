<?php 
// include '../includes/check.php';
// include '../includes/functions.php';

// $co = date('Y-m-d H:i:s');
// $dept_id_x = sanitize_input($conn, $_POST['dept_id']);

// $key_activities = $_POST['key_activity'] ?? [];
// $audit_parameters = $_POST['audit_parameter'] ?? [];
// $maximum_marks = $_POST['maximum_marks'] ?? [];
// // $attachments = $_FILES['attachments'];
// $dependency = $_POST['dependency'] ?? [];
// $optional_remark = $_POST['optional_remark'] ?? [];

// // echo "<pre>";
// // print_r($_POST); // check what’s posted
// // echo "</pre>";

// if(count($_FILES["attachments"]['name'])>0)
//  { 
// //check if any file uploaded
//  $GLOBALS['msg'] = ""; //initiate the global message
//   for($j=0; $j < count($_FILES["attachments"]['name']); $j++)
//  { //loop the uploaded file array
//    $filen = $_FILES["attachments"]['name']["$j"]; //file name
//    $path = 'uploads/'.$filen; //generate the destination path
//    if(move_uploaded_file($_FILES["attachments"]['tmp_name']["$j"],$path)) 
// {
//    //upload the file
//     $GLOBALS['msg'] .= "File# ".($j+1)." ($filen) uploaded successfully<br>";
//     //Success message
//    }
//   }
//  }
//  else {
//   $GLOBALS['msg'] = "No files found to upload"; //No file upload message 
// }


// foreach ($key_activities as $index => $key_activity) {
//     $ka = sanitize_input($conn, $key_activity);
//     $ap = sanitize_input($conn, $audit_parameters[$index] ?? '');
//     $mm = sanitize_input($conn, $maximum_marks[$index] ?? '');
//     $dp = sanitize_input($conn, $dependency[$index] ?? '');
//     $orm = sanitize_input($conn, $optional_remark[$index] ?? '');

//     $sql = "INSERT INTO questions (dept_id, key_activity, audit_parameter, maximum_marks, status, row_created_on)
//             VALUES ('$dept_id_x', '$ka', '$ap', '$mm','$dp','$orm', '1', '$co')";
//     echo $sql . "<br>";
//     if (!mysqli_query($conn, $sql)) {
//         echo " MySQL Error: " . mysqli_error($conn) . "<br>";
//     } else {
//         echo "✅ Inserted<br>";
//     }
// }
// // exit;
// header('Location: ../views/audit_parameters.php');
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
include '../includes/check.php';
include '../includes/functions.php';
$co = date('Y-m-d H:i:s');
$dept_id_x = sanitize_input($conn, $_POST['dept_id']);
$key_activities = $_POST['key_activity'] ?? [];
$audit_parameters = $_POST['audit_parameter'] ?? [];
$maximum_marks = $_POST['maximum_marks'] ?? [];
// $dependency = $_POST['dependency'] ?? [];
$optional_remark = $_POST['optional_remark'] ?? [];
// $attachments = $_FILES['attachments'] ?? [];
// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);
// echo "</pre>";
foreach ($key_activities as $index => $key_activity) {
    $ka = sanitize_input($conn, $key_activity);
    $ap = sanitize_input($conn, $audit_parameters[$index] ?? '');
    $mm = sanitize_input($conn, $maximum_marks[$index] ?? '');
    // $dp = sanitize_input($conn, $dependency[$index] ?? '');
    // $orm = sanitize_input($conn, $optional_remark[$index] ?? '');

    // $filename = '';

    // if (!empty($attachments['name'][$index])) {
    //     $original_name = $attachments['name'][$index];
    //     $tmp_name = $attachments['tmp_name'][$index];

    //     // unique file name
    //     $unique_name = uniqid() . "_" . preg_replace("/[^A-Za-z0-9.\-_]/", "_", $original_name);

    //     // change path to your folder
    //     $upload_dir = "../img/audit_file/";
    //     $target_path = $upload_dir . $unique_name;

    //     if (move_uploaded_file($tmp_name, $target_path)) {
    //         $filename = $unique_name;
    //         echo "File uploaded for row $index → $filename<br>";
    //     } else {
    //         echo "Failed to upload file for row $index<br>";
    //     }
    // }
    // questions
    $sql = "INSERT INTO  questions_audit
            (dept_id, key_activity,audit_parameter,  maximum_marks, row_created_on, status)
            VALUES 
            ('$dept_id_x','$ka','$ap','$mm','$co', '1')";

    // echo $sql . "<br>";
    // exit;

    if (!mysqli_query($conn, $sql)) {
        echo "MySQL Error: " . mysqli_error($conn) . "<br>";
    } else {
        echo "Row inserted<br>";
    }
}
// '$orm',','$filename', '$dp', file_name, ho_dependency,audit_parameter,
header('Location: ../views/audit_parameters.php');
exit;
?>