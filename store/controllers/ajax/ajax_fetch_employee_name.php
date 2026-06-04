
<?php
include 'connection.php';
if (isset($_POST['employee_code'])) {
    $emp_code = $_POST['employee_code'];
    $stmt = $conn->prepare("SELECT name FROM employee_code WHERE employee_code = ?");
    $stmt->bind_param("s", $emp_code);
    $stmt->execute();
    $stmt->bind_result($emp_name);
    $stmt->fetch();

    echo $emp_name ? $emp_name : "not in master";

    $stmt->close();
    $conn->close();
}
?>



