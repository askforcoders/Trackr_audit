<?php
include 'connection.php';
function singleRowFromTable($conn, $sql, $col_required){

	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
    return $row[$col_required];
  }
  else{
   return "N.A.";
  }



}




if (isset($_GET['grc_records_id'])) {
    $grc_records_id = intval($_GET['grc_records_id']);

    $original_date=singleRowFromTable($conn, "SELECT * FROM grc_records WHERE id=' $grc_records_id'", "physical_receiving_date");






$c=0;
$total_packets_grc=0;
$total_qty_grc=0;
    $sql = "SELECT * FROM grc_records_extention WHERE grc_records_id = $grc_records_id ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
$c++;

       
            $grc_date=$row['grc_date'];
            
            // Convert to timestamps
            $original_timestamp = strtotime($original_date);
            $grc_timestamp = strtotime($grc_date);
            
            // Calculate the difference in seconds
            $seconds_difference = abs($grc_timestamp - $original_timestamp);
            
            // Convert seconds to days
            $days_difference = $seconds_difference / (60 * 60 * 24);




$total_packets_grc+=$row['total_packets_grc'];
$total_qty_grc+=$row['total_qty_grc'];
            echo "<tr>";
            echo "<td>" . $c . "</td>";
            echo "<td>" . $row['grc_no'] . "</td>";
            echo "<td>" . date('d-m-Y', strtotime($row['grc_date'])) . "</td>";
            echo "<td>" . $row['total_packets_grc'] . "</td>";
            echo "<td>" . $row['total_qty_grc'] . "</td>";
            echo "<td>".$days_difference." Days</td>";
            echo "<td>" . $row['rt_no'] . "</td>";
            echo "<td>" . date('d-m-Y', strtotime($row['rt_date'])) . "</td>";
            echo "<td>" . $row['rt_remark'] . "</td>";
            echo "<td>" . $row['s2_emp_code'] . "</td>";
            echo "</tr>";
        }

        echo "<tr>";
        echo "<td colspan='3'><strong>Total Packets & Qty</strong></td>";
        echo "<td><strong>" . $total_packets_grc . "</strong></td>";
        echo "<td><strong>".$total_qty_grc."</strong></td>";
        echo "<td colspan='5'></td>";
        echo "</tr>";

    } else {
        echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
    }
} else {
    echo "<tr><td colspan='10' class='text-center'>Invalid request</td></tr>";
}

mysqli_close($conn);

?>