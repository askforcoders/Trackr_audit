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


    




    <script>
            document.addEventListener("DOMContentLoaded", function() {


                var buttonform = document.getElementById('submitBtn');
                buttonform.disabled = true;


                var btn_modal_pi_add = document.getElementById('btn_modal_pi_add');
                btn_modal_pi_add.disabled = true;


            });


            </script>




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


   <script>
    $(function () {
    let  today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize to ignore time
    var formattedToday = moment(today).format('YYYY-MM-DD');


    var minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


    // 🟢 Initialize physicalReceivingDate datetimepicker
    $('#physicalReceivingDate').datetimepicker({
        format: 'YYYY-MM-DD',
        icons: {
            time: 'fa fa-clock',
            date: 'fa fa-calendar',
            up: 'fa fa-arrow-up',
            down: 'fa fa-arrow-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-sun',
            clear: 'fa fa-trash',
            close: 'fa fa-times'
        },
        maxDate: today, // Restrict to today or earlier dates
        minDate: minDate 
    });


    // 🟢 Show warning if backdated data is entered in physicalReceivingDate
    $('#physicalReceivingDate').on('change.datetimepicker', function (e) {
        let selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

        if (selectedDate && selectedDate < today) {
            $("#dateWarning").text(
                "You are entering back-dated data. Be mindful that in the future you cannot enter back-dated data without admin approval."
            );
        } else {
            $('#dateWarning').text("");
        }
    });

    // 🟢 Initialize documentNo datetimepicker (optional)
    $('#documentNo').datetimepicker({
        format: 'YYYY-MM-DD',
        icons: {
            time: 'fa fa-clock',
            date: 'fa fa-calendar',
            up: 'fa fa-arrow-up',
            down: 'fa fa-arrow-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-sun',
            clear: 'fa fa-trash',
            close: 'fa fa-times'
        },
        maxDate: today // Restrict to today or earlier dates
    });

    // 🟢 Show warning for documentNo back-dated data
    $('#documentNo').on('change.datetimepicker', function (e) {
        var selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

        if (selectedDate && selectedDate < today) {
            $("#dateWarning_for_documentNo").text(
                "You are entering back-dated data. Be mindful that in the future you cannot enter back-dated data without admin approval."
            );
        } else {
            $('#dateWarning_for_documentNo').text("");
        }
    });
});

   </script>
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
                <a class="nav-link" data-toggle="tab" href="#menu1">GRC Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Unchecked Data </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified</a>
            </li>
        </ul>

        <div class="tab-content">









































































        <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------DSD MAin FORM-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->
            <div class="tab-pane container-fluid active" id="home">
                <br>

                
                <form id="add_dsd_inward_form" method="POST" action="../controllers/dsd_inward_add.php" autocomplete="off">

                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="physicalReceivingDate">Physical Receiving Date</label>

                            <div class="input-group date" id="physicalReceivingDate" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#physicalReceivingDate" id="physicalReceivingDate"
                                    name="physicalReceivingDate" required />
                                <div class="input-group-append" data-target="#physicalReceivingDate"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                            <small class="form-text text-danger" id="dateWarning"></small>


                        </div>

                        <!-- LR No. / POD No. -->
                        <div class="col-md-6">
                            <label for="lrNo">LR No. </label>
                            <input type="text" class="form-control" id="lrNo" name="lrNo" required>
                        </div>


                    </div>



                    <!-- Document No. -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="documentNo">Ginesis Gate Entry Date </label>
     
                            <!-- <input type="date" class="form-control" id="documentNo" oninput="disableMainForm();"name="ginesis_gate_entry_date" required> -->

                            <div class="input-group date" id="documentNo" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#ginesis_gate_entry_date" id="documentNo"
                                    name="ginesis_gate_entry_date" required />
                                <div class="input-group-append" data-target="#documentNo"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                                </div>
                                <!-- <small class="form-text text-danger" id="dateWarning_for_documentNo"></small> -->
                        </div>

                        <!-- Sender Detail -->
                        <div class="col-md-6">
                            <label for="senderDetail">Ginesis Gate Entry Number</label>
                            <input type="text" class="form-control" id="senderDetail" name="ginesis_gate_entry_number"
                                required>
                        </div>


                    </div>







                    <!-- Document No. oninput="disableMainForm();" -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="documentNo">PO No.</label>
                            <input type="text" class="form-control" id="PoNo" oninput="this.value = this.value.toUpperCase(); disableMainForm();" name="PoNo"
                             required>
                            <small id="documentFeedback" class=" mt-2"></small>
                        </div>

                        <!-- Sender Detail -->
                        <div class="col-md-6">
                            <label for="senderDetail">Sender Detail (Vendor Name)</label>
                            <input type="text" class="form-control" id="senderDetail" name="senderDetail" required>
                        </div>




                    </div>
















                    <!-- Document No. -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="senderDetail">Invoice Number</label>
                            <input type="text" class="form-control" id="senderDetail" name="invoiceNumber" required>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="alterationRemark">Item Details</label>
                                <select class="form-control" id="alterationRemark" name="itemDetails" required>
                                    <option value="">Select</option>
                                    <option value="FMCG">FMCG</option>
                                    <option value="Partner">Partner Brands</option>
                                    <option value="Inhouse">Inhouse</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <!-- Total Packets Count -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="packetsCount">Total Packets Count as per Invoice</label>
                            <input type="number" class="form-control" id="packetsCount" name="packetsCount" required>
                        </div>

                        <!-- Total Quantity -->
                        <div class="col-md-6">
                            <label for="totalQty">Total Quantity as per Invoice</label>
                            <input type="number" class="form-control" id="totalQty" name="totalQty" required>
                        </div>
                    </div>




                    
                    <div class="form-group row">
                        <div class="col-md-12">

                            <label>All the document checked by security guard?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="security_check" id="security_yes"
                                    value="1" required>
                                <label class="form-check-label" for="security_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="security_check" id="security_no"
                                    value="0">
                                <label class="form-check-label" for="security_no">No</label>
                            </div>
                        </div>
                    </div>

                    <div id="securityDetails" style="display: none;">
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="security_name">Security Name</label>
                                <input type="text" class="form-control" id="security_name" name="security_name"
                                    pattern="^[A-Za-z ]+$" title="Only letters and spaces are allowed"
                                    oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')">
                            </div>

                            <div class="col-md-6">
                                <label for="aadhaar_no">Security Aadhaar No (12 digits)</label>
                                <input type="text" class="form-control" id="aadhaar_no" name="aadhaar_no" maxlength="12"
                                    pattern="\d{12}" title="Aadhaar number must be exactly 12 digits"
                                    oninput="this.value = this.value.replace(/\D/g, '')">
                            </div>
                        </div>

                    </div>



                    <!-- Employee Code -->
                    <div class="form-group row"> 
                        <div class="col-md-12">
                            <label for="employeeCode">Employee Code</label>
                            <input type="password" class="form-control" id="empCode" oninput="disableMainForm();"
                                name="s1employeeCode" required>
                            <small class="mt-2" id="empCodeWarning"></small>
                        </div>
                    </div>
                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn"  class="btn btn-block"
                        style="background-color: #CD5D67; color:#fff;" disabled>Submit</button>
                </form>
            </div>

            <script>
            function check_employee_code(empCode,type_of_submit, callback) {
                $.ajax({
                    type: "GET", // HTTP method
                    // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
                    url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
                    data: {
                        employee_code: empCode, type: type_of_submit
                    }, // Data to send (as a key-value object)
                    cache: false, // Prevent caching
                    success: function(data) { // Callback for successful response
                        callback(null, data); // Pass data to the callback
                    },
                    error: function(xhr, status, error) { // Callback for errors
                        console.error("Error: " + error);
                        callback(error); // Pass error to the callback
                    }
                });
            }






$(document).ready(function () {
                    // Listen for radio changes
                    $('input[name="security_check"]').change(function () {
                        var securityCheck = $(this).val();
                        // alert()
                        if (securityCheck == 1) {
                            $('#securityDetails').slideDown();
                            // Make fields required
                            $('#security_name').attr('required', true);
                            $('#aadhaar_no')
                                .attr('required', true)
                                .attr('pattern', '\\d{12}') // ✅ Add Aadhaar pattern: exactly 12 digits
                                .attr('title', 'Aadhaar number must be exactly 12 digits');

                        } else {
                            $('#securityDetails').slideUp();
                            // Remove required attribute
                            $('#security_name').removeAttr('required');
                            $('#aadhaar_no')
                                .removeAttr('required')
                                .removeAttr('pattern')
                                .removeAttr('title');
                            alert("You can't proceed without security check by the guard.");
                        }

                        // Rerun main validation
                        disableMainForm();
                    });

                });






            function disableMainForm() {
                $("#documentFeedback").text("").removeClass("text-success text-danger");
                $("#submitBtn").prop("disabled", true); // Initially disable button

                // var poNo = $("#PoNo").val().toUpperCase();

                let poNo = $("#PoNo").val().toUpperCase();
                var empCode = $("#empCode").val();

                let x = 0,
                    y = 0;


                     var securityCheck = $('input[name="security_check"]:checked').val();
                    if (securityCheck == 0) {
                        $("#submitBtn").prop("disabled", true);
                        return;
                    }

                    
                // PO Number validation: PO followed by 6 numeric, a dash, 4 numeric, 1 alpha, and 2 numeric
                var poRegex = /^PO\d{6}-\d{4}[A-Z]\d{2}$/;
                if (poRegex.test(poNo)) {
                    $("#documentFeedback").text("Looks Fine!").addClass("text-success");
                    x = 1;
                } else {
                    $("#documentFeedback").text("Enter a valid PO Number || Format: PO000003-1024F32").addClass(
                        "text-danger");
                    x = 0;
                }

                // Employee code validation
                var feedbackElement = document.getElementById("empCodeWarning");
                feedbackElement.textContent = ""; // Reset warning text

                check_employee_code(empCode,'insert', function(err, data) {
                    if (err) {
                        console.error("Error occurred:", err);
                        y = 0;
                    } else {
                        if (data.trim() === "1") {
                            feedbackElement.textContent = "Employee code exists";
                            feedbackElement.style.color = "green";
                            y = 1;
                        } else {
                            feedbackElement.textContent = "Employee code is not valid";
                            feedbackElement.style.color = "red";
                            y = 0;
                        }
                    }

                    // Re-check button state after async validation
                    if (x + y === 2) {
                        $("#submitBtn").prop("disabled", false);
                    } else {
                        $("#submitBtn").prop("disabled", true);
                    }
                });
            }
            
            
            
            
              document.getElementById("add_dsd_inward_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        var userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
            
            </script>





























































































































<script>
    



</script>





















































        <!-- -----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------GRC PENDING-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->


            <div class="tab-pane container-fluid fade" id="menu1">
             




                <?php




    // $sql = "SELECT d.*, e.id AS grc_id,d.status AS d_status, e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time , CASE WHEN e.id IS NOT NULL THEN 1 ELSE 0 END AS grc_exists
    //     FROM dsd_inward_records d
    //     LEFT JOIN dsd_inward_records_extention e ON d.id = e.dsd_records_id
    //     WHERE d.status='1' OR d.status='2'  ORDER BY d.id DESC, e.id DESC";


    $sql = "SELECT d.*, e.id AS grc_id,d.status AS d_status, e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time,
    p.id AS pi_id, p.pi_date, p.pi_number, p.total_pi_qty, p.s3_emp_code, p.s3_date_time, p.status, p.id AS p_id,
    CASE WHEN e.id IS NOT NULL THEN 1 ELSE 0 END AS grc_exists
FROM dsd_inward_records d
LEFT JOIN dsd_inward_records_extention e ON d.id = e.dsd_records_id
LEFT JOIN dsd_inward_records_pi_extention p ON e.id = p.grc_record_id
WHERE (d.status = '1' OR d.status = '2' OR e.status='2') AND d.store_id='$current_store_id'
AND p.id IS NULL  -- Ensures that e.id is NOT available in dsd_inward_records_pi_extention
ORDER BY d.id DESC, e.id DESC, p.id DESC";

    $result = mysqli_query($conn, $sql);
    ?><br>



<div class="table-container">
      <!-- First Table -->
      <div class="table-wrapper" id="table1">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Physical Receiving Date</th>
                            <th>Ginisys Gate Entry Date</th>
                            <th>Ginisys Gate Entry Number</th>
                            <th>LR Number</th>
                            <th>PO</th>
                            <th>Invoice No.</th>
                            <th>Sender Details</th>
                            <th>Item Details</th>
                            <th>Total Packets</th>
                            <th>Total Quantity</th>
                            <th>DSD Packets Shortage</th>
                            <th>DSD Quantity Shortage</th>
                            <th>Security Name</th>
                                    <th>Security Adhaar NO</th>
                            <th>S1</th>
                             <th>Created On</th>
<th>Action</th>

                            <th>GRC Number</th>
                            <th>GRC Date</th>
                            <th>Total Packets GRC</th>
                            <th>Total Qty GRC</th>
                            <th>S2(GRC)</th>
 <th>Created On</th>
                            <th>Action</th>


 
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            if (mysqli_num_rows($result) > 0) {
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
$c++;
                    $dsd_record_id=$row['id'];
                // check if grc_record_id exists
                $grc_exists = $row['grc_exists'];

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



                    echo "<tr>";
                    echo "<td>" . $c . "</td>";

                    echo "<td>" . date('d-m-Y', strtotime($row['physical_receiving_date'])). "</td>";
             
                   
                   echo "<td>" .  date('d-m-Y', strtotime($row['ginesis_gate_entry_date'])) . "</td>";
                   echo "<td>" . $row['ginesis_gate_entry_number'] . "</td>";


                    echo "<td>" . $row['lr_number'] . "</td>";
                    echo "<td>" . $row['po_no'] . "</td>";


              
                    echo "<td>" . $row['invoice_no'] . "</td>";


                    echo "<td>" . $row['sender_detail'] . "</td>";
                    echo "<td>" . $row['item_details'] . "</td>";

                    echo "<td>" . $row['total_packets'] . "</td>";
                    echo "<td>" . $row['total_qty_invoice'] . "</td>";

                    echo "<td>" . $row['total_packets']-$tot_packets_already_grc_done. "</td>";
                    echo "<td>" . $row['total_qty_invoice']-$tot_quantity_already_grc_done . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . $row['security_name'] . "</td>";
                    echo "<td>" . $row['aadhar_no'] . "</td>";

                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";

                    echo "<td>" . dateForm($row['s1_date_time']) . "</td>";
                    if($row["d_status"]==1){
                    echo "<td><button class='btn btn-sm open-modal' style='background-color: #CD5D67; color:#fff;'  
                    data-id='" . $row['id'] . "' 
                    data-receiving-date='" . $row['physical_receiving_date'] . "' 
                    data-total-packets='" . $row['total_packets'] . "' 
                    data-total-qty='" . $row['total_qty_invoice'] . "'
                    data-modal-form-packets-max_val='" . $modal_form_packets_max_val . "' 
                    data-modal-form-quantity-max-val='" . $modal_form_quantity_max_val . "'
                    data-mod-po-no='" .$row['po_no'] . "'
                    >GRC</button></td>";
                    }else{
                        echo "<td class='text-danger'><b>Waiting for PI</b></td>";
                    }
                    echo "<td>".$row['grc_no']."</td>";
                    echo "<td>".$row['grc_date']."</td>";
                    echo "<td>".$row['total_packets_grc']."</td>";
                    echo "<td>".$row['total_qty_grc']."</td>";
                    echo "<td>".$row['s2_emp_code']."</td>";

                    if($row['d_status']==1){
                          echo "<td>-</td>";
                    }else{
  echo "<td>" . dateForm($row['s2_date_time']) . "</td>";
                    }

// echo "<td><button class='btn btn-secondary' data-toggle='modal' data-target='#piModal' data-grc-id='".$row['grc_id']."'>PI</button></td>";

if ($grc_exists) {
    echo "<td><button class='btn btn-secondary btn-sm' id='pi_id_button' data-toggle='modal' data-target='#piModal' data-grc-id='" . $row['grc_id'] . "' data-pi-form-grc-quantity-max-val='" . $row['total_qty_grc'] . "' data-pi-form-grc-date-min-val='" . $row['grc_date'] . "'>PI</button></td>";
} else {
    echo "<td><button class='btn btn-secondary btn-sm'  data-grc-id='" . $row['grc_id'] . "' disabled>PI</button></td>";
}



                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
        </div>      </div>

                <script>
                $(document).ready(function () {
                    let today = new Date();
today.setHours(0, 0, 0, 0); // Normalize to ignore time

   // Initialize grc_date datetimepicker
   $('#pi_date').datetimepicker({
        format: 'YYYY-MM-DD',
        icons: {
            time: 'fa fa-clock',
            date: 'fa fa-calendar',
            up: 'fa fa-arrow-up',
            down: 'fa fa-arrow-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-sun',
            clear: 'fa fa-trash',
            close: 'fa fa-times'
        },
        maxDate: today // Prevent selecting future dates
    });

    $('#piModal').on('shown.bs.modal', function (event) {
        var submitButton = document.getElementById('btn_modal_pi_add');
        submitButton.disabled = true;

        var button = $(event.relatedTarget);
        var recordId = button.data('grc-id');
        var max_grc_qty = button.data('pi-form-grc-quantity-max-val');
        var pi_min_date = button.data('pi-form-grc-date-min-val');

        console.log(recordId);
        $('#recordId').val(recordId);
        // Optionally, ensure that the input field has a max attribute
        $('#total_pi_qty').attr('max', max_grc_qty);

         // Set placeholder dynamically
         $('#total_pi_qty').attr('placeholder', `Max Qty ${max_grc_qty}`);
      

      // 🟢 Ensure receivingDate is valid before setting it as minDate
    //   if (pi_min_date) {
    //         $('#pi_date').datetimepicker('minDate', pi_min_date);
    //     } else {
    //         $('#pi_date').datetimepicker('minDate', false); // Reset if no date is provided
    //     }


    });
});

                </script>
            </div>



            <style>
            .modal-fullscreen {
                width: 100%;
                height: 100%;
                margin: 0;
                padding: 0;
            }

            .modal-fullscreen .modal-content {
                height: 100%;
                border-radius: 0;
            }

            .modal-fullscreen .modal-body {
                overflow-y: auto;
            }
            </style>
 








        <script>
        function disableUpdateModalForm(empCode) {
            console.log(empCode);
            var feedbackElement = document.getElementById('update_form_feedback');
            var submitButton = document.getElementById('grc_modal_button');

            // Call the check_employee_code function with a callback
            check_employee_code(empCode,'insert', function(err, data) {
                if (err) {
                    console.error("Error occurred:", err);

                } else {
                    console.log("Employee Code Validation Result:", data);

                    if (data.trim() === "1") {
                        feedbackElement.textContent = "Employee code exists";
                        feedbackElement.style.color = "green";
                        submitButton.disabled = false; // Enable the button
                    } else {
                        feedbackElement.textContent = "Employee code is not valid";
                        feedbackElement.style.color = "red";
                        submitButton.disabled = true; // Disable the button
                    }
                }
            });
        }
        </script>














    <!-- PI Modal -->
    <div class="modal fade" id="piModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add PI Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form action="../controllers/dsd_record_extension_add_pi.php" method="post" autocomplete="off">
                    <input type="hidden" id="recordId" name="dsd_grc_records_id">
                    <div class="form-group">
                        <label>PI Date</label>
                        <!-- <input type="date" class="form-control" name="pi_date" name="pi_date" required> -->

                        <div class="input-group date" id="pi_date_box" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#pi_date" id="pi_date"
                                    name="pi_date" required />
                                <div class="input-group-append" data-target="#pi_date"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>


                    </div>
                    <div class="form-group">
                    <label>PI Number</label>
                        <input type="text" class="form-control" name="pi_number" 
                               placeholder="Example: PI123456-1234A12" 
                               pattern="^PI\d{6}-\d{4}[A-Z]\d{2}$" oninput="this.value = this.value.toUpperCase()" required>
                        <small class="form-text text-danger">Format: PI123456-1234A12</small>
                    </div>
                    <div class="form-group">
                        <label>Total PI Quantity</label>
                        <input type="number" class="form-control" name="total_pi_qty" id="total_pi_qty" required>
                    </div>
                    <div class="form-group">
                        <label>Employee Code</label>
                 
                        <input type="password" class="form-control" id="empcodes2" name="s3_emp_code"
                                    oninput="disableUpdatePIModalForm(this.value);" required autocomplete="off">
                                <span id="update_PI_form_feedback"></span>


                    </div>
                    <button type="submit" id="btn_modal_pi_add" style="background-color: #CD5D67; color:#fff;"  class="btn btn-block">Update</button>

                    <!-- btn_modal_pi_add -->


                </form>
            </div>
        </div>
    </div>
</div>




<script>
        function disableUpdatePIModalForm(empCode) {
            console.log(empCode);
            var feedbackElement = document.getElementById('update_PI_form_feedback');
            var submitButton = document.getElementById('btn_modal_pi_add');

            // Call the check_employee_code function with a callback
            check_employee_code(empCode,'insert', function(err, data) {
                if (err) {
                    console.error("Error occurred:", err);

                } else {
                    console.log("Employee Code Validation Result:", data);

                    if (data.trim() === "1") {
                        feedbackElement.textContent = "Employee code exists";
                        feedbackElement.style.color = "green";
                        submitButton.disabled = false; // Enable the button
                    } else {
                        feedbackElement.textContent = "Employee code is not valid";
                        feedbackElement.style.color = "red";
                        submitButton.disabled = true; // Disable the button
                    }
                }
            });
        }
        </script>











































































































  <!-- ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------GRC Done PI Done Verification Pending-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->

        <div class="tab-pane container-fluid fade" id="menu3">
        <br>
        <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>



            <?php
$query = "SELECT d.*, e.id AS e_id,e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time, 
p.pi_date, p.pi_number, p.total_pi_qty, p.s3_emp_code, p.s3_date_time ,p.status,p.id AS p_id, p.dsd_records_id
FROM dsd_inward_records d
LEFT JOIN dsd_inward_records_extention e ON d.id = e.dsd_records_id
LEFT JOIN dsd_inward_records_pi_extention p ON e.id = p.grc_record_id
WHERE  p.status='3' AND d.store_id='$current_store_id'
ORDER BY d.id DESC, e.id DESC, p.id DESC";

$result = mysqli_query($conn, $query);


?>

<br>




<div class="table-container">
      <!-- Second Table -->
      <div class="table-wrapper" id="table2">
            <table class="table table-sm mb-5">
        <thead >
            <tr>
                <th>#</th>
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

                <th>Security Name</th>
                                    <th>Security Adhaar NO</th>
              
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
                <th>Created On</th>
                <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
            </tr>
        </thead>
        <tbody>
            <?php 
              $c=1;
              while ($row = mysqli_fetch_assoc($result)) {
                $main_id=$row['id'];
                $p_id=$row['p_id'];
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






               
$sqlUseditemQty = "SELECT 
    SUM(ext.total_packets_grc) AS tot_packets_already_grc_done,
    SUM(ext.total_qty_grc) AS tot_qty_grc_done,
    SUM(pi.total_pi_qty) AS tot_pi_qty_done
FROM 
    dsd_inward_records_extention AS ext
INNER JOIN 
    dsd_inward_records_pi_extention AS pi 
    ON ext.id = pi.grc_record_id
WHERE 
    ext.dsd_records_id = '$dsd_record_id'
    AND ext.status = '3'
    AND pi.status = '4'";

                                    $sqlUsedPkt_res1 = mysqli_query($conn, $sqlUseditemQty);

                                    if (mysqli_num_rows($sqlUsedPkt_res1) > 0) {
                                        $sqlUsedPkt_rowx1 = mysqli_fetch_assoc($sqlUsedPkt_res1);
                                        $tot_packets_used = $sqlUsedPkt_rowx1['tot_packets_already_grc_done'];
                                        $tot_qty_used = $sqlUsedPkt_rowx1['tot_qty_grc_done'];
                                    } else {
                                        $tot_packets_used = 0;
                                        $tot_qty_used = 0;
                                    }


                                    if (is_null($tot_packets_used)) {
                                        $tot_packets_used = 0;
                                    }

                                    if (is_null($tot_qty_used)) {
                                        $tot_qty_used = 0;
                                    }
                                    ?>

                <tr>
                    <td><?php echo $c++; ?></td>
                    <td><?php echo  date('d-m-Y', strtotime($row['physical_receiving_date'])); ?></td>
                    <td><?php echo  date('d-m-Y', strtotime($row['ginesis_gate_entry_date'])); ?></td>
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
                    
                    <!-- <td><?php echo $row['s1']; ?></td> -->
                 
                     <td><?php echo $row['security_name'];?></td>
                     <td><?php echo $row['aadhar_no'] ;?></td>
                         <td><?php echo fetch_employeename_via_employee_code($conn, $row['s1']);?></td>
                    <td><?php echo $row['grc_no']; ?></td>
                    <td><?php echo  date('d-m-Y', strtotime($row['grc_date'])); ?></td>
                    <td><?php echo $row['total_packets_grc']; ?></td>
                    <td><?php echo $row['total_qty_grc']; ?></td>


                    <!-- <td><?php echo $row['s2_emp_code']; ?></td> -->
                      <td> <?php echo fetch_employeename_via_employee_code($conn, $row['s2_emp_code']);?></td>
                    <td><?php echo  date('d-m-Y', strtotime($row['pi_date'])); ?></td>
                    <td><?php echo $row['pi_number']; ?></td>
                    <td><?php echo $row['total_pi_qty']; ?></td>
                    <!-- <td><?php echo $row['s3_emp_code']; ?></td> -->
                     <td> <?= fetch_employeename_via_employee_code($conn, $row['s3_emp_code'])?></td>
                    <td><?php echo dateForm($row['s3_date_time']); ?></td>
                   <td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='<?php echo $p_id;?>'>
                
        

                <?php
                                            echo "<span class='btn edit-btn' 
                            data-id='{$main_id}'
                            data-e_id='{$row['e_id']}'
                            data-p_id='{$p_id}'
                            data-ginesis_gate_entry_date='{$row['ginesis_gate_entry_date']}'
                            data-ginesis_gate_entry_number='{$row['ginesis_gate_entry_number']}'
                            data-lr_number='{$row['lr_number']}'
                            data-po_no='{$row['po_no']}'
                            data-invoice_no='{$row['invoice_no']}'
                            data-sender_detail='{$row['sender_detail']}'
                            data-item_details='{$row['item_details']}'
                            data-total_packets='{$row['total_packets']}'
                            data-total_qty_invoice='{$row['total_qty_invoice']}'
                            data-security_name='{$row['security_name']}'
                            data-aadhaar_no='{$row['aadhar_no']}'
                            data-grc_no='{$row['grc_no']}'
                            data-grc_date='{$row['grc_date']}'
                            data-total_packets_grc='{$row['total_packets_grc']}'
                            data-total_qty_grc='{$row['total_qty_grc']}'
                            data-total_used_packets_grc='{$tot_packets_used}'
                            data-total_used_qty_grc='{$tot_qty_used}'
                            data-pi_date='{$row['pi_date']}'
                            data-pi_number='{$row['pi_number']}'
                            data-total_pi_qty='{$row['total_pi_qty']}'
                            data-toggle='modal' data-target='#editModal'>
                            <img height='15px' src='../img/pen.png'/>
                            </span>";

                                            ?>
                
                
                
                
                
                
                </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
              </div> 
    <br>


    <script>
           $(document).ready(function () {
                        $(".edit-btn").click(function () {
                            $("#edit_id").val($(this).data("id"));
                            $("#edit_extention_id").val($(this).data("e_id"));
                            $("#edit_pi_extention_id").val($(this).data("p_id"));
                            // $("#edit_physicalReceivingDate").val($(this).data("physical_receiving_date"));
                            $("#edit_lrNo").val($(this).data("lr_number"));
                            $("#edit_documentNo").val($(this).data("ginesis_gate_entry_date"));
                            $("#edit_ginesis_gate_entry_number").val($(this).data("ginesis_gate_entry_number"));
                            $("#edit_PoNo").val($(this).data("po_no"));
                            $("#edit_senderDetail").val($(this).data("sender_detail"));
                            $("#edit_invoiceNumber").val($(this).data("invoice_no"));
                            $("#edit_alterationRemark").val($(this).data("item_details"));
                            $("#edit_packetsCount").val($(this).data("total_packets"));

                            $("#edit_used_packetsCount").val($(this).data("total_used_packets_grc"));
                            $("#edit_used_totalQty").val($(this).data("total_used_qty_grc"));


                            $("#edit_totalQty").val($(this).data("total_qty_invoice"));
                            $("#edit_security_name").val($(this).data("security_name"));
                            $("#edit_aadhaar_no").val($(this).data("aadhaar_no"));
                            // console.log($(this).data("aadhaar_no"));
                            $("#edit_grc_no").val($(this).data("grc_no"));
                            $("#edit_grc_date").val($(this).data("grc_date"));
                            $("#edit_total_packets_grc").val($(this).data("total_packets_grc"));
                            $("#edit_total_qty_grc").val($(this).data("total_qty_grc"));
                            $("#edit_pi_date").val($(this).data("pi_date"));
                            $("#edit_pi_number").val($(this).data("pi_number"));
                            $("#edit_total_pi_qty").val($(this).data("total_pi_qty"));

                        });
             


        let today = new Date();
        today.setHours(0, 0, 0, 0); // Normalize to ignore time

        // Initialize grc_date datetimepicker
        $('#edit_grc_date').datetimepicker({
            format: 'YYYY-MM-DD',
            icons: {
                time: 'fa fa-clock',
                date: 'fa fa-calendar',
                up: 'fa fa-arrow-up',
                down: 'fa fa-arrow-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-sun',
                clear: 'fa fa-trash',
                close: 'fa fa-times'
            },
            maxDate: today // Prevent selecting future dates
        });


        $('#edit_pi_date').datetimepicker({
            format: 'YYYY-MM-DD',
            icons: {
                time: 'fa fa-clock',
                date: 'fa fa-calendar',
                up: 'fa fa-arrow-up',
                down: 'fa fa-arrow-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-sun',
                clear: 'fa fa-trash',
                close: 'fa fa-times'
            },
            maxDate: today
            // maxDate: moment() // Prevent future date
        });

 

        // Initialize grc_date datetimepicker
        $('#edit_documentNo').datetimepicker({
            format: 'YYYY-MM-DD',
            icons: {
                time: 'fa fa-clock',
                date: 'fa fa-calendar',
                up: 'fa fa-arrow-up',
                down: 'fa fa-arrow-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-sun',
                clear: 'fa fa-trash',
                close: 'fa fa-times'
            },
            maxDate: today // Prevent selecting future dates
        });


        // Run validation when any relevant field changes
        $('#edit_packetsCount, #edit_totalQty, #edit_total_packets_grc, #edit_total_qty_grc, #edit_total_pi_qty').on('input', function () {
            validateEditModalInputs();
        });


         });
        function validateEditModalInputs() {
            // Get current input values
            let packetsMax = parseInt($('#edit_packetsCount').val()) || 0;
            let qtyMax = parseInt($('#edit_totalQty').val()) || 0;
            let totalPacketsGrc = parseInt($('#edit_total_packets_grc').val()) || 0;
            let totalQtyGrc = parseInt($('#edit_total_qty_grc').val()) || 0;
            let totalPiQty = parseInt($('#edit_total_pi_qty').val()) || 0;


            let packetsUsed = parseInt($('#edit_used_packetsCount').val()) || 0;
            let qtyUsed = parseInt($('#edit_used_totalQty').val()) || 0;


            let eligiblePacketMax = packetsMax - packetsUsed;
            let eligibleQtyMax = qtyMax - qtyUsed;


      

            $('#edit_total_packets_grc')
                .attr('max', eligiblePacketMax)
                .attr('placeholder', 'Max: ' + eligiblePacketMax);

            $('#edit_total_qty_grc')
                .attr('max', eligibleQtyMax)
                .attr('placeholder', 'Max: ' + eligibleQtyMax);

            $('#edit_total_pi_qty')
                .attr('max', totalQtyGrc)
                .attr('placeholder', 'Max: ' + totalQtyGrc);

            // Reset validation
            $('.form-control').removeClass('is-invalid');

            let isValid = true;

            // Validate total_packets_grc
            if (totalPacketsGrc <= 0 || totalPacketsGrc > eligiblePacketMax) {
                $('#edit_total_packets_grc').addClass('is-invalid');
                isValid = false;
            }

            // Validate total_qty_grc
            if (totalQtyGrc <= 0 || totalQtyGrc > eligibleQtyMax) {
                $('#edit_total_qty_grc').addClass('is-invalid');
                isValid = false;
            }

            // Validate total_pi_qty (must be <= total_qty_grc)
            if (totalPiQty <= 0 || totalPiQty > totalQtyGrc) {
                $('#edit_total_pi_qty').addClass('is-invalid');
                isValid = false;
            }

            // Enable/Disable Submit
            $('#disableEditBeforeVerificationBtn').prop('disabled', !isValid);
        }

        // On modal open - first-time init
        $('#editModal').on('show.bs.modal', function () {
            validateEditModalInputs(); // Initial check
        });
 



         function disableEditBeforeVerificationForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('edit_form_feedback_verificaton');
                    const submitButton = document.getElementById('disableEditBeforeVerificationBtn');

                    // Call the check_employee_code function with a callback
                    check_employee_code(empCode, 'edit', function (err, data) {
                        if (err) {
                            console.error("Error occurred:", err);

                        } else {
                            console.log("Employee Code Validation Result:", data);

                            if (data.trim() === "1") {
                                feedbackElement.textContent = "Employee code exists";
                                feedbackElement.style.color = "green";
                                submitButton.disabled = false; // Enable the button
                            } else {
                                feedbackElement.textContent = "Employee code is not valid";
                                feedbackElement.style.color = "red";
                                submitButton.disabled = true; // Disable the button
                            }
                        }
                    });
                }

                </script>


                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit DSD Inward Register</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <form id="editForm" action="../controllers/dsd_inward_update.php" method="POST"
                                    autocomplete="">
                                    <input type="hidden" name="id" id="edit_id">
                                    <input type="hidden" name="extention_id" id="edit_extention_id">
                                    <input type="hidden" name="pi_extention_id" id="edit_pi_extention_id">

                                    <div class="form-group row">
                                       
                                        <div class="col-md-3">
                                            <label for="edit_documentNo">Ginesis Gate Entry Date </label>
                                            <!-- <input type="date" class="form-control" id="documentNo" oninput="disableMainForm();"name="ginesis_gate_entry_date" required> -->

                                            <div class="input-group date" id="edit_document_no"
                                                data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#ginesis_gate_entry_date" id="edit_documentNo"
                                                    name="ginesis_gate_entry_date" required />
                                                <div class="input-group-append" data-target="#edit_documentNo"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                            <!-- <small class="form-text text-danger" id="dateWarning_for_documentNo"></small> -->
                                        </div>



                                        <!-- LR No. / POD No. -->
                                        <div class="col-md-3">
                                            <label for="lrNo">LR No. </label>
                                            <input type="text" class="form-control" id="edit_lrNo" name="lrNo" required>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="alterationRemark">Item Details</label>
                                                <select class="form-control" id="edit_alterationRemark"
                                                    name="itemDetails" required>
                                                    <option value="">Select</option>
                                                    <option value="FMCG">FMCG</option>
                                                    <option value="Partner">Partner Brands</option>
                                                    <option value="Inhouse">Inhouse</option>
                                                </select>
                                            </div>
                                        </div>




                                        <!-- Sender Detail -->
                                        <div class="col-md-3">
                                            <label for="senderDetail">Ginesis Gate Entry Number</label>
                                            <input type="text" class="form-control" id="edit_ginesis_gate_entry_number"
                                                name="ginesis_gate_entry_number" required>
                                        </div>
                                    </div>

                                    <!-- Document No. oninput="disableMainForm();" -->
                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label for="documentNo">PO No.</label>
                                            <input type="text" class="form-control" id="edit_PoNo"
                                                pattern="^PO\d{6}-\d{4}[A-Z]\d{2}$"
                                                oninput="this.value = this.value.toUpperCase(); disableMainForm();"
                                                name="PoNo" required>
                                            <small class="text-danger">Enter a valid PO Number || Format:
                                                PO000003-1024F32</small>
                                        </div>
                                        <!-- Sender Detail -->
                                        <div class="col-md-3">
                                            <label for="senderDetail">Sender Detail (Vendor Name)</label>
                                            <input type="text" class="form-control" id="edit_senderDetail"
                                                name="senderDetail" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="senderDetail">Invoice Number</label>
                                            <input type="text" class="form-control" id="edit_invoiceNumber"
                                                name="invoiceNumber" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="security_name">Security Name</label>
                                            <input type="text" class="form-control" id="edit_security_name"
                                                name="security_name" pattern="^[A-Za-z ]+$"
                                                title="Only letters and spaces are allowed"
                                                oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')">
                                        </div>

                                    </div>

                                    <!-- Total Packets Count -->
                                    <div class="form-group row">
                                        <div class="col-md-4">
                                            <label for="packetsCount">Total Packets Count as per Invoice</label>
                                            <input type="number" class="form-control" id="edit_packetsCount"
                                                name="packetsCount" required>
                                        </div>

                                        <!-- Total Quantity -->
                                        <div class="col-md-4">
                                            <label for="totalQty">Total Quantity as per Invoice</label>
                                            <input type="number" class="form-control" id="edit_totalQty" name="totalQty"
                                                required>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="aadhaar_no">Security Aadhaar No (12 digits)</label>
                                            <input type="text" class="form-control" id="edit_aadhaar_no"
                                                name="aadhaar_no" maxlength="12" pattern="\d{12}"
                                                title="Aadhaar number must be exactly 12 digits"
                                                oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>

                                        <div class="col-md-3">
                                            <!-- <label for="used_packetsCount">Used Total Packets Count as per Document</label> -->
                                            <input type="hidden" class="form-control" id="edit_used_packetsCount"
                                                name="used_packetsCount" required>
                                        </div>

                                        <!-- Total Quantity -->



                                        <div class="col-md-3">
                                            <!-- <label for="used_totalQty">Used Total Quantity as per Document</label> -->
                                            <input type="hidden" class="form-control" id="edit_used_totalQty"
                                                name="used_totalQty" accesskey="" required>
                                        </div>
                                    </div>

                                    <hr>
                                    <!-- grc -->
                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label for="grc_no">GRC Number</label>
                                            <input type="text" class="form-control"
                                                placeholder="Example GRC123456-1234A12" id="edit_grc_no" name="grc_no"
                                                pattern="^GRC\d{5,6}-\d{4}[A-Z]\d{2}$"
                                                oninput="this.value = this.value.toUpperCase()" required>
                                            <small class="text-danger"> Format : GRC123456-1234A12</small>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="grc_date">GRC Date</label>
                                            <!-- <input type="date" class="form-control" id="grc_date"   name="grc_date" required> -->
                                            <div class="input-group date" id="edit_grc_date_no"
                                                data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#edit_grc_date" id="edit_grc_date" name="grc_date"
                                                    required />

                                                <div class="input-group-append" data-target="#edit_grc_date"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="total_packets_grc">Total Packets</label>
                                            <input type="number" class="form-control" id="edit_total_packets_grc"
                                                name="total_packets_grc" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="total_qty_grc">Total Quantity</label>
                                            <input type="number" class="form-control" id="edit_total_qty_grc"
                                                name="total_qty_grc" required>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label>PI Date</label>
                                            <!-- <input type="date" class="form-control" name="pi_date" name="pi_date" required> -->
                                            <div class="input-group date" id="pi_date_no" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#edit_pi_date" id="edit_pi_date" name="pi_date"
                                                    required />
                                                <div class="input-group-append" data-target="#edit_pi_date"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label>PI Number</label>
                                            <input type="text" class="form-control" name="pi_number" id="edit_pi_number"
                                                placeholder="Example: PI123456-1234A12"
                                                pattern="^PI\d{6}-\d{4}[A-Z]\d{2}$"
                                                oninput="this.value = this.value.toUpperCase()" required>
                                            <small class="form-text text-danger">Format: PI123456-1234A12</small>
                                        </div>

                                        <div class="col-md-3">
                                            <label>Total PI Quantity</label>
                                            <input type="number" class="form-control" name="total_pi_qty"
                                                id="edit_total_pi_qty" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="edited_by">Edited By</label>
                                            <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">-->
                                            <input type="password" id="edited_by"
                                                oninput="disableEditBeforeVerificationForm(this.value);"
                                                name="edited_by" class="form-control" placeholder="Enter Employee Code"
                                                autocomplete="off" required>
                                            <span id="edit_form_feedback_verificaton"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-12 btn-block">
                                            <button type="submit" id="disableEditBeforeVerificationBtn"
                                                class="btn btn-block"
                                                style="background-color: #CD5D67; color:#fff;">Proceed</button>
                                        </div>

                                    </div>

                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



    
    <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="confirmationModalLabel">Check Data</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group row">
                                <label for="inoutLabele" class="col-md-4 col-form-label">Final Checking Done By</label>
                                <div class="col-md-7"> 
                                    <input type="password" id="inputText" class="form-control"
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                            </div>  
                        </div>
                            

<hr>



                             <h5>Selected Rows:</h5> 
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Physical Receiving Date</th>
                <th>Ginesis Gate Entry Date</th>
                <th>Ginesis Gate Entry Number</th>
                <th>LR Number</th>
                <th>PO No</th>
                <th>Invoice No</th>
                <th>Sender Detail</th>
                <th>Item Details</th>
                                        <th>S1</th>
                                        <th>S2</th>
                                        <th>S3</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;" id="proceedButton">Proceed</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>



          

        <script>
    function disableCheckerForm(empCode) {
    console.log(empCode);
    var feedbackElement = document.getElementById('checker_form_feedback');
    var submitButton = document.getElementById('proceedButton');

    // Call the check_employee_code function with a callback
    check_employee_code(empCode,'verify', function (err, data) {
        if (err) {
            console.error("Error occurred:", err);
          
        } else {
            console.log("Employee Code Validation Result:", data);

            if (data.trim() === "1") {
                feedbackElement.textContent = "Employee code exists";
                feedbackElement.style.color = "green";
                submitButton.disabled = false; // Enable the button
            } else {
                feedbackElement.textContent = "Employee code is not valid";
                feedbackElement.style.color = "red";
                submitButton.disabled = true; // Disable the button
            }
        }
    });
}

            var selectedRows = []; // To hold selected rows data
            document.getElementById("toggleCheckboxes").addEventListener("click", function() {
                var checkboxColumns = document.querySelectorAll(".checkbox-column");
                checkboxColumns.forEach((column) => {
                    column.style.display = column.style.display === "none" ? "" : "none";
                });

                document.getElementById("submitChecked").style.display =
                    checkboxColumns[0].style.display === "" ? "inline-block" : "none";
            });

          document.getElementById("submitChecked").addEventListener("click", function () {
    selectedRows.length = 0; // Clear previous selections
    let total_packets = 0; // Initialize total packets count

    document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
        var row = checkbox.closest("tr");
        var rowData = {
            id: checkbox.value,
            a: row.cells[1].innerText,
            b: row.cells[2].innerText, 
            c: row.cells[3].innerText,
            d: row.cells[4].innerText,
            e: row.cells[5].innerText,
            f: row.cells[6].innerText,
            g: row.cells[7].innerText,
            h: row.cells[8].innerText,
            s1: row.cells[15].innerText,
            s2: row.cells[20].innerText,
            s3: row.cells[24].innerText,

            //  s1: row.cells[13].innerText,
            // s2: row.cells[18].innerText,
            // s3: row.cells[22].innerText,
        };

        total_packets += parseInt(rowData.b) || 0; 

        selectedRows.push(rowData);
    });

    if (selectedRows.length === 0) {
        alert("Please select at least one row.");
        return;
    }


    var modalTableBody = document.querySelector("#selectedRowsTable tbody");
    modalTableBody.innerHTML = "";

    selectedRows.forEach((row, index) => {
        var newRow = `<tr data-id="${row.id}">
            <td>${index + 1}</td>
            <td>${row.a}</td>
            <td>${row.b}</td>
            <td>${row.c}</td>
            <td>${row.d}</td>
            <td>${row.e}</td>
            <td>${row.f}</td>
            <td>${row.g}</td>
            <td>${row.h}</td>
            <td>${row.s1}</td>
            <td>${row.s2}</td>
            <td>${row.s3}</td>
        </tr>`;

        modalTableBody.insertAdjacentHTML("beforeend", newRow);
    });

    $("#confirmationModal").modal("show");

    // Handle real-time matching
    var inputText = document.getElementById("inputText");
    inputText.addEventListener("input", function () {
        var text = inputText.value.trim().toLowerCase();
        modalTableBody.querySelectorAll("tr").forEach((row) => {
            var s1 = row.cells[9]?.innerText.toLowerCase();
            var s2 = row.cells[10]?.innerText.toLowerCase();
            var s3 = row.cells[11]?.innerText.toLowerCase();
            if (s1.includes(text) || s2.includes(text) || s3.includes(text)) {
                row.style.backgroundColor = "red";
            } else {
                row.style.backgroundColor = "";
            }
        });
    });
});




            document.getElementById("proceedButton").addEventListener("click", function() {
                var inputText = document.getElementById("inputText").value.trim().toLowerCase();
                var idsToProceed = [];
// alert(inputText);
                document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                    var s1 = row.cells[9].innerText.toLowerCase();
                    var s2 = row.cells[10].innerText.toLowerCase();
                    var s3 = row.cells[11].innerText.toLowerCase();
                    if (!(s1.includes(inputText) || s2.includes(inputText) || s3.includes(inputText))) {
                        idsToProceed.push(row.getAttribute("data-id"));
                    }
                });

                if (idsToProceed.length === 0) {
                    alert("No rows to proceed.");
                    return;
                }

                // Redirect to PHP page with allowed IDs and text data
                var form = document.createElement("form");
                form.method = "POST";
                form.action = "../controllers/check_verify_data_for_dsd_inward_register.php";

                // Include allowed IDs
                var idsInput = document.createElement("input");
                idsInput.type = "hidden";
                idsInput.name = "allowed_ids";
                idsInput.value = JSON.stringify(idsToProceed);
                form.appendChild(idsInput);

                // Include entered text
                var textInput = document.createElement("input");
                textInput.type = "hidden";
                textInput.name = "entered_text";
                textInput.value = document.getElementById("inputText").value.trim();
                form.appendChild(textInput);

                document.body.appendChild(form);
                form.submit();
            });
            </script>

            <!--  check box Select-All Functionality -->
            <script>
            document.getElementById("selectAllCheckbox").addEventListener("change", function() {
                var isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });


</script>
































































        <!-- main tab -->

        </div>





        <div class="tab-pane container-fluid fade" id="menu4">

            <?php
$query = "SELECT d.*, e.grc_no, e.grc_date, e.total_packets_grc, e.total_qty_grc, e.s2_emp_code, e.s2_date_time, 
p.pi_date, p.pi_number, p.total_pi_qty, p.s3_emp_code, p.s3_date_time ,p.s4_emp_code, p.s4_created_on,p.dsd_records_id
FROM dsd_inward_records d
LEFT JOIN dsd_inward_records_extention e ON d.id = e.dsd_records_id
LEFT JOIN dsd_inward_records_pi_extention p ON e.id = p.grc_record_id
WHERE p.status='4' AND d.store_id='$current_store_id'
ORDER BY  p.id DESC, e.id DESC,d.id DESC";

$result = mysqli_query($conn, $query);


?><br>

            <table class="table table-sm" id="example">
        <thead >
            <tr>
                <th>#</th>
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
                <th>Security Name</th>
                <th>Security Adhaar NO</th>
                <th>S1(Created By)</th>
                     <th>Created On(S1)</th>
                <th>GRC Number</th>
                <th>GRC Date</th>
                <th>Total Packets GRC</th>
                <th>Total Qty GRC</th>
                <th>S2(GRC)</th>
                 <th>Created On(S2)</th>
                <th>PI Date</th>
                <th>PI Number</th>
                <th>Total PI Qty</th>
                <th>S3(PI)</th>
                  <th>Created On(S3)</th>
                <th>S4</th>
                  <th>Created On(S4)</th>
                <th>GRC Status</th>
                            </th>
            </tr>
        </thead>


        <tfoot>
            <tr>
                <th>#</th>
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
                <th>Security Name</th>
                                    <th>Security Adhaar NO</th>
                <th>S1(Created By)</th>
                <th>Created On(S1)</th>
                <th>GRC Number</th>
                <th>GRC Date</th>
                <th>Total Packets GRC</th>
                <th>Total Qty GRC</th>
                <th>S2(GRC)</th>
                 <th>Created On(S2)</th>
                <th>PI Date</th>
                <th>PI Number</th>
                <th>Total PI Qty</th>
                <th>S3(PI)</th>
                  <th>Created On(S3)</th>
                <th>S4</th>
                  <th>Created On(S4)</th>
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

                    echo "<td>".$row['security_name']."</td>";
                      echo "<td>".$row['aadhar_no']."</td>";
                    ?>
                     <td><?php echo fetch_employeename_via_employee_code($conn, $row['s1']);?></td>
                      <!-- <td><?php echo $row['security_name'];?></td>
                     <td><?php echo $row['aadhar_no'] ;?></td> -->
                     <td><?php echo dateForm($row['s1_date_time']); ?></td>
                    <td><?php echo $row['grc_no']; ?></td>
                    <td><?php echo $row['grc_date']; ?></td>
                    <td><?php echo $row['total_packets_grc']; ?></td>
                    <td><?php echo $row['total_qty_grc']; ?></td>
                    
                    <!-- <td><?php echo $row['s2_emp_code']; ?></td> -->
                     <td><?php echo fetch_employeename_via_employee_code($conn, $row['s2_emp_code']);?></td>
                    <td><?php echo dateForm($row['s2_date_time']); ?></td>
                    <td><?php echo $row['pi_date']; ?></td>
                    <td><?php echo $row['pi_number']; ?></td>
                    <td><?php echo $row['total_pi_qty']; ?></td>
                    <!-- <td><?php echo $row['s3_emp_code']; ?></td> -->
                     <td><?php echo fetch_employeename_via_employee_code($conn, $row['s3_emp_code']);?></td>
                      <td><?php echo dateForm($row['s3_date_time']); ?></td>
                    <!-- <td><?php echo $row['s4_emp_code']; ?></td> -->
                        <td><?php echo fetch_employeename_via_employee_code($conn, $row['s4_emp_code']);?></td>
                               <td><?php echo dateForm($row['s4_created_on']); ?></td>
                 <?php   echo "<td>";
                    if ($modal_form_packets_max_val > 0 || $modal_form_quantity_max_val > 0) {
                        echo "<button class='btn btn-sm open-modal' style='background-color: #CD5D67; color:#fff;'  
                    data-id='" . $row['id'] . "' 
                    data-receiving-date='" . $row['physical_receiving_date'] . "' 
                    data-total-packets='" . $row['total_packets'] . "' 
                    data-total-qty='" . $row['total_qty_invoice'] . "'
                    data-modal-form-packets-max_val='" . $modal_form_packets_max_val . "' 
                    data-modal-form-quantity-max-val='" . $modal_form_quantity_max_val . "'
                    data-mod-po-no='" .$row['po_no'] . "'
                    >Partial</button>";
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



              


            <!-- Modal -->
            <div class="modal fade" id="grcModal" tabindex="-1" role="dialog" aria-labelledby="grcModalLabel"
                aria-hidden="true">
                <div class="modal-dialog  modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="grcModalLabel">Update GRC Details For Po No. <span
                                    id="mod_po_no"></span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">



                            <form id="grcForm" action="../controllers/dsd_record_extension_add.php" method="POST"
                                autocomplete="off">
                                <input type="hidden" id="dsd_records_id" name="dsd_records_id">
                                <div class="form-group row">


                                <label for="grc_no" class="col-md-2">GRC Number</label>
<div class="col-md-4">
    <input type="text" class="form-control"
           placeholder="Example GRC123456-1234A12" 
           id="grc_no" 
           name="grc_no"
           pattern="^GRC\d{5,6}-\d{4}[A-Z]\d{2}$" 
           oninput="this.value = this.value.toUpperCase()" required>
           <small class="text-danger">  Format : GRC123456-1234A12</small>
</div>




                                    <label for="grc_date" class="col-md-2">GRC Date</label>
                                    <div class="col-md-4">
                                        
                                    <!-- <input type="date" class="form-control" id="grc_date"   name="grc_date" required> -->

                            <div class="input-group date" id="grc_date" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#grc_date" id="grc_date"
                                    name="grc_date" required />
                                <div class="input-group-append" data-target="#grc_date"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>

                                    </div>

                                </div>


                                <div class="form-group row">

                                    <label for="total_packets_grc" class="col-md-2">Total Packets</label>
                                    <div class="col-md-4"> <input type="number" class="form-control"
                                            id="total_packets_grc" name="total_packets_grc" required>
                                    </div>


                                    <label for="total_qty_grc" class="col-md-2">Total Quantity</label>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control" id="total_qty_grc"
                                            name="total_qty_grc" required>
                                    </div>
                                </div>
                              

                        <div class="form-group row">

                            <label for="employee_code" class="col-md-2">Employee Code</label>
                            <div class="col-md-4">

                                <input type="password" class="form-control" id="empcodes2" name="employee_code"
                                    oninput="disableUpdateModalForm(this.value);" required>
                                <span id="update_form_feedback"></span>
                            </div>
                        </div>



                        <button type="submit" id="grc_modal_button" style="background-color: #CD5D67; color:#fff;"
                            class="btn btn-block" disabled>Submit</button>
                        </form>
                    </div>


                </div>
            </div>
        </div>
   


        
    </main>








    <?php include '../includes/footer.php';?>
</body>

<script>
// PENDING DIV  SCRIPT START


function check_employee_code(empCode,type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
         url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        data: {
            employee_code: empCode, type: type_of_submit
        }, // Data to send (as a key-value object)
        cache: false, // Prevent caching
        success: function(data) { // Callback for successful response
            callback(null, data); // Pass data to the callback
        },
        error: function(xhr, status, error) { // Callback for errors
            console.error("Error: " + error);
            callback(error); // Pass error to the callback
        }
    });
}


$(document).ready(function () {
let today = new Date();
today.setHours(0, 0, 0, 0); // Normalize to ignore time

   // Initialize grc_date datetimepicker
   $('#grc_date').datetimepicker({
        format: 'YYYY-MM-DD',
        icons: {
            time: 'fa fa-clock',
            date: 'fa fa-calendar',
            up: 'fa fa-arrow-up',
            down: 'fa fa-arrow-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-sun',
            clear: 'fa fa-trash',
            close: 'fa fa-times'
        },
        maxDate: today // Prevent selecting future dates
    });

// Open modal and populate fields
$(".open-modal").click(function() {
    var id = $(this).data("id");
    var receivingDate = $(this).data("receiving-date");
    var totalPackets = $(this).data("total-packets");
    var totalQty = $(this).data("total-qty");
    var modalformpacketsmaxval = $(this).data("modal-form-packets-max_val");
    var modalformquantitymaxval = $(this).data("modal-form-quantity-max-val");
    var mod_po_no = $(this).data("mod-po-no");
    $("#mod_po_no").html(mod_po_no);


    console.log("ID:", id);
    console.log("Physical Receiving Date:", receivingDate);
    console.log("Total Packets:", totalPackets);
    console.log("Total Quantity:", totalQty);
    console.log("Total Packets Max:", modalformpacketsmaxval);
    console.log("Total Quantity Max:", modalformquantitymaxval);

    $("#dsd_records_id").val(id);
    
        // 🟢 Set maxDate to today
        $('#grc_date').datetimepicker('maxDate', today);

        
    $("#total_packets_grc").attr("min", 1);
    $("#total_packets_grc").attr("max", modalformpacketsmaxval);
    $("#total_packets_grc").attr("placeholder", "Maximum allowed Packets " + modalformpacketsmaxval);


    $("#total_qty_grc").attr("min", 1);
    $("#total_qty_grc").attr("max", modalformquantitymaxval);
    $("#total_qty_grc").attr("placeholder", "Maximum Allowed Quantity " + modalformquantitymaxval);


    $("#grcModal").modal("show");
});

});

// PENDING DIV  SCRIPT END






          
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