<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Outward GRT</title>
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

    input[type="text"],
    input[type="date"],
    input[type="number"],
    select {
        padding: 10px;
        /* width: 300px; Fixed width for consistency */
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        height: 45px;
        /* Fixed height to ensure consistent size */
        box-sizing: border-box;
        /* Ensures padding doesn't affect size */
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


    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Outward GRT Register</h1>
        </div>



        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ GRT Outward Register Creation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Pending (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Verified</a>
            </li>
        </ul>

        <div class="tab-content">




























            <div class="tab-pane container-fluid active" id="home">
                <br>

                <form method="POST" action="../controllers/grt_outward_add.php" id="add_grt_outward_form" autocomplete="off">


                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Physical Sending Date</label>

                                <!-- <input type="date" class="form-control" id="PSDate" name="sending_date"
                                    max="<?php echo date("Y-m-d")?>" required /> -->


                <div class="input-group date" id="PSDate" data-target-input="nearest">
                <input type="text" class="form-control datetimepicker-input" data-target="#PSDate" id="PSDate"
                name="sending_date" autocomplete="off" required/>
                <div class="input-group-append" data-target="#PSDate" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
                </div>


                                <small id="dateWarning" style="color: red; display: none;">
                                    You are entering back-dated data. In the future, you can’t enter back date without
                                    admin approval.
                                </small>
                            </div>
                        </div>



                        <script>


$(function () {
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
    const formattedToday = moment(today).format('YYYY-MM-DD');

    const minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


    // Initialize the datetime picker with max date as today
    $('#PSDate').datetimepicker({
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

    // Add event listener for date changes
    $('#PSDate').on('change.datetimepicker', function (e) {
      const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

      if (selectedDate && selectedDate < today) {
        $('#dateWarning').show(); // Show the warning
      } else {
        $('#dateWarning').hide(); // Hide the warning
      }
    });
  });

                        </script>







                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Reason for GRT</label>
                                <select class="form-control" name="reason_grt" required>
                                    <option value="">Select Reason</option>
                                    <option value="Return to WH">Return to WH</option>
                                    <option value="Return to Vendor">Return to Vendor</option>
                                    <option value="Inter Store Transfer">Inter Store Transfer</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">

                            <div class="form-group">
                                <label>GRT Location Name</label>
                                <input type="text" class="form-control" name="location_name" required>
                            </div>
                        </div>
                    </div>







                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Transfer Documents Number</label>
                                <input type="text" class="form-control" name="transfer_doc_number"
                                    id="transfer_doc_number" oninput="disableMainForm();" required>
                                    <small class="text-muted">Format : GT00114-1224-A27</small>
                                <div id="documentFeedback"></div>
                                
                                                   <script>
document.getElementById("transfer_doc_number").addEventListener("input", function() {
    this.value = this.value.toUpperCase();
});
</script>


                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Transfer Document Date</label>
                                <!-- <input type="text" class="form-control" name="transfer_doc_date" id="transfer_doc_date" required> -->

                                <div class="input-group date" id="transfer_doc_date" data-target-input="nearest">
                <input type="text" class="form-control datetimepicker-input" data-target="#transfer_doc_date" id="transfer_doc_date"
                name="transfer_doc_date" autocomplete="off" required/>
                <div class="input-group-append" data-target="#transfer_doc_date" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
                </div>


                            </div>
                            <script>
                                  $(function () {
   
    // Initialize the datetime picker with max date as today
    $('#transfer_doc_date').datetimepicker({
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
    });
});
                            </script>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>e-Waybill No.</label>
                                <input type="text" class="form-control" name="ewaybill_no" required>
                            </div>
                        </div>

                    </div>






<hr>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sent by</label>
                                <select class="form-control" name="sent_by" required>
                                    <option value="">Select</option>
                                    <option value="Vehicle">Vehicle</option>
                                    <option value="Courier">Courier</option>
                                    <option value="By Hand">By Hand</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vehicle Number/Courier Name/Person Name</label>
                                <input type="text" class="form-control" name="sender_details" required>
                            </div>

                        </div>



                    </div>







                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Packets</label>
                                <input type="number" class="form-control" name="total_packets" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Qty</label>
                                <input type="number" class="form-control" name="total_qty" required>
                            </div>
                        </div>

                    </div>



<div class="row">

                        <div class="col-md-6">
                    <div class="form-group">
                        <label>Any Specific Remark</label>
                        <textarea class="form-control" name="remark"></textarea>
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="form-group">
                        <label>Employee Code(S1)</label>
                        <input type="password" class="form-control" oninput="disableMainForm();" name="employee_name"
                            id="employee_code" required autocomplete="off"> 
                        <small id="empCodeWarning"></small>
                    </div></div></div>

                    <button type="submit" class="btn btn-block" id="submitBtn"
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



            function disableMainForm() {
                $("#documentFeedback").text("").removeClass("text-success text-danger");
                $("#submitBtn").prop("disabled", true);

                const documentNo = $("#transfer_doc_number").val();
                const empCode = $("#employee_code").val();

                let x = 0,
                    y = 0;

 // const docRegex = // /^[A-Za-z]{4}\d{2}-\d{2}-\d{6}$|^[A-Za-z]{2}\d{5}-\d{4}-[A-Za-z]\d{2}$|^[A-Za-z]{3}\d{5}-\d{4}[A-Za-z]{3}$/;



 // const docRegex =/^[A-Za-z]{4}\d{2}-\d{2}-\d{6}$|^[A-Za-z]{2}\d{5}-\d{4}-[A-Za-z]\d{2}$|^[A-Za-z]{3}\d{5}-\d{4}[A-Za-z]{3}$|^GR\d{6}[A-Za-z]\d{2}$/;

// const docRegex =/^[A-Za-z]{4}\d{2}-\d{2}-\d{6}$|^[A-Za-z]{2}\d{5}-\d{4}-[A-Za-z]\d{2}$|^[A-Za-z]{3}\d{5}-\d{4}[A-Za-z]{3}$|^GR\d{6}[A-Za-z]\d{2}$/;

// const docRegex =/^[A-Za-z]{4}\d{2}-\d{2}-\d{6}$|^[A-Za-z]{2}\d{5}-\d{4}-[A-Za-z]\d{2}$|^[A-Za-z]{3}\d{5}-\d{4}[A-Za-z]{3}$|^GR\d{6}-\d{4}[A-Za-z]\d{2}$/;


const docRegex =/^[A-Za-z]{4}\d{2}-\d{2}-\d{6}$|^[A-Za-z]{2}\d{5}-\d{4}-[A-Za-z]\d{2}$|^[A-Za-z]{3}\d{5}-\d{4}[A-Za-z]{3}$|^GR\d{6}-\d{4}[A-Za-z]\d{2}$|^[A-Z]{2}\d{6}-\d{5}[A-Z]{1}\d{2}$/;



                if (docRegex.test(documentNo)) {
                    $("#documentFeedback").text("Looks Fine!").addClass("text-success");
                    x = 1;
                } else {
                    $("#documentFeedback").text("Enter Valid Document No.").addClass("text-danger");
                    x = 0;
                }

                const feedbackElement = document.getElementById("empCodeWarning");
                feedbackElement.textContent = "";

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
                    if (x + y === 2) {
                        $("#submitBtn").prop("disabled", false);
                    } else {
                        $("#submitBtn").prop("disabled", true);
                    }
                });
            }












            document.getElementById("add_grt_outward_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });



            </script>
















































































































<div class="tab-pane container-fluid fade" id="menu1">
                <br>

                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>



                <?php $sql = "SELECT * FROM grt_records WHERE store_id='$current_store_id' AND `status`='1' ORDER BY s1_date_time DESC";
$result = mysqli_query($conn, $sql);

?>


<table class="table table-sm ">
        <thead >
            <tr>
                <th>#</th>
                <th>Sending Date</th>
                <th>Reason for GRT</th>
                <th>Location Name</th>
                <th>Transfer Doc Number</th>
                <th>Transfer Doc Date</th>
                <th>e-Waybill No</th>
                <th>Sent By</th>
                <th>Sender Details</th>
                <th>Total Packets</th>
                <th>Total Qty</th>
                <th>Remark</th>
                <th>Created By(S1)</th>
                <th>Created On(S1)</th>
                <th>Edit</th>
                <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;

                    $id=$row["id"];
                    echo "<tr>
                            <td>{$c}</td>
                            <td>".date('d-m-Y', strtotime($row['sending_date']))."</td>
                            <td>{$row['reason_grt']}</td>
                            <td>{$row['location_name']}</td>
                            <td>{$row['transfer_doc_number']}</td>
                            <td>".date('d-m-Y', strtotime($row['transfer_doc_date']))."</td>
                            <td>{$row['ewaybill_no']}</td>
                            <td>{$row['sent_by']}</td>
                            <td>{$row['sender_details']}</td>
                            <td>{$row['total_packets']}</td>
                            <td>{$row['total_qty']}</td>
                            <td>{$row['remark']}</td>
                           <td>".fetch_employeename_via_employee_code($conn, $row['s1_employee_name'])."</td>
                          

<td>".dateForm($row['s1_date_time'])."</td>
                           <td>
  <img src='../img/edit.png' width='20px' class='edit-btn'
      data-id='{$row['id']}'
      data-sending_date='{$row['sending_date']}'
      data-reason_grt='{$row['reason_grt']}'
      data-location_name='{$row['location_name']}'
      data-transfer_doc_number='{$row['transfer_doc_number']}'
      data-transfer_doc_date='{$row['transfer_doc_date']}'
      data-ewaybill_no='{$row['ewaybill_no']}'
      data-sent_by='{$row['sent_by']}'
      data-sender_details='{$row['sender_details']}'
      data-total_packets='{$row['total_packets']}'
      data-total_qty='{$row['total_qty']}'
      data-remark='{$row['remark']}'
      data-s1='{$row['s1_employee_name']}'
      data-toggle='modal' data-target='#editModal'>
</td>

                        <td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>                   
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>





    <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update TrackR - GRT Register</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../controllers/grt_outward_edit.php" method="POST" autocomplete="off">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="s1" id="edit_s1">
                    
                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Reason GRT</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="reason_grt" id="edit_reason_grt">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Location Name</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="location_name" id="edit_location_name">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Transfer Doc Number</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="transfer_doc_number" id="edit_transfer_doc_number">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Transfer Doc Date</label>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="transfer_doc_date" id="edit_transfer_doc_date">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Ewaybill No</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="ewaybill_no" id="edit_ewaybill_no">
                        </div>
                    </div>



                    <div class="form-group row">
    <label class="col-md-4 col-form-label">Sent By</label>
    <div class="col-md-8">
        <input type="text" class="form-control" name="sent_by" id="edit_sent_by">
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label">Sender Details</label>
    <div class="col-md-8">
        <input type="text" class="form-control" name="sender_details" id="edit_sender_details">
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label">Total Packets</label>
    <div class="col-md-8">
        <input type="number" class="form-control" name="total_packets" id="edit_total_packets">
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label">Total Quantity</label>
    <div class="col-md-8">
        <input type="number" class="form-control" name="total_qty" id="edit_total_qty">
    </div>
</div>

<div class="form-group row">
    <label class="col-md-4 col-form-label">Remark</label>
    <div class="col-md-8">
        <textarea class="form-control" name="remark" id="edit_remark"></textarea>
    </div>
</div>




                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Edited By</label>
                        <div class="col-md-8">
                            <input type="password" class="form-control" name="edited_by" id="edit_edited_by" onkeyup="disableEditForm(this.value)" required>
                            <span id="edit_form_feedback"></span>
                            
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-4"></div>
                        <div class="col-md-8">
                        <button type="submit" id="editFormSubmit" style="background-color: #CD5D67; color:#fff;" class="btn btn-success btn-block" disabled>Update Record</button>
                        </div>
                    </div>


                    <div class="modal-footer">
                       

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<script>

$(document).ready(function () {
    $(".edit-btn").click(function () {
        $("#edit_id").val($(this).data("id"));
        $("#edit_s1").val($(this).data("s1"));
        $("#edit_reason_grt").val($(this).data("reason_grt"));
        $("#edit_location_name").val($(this).data("location_name"));
        $("#edit_transfer_doc_number").val($(this).data("transfer_doc_number"));
        $("#edit_transfer_doc_date").val($(this).data("transfer_doc_date"));
        $("#edit_ewaybill_no").val($(this).data("ewaybill_no"));
        $("#edit_sent_by").val($(this).data("sent_by"));
        $("#edit_sender_details").val($(this).data("sender_details"));
        $("#edit_total_packets").val($(this).data("total_packets"));
        $("#edit_total_qty").val($(this).data("total_qty"));
        $("#edit_remark").val($(this).data("remark"));

        // Reset Edited By field and disable submit button initially
        $("#edit_edited_by").val("");
        $("#editFormSubmit").prop("disabled", true);
    });

});
   


    
function disableEditForm(empCode) {
    // alert(empCode);
    console.log(empCode);
    const feedbackElement = document.getElementById('edit_form_feedback');
    const submitButton = document.getElementById('editFormSubmit');


    var s1 = $("#edit_s1").val();

    if (empCode === s1) {

                feedbackElement.textContent = "Employee Code cannot be the same as S1!";
                feedbackElement.style.color = "red";
                submitButton.disabled = true; // Disable the button
            return;
        } else {
        



    // Call the check_employee_code function with a callback
    check_employee_code(empCode,'edit', function (err, data) {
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
}



</script>




</div>


<div class="tab-pane container-fluid fade" id="menu2">
    <br> 
    <?php $sql = "SELECT * FROM grt_records WHERE store_id='$current_store_id' AND `status`='2' ORDER BY s2_created_on DESC";
$result = mysqli_query($conn, $sql);

?>

<table class="table table-sm table-bordered table-responsive table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Sending Date</th>
                <th>Reason for GRT</th>
                <th>Location Name</th>
                <th>Transfer Doc Number</th>
                <th>Transfer Doc Date</th>
                <th>e-Waybill No</th>
                <th>Sent By</th>
                <th>Sender Details</th>
                <th>Total Packets</th>
                <th>Total Qty</th>
                <th>Remark</th>
                <th>Created By(S1)</th>
                <th>S2</th>
                <th>Created On(S1)</th>
                            <th>Created On(S2)</th>

            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;

                    $id=$row["id"];
                    echo "<tr>
                            <td>{$c}</td>
                            <td>".date('d-m-Y', strtotime($row['sending_date']))."</td>
                            <td>{$row['reason_grt']}</td>
                            <td>{$row['location_name']}</td>
                            <td>{$row['transfer_doc_number']}</td>
                            <td>".date('d-m-Y', strtotime($row['transfer_doc_date']))."</td>
                            <td>{$row['ewaybill_no']}</td>
                            <td>{$row['sent_by']}</td>
                            <td>{$row['sender_details']}</td>
                            <td>{$row['total_packets']}</td>
                            <td>{$row['total_qty']}</td>
                            <td>{$row['remark']}</td>
                            
                            <td>".fetch_employeename_via_employee_code($conn, $row['s1_employee_name'])."</td>
                         
                            <td>".fetch_employeename_via_employee_code($conn, $row['s2_emp_code'])."</td>   
                            
                            <td>".dateForm($row['s1_date_time'])."</td>
                            <td>".dateForm($row['s2_created_on'])."</td>
                        </tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='14' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>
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



                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                            <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>GRT Entry</th>
                                        <th>GRT Reason</th>
                                        <th>Location Name</th>
                                        <th>Transf. Doc NO.</th>
                                        <th>Transf. Doc Date</th>
                                        <th>Total Packets</th>
                                        <th>Total Qty</th>
                                        <th>S1(Created By)</th>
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
    const feedbackElement = document.getElementById('checker_form_feedback');
    const submitButton = document.getElementById('proceedButton');

    // Call the check_employee_code function with a callback
    check_employee_code(empCode,'verify' ,function (err, data) {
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

            const selectedRows = []; // To hold selected rows data
            document.getElementById("toggleCheckboxes").addEventListener("click", function() {
                const checkboxColumns = document.querySelectorAll(".checkbox-column");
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
        const row = checkbox.closest("tr");
        const rowData = {
            id: checkbox.value,
            a: row.cells[1].innerText,
            b: row.cells[2].innerText, 
            c: row.cells[3].innerText,
            d: row.cells[4].innerText,
            e: row.cells[5].innerText,
            f: row.cells[9].innerText,
            g: row.cells[10].innerText,
            s1: row.cells[12].innerText,
        };

        total_packets += parseInt(rowData.b) || 0; 

        selectedRows.push(rowData);
    });

    if (selectedRows.length === 0) {
        alert("Please select at least one row.");
        return;
    }


    const modalTableBody = document.querySelector("#selectedRowsTable tbody");
    modalTableBody.innerHTML = "";

    selectedRows.forEach((row, index) => {
        const newRow = `<tr data-id="${row.id}">
            <td>${index + 1}</td>
            <td>${row.a}</td>
            <td>${row.b}</td>
            <td>${row.c}</td>
            <td>${row.d}</td>
            <td>${row.e}</td>
            <td>${row.f}</td>
            <td>${row.g}</td>
            <td>${row.s1}</td>
        </tr>`;

        modalTableBody.insertAdjacentHTML("beforeend", newRow);
    });

    $("#confirmationModal").modal("show");

    // Handle real-time matching
    const inputText = document.getElementById("inputText");
    inputText.addEventListener("input", function () {
        const text = inputText.value.trim().toLowerCase();
        modalTableBody.querySelectorAll("tr").forEach((row) => {
            const s1 = row.cells[8]?.innerText.toLowerCase();
            // const s2 = row.cells[10]?.innerText.toLowerCase();
            if (s1.includes(text)) {
                row.style.backgroundColor = "red";
            } else {
                row.style.backgroundColor = "";
            }
        });
    });
});




            document.getElementById("proceedButton").addEventListener("click", function() {
                const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                const idsToProceed = [];
// alert(inputText);
                document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                    const s1 = row.cells[8].innerText.toLowerCase();
                    // const s2 = row.cells[10].innerText.toLowerCase();
                    if (!(s1.includes(inputText))) {
                        idsToProceed.push(row.getAttribute("data-id"));
                    }
                });

                if (idsToProceed.length === 0) {
                    alert("No rows to proceed.");
                    return;
                }

                // Redirect to PHP page with allowed IDs and text data
                const form = document.createElement("form");
                form.method = "POST";
                form.action = "../controllers/check_verify_data_for_grt_outward_register.php";

                // Include allowed IDs
                const idsInput = document.createElement("input");
                idsInput.type = "hidden";
                idsInput.name = "allowed_ids";
                idsInput.value = JSON.stringify(idsToProceed);
                form.appendChild(idsInput);

                // Include entered text
                const textInput = document.createElement("input");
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
                const isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });


</script>































































<!-- main end -->
        </div>




































































        <div class="tab-pane container-fluid active" id="menu1">
            <br>

        </div>



























































        <!-- main tab -->
        </div>


















        </>

    </main>


    <?php
include '../includes/footer.php';
?>






