<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Lost & Found </title>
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
    </style>


<script>

    document.addEventListener("DOMContentLoaded", function () {

const buttonform = document.getElementById('mainFormButton');
buttonform.disabled = true;


const submitS2ActionBtn = document.getElementById('submitS2ActionBtn');
submitS2ActionBtn.disabled = true;



const proceedButton = document.getElementById('proceedButton');
proceedButton.disabled = true;

        
const disableEditBeforeVerificationBtn = document.getElementById('disableEditBeforeVerificationBtn');
disableEditBeforeVerificationBtn.disabled = true;


});
</script>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Lost & Found </h1>
        </div>
                










        <ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">+ New Lost & Found</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu2">Pending</a>
  </li>

  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu3">Claimed (Unchecked)</a>
  </li>
 

  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu4">Verified</a>
  </li>
</ul>

<div class="tab-content">







































































 <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
  <div class="tab-pane container-fluid active" id="home">
    <br>
           
    <form method="POST" id="add_lost_found_form" action="../controllers/lost_found_add.php" autocomplete="off">


    <div class="row">
    <div class="col-md-6">


    <div class="form-group">
    <label for="lostFoundDate">Date</label>
    <!-- <input
        type="date"
        class="form-control"
        id="lostFoundDate"
        name="lostFoundDate"
        required
    /> -->

    <div class="input-group date" id="lostFoundDate" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#lostFoundDate" id="lostFoundDate"
      name="lostFoundDate" required/>
      <div class="input-group-append" data-target="#lostFoundDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>


    <small id="dateWarning" style="color: red; display: none;">
        You are entering back-dated data. In the future, you can’t enter back date without admin approval.
    </small>
</div>

<script>

        
$(function () {
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
    const formattedToday = moment(today).format('YYYY-MM-DD');

    const minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


    // Initialize the datetime picker with max date as today
    $('#lostFoundDate').datetimepicker({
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
      minDate: minDate // Restrict to today or earlier dates
    });

    // Add event listener for date changes
    $('#lostFoundDate').on('change.datetimepicker', function (e) {
      const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

      if (selectedDate && selectedDate < today) {
        $('#dateWarning').show(); // Show the warning
      } else {
        $('#dateWarning').hide(); // Hide the warning
      }
    });
  });


    // const alterationDateInput = document.getElementById("lostFoundDate");
    // // const dateWarning = document.getElementById("dateWarning");

    // alterationDateInput.addEventListener("input", function () {
    //     const selectedDate = new Date(alterationDateInput.value);
    //     const today = new Date();
    //     today.setHours(0, 0, 0, 0); // Normalize current date to ignore time

    //     // Show warning if back date is selected
    //     if (selectedDate < today) {
    //         dateWarning.style.display = "inline"; // Show the warning
    //     } else {
    //         dateWarning.style.display = "none"; // Hide the warning
    //     }
    // });
</script>










    </div>
    <div class="col-md-6">

    <div class="form-group">
        <label for="lostFoundItemName">Item Name</label>
        <input type="text" class="form-control" id="lostFoundItemName" name="lostFoundItemName" required>
    </div>


    </div>
    </div>

   

 <div class="row">
    <div class="col-md-6">
    <div class="form-group">
        <label for="lostFoundItemName">Item Value</label>
        <input type="number" class="form-control" min="1" id="lostFoundItemValue" name="lostFoundItemValue" required>
    </div>
  </div>

  <style>
    /* Remove number sliders (up/down arrows) */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield; /* For Firefox */
    }
</style>



    <div class="col-md-6">

    <div class="form-group">
        <label for="foundBy">Found By</label>
        <input type="text" class="form-control" id="foundBy" name="foundBy" required>
    </div>
</div>
    </div>


    <div class="row">
    <div class="col-md-6">
    <div class="form-group">
        <label for="foundAtLocation">Found At (Location)</label>
        <input type="text" class="form-control" id="foundAtLocation" name="foundAtLocation" required>
    </div>
    </div>
   
    <div class="col-md-6">
            <div class="form-group">
                <label for="empcode1">Employee Code</label>
                <input type="password" class="form-control" id="empcode1" name="emp_code" 
                       oninput="disableMainForm(this.value);" required>
                <span id="add_form_feedback"></span>
            </div>
        </div>
        </div>

<script>


    
function check_employee_code(empCode,type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        data: { employee_code: empCode,type:type_of_submit }, // Data to send (as a key-value object)
        cache: false, // Prevent caching
        success: function (data) { // Callback for successful response
            callback(null, data); // Pass data to the callback
        },
        error: function (xhr, status, error) { // Callback for errors
            console.error("Error: " + error);
            callback(error); // Pass error to the callback
        }
    });
}








    function disableMainForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('add_form_feedback');
    const submitButton = document.getElementById('mainFormButton');

    // Call the check_employee_code function with a callback
    check_employee_code(empCode,'insert', function (err, data) {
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
    <button class="btn btn-block" id="mainFormButton" style="background-color: #CD5D67; color:#fff;" type="submit"  >Submit</button>

</form>

  </div>










































































































 <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////Pending//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
  <div class="tab-pane container-fluid fade" id="menu2">
    <br> 
<?php
// STATUS 1= S1 CREATED DATA IS SHOWING
$sql = "SELECT id, lost_found_date, item_name,item_value, found_by, found_at_location,s1,s1_created_on FROM lost_and_found_records where `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
 <table class="table table-bordered table-sm table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Lost & Found Date</th>
                <th>Item Name</th>
                <th>Item Value</th>
                <th>Found By</th>
                <th>Found At Location</th>
                <th>Created By(S1)</th>
                <th>Created On (S1)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                // Output data for each row
                $c=1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $id=$row["id"];
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['lost_found_date'])) . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['item_value'] . "</td>";
                    echo "<td>" . $row['found_by'] . "</td>";
                    echo "<td>" . $row['found_at_location'] . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td>
                    <button class='btn '  data-id='$id' data-alteration-date='" . date('Y-m-d', strtotime($row['lost_found_date'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Claim</button>
                  </td>";
                    echo "</tr>";
                    $c++;
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>


  </div>

   <!-- Modal -->
   <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="actionForm" action="../controllers/lost_and_found_claimed_update.php" method="POST" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Update Claimed Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

    <div class="form-group row">
        <label for="claimDate" class="col-md-3 col-form-label">Claim Date</label>
        <div class="col-md-8">


        <?php 
        $minDate=date("Y-m-d");
        echo '<input type="date" class="form-control" id="claimDate" name="claimDate"  required>';?>
        
    </div>
    </div>

                    <div class="form-group row">
                        <label for="claimedBy" class="col-md-3 col-form-label">Claimed By</label>
                        <div class="col-md-8"> <input type="text" class="form-control" id="claimedBy" name="claimedBy" required>
                    </div>     </div>

        <div class="form-group row">
        <label for="lostFoundRemark" class="col-md-3 col-form-label">Claimed Mobile No</label>
       <div class="col-md-8"> 
        
       <!-- <input type="number" class="form-control" id="claimedMobileNo" min="6000000000" max="9999999999" name="claimedMobileNo" required> -->

       <input type="text" class="form-control" id="claimedMobileNo" min="6000000000" max="9999999999" maxlength="10"  pattern="\d{10}"  name="claimedMobileNo"  oninput="this.value = this.value.replace(/[^0-9]/g,''); disableDeliveryForm(document.getElementById('empCode').value);" required>
       <small class="text-danger" id="mobile_feedback" style="font-weight:bold"></small>


    </div> </div>

    <div class="form-group row">
        <label for="lostFoundRemark" class="col-md-3 col-form-label">Remark</label>
        <div class="col-md-8"> <input required type="text" class="form-control" id="lostFoundRemark" name="lostFoundRemark">
    </div> </div>

                    <div class="form-group row">
                        <label for="empCode" class="col-md-3 col-form-label">Emp Code</label>
                       <div class="col-md-8">  <input type="password" id="empCode" oninput="disableDeliveryForm(this.value);" name="emp_code" class="form-control" required placeholder="Enter Employee Code" required autocomplete="off">
                        <span id="del_form_feedback"></span>
                    </div></div>
                    <input type="hidden" id="recordId" name="record_id">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn " style="background-color: #CD5D67; color:#fff;" id="submitS2ActionBtn" disabled>Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>































































































 <!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


  <div class="tab-pane container-fluid" id="menu3">
  <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                style="display: none;">Proceed</button>

                <!--    id="proceedButton"-->
<?php
// STATUS 1= S1 CREATED DATA IS SHOWING
$sql = "SELECT * FROM lost_and_found_records where `store_id`='$current_store_id' AND `status`='2' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
 <table class="table table-bordered table-sm table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Lost & Found Date</th>
                <th>Item Name</th>
                <th>Item Value</th>
                <th>Found By</th>
                <th>Found At Location</th>
                <th>Claim Date</th>
                <th>Claimed By</th>
                <th>Claimed MobileNo</th>
                <th>Remark</th>
                <th>Created By(S1)</th>
                <th>Claim Checker(S2)</th>

                <th>Created On (S1)</th>
                <th>Claimed On (S2)</th>
                <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                // Output data for each row
                $c=1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $id=$row["id"];
                    $claim_date=$row["claim_date"];    
                    $claimed_by_name=$row["claimed_by"];
                    $claimed_by_mobile_no=$row["claimed_mobile_no"];
                    $claimed_remark=$row["claimed_remark"];


                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['lost_found_date'])) . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['item_value'] . "</td>";
                    echo "<td>" . $row['found_by'] . "</td>";
                    echo "<td>" . $row['found_at_location'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['claim_date'])) . "</td>";
                    echo "<td>" . $row['claimed_by'] . "</td>";
                    echo "<td>" . $row['claimed_mobile_no'] . "</td>";
                    echo "<td>" . $row['claimed_remark'] . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";

                    // echo "<td>" . $row['s2'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";

                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td>" . dateForm($row['s2_created_on']) . "</td>";

                    echo "<td class='checkbox-column' style='display: none;'>
                    
                    <input type='checkbox' class='row-checkbox' value='" . $id . "'>
                     <span class='btn  edit-btn'
                            data-id='{$row['id']}'
                            data-item_name='{$row['item_name']}'
                            data-item_value='{$row['item_value']}'
                            data-found_by='{$row['found_by']}'
                            data-found_at_location='{$row['found_at_location']}'
                            data-claim_date='{$row['claim_date']}'
                            data-claimed_by='{$row['claimed_by']}'
                            data-claimed_mobile_no='{$row['claimed_mobile_no']}'
                            data-claimed_remark='{$row['claimed_remark']}'
                            data-toggle='modal' data-target='#editModal'>

                             <img height='15px' src='../img/pen.png'/>
                        </span>
                    
                    </td>";
                    echo "</tr>";
                    $c++;
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>





  </div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Lost & Found Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="../controllers/edit_lost_found_record_before_verification.php" method="POST">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Item Name</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="item_name" id="edit_item_name" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Item Value</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="item_value" id="edit_item_value">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Found By</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="found_by" id="edit_found_by">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Found At Location</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="found_at_location" id="edit_found_at_location">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Claim Date</label>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="claim_date" id="edit_claim_date">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Claimed By</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="claimed_by" id="edit_claimed_by">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Claimed Mobile No</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="claimed_mobile_no" id="edit_claimed_mobile_no">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Remark</label>
                        <div class="col-md-8">
                            <textarea class="form-control" name="claimed_remark" id="edit_claimed_remark"></textarea>
                        </div>
                    </div>


                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Edited By</label>
                        <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">
                          -->
                          <div class="col-md-8">
                          <input type="password" id="edited_by" oninput="disableEditBeforeVerificationForm(this.value);" name="edited_by" class="form-control" placeholder="Enter Employee Code" autocomplete="off" required>
                          <span id="edit_form_feedback_verificaton"></span>
                          </div>
                    </div>





                    <div class="modal-footer">
                        <button type="submit" id="disableEditBeforeVerificationBtn" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Proceed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<script>
        
function disableEditBeforeVerificationForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('edit_form_feedback_verificaton');
    const submitButton = document.getElementById('disableEditBeforeVerificationBtn');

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

</script>



<script>
document.addEventListener("DOMContentLoaded", function () {
    var editButtons = document.querySelectorAll(".edit-btn");

    editButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            document.getElementById("edit_id").value = this.dataset.id;
            document.getElementById("edit_item_name").value = this.dataset.item_name;
            document.getElementById("edit_item_value").value = this.dataset.item_value;
            document.getElementById("edit_found_by").value = this.dataset.found_by;
            document.getElementById("edit_found_at_location").value = this.dataset.found_at_location;
            document.getElementById("edit_claim_date").value = this.dataset.claim_date;
            document.getElementById("edit_claimed_by").value = this.dataset.claimed_by;
            document.getElementById("edit_claimed_mobile_no").value = this.dataset.claimed_mobile_no;
            document.getElementById("edit_claimed_remark").value = this.dataset.claimed_remark;
        });
    });
});
</script>


















































































 <!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
  <div class="tab-pane container-fluid" id="menu4">
  <br>
                     <!--    id="proceedButton"-->
<?php
// STATUS 1= S1 CREATED DATA IS SHOWING
$sql = "SELECT * FROM lost_and_found_records where `store_id`='$current_store_id' AND `status`='3' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
 <table class="table table-bordered table-sm table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Lost & Found Date</th>
                <th>Item Name</th>
                <th>Item Value</th>
                <th>Found By</th>
                <th>Found At Location</th>
                <th>Claim Date</th>
                <th>Claimed By</th>
                <th>Claimed MobileNo</th>
                <th>Remark</th>
                <th>Created By(S1)</th>
                <th>Claimed Checker (S2)</th>
                <th>Verified By(S3)</th>

                <th>Created On(S1)</th>
                    <th>Claimed On(S2)</th>
                    <th>Verified On(S3)</th>

            </tr>
        </thead>
        <tbody>
            <?php
            // Check if any data was fetched
            if (mysqli_num_rows($result) > 0) {
                // Output data for each row
                $c=1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $id=$row["id"];
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['lost_found_date'])) . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['item_value'] . "</td>";
                    echo "<td>" . $row['found_by'] . "</td>";
                    echo "<td>" . $row['found_at_location'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['claim_date'])) . "</td>";
                    echo "<td>" . $row['claimed_by'] . "</td>";
                    echo "<td>" . $row['claimed_mobile_no'] . "</td>";
                    echo "<td>" . $row['claimed_remark'] . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                    // echo "<td>" . $row['s2'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";
                    // echo "<td>" . $row['s3'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s3']) . "</td>";

                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td>" . dateForm($row['s2_created_on']) . "</td>";
                    echo "<td>" . dateForm($row['s3_created_on']) . "</td>";
                    echo "</tr>";
                    $c++;
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='13' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>

  </div>
</div>


            </main>




























 

         








<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationModalLabel">Check Data</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="inputText">Employee Code</label>
                                <input type="password" autocomplete="off" id="inputText" class="form-control"
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);">
                                    <span id="checker_form_feedback" ></span>
                            </div>
                            

<hr>



                            <h5>Selected Rows:</h5>
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Item Name</th>
                                        <th>Item Value</th>
                                        <th>Created By(S1)</th>
                                        <th>Claimed Checker(S2)</th>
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


const selectedRows = []; // To hold selected rows data

document.getElementById("toggleCheckboxes").addEventListener("click", function() {
    const checkboxColumns = document.querySelectorAll(".checkbox-column");
    checkboxColumns.forEach((column) => {
        column.style.display = column.style.display === "none" ? "" : "none";
    });

    document.getElementById("submitChecked").style.display =
        checkboxColumns[0].style.display === "" ? "inline-block" : "none";
});



function setRecordId(button) {
    const recordId = button.getAttribute("data-id"); // Get the record ID from the button
    document.getElementById("recordId").value = recordId; // Set the hidden input value
    console.log("Record ID set to:", recordId); // For debugging purposes



    const alterationDate = button.getAttribute("data-alteration-date"); // Get the alteration date from the button

// Set the hidden input value for record ID
document.getElementById("recordId").value = recordId;

// Get today's date in YYYY-MM-DD format
const today = new Date().toISOString().split('T')[0];

// Set the min and max attributes for the date picker
const deliveryDateInput = document.getElementById("claimDate");
deliveryDateInput.setAttribute("min", alterationDate); // Set the minimum date
deliveryDateInput.setAttribute("max", today); // Set the maximum date

console.log("Record ID set to:", recordId); // For debugging purposes
console.log("Date range set from:", alterationDate, "to:", today); // For debugging purposes

}




function disableDeliveryForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('del_form_feedback');
    const mobileFeedback = document.getElementById('mobile_feedback');
    const submitButton = document.getElementById('submitS2ActionBtn');
    const mobileInput = document.getElementById('claimedMobileNo');

    // Check Employee Code
    check_employee_code(empCode,'insert', function (err, data) {
        if (err) {
            console.error("Error occurred:", err);
        } else {
            console.log("Employee Code Validation Result:", data);

            let empCodeValid = false;
            let mobileValid = true;

            // Check Employee Code
            if (data.trim() === "1") {
                empCodeValid = true;
            }

            // Check Mobile Number
            const mobileNo = mobileInput.value.trim();
            if (hasConsecutiveDigits(mobileNo, 7)) {
                mobileValid = false;
                mobileFeedback.textContent = "Invalid Mobile Number (Cannot accept 8 consecutive identical digits)";
            } else {
                mobileFeedback.textContent = ""; // clear error
            }

            // Final Condition
            if (empCodeValid && mobileValid) {
                feedbackElement.textContent = "Employee code exists";
                feedbackElement.style.color = "green";
                submitButton.disabled = false;
            } else {
                submitButton.disabled = true;

                if (!empCodeValid) {
                    feedbackElement.textContent = "Employee Code is not valid";
                    feedbackElement.style.color = "red";
                }
            }
        }
    });
}

// Check for Consecutive Digits
function hasConsecutiveDigits(str, limit) {
    const regex = new RegExp('(\\d)\\1{' + limit + '}');
    return regex.test(str);
}








 

// function disableDeliveryForm(empCode) {
//     console.log(empCode);
//     const feedbackElement = document.getElementById('del_form_feedback');
//     const submitButton = document.getElementById('submitS2ActionBtn');

//     // Call the check_employee_code function with a callback
//     check_employee_code(empCode, function (err, data) {
//         if (err) {
//             console.error("Error occurred:", err);
          
//         } else {
//             console.log("Employee Code Validation Result:", data);

//             if (data.trim() === "1") {
//                 feedbackElement.textContent = "Employee code exists";
//                 feedbackElement.style.color = "green";
//                 submitButton.disabled = false; // Enable the button
//             } else {
//                 feedbackElement.textContent = "Employee code is not valid";
//                 feedbackElement.style.color = "red";
//                 submitButton.disabled = true; // Disable the button
//             }
//         }
//     });
// }



function check_employee_code(empCode, type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        data: { employee_code: empCode,type: type_of_submit  }, // Data to send (as a key-value object)
        cache: false, // Prevent caching
        success: function (data) { // Callback for successful response
            callback(null, data); // Pass data to the callback
        },
        error: function (xhr, status, error) { // Callback for errors
            console.error("Error: " + error);
            callback(error); // Pass error to the callback
        }
    });
}




// Function to validate Employee Code
function validateEmployeeCode(callback) {
        const empCode = empCodeInput.value;

        // Simulate an API call to check employee code
        check_employee_code(empCode, function (err, data) {
            if (err) {
                console.error("Error occurred:", err);
                feedbackElement.textContent = "Error validating Employee Code.";
                feedbackElement.style.color = "red";
                callback(false);
            } else if (data.trim() === "1") {
                feedbackElement.textContent = "Employee code exists.";
                feedbackElement.style.color = "green";
                callback(true);
            } else {
                feedbackElement.textContent = "Employee code is not valid.";
                feedbackElement.style.color = "red";
                callback(false);
            }
        });
    }



    document.getElementById("selectAllCheckbox").addEventListener("change", function() {
                const isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });

























            document.getElementById("submitChecked").addEventListener("click", function() {
                selectedRows.length = 0; // Clear previous selections
                document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                    const row = checkbox.closest("tr");
                    const rowData = {
                        id: checkbox.value,
                        item_name: row.cells[2].innerText,
                        item_value: row.cells[3].innerText,
                        s1: row.cells[10].innerText,
                        s2: row.cells[11].innerText,
                    };
                    selectedRows.push(rowData);
                });

                if (selectedRows.length === 0) {
                    alert("Please select at least one row.");
                    return;
                }

                // Populate the modal table
                const modalTableBody = document.querySelector("#selectedRowsTable tbody");
                modalTableBody.innerHTML = "";
                selectedRows.forEach((row, index) => {
                    const newRow = `
                <tr data-id="${row.id}">
                    <td>${index + 1}</td>
                    <td>${row.item_name}</td>
                    <td>${row.item_value}</td>
                    <td>${row.s1}</td>
                    <td>${row.s2}</td>
                </tr>
            `;
                    modalTableBody.insertAdjacentHTML("beforeend", newRow);
                });

                // Show the modal
                $("#confirmationModal").modal("show");

                // Handle real-time matching
                const inputText = document.getElementById("inputText");
                inputText.addEventListener("input", function() {
                    const text = inputText.value.trim().toLowerCase();
                    modalTableBody.querySelectorAll("tr").forEach((row) => {
                        const s1 = row.cells[3].innerText.toLowerCase();
                        const s2 = row.cells[4].innerText.toLowerCase();
                        if (s1.includes(text) || s2.includes(text)) {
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

                document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                    const s1 = row.cells[3].innerText.toLowerCase();
                    const s2 = row.cells[4].innerText.toLowerCase();
                    if (!(s1.includes(inputText) || s2.includes(inputText))) {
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
                form.action = "../controllers/check_verify_data_for_lost_found.php";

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






function disableCheckerForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('checker_form_feedback');
    const submitButton = document.getElementById('proceedButton');

    // Call the check_employee_code function with a callback
    check_employee_code(empCode, 'verify',function (err, data) {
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




<script>
    // Attach an event listener to the form's submit event
    document.getElementById("add_lost_found_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault();
        }
    });
</script>






        <?php
include '../includes/footer.php';

if (isset($conn)) {
    $conn->close();
}
?>




