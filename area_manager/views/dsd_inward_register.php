<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - DSD (Inward Register)</title>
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
            <h1 class="pageHeading h2">DSD Inward Register</h1>
        </div>























        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New DSD Inward</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified</a>
            </li>
        </ul>

        <div class="tab-content">

        <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------DSD MAin FORM-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->
       




        <div class="tab-pane container-fluid fade" id="menu4">

            <?php

$query="SELECT d.*, 
       s.store_name, 
       e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time, 
       p.pi_date, p.pi_number, p.total_pi_qty, p.s3_emp_code, p.s3_date_time, 
       p.s4_emp_code, p.s4_created_on, p.dsd_records_id
FROM dsd_inward_records d
LEFT JOIN stores s ON d.store_id = s.id
LEFT JOIN dsd_inward_records_extention e ON d.id = e.dsd_records_id
LEFT JOIN dsd_inward_records_pi_extention p ON e.id = p.grc_record_id
WHERE p.status = '4' 
ORDER BY p.id DESC, e.id DESC, d.id DESC;
";

$result = mysqli_query($conn, $query);


?><br>

            <table class="table table-sm" id="example">
        <thead >
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Physical Receiving Date</th>
                <th>Ginesis Gate Entry Date</th>
                <th>Ginesis Gate Entry Number</th>
                <th>LR Number</th>
                <th>PO No</th>
                <th>Invoice No</th>
                <th>Sender Detail</th>
                <th>Item Details</th>
                <th>Total Packets</th>
                <th>Total Qty</th>
                <th>DSD Packets Shortage</th>
                <th>DSD Quantity Shortage</th>
                <th>S1(Created By)</th>
                <th>GRC Number</th>
                <th>GRC Date</th>
                <th>Total Packets GRC</th>
                <th>Total Qty GRC</th>
                <th>S2(GRC)</th>
                <th>PI Date</th>
                <th>PI Number</th>
                <th>Total PI Qty</th>
                <th>S3(PI)</th>
                <th>S4</th>
                <th>GRC Status</th>
                            </th>
            </tr>
        </thead>


        <tfoot>
            <tr>
                <th>#</th>
                <th>Store Name</th>
                <th>Physical Receiving Date</th>
                <th>Ginesis Gate Entry Date</th>
                <th>Ginesis Gate Entry Number</th>
                <th>LR Number</th>
                <th>PO No</th>
                <th>Invoice No</th>
                <th>Sender Detail</th>
                <th>Item Details</th>
                <th>Total Packets</th>
                <th>Total Qty</th>
                <th>DSD Packets Shortage</th>
                <th>DSD Quantity Shortage</th>
                <th>S1(Created By)</th>
                <th>GRC Number</th>
                <th>GRC Date</th>
                <th>Total Packets GRC</th>
                <th>Total Qty GRC</th>
                <th>S2(GRC)</th>
                <th>PI Date</th>
                <th>PI Number</th>
                <th>Total PI Qty</th>
                <th>S3(PI)</th>
                <th>S4</th>
                <th>GRC Status</th>
                            </th>
            </tr>
        </tfoot>
        <tbody>
            <?php 
              $c=1;
              while ($row = mysqli_fetch_assoc($result)) {
                
                $id=$row['id'];
                
                $dsd_record_id=$row['dsd_records_id'];
                $document_packets=  $row['total_packets'];
                $document_qty= $row['total_qty_invoice'];


                $sqlx1="SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM  dsd_inward_records_extention WHERE dsd_records_id='$dsd_record_id'";

                $res1=mysqli_query($conn,$sqlx1);

                if(mysqli_num_rows($res1)>0){
                    $rowx1=mysqli_fetch_assoc($res1);
                    $tot_packets_already_grc_done=$rowx1['tot_packets_already_grc_done'];
                }
                else{
                    $tot_packets_already_grc_done=0;
                }

                

                $sqlx2="SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done  FROM dsd_inward_records_extention WHERE dsd_records_id='$dsd_record_id'";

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


?>
                <tr>
                    <td><?php echo $c++; ?></td>
                    <td><?php echo $row['store_name']; ?></td>
                    <td><?php echo $row['physical_receiving_date']; ?></td>
                    <td><?php echo $row['ginesis_gate_entry_date']; ?></td>
                    <td><?php echo $row['ginesis_gate_entry_number']; ?></td>
                    <td><?php echo $row['lr_number']; ?></td>
                    <td><?php echo $row['po_no']; ?></td>
                    <td><?php echo $row['invoice_no']; ?></td>
                    <td><?php echo $row['sender_detail']; ?></td>
                    <td><?php echo $row['item_details']; ?></td>
                    <td><?php echo $row['total_packets']; ?></td>
                    <td><?php echo $row['total_qty_invoice']; ?></td>
                    <?php
                    echo "<td>" . $row['total_packets']-$tot_packets_already_grc_done. "</td>";
                    echo "<td>" . $row['total_qty_invoice']-$tot_quantity_already_grc_done . "</td>";
                    ?>
                    <td><?php echo $row['s1']; ?></td>
                    <td><?php echo $row['grc_no']; ?></td>
                    <td><?php echo $row['grc_date']; ?></td>
                    <td><?php echo $row['total_packets_grc']; ?></td>
                    <td><?php echo $row['total_qty_grc']; ?></td>
                    
                    <td><?php echo $row['s2_emp_code']; ?></td>
                    <td><?php echo $row['pi_date']; ?></td>
                    <td><?php echo $row['pi_number']; ?></td>
                    <td><?php echo $row['total_pi_qty']; ?></td>
                    <td><?php echo $row['s3_emp_code']; ?></td>
                    <td><?php echo $row['s4_emp_code']; ?></td>
                 <?php   echo "<td>";
                    if ($modal_form_packets_max_val > 0 || $modal_form_quantity_max_val > 0) {
                    
                    echo "<span style='color: #CD5D67;'><b>Partial</b></span>";

                    } else {
  

                        echo "<span class='text-success'><b>Complete</b></span>";
                }
                echo "</td>";
                        ?>
                 </tr>
            <?php } ?>
        </tbody>
    </table>

              </div>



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