<?php 
 include '../includes/check.php';

include '../includes/functions.php';

$id=sanitize_input($conn,$_GET['id']);
// if (!empty($id)) {
//     // 1. Fetch the filename
//     $sql_select = "SELECT file_name FROM questions WHERE id='$id'";
//     $result = mysqli_query($conn, $sql_select);

//     if ($result && mysqli_num_rows($result) > 0) {
//         $row = mysqli_fetch_assoc($result);
//         $filename = $row['file_name'];

//         if (!empty($filename)) {
//             $file_path = "../img/audit_file/" . $filename;
//             if (file_exists($file_path)) {
//                 if (unlink($file_path)) {
//                     echo "File deleted from storage.<br>";
//                 } else {
//                     echo "Error deleting file from storage.<br>";
//                 }
//             } else {
//                 echo "File not found on disk.<br>";
//             }
//         }
//     }

    // 2. Delete DB record
    $sql_delete = "DELETE FROM questions WHERE id='$id'";
    if (mysqli_query($conn, $sql_delete)) {
        echo "Database record deleted.<br>";
    } else {
        echo "Database delete error: " . mysqli_error($conn);
    }


header('Location: ../views/audit_parameters.php');
exit;
?>