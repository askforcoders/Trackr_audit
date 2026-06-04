<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Local Procurement </title>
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
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Local Procurement </h1>
        </div>
                


        <ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">+ New  Local Procurement</a>
  </li>
  <!-- <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu1">Pending</a>
  </li> -->
 
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu2">Claimed (Unchecked)</a>
  </li>
 

  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu3">Verified</a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane container-fluid active" id="home">
    <br>
           
    <form method="POST" action="../controllers/local_procurement_add.php" id="add_local_procurement" autocomplete="off">



    <div class="row">
    <div class="col-md-6">


    <div class="form-group">
    <label for="date_of_expenditure">Date Of Expenditure</label>
   

    <div class="input-group date" id="date_of_expenditure" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#date_of_expenditure" id="date_of_expenditure"
      name="date_of_expenditure" required/>
      <div class="input-group-append" data-target="#date_of_expenditure" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>


    <small id="dateWarning" style="color: red; display: none;">
        You are entering back-dated data. In the future, you can’t enter back date without admin approval.
    </small>
</div>


<script>

    $(function () {
        const today = moment().startOf('day'); // Get today's date without time
        const formattedToday = today.format('YYYY-MM-DD');

        const minDate = moment().subtract(maxBackDaysForEntryDateAllRegister, 'days'); // Min Date Limit

        // Initialize Date of Expenditure Picker
        $('#date_of_expenditure').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today,
            useCurrent: false, // Prevent auto-filling
            defaultDate: today,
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
            }, maxDate: today, // Restrict to today or earlier dates
            minDate: minDate
            
        });

             

        // Initialize Claim Date Picker
        $('#claimDate').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today,
            useCurrent: false, // Prevent auto-filling
            defaultDate: today,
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
            }
        });

        // When Date of Expenditure changes, update Claim Date minDate
        $('#date_of_expenditure').on("change.datetimepicker", function (e) {
            let selectedDate = e.date ? e.date.format('YYYY-MM-DD') : null;

            if (selectedDate) {
                $('#claimDate').datetimepicker('minDate', selectedDate);
            }

            // Show warning if selecting a back date
            if (selectedDate && selectedDate < formattedToday) {
                $('#dateWarning').show();
            } else {
                $('#dateWarning').hide();
            }
        });
    });
</script>


    </div>
    <div class="col-md-6">

    <div class="form-group">
        <label for="purchaseBillNo">Purchase Bill No</label>
        <input type="text" class="form-control" id="purchaseBillNo" name="purchaseBillNo" required>
    </div>


    </div>
    </div>


    <div class="form-group row">
            <!-- Type of Entry -->
            <div class="col-md-4">
                <label for="entry_type">Type of Entry</label>
                <select class="form-control" id="entry_type" name="entry_type" required>
                    <option value="">Select Type</option>
                    <option value="diesel">Diesel Purchase</option>
                    <option value="others">Other Items</option>
                </select>
            </div>

            <!-- Diesel Fields -->
            <div class="col-md-4 diesel_fields" style="display:none;">
                <label for="diesel_liters">How Many Liters (Max 3 Digits)</label>
                <input type="text" class="form-control" id="diesel_liters" name="diesel_liters" placeholder="Enter liters">
            </div>

            <div class="col-md-4 diesel_fields" style="display:none;">
                <label for="diesel_value">Purchase Item Value</label>
                <input type="number" class="form-control" id="diesel_value" name="diesel_value" placeholder="Enter value" step="any" oninput="if(this.value.length > 3) this.value = this.value.slice(0, 4);">
            </div>

            <!-- Other Items Fields -->
            <div class="col-md-4 other_fields" style="display:none;">
                <label for="other_item_name">Purchase Item Name</label>
                <input type="text" class="form-control" id="other_item_name" name="other_item_name" placeholder="Enter item name" oninput="this.value = this.value.replace(/[0-9]/g, '')" >
            </div>

            <div class="col-md-4 other_fields" style="display:none;">
                <label for="other_value">Purchase Item Value</label>
                <input type="number" class="form-control" id="other_value" name="other_value" placeholder="Enter value" step="any" oninput="if(this.value.length > 3) this.value = this.value.slice(0, 4);">
            </div>
        </div>



    
 <!-- <div class="row"> -->
    <!-- <div class="col-md-6">
    <div class="form-group">

    <label for="localProcurementItemName">Purchased Item Name</label>
    <input type="text" class="form-control" id="localProcurementItemName" name="localProcurementItemName" required>


  
    </div>
  </div> -->

 



    <!-- <div class="col-md-6">

    <div class="form-group">

    <label for="localProcurementItemName">Purchased Item Value</label>
    <input type="number" class="form-control" min="0.01" step="0.01" id="localProcurementItemValue" name="localProcurementItemValue" required>



    </div> -->
<!-- </div> -->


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


    <!-- </div> -->




    <div class="row">
    <div class="col-md-12">
        <div class="form-group">
                <label for="reasonForLocalPurchase">Reason for Local Purchase</label>
                <textarea class="form-control" id="reasonForLocalPurchase" name="reasonForLocalPurchase" rows="3" required></textarea>
            </div> 
            </div> 
            </div> 

     <div class="row">
    <div class="col-md-6">
    <div class="form-group">
                <label for="broughtByMobile">Brought By (Mobile No.)</label>
                <input type="number" class="form-control" id="broughtByMobile" name="broughtByMobile" required min="6000000000" max="9999999999"> 
                <span id="mobile_feedback" class="text-danger"></span> <!-- Feedback message -->

                
            </div>



         </div>
               <div class="col-md-6">
          
            <div class="form-group">
                <label for="broughtByName">Brought By (Name)</label>
                <input type="text" class="form-control" id="broughtByName" name="broughtByName" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
            </div>
            </div>   
        </div>

 

<div class="row">
    <div class="col-md-6">
    <div class="form-group">
        <label for="claimedBy">Claimed By (Name)</label>
        <input type="text" class="form-control" id="claimedBy" oninput="this.value = this.value.replace(/[0-9]/g, '')" name="claimedBy">
    </div>
    </div> 
    <div class="col-md-6">
    <div class="form-group">
        <label for="claimDate">Claim Date</label>

        <div class="input-group date" id="claimDate" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#claimDate" id="claimDate"
      name="claimDate"  autocomplete="off" required/>
      <div class="input-group-append" data-target="#claimDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>
    </div>


    </div>   
</div>



    <div class="row">
            <div class="col-md-6">
            <div class="form-group">
            <label for="empcode1">Employee Code</label>
                <input type="password" class="form-control" id="empcode1" name="emp_code" 
                       oninput="disableMainForm(this.value);" autocomplete="new-password" required >
                <span id="add_form_feedback"></span>
            </div>
            </div> 
            <div class="col-md-6">
    <div class="form-group">
        <label for="approverName">Approver Name</label>
        <input type="text" class="form-control" id="approverName" name="approverName" oninput="this.value = this.value.replace(/[0-9]/g, '')">
    </div>

    </div>  
 </div>



    <button class="btn btn-block" style="background-color: #CD5D67; color:#fff;" type="submit" id="local_procurement">Submit</button> 



<script>

     // Get references to input fields and button
  
    const empCodeInput = document.getElementById("empcode1");
    const feedbackElement = document.getElementById("add_form_feedback");
    const submitButton = document.getElementById("local_procurement");
    const mobileInput = document.getElementById("broughtByMobile");


    // Function to validate Employee Code
    function validateEmployeeCode(callback) {
        const empCode = empCodeInput.value;

        // Simulate an API call to check employee code
        check_employee_code(empCode,'insert', function (err, data) {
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




    // Function to toggle validation classes
    function toggleValidationClass(input, isValid) {
        if (isValid) {
            input.classList.remove("is-invalid");
            input.classList.add("is-valid");
        } else {
            input.classList.remove("is-valid");
            input.classList.add("is-invalid");
        }
    }


    // Simulated function to check employee code (replace with actual API call)
    // function check_employee_code(empCode, callback) {
    //     setTimeout(() => {
    //         if (empCode === "EMP001") {
    //             callback(null, "1"); // Employee code exists
    //         } else {
    //             callback(null, "0"); // Employee code does not exist
    //         }
    //     }, 500); // Simulate a 500ms delay
    // }




    // Function to validate mobile number
    function validateMobileNumber() {
        const mobile = mobileInput.value;
        const mobileFeedback = document.getElementById("mobile_feedback");

        // Regular expression to check for 5 or more consecutive digits
        const consecutiveDigitsRegex = /(.)\1{7,}/;

        if (mobile.length !== 10) {
            mobileFeedback.textContent = "Mobile number must be exactly 10 digits.";
            mobileFeedback.style.color = "red";
            mobileInput.classList.add("is-invalid");
            return false;
        } else if (consecutiveDigitsRegex.test(mobile)) {
            mobileFeedback.textContent = "Mobile number cannot have more than 7 consecutive repeating digits.";
            mobileFeedback.style.color = "red";
            mobileInput.classList.add("is-invalid");
            return false;
        } else {
            mobileFeedback.textContent = "";
            mobileInput.classList.remove("is-invalid");
            mobileInput.classList.add("is-valid");
            return true;
        }
    }


    function validateForm() {
        // const isBillNoValid = validateBillNo();
        // const isCodeValid = validateCode();

        
        validateEmployeeCode(function (isEmployeeCodeValid) {
            // Enable or disable the Submit button based on all validations

            const isMobileValid = validateMobileNumber();
            submitButton.disabled = !(isEmployeeCodeValid && isMobileValid);
        });
    }


    // Attach event listeners to inputs
    empCodeInput.addEventListener("input", validateForm);
    mobileInput.addEventListener("input", validateForm);


    // Form submission handler
    document.getElementById("validation_form").addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission
        if (validateMobileNumber()) {
        alert("Form submitted successfully!");
    }
    });


</script>


</form>


  </div>
  
  <div class="tab-pane container-fluid" id="menu2">
  <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                style="display: none;">Proceed</button>


                <?php

$sql = "SELECT * FROM local_procurement_records WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
 <table class="table table-bordered table-sm">
        <thead>
            <tr>
            <th>#</th>
            <th>Date Of Expenditure</th>
            <th>Purchased Bill No</th>
            <th>Purchased Item Name</th>
            <th>Purchased Item Value</th>
            <th>Reason for Local Purchase</th>
            <th>Brought By (Name)</th>
            <th>Brought By (Mobile No.)</th>
            <th>Approver Name</th>
            <th>Claimed By (Name)</th>
            <th>Claim Date</th>
            <th>Created By (S1)</th>       
            <th>Created On (S1)</th>              
            <th>Edit</th>    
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
                $c=0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $id=$row["id"];
                  


                echo "<tr id='row_$id'>";
                echo "<td>" . $c . "</td>";
                echo "<td class='purchase_date'>" . date('Y-m-d', strtotime($row['purchase_date'])) . "</td>";
                echo "<td class='purchase_bill_no'>" . $row['purchase_bill_no'] . "</td>";
                echo "<td class='item_name'>" . $row['item_name'] . "</td>";
                echo "<td class='item_value'>" . $row['item_value'] . "</td>";
                echo "<td class='procurement_reason'>" . $row['procurement_reason'] . "</td>";
                echo "<td class='brought_by_name'>" . $row['brought_by_name'] . "</td>";
                echo "<td class='brought_by_mobile'>" . $row['brought_by_mobile'] . "</td>";
                echo "<td class='approver_name'>" . $row['approver_name'] . "</td>";
                echo "<td class='claimed_by_name'>" . $row['claimed_by_name'] . "</td>";
                echo "<td class='claim_date'>" . date('Y-m-d', strtotime($row['claim_date'])) . "</td>";
                // echo "<td class='s1'>" . $row['s1'] . "</td>";
                 echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                echo "<td><img src='../img/edit.png' width='20px' class='edit-btn' data-id='$id' data-toggle='modal' data-target='#editModal'></td>";
                echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>";
                echo "</tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='13' class='text-center'>No records found</td></tr>";
            }
            ?>
        </tbody>
    </table>




    <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" autocomplete="off">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="row">
                        <div class="col-md-6">
                            <label>Approver Name</label>
                            <input type="text" class="form-control" id="edit_approver_name" name="approver_name" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>
                        <div class="col-md-6">
                            <label>Purchased Bill No</label>
                            <input type="text" class="form-control" id="edit_purchase_bill_no" name="purchase_bill_no" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Purchased Item Name</label>
                            <input type="text" class="form-control" id="edit_item_name" name="item_name" required>
                        </div>
                        <div class="col-md-6">
                            <label>Purchased Item Value</label>
                            <input type="number" class="form-control" id="edit_item_value" name="item_value" step="any" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Reason for Local Purchase</label>
                            <input type="text" class="form-control" id="edit_procurement_reason" name="procurement_reason" required>
                        </div>
                        <div class="col-md-6">
                        <label>Edited By</label>
                        <input type="password" id="edited_by"  name="edited_by" class="form-control" placeholder="Enter Employee Code" autocomplete="off" required>
                        <span id="edit_form_feedback_verificaton"></span>
                      </div>
                    </div>


                   

            <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Brought By (Mobile No.)</label>
                            <input type="number" class="form-control" id="edit_broughtByMobile" name="brought_by_mobile" min="6000000000" max="9999999999" required>
                            <span id="mobile_feedback_edit" class="text-danger"></span>
                        </div>
                        <div class="col-md-6">
                            <label>Brought By (Name)</label>
                            <input type="text" class="form-control" id="edit_brought_by_name" name="brought_by_name" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>
                    </div>


                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Claimed By (Name)</label>
                            <input type="text" class="form-control" id="edit_claimed_by_name" name="claimed_by_name" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>
                        <div class="col-md-6">
                            <label>Claim Date</label>
                            <!-- <input type="date" class="form-control" id="edit_claim_date" name="claim_date" required> -->
  <div class="input-group date" id="edit_claim_date_picker" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input claimDatePicker" data-target="#edit_claim_date_picker" id="edit_claim_date_picker"
      name="claim_date"  autocomplete="off" required/>
      <div class="input-group-append" data-target="#edit_claim_date_picker" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>


                        </div>
                    </div>

                    <button type="submit" class="btn mt-3" id="disableEditBeforeVerificationBtn" style="background-color: #CD5D67; color:#fff;" >Update</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>

document.addEventListener("DOMContentLoaded", function () {
        // Select all edit buttons
        const editButtons = document.querySelectorAll(".edit-btn");

        // Loop through each edit button
        editButtons.forEach(button => {
            button.addEventListener("click", function () {
                // Get the row ID
                let rowId = this.getAttribute("data-id");
                
                // Find the corresponding table row
                let row = document.getElementById("row_" + rowId);

                // Extract data from the row
                let purchaseDate = row.querySelector(".purchase_date").innerText;
                let purchaseBillNo = row.querySelector(".purchase_bill_no").innerText;
                let itemName = row.querySelector(".item_name").innerText;
                let itemValue = row.querySelector(".item_value").innerText;
                let procurementReason = row.querySelector(".procurement_reason").innerText;
                let broughtByName = row.querySelector(".brought_by_name").innerText;
                let broughtByMobile = row.querySelector(".brought_by_mobile").innerText;
                let approverName = row.querySelector(".approver_name").innerText;
                let claimedByName = row.querySelector(".claimed_by_name").innerText;
                let claimDate = row.querySelector(".claim_date").innerText;

                // alert(claimDate);
                // Populate modal form fields
                document.getElementById("edit_id").value = rowId;
                document.getElementById("edit_purchase_bill_no").value = purchaseBillNo;
                document.getElementById("edit_item_name").value = itemName;
                document.getElementById("edit_item_value").value = itemValue;
                document.getElementById("edit_procurement_reason").value = procurementReason;
                document.getElementById("edit_brought_by_name").value = broughtByName;
                document.getElementById("edit_broughtByMobile").value = broughtByMobile;
                document.getElementById("edit_approver_name").value = approverName;
                document.getElementById("edit_claimed_by_name").value = claimedByName;
                document.getElementById("edit_claim_date_picker").value = claimDate;
                $(".claimDatePicker").val(claimDate);

                // Show the modal (Bootstrap method)
                $('#editModal').modal('show');
            });
        });
    });




// // Load Data into Modal from Table (No AJAX)
// $('.edit-btn').click(function () {
//     let row = $(this).closest('tr'); // Get parent row
//     let id = $(this).data('id');
//     let claimDate = row.find('.claim_date').text();
//     $('#edit_id').val(id);
//     $('#edit_purchase_date').val(row.find('.purchase_date').text().trim());
//     $('#edit_purchase_bill_no').val(row.find('.purchase_bill_no').text().trim());
//     $('#edit_item_name').val(row.find('.item_name').text().trim());
//     $('#edit_item_value').val(row.find('.item_value').text().trim());
//     $('#edit_procurement_reason').val(row.find('.procurement_reason').text().trim());
//     $('#edit_brought_by_name').val(row.find('.brought_by_name').text().trim());
//     $('#edit_claimed_by_name').val(row.find('.claimed_by_name').text().trim());
//     $('#edit_broughtByMobile').val(row.find('.brought_by_mobile').text().trim());
//     $('#edit_approver_name').val(row.find('.approver_name').text().trim());
//     alert(claimDate);
//     $('.claimDatePicker').val(claimDate);
//     // $('#edit_claim_date_picker').val(row.find('.claim_date').text().trim());
// // alert(claimDate);
//      // Ensure claim date is set correctly
//     //  if (claimDate) {
//     //         $('.claimDatePicker').val(claimDate); // Set claim date in the input field
//     //         $('#edit_claim_date_picker').datetimepicker('date', claimDate); // Set DateTimePicker value
//     //     } else {
//     //         $('#edit_claim_date_picker input').val(''); // Clear field if no claim date exists
//     //         $('#edit_claim_date_picker').datetimepicker('clear');
//     //     }


// });

$(document).ready(function () {
    let today = moment().format('YYYY-MM-DD'); // Get today's date

    // Initialize DateTimePicker for Claim Date
    $('#edit_claim_date_picker').datetimepicker({
        format: 'YYYY-MM-DD',
        useCurrent: false, // Prevent auto-filling
        maxDate: today, // Restrict to today or earlier dates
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
        }
    });

    // When Edit button is clicked, set Purchase & Claim Date
    // $('.edit-btn').click(function () {
    //     let row = $(this).closest('tr'); 
    //     let purchaseDate = row.find('.purchase_date').text().trim();
    //     let claimDate = row.find('.claim_date').text().trim();


    //     $('#edit_claim_date_picker').datetimepicker('minDate', purchaseDate);
    //     $('#edit_claim_date_picker').datetimepicker('date', claimDate); // Set selected Claim Date
    // });

    // When Purchase Date changes, update Claim Date minDate
    // $('#edit_purchase_date').on('change', function () {
    //     let newPurchaseDate = $(this).val();
    //     $('#edit_claim_date_picker').datetimepicker('minDate', newPurchaseDate);

    //     // Clear claim date if it's earlier than the new purchase date
    //     let claimDate = $('#edit_claim_date').val();
    //     if (claimDate && claimDate < newPurchaseDate) {
    //         $('#edit_claim_date').val('');
    //     }
    // });











    


    // When form is submitted, update data
    $('#editForm').submit(function (e) {
        e.preventDefault();
        let formData = $(this).serialize() + "&action=update";

        $.post('../controllers/local_procurement_edit_controller.php', formData, function (response) {
            if (response.trim() == "success") {
                alert("Record Updated Successfully");
                location.reload(); // Refresh table after update
            } else {
                alert("Error: " + response);
            }
        });
    });



});



document.addEventListener("DOMContentLoaded", function () {
    // Get elements
    const mobileInput = document.getElementById("edit_broughtByMobile");
    const employeeCodeInput = document.getElementById("edited_by");
    const submitButton = document.getElementById("disableEditBeforeVerificationBtn");
    const mobileFeedback = document.getElementById("mobile_feedback_edit");
    const employeeFeedback = document.getElementById("edit_form_feedback_verificaton");

    if (!mobileInput || !employeeCodeInput || !submitButton) {
        console.error("Form elements not found. Check element IDs in the HTML.");
        return;
    }

    let originalMobileNumber = "";
    let originalEmployeeCode = "";

    // Function to validate mobile number
    function validateMobileNumber() {
        const mobile = mobileInput.value.trim();
        const consecutiveDigitsRegex = /(.)\1{4,}/; // Regex for consecutive digits

        if (mobile.length !== 10) {
            mobileFeedback.textContent = "Mobile number must be exactly 10 digits.";
            mobileFeedback.style.color = "red";
            mobileInput.classList.add("is-invalid");
            return false;
        } else if (consecutiveDigitsRegex.test(mobile)) {
            mobileFeedback.textContent = "Mobile number cannot have more than 4 consecutive repeating digits.";
            mobileFeedback.style.color = "red";
            mobileInput.classList.add("is-invalid");
            return false;
        } else {
            mobileFeedback.textContent = "";
            mobileInput.classList.remove("is-invalid");
            mobileInput.classList.add("is-valid");
            return true;
        }
    }

    // Function to validate employee code via AJAX
    function validateEmployeeCode(callback) {
        let employeeCode = employeeCodeInput.value.trim();

        if (employeeCode === "") {
            employeeFeedback.textContent = "Employee code is required.";
            employeeFeedback.style.color = "red";
            callback(false);
            return;
        }

        check_employee_code(employeeCode,'edit', function (err, data) {
            if (err) {
                console.error("Error occurred:", err);
                submitButton.disabled = true;
                callback(false);
            } else {
                console.log("Employee Code Validation Result:", data);

                if (data.trim() === "1") {
                    employeeFeedback.textContent = "Employee code is valid.";
                    employeeFeedback.style.color = "green";
                    callback(true);
                } else {
                    employeeFeedback.textContent = "Employee code is not valid.";
                    employeeFeedback.style.color = "red";
                    callback(false);
                }
            }
        });
    }

    // Function to check if the submit button should be enabled
    function checkFormValidity() {
        let isMobileValid = validateMobileNumber();
        
        validateEmployeeCode(function (isEmployeeValid) {
            if (isMobileValid && isEmployeeValid) {
                submitButton.disabled = false;
                // console.log("TrueNOT validateEmployeeCode False");
            } else {
                submitButton.disabled = true;
                // console.log("True validateEmployeeCode");
            }
        });
    }

    // When modal opens, store the original values
    $('.edit-btn').click(function () {
        let row = $(this).closest('tr');
        originalMobileNumber = row.find('.brought_by_mobile').text().trim();
        originalEmployeeCode = row.find('.employee_code').text().trim();

        mobileInput.value = originalMobileNumber;
        employeeCodeInput.value = originalEmployeeCode;

        validateMobileNumber();
        validateEmployeeCode(function () {
            checkFormValidity();
        });
    });

    // Listen for changes in the mobile number input
    mobileInput.addEventListener("input", function () {
        validateMobileNumber();
        checkFormValidity();
    });

    // Listen for changes in the employee code input
    employeeCodeInput.addEventListener("input", function () {
        validateEmployeeCode(function () {
            checkFormValidity();
        });
    });
});







</script>







</div>

<div class="tab-pane container-fluid" id="menu3">
  <br>
                     <!--    id="proceedButton"-->



                     <?php

$sql = "SELECT * FROM `local_procurement_records` WHERE `store_id`='$current_store_id' AND `status`='2' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
 <table class="table  table-bordered table-sm">
        <thead>
            <tr>  <th>#</th>
            <th>Date Of Expenditure</th>
            <th>Type Of Purchase</th>
            <th>Purchased Bill No</th>
            <th>Purchased Item Name</th>
            <th>Purchased Item Value</th>
            <th>Reason for Local Purchase</th>
                    <th>Brought By (Name)</th>
                    <th>Brought By (Mobile No.)</th>
                    <th>Approver Name</th>
                    <th>Claimed By (Name)</th>
                    <th>Claim Date</th>
                    <th>Created By (S1)</th>
                    <th>Varified By(S2)</th>

                    <th>Created On (S1)</th>
                    <th>Varified On(S2)</th>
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
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['purchase_date'])) . "</td>";
                    echo "<td>" . $row['type_of_entry'] . "</td>";
                    echo "<td>" . $row['purchase_bill_no'] . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['item_value'] . "</td>";
                    echo "<td>" . $row['procurement_reason'] . "</td>";
                    echo "<td>" . $row['brought_by_name'] . "</td>";
                    echo "<td>" . $row['brought_by_mobile'] . "</td>";
                    echo "<td>" . $row['approver_name'] . "</td>";
                    echo "<td>" . $row['claimed_by_name'] . "</td>";
                    echo "<td>" . $row['claim_date'] . "</td>";
                      echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    // echo "<td>" . $row['s2'] . "</td>";
                    echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";

                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td>" . dateForm($row['s2_created_on']) . "</td>";
                    echo "</tr>";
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
                                <input type="password" id="inputText" class="form-control"
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                            </div>
                            

<hr>



                            <h5>Selected Rows:</h5>
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr><th>#</th>
                                    <th>Date Of Purchase</th>
                                        <th>Reason For Purchase</th>
                                        <th>Purchase Bill No</th>
                                        <th>Item Name</th>
                                        <th>Item Value</th>
                                        <th>Brought By</th>
                                        <th>Claimed By</th>
                                        <th>Approver Name</th>
                                        <th>Created By(S1)</th>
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





            </main>
 


<script>
    
function disableDeliveryForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('del_form_feedback');
    const submitButton = document.getElementById('submitS2ActionBtn');

    // Call the check_employee_code function with a callback
    check_employee_code(empCode, function (err, data) {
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



function check_employee_code(empCode,type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        data: { employee_code: empCode, type: type_of_submit }, // Data to send (as a key-value object)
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


function setRecordId(button) {
    const recordId = button.getAttribute("data-id"); // Get the record ID from the button
    document.getElementById("recordId").value = recordId; // Set the hidden input value
    console.log("Record ID set to:", recordId); // For debugging purposes

    // $("#recordId").val()
}




document.getElementById("selectAllCheckbox").addEventListener("change", function() {
                const isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });



            const selectedRows = []; // To hold selected rows data

document.getElementById("toggleCheckboxes").addEventListener("click", function() {
    const checkboxColumns = document.querySelectorAll(".checkbox-column");
    checkboxColumns.forEach((column) => {
        column.style.display = column.style.display === "none" ? "" : "none";
    });

    document.getElementById("submitChecked").style.display =
        checkboxColumns[0].style.display === "" ? "inline-block" : "none";
});



document.getElementById("submitChecked").addEventListener("click", function() {
                selectedRows.length = 0; // Clear previous selections
                document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                    const row = checkbox.closest("tr");
                    const rowData = {
                        
                        id: checkbox.value,
                        purchase_date: row.cells[1].innerText,
                        reason: row.cells[5].innerText,
                        purchase_bill_no: row.cells[2].innerText,
                        item_name: row.cells[3].innerText,
                        item_value: row.cells[4].innerText,
                        brought_by: row.cells[6].innerText,
                        claimed_by: row.cells[9].innerText,
                        approver_name: row.cells[8].innerText,
                        s1: row.cells[11].innerText,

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
                    <td>${row.purchase_date}</td>
                    <td>${row.reason}</td>
                    <td>${row.purchase_bill_no}</td>
                    <td>${row.item_name}</td>
                    <td>${row.item_value}</td>
                    <td>${row.brought_by}</td>
                    <td>${row.claimed_by}</td>
                     <td>${row.approver_name}</td>
                    <td>${row.s1}</td>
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
                        const s1 = row.cells[9].innerText.toLowerCase();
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

                document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                    const s1 = row.cells[9].innerText.toLowerCase();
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
                form.action = "../controllers/check_verify_data_for_local_procurement.php";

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
           





 document.addEventListener("DOMContentLoaded", function () {


const buttonform = document.getElementById('local_procurement');
buttonform.disabled = true;



const proceedButton = document.getElementById('proceedButton');
proceedButton.disabled = true;


const disableEditBeforeVerificationBtn = document.getElementById('disableEditBeforeVerificationBtn');
disableEditBeforeVerificationBtn.disabled = true;



// ? Add this at the END of your existing <script> block

// Type of Entry dependent field logic
$('#entry_type').change(function() {
    var type = $(this).val();
    console.log("Selected Type: " + type); // For debugging

    if (type === 'diesel') {
        $('.diesel_fields').show();
        $('.other_fields').hide();
        $('#other_item_name, #other_value').val(''); // Clear Other fields
    } else if (type === 'others') {
        $('.other_fields').show();
        $('.diesel_fields').hide();
        $('#diesel_liters, #diesel_value').val(''); // Clear Diesel fields
    } else {
        $('.diesel_fields, .other_fields').hide();
        $('#diesel_liters, #diesel_value, #other_item_name, #other_value').val('');
    }
});

// Restrict Diesel Liters input to max 3 digits (numerical only)
$('#diesel_liters').on('input', function() {
    this.value = this.value.replace(/[^0-9]/g, ''); // Only numbers allowed
    if (this.value.length > 3) {
        this.value = this.value.slice(0, 3); // Max 3 digits allowed
    }
});




});

function disableCheckerForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('checker_form_feedback');
    const submitButton = document.getElementById('proceedButton');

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




// Function to validate Employee Code
function validateEmployeeCode(callback) {
        const empCode = empCodeInput.value;

        // Simulate an API call to check employee code
        check_employee_code(empCode,'insert', function (err, data) {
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






















            
            
            
                       // Attach an event listener to the form's submit event
     document.getElementById("add_local_procurement").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    
    
</script>







            <?php
include '../includes/footer.php';

if (isset($conn)) {
    $conn->close();
}


?>
















