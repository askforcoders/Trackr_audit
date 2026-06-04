<?php
 include '../includes/check.php';

 include '../includes/functions.php';
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capture form data and sanitize input
    $keyIssuanceDate = sanitize_input($conn, $_POST['keyIssuanceDate']);
    $keyIssuanceTime = sanitize_input($conn, $_POST['keyIssuanceTime']);
    $keyName = sanitize_input($conn, $_POST['keyName']);
    $keyReason = sanitize_input($conn, $_POST['keyReason']);
    $keyIssuedTo = sanitize_input($conn, $_POST['keyIssuedTo']);
    $keyIssuer = sanitize_input($conn, $_POST['keyIssuer']);
    $keyHandlerSignature = sanitize_input($conn, $_POST['keyHandlerSignature']);
    // $keyIssuerSignature = sanitize_input($conn, $_POST['keyIssuerSignature']);
    $keyBag_Locked_or_sealed = sanitize_input($conn, $_POST['keyBag_Locked_or_sealed']);
    $s1 = sanitize_input($conn, $_POST['empcode1']);
    $s1_created_at = date('Y-m-d H:i:s');


    // Insert form data into the database
    $sql = "INSERT INTO key_issuance_records (key_issuance_date, key_issuance_time, key_name, reason, key_issued_to, key_issuer, keyHandlerSignature, keyIssuerSignature,keyBag_Locked_or_sealed,s1,s1_created_on,status,store_id) 
            VALUES ('$keyIssuanceDate', '$keyIssuanceTime', '$keyName', '$keyReason', '$keyIssuedTo', '$keyIssuer', '$keyHandlerSignature', '$s1','$keyBag_Locked_or_sealed','$s1','$s1_created_at','1','$current_store_id')";


echo $sql;
    // Execute query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    // mysqli_close($conn);
}



insertActionHistory($conn, "7", $s1, $s1_created_at, $current_store_id,"active", "add");

header("Location: ../views/key_movement.php");


    // ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}


?>
