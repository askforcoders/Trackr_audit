
<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_code'])) {
    $employeeCode = $conn->real_escape_string($_GET['employee_code']);

    // Check if the employee code exists in the database and is active (status = 1)
    $sql = mysqli_query($conn,"SELECT * FROM employee_code WHERE employee_code = '$employeeCode' AND status = 1");
 if(mysqli_num_rows($sql)==0){
        echo 0;
    }
else{
    echo 1;
}

}


if (isset($conn)) {
    mysqli_close($conn);
}


?>