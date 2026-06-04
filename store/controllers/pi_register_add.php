<?php
 include '../includes/check.php';

 include '../includes/functions.php';

 if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pi_date = $_POST['pi_date'];
    $division = $_POST['division'];
    $section = $_POST['section'];
    $department = $_POST['department'];
    $fascia_number = $_POST['fascia_number'];
    $barcodes = isset($_POST['barcodes']) ? $_POST['barcodes'] : []; // Expecting barcodes as an array
    $s1_emp_code = $_POST['emp_code'];
    $dttime=date("Y-m-d H:i:s");


if(count($barcodes)>0){
    // Insert form data into the `pi_records` table
    $query = "INSERT INTO pi_records (store_id, pi_date, division_id, section_id, department_id, fascia_number, s1_emp_code, created_at) 
              VALUES ('$current_store_id','$pi_date', $division, $section, $department, '$fascia_number','$s1_emp_code','$dttime')";

            //   echo $query;

    if (mysqli_query($conn, $query)) {
        $record_id = mysqli_insert_id($conn); // Get the last inserted record ID

        // Insert each barcode into the `pi_barcodes` table
        foreach ($barcodes as $barcode) {
            $barcode = mysqli_real_escape_string($conn, $barcode); // Escape input
            if($barcode!="")
            {
                $barcode_query = "INSERT INTO  pi_records_barcodes (record_id, barcode) VALUES ($record_id, '$barcode')";
                mysqli_query($conn, $barcode_query);
            }
           
        }

        echo "Data successfully added!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
 }
// Close the database connection
// mysqli_close($conn);

insertActionHistory($conn, "15", $s1_emp_code, $dttime, $current_store_id,"active", "add");
header("Location: ../views/pi_register.php");

// ✅ Close DB connection after all actions
if (isset($conn)) {
    $conn->close();
}
?>
