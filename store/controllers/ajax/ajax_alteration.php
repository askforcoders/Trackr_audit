<?php
include 'connection.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alteration_id = $_POST['alteration_id'];
    $delivery_date = $_POST['delivery_date'];

  
     $sql="UPDATE `alteration_records` SET `delivery_date` ='$delivery_date',`delivery_status` ='2' WHERE id='$alteration_id'";
     mysqli_query($conn,$sql);
    //  echo mysqli_error($conn);
    echo $sql;
}


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
