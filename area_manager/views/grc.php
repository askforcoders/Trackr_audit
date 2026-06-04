<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - GRC (Inward Register)</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>


    <style>
    .chart-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

 /* Remove arrows in Chrome, Safari, Edge, Opera */
 input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Remove arrows in Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }




        
    /* Container to hold each table */
.table-container {
    position: relative;
    margin-bottom: 50px; /* Space between tables */
}

/* Table wrapper: Scrollable tbody */
.table-wrapper {
    max-height: 700px; /* Fixed height for the entire table container */
    height: 500px; /* Ensures a fixed height */
    overflow-y: auto; /* Enable vertical scrolling */
    overflow-x: auto; /* Enable horizontal scrolling */
    position: relative;
    /* background: white; */
    border: 1px solid #ddd;
    border-radius: 10px; /* Add rounded corners */
}

/* Ensure table takes full width */
.table-wrapper table {
    width: 100%;
    border-collapse: collapse;
}

/* Fixed table header */
.table-wrapper thead {
    position: sticky;
    /* top: 0;
    background: white;
    z-index: 10; */
}

/* Fixed bottom scrollbar */
.fixed-scrollbar {
    position: relative;
    width: 100%;
    height: 150px; /* Height of scrollbar */
    background: #f1f1f1;
    overflow-x: auto;
    overflow-y: hidden;
}

/* Scrollbar content that syncs with the table */
.scrollbar-content {
    width: 200%; /* Adjust width based on table content */
    height: 100%;
}

/* Custom scrollbar styles */
.fixed-scrollbar::-webkit-scrollbar {
    /* height: 25px; */
}

.fixed-scrollbar::-webkit-scrollbar-track {
    background: #ddd;
}

.fixed-scrollbar::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 5px;
}

.fixed-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #555;
}





      tfoot 
  {
    display: table-header-group;
  }
  tfoot input
  {
    width:100%;
    /* background: #868E85; */
    border: none;
    border: 1px solid #868E85;
    padding: 0px 5px;
  }
  table #example tr td{
    padding: 9px;
    font-weight: bold;
  }
  
  /* thead{
    background: #2A4747;
  } */

  thead tr td{
    text-align: center;
  }
</style>
   
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">GRC Register</h1>
        </div>











        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">GRC</a>
            </li>
        
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                

  </div>
  <div class="tab-pane container-fluid fade" id="menu3">

  <?php
$sql="SELECT t.*, 
       g.*, 
       s.store_name, 
       t.id AS grc_id, 
       g.id AS grc_extention_id, 
       DATEDIFF(t.physical_receiving_date, g.grc_date) AS days_difference 
FROM grc_records t
LEFT JOIN stores s ON t.store_id = s.id
LEFT JOIN grc_records_extention g ON t.id = g.grc_records_id 
WHERE g.status = '3' 
ORDER BY g.id DESC";
$result = mysqli_query($conn, $sql);

?><br>

<!-- <div class="table-container"> -->
      <!-- First Table -->
      <!-- <div class="table-wrapper" id="table3"> -->
  <table class="table table-bordered table-striped table-sm" id="example">
        <thead>
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Physical Receiving Date</th>
                <th>Vehicle Number</th>
                            <th>Seal No.</th>
                            <th>Transporter Name</th>
                            <th>LR Number</th>
                            <th>Sender Detail</th>
                            <th>Document No</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC Packet Shortage</th>
                            <th>GRC Quantity Difference</th>
                            <th>S1(Created By)</th>  
                            <th>GRC Number</th>
                            <th>GRC Date</th>
                                    <th>Total Packets</th>
                                    <th>Total Qty</th>
                                    <th>GRC TAT</th>
                                    <th>RT Number</th>
                                    <th>RT Date</th>
                                    <th>RT Remark</th>
                            <th>Returned By(S2)</th>
                            <th>Varified By(S3)</th>
                            <th>GRC Details</th>
                            </th>
            </tr>
        </thead>

        <tfoot>
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Physical Receiving Date</th>
                <th>Vehicle Number</th>
                            <th>Seal No.</th>
                            <th>Transporter Name</th>
                            <th>LR Number</th>
                            <th>Sender Detail</th>
                            <th>Document No</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC Packet Shortage</th>
                            <th>GRC Quantity Difference</th>
                            <th>S1(Created By)</th>  
                            <th>GRC Number</th>
                            <th>GRC Date</th>
                                    <th>Total Packets</th>
                                    <th>Total Qty</th>
                                    <th>GRC TAT</th>
                                    <th>RT Number</th>
                                    <th>RT Date</th>
                                    <th>RT Remark</th>
                            <th>Returned By(S2)</th>
                            <th>Varified By(S3)</th>
                            <th>GRC Details</th>
                            </th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                // Output data for each row
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
              
                
                    $grc_record_id=$row['grc_id'];


                    $document_packets=  $row['total_packets'];
                    $document_qty= $row['total_qty_invoice'];


                    $sqlx1="SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                    $res1=mysqli_query($conn,$sqlx1);

                    if(mysqli_num_rows($res1)>0){
                        $rowx1=mysqli_fetch_assoc($res1);
                        $tot_packets_already_grc_done=$rowx1['tot_packets_already_grc_done'];
                    }
                    else{
                        $tot_packets_already_grc_done=0;
                    }

                    
                   

                    $sqlx2="SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done  FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                    $res2=mysqli_query($conn,$sqlx2);

                    if(mysqli_num_rows($res2)>0){
                        $rowx2=mysqli_fetch_assoc($res2);
                        $tot_quantity_already_grc_done=$rowx2['tot_quantity_already_grc_done'];
                    }
                    else{
                        $tot_quantity_already_grc_done=0;
                    }









                   

                   $modal_form_packets_max_val=$document_packets-$tot_packets_already_grc_done;
                   $modal_form_quantity_max_val=$document_qty-$tot_quantity_already_grc_done;


                //    echo $tot_packets_already_grc_done."-----------".$tot_quantity_already_grc_done."<br>";
                //    echo $document_packets."-----------".$document_qty."<br>";
                //    echo $modal_form_packets_max_val."-----------".$modal_form_quantity_max_val."<br>";

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . $row['store_name'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['physical_receiving_date'])) . "</td>";
                    echo "<td>" . $row['vehicle_no'] . "</td>";
                    echo "<td>" . $row['seal_no'] . "</td>";
                    echo "<td>" . $row['transporter_name'] . "</td>";
                    echo "<td>" . $row['lr_number'] . "</td>";
                    echo "<td>" . $row['sender_detail'] . "</td>";
                    echo "<td>" . $row['document_no'] . "</td>";
                    echo "<td>" . $row['total_packets'] . "</td>";
                    echo "<td>" . $row['total_qty_invoice'] . "</td>";

                    echo "<td>" . $row['total_packets']-$tot_packets_already_grc_done. "</td>";
                    echo "<td>" . $row['total_qty_invoice']-$tot_quantity_already_grc_done . "</td>";

                    echo "<td>" . $row['s1'] . "</td>";
                    if($row['grc_date']=='0000-00-00' ){
                        $grc_date="";
                    }else{
                        $grc_date=date('d-m-Y', strtotime($row['grc_date']));
                    }


                    if($row['rt_date']=='0000-00-00'){
                        $rt_date="";
                    }else{
                        $rt_date=date('d-m-Y', strtotime($row['rt_date']));
                    }


if(empty($row['days_difference'])){
    $day_diff=$row['days_difference']." Days";
}else{
    $day_diff="";
}

                    echo "<td>" .$row['grc_no']    . "</td>";
                    echo "<td>" .$grc_date   . "</td>";
                    echo "<td>" . $row['total_packets_grc']  . "</td>";
                    echo "<td>" . $row['total_qty_grc']  . "</td>";
                    echo "<td>".$day_diff."</td>";
                    echo "<td>" . $row['rt_no']  . "</td>";
                    echo "<td>" .$rt_date   . "</td>";
                    echo "<td>" .$row['rt_remark']   . "</td>";
                    echo "<td>" .$row['s2_emp_code']   . "</td>";
                    echo "<td>" . $row['s3_emp_code'] . "</td>";

                    echo "<td>";
if ($modal_form_packets_max_val > 0 || $modal_form_quantity_max_val > 0) {
    echo "<span style='color: #CD5D67;'><b>Partial</b></span>";
} else {
  

        echo "<span class='text-success'>Complete</span>";
}
echo "</td>";

                    echo "</tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='23' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
<!-- 
    </div>

</div> -->

  </div>

</div>


            </main>








<?php include '../includes/footer.php';?>
        </body>


    
<script>
         
 $('#example tfoot th').each( function () 
    {
      var title = $(this).text();
      $(this).html( '<input type="text" class="" placeholder="Search" />' );
    } );
    // DataTable
    var table = $('#example').DataTable
    (
    {
      dom: 'Bfrtip',
      lengthMenu: [
      [ 25, 50, -1 ],
      ['25 rows', '50 rows', 'Show all' ]
      ],
      //[ -1 ],
      //['Showing all' ]
      //],
      buttons: 
      [
        'pageLength'
      ]
    }
    );
    // Apply the search
    table.columns().every( function () 
    {
      var that = this;

      $( 'input', this.footer() ).on( 'keyup change', function () 
      {
        if ( that.search() !== this.value ) 
        {
          that
          .search( this.value )
          .draw();
        }
      } );
    } );


            </script>



  







</html>





















































































































































































            <!-- main tab wrapper -->
        </div>




















    </main>


    <?php
include '../includes/footer.php';
?>