<?php
include '../includes/check.php';
include '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $control_date = isset($_POST['fmcg_date']) ? intval($_POST['fmcg_date']) : null;
    $day_name = isset($_POST['day_name']) ? sanitize_input($conn, $_POST['day_name']) : null;
    $division_id = isset($_POST['edit_division']) ? sanitize_input($conn, $_POST['edit_division']) : null;
    $department_ids = $_POST['edit_department'];
    $permission = isset($_POST['permission']) ? intval($_POST['permission']) : 1;
    $current_datetime = date('Y-m-d H:i:s');

   

 

     
   // Get all department names for selected IDs
        // $department_names = [];

        // if (!empty($department_ids)) {
        //     $dept_ids_str = implode(",", array_map('intval',$department_ids));
        //     $deptQuery = "SELECT department_name FROM pi_department WHERE id IN ($dept_ids_str)";
        //     $deptRes = mysqli_query($conn, $deptQuery);
        //     while ($deptRow = mysqli_fetch_assoc($deptRes)) {
        //         $department_names[] = $deptRow['department_name'];
        //     }
        // }

      // JSON encode the department names array
        // $department_json = mysqli_real_escape_string($conn, json_encode($department_names));
          $department_ids_clean = array_map('intval', $department_ids);
    $department_json = mysqli_real_escape_string($conn, json_encode($department_ids_clean));



    if ($id > 0 && $control_date && $division_id && $department_ids && $day_name !== null) {
        $columnToUpdate = ($permission == 1) ? 'active_date_time' : 'inactive_date_time';
        $clearColumn = ($permission == 1) ? 'inactive_date_time' : 'active_date_time';

    // $division=fetch_data($conn,'fmcg_price_mismatch_division_department_controll_setting','id',$division_id);
    //  $division_name = $division['division_id'];
  

       

        // $sql = "UPDATE fmcg_price_mismatch_division_department_controll_setting 
        //         SET date_of_fmcg_price_controll_setting = ?, 
        //             day_name = ?, 
        //             division_id = ?, 
        //             department = ?, 
        //             permission = ?, 
        //             $columnToUpdate = ?, 
        //             $clearColumn = NULL 
        //         WHERE id = ?";

        // $stmt = $conn->prepare($sql);
        // if ($stmt) {
        //     $stmt->bind_param(
        //         'issssii',
        //         $control_date,
        //         $day_name,
        //         $division_id,
        //         $department_json,
        //         $permission,
        //         $current_datetime,
        //         $id
                 
        //     );


        $sql = "UPDATE fmcg_price_mismatch_division_department_controll_setting 
        SET date_of_fmcg_price_controll_setting = ?, 
            day_name = ?, 
            division_id = ?, 
            department = ?, 
            permission = ?, 
            $columnToUpdate = ?, 
            $clearColumn = NULL 
        WHERE id = ?";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param(
        'isssisi',
        $control_date,
        $day_name,
        $division_id,
        $department_json,
        $permission,
        $current_datetime,
        $id
    );

   

    
            if ($stmt->execute()) {
                $_SESSION['message'] = "Control Setting updated successfully!";
                header("Location: ../views/fmcg_price_mismatch_division_department_controll_setting.php?tab=menu2");
                exit();
            } else {
                echo "Execute failed: " . $stmt->error;
            }
        } else {
            echo "Prepare failed: " . $conn->error;
        }
    } else {
        echo "Invalid or missing form input.";
    }
}
?>
