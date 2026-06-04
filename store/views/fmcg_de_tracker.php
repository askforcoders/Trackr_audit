<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - FMCG D&E Creation</title>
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

    .error {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }

    .digit-info {
        font-size: 14px;
        color: #555;
        margin-top: 5px;
    }




      /* Remove number input arrows */
      input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }
        /* Style for error indication */
        .error {
            border: 2px solid red;
            background-color: #ffe6e6;
        }

    




    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">FMCG D&E Tracker</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New FMCG D&E Tracker</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#view">View</a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified </a>
            </li> -->
        </ul>


        <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">




<form method="POST" action="../controllers/fmcg_de_tracker_insert.php" id="fmcg_form" autocomplete="off"> 

<div class="form-group row">
   <div class="col-md-6">   
    <label for="exchangeDate">Date of Exchange:</label>
    <div class="input-group date" id="exchangeDate" data-target-input="nearest">
  <input type="text" class="form-control datetimepicker-input" data-target="#exchangeDate" id="exchangeDate"
  name="exchangeDate" required/>
  <div class="input-group-append" data-target="#exchangeDate" data-toggle="datetimepicker">
    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
  </div>
</div>



    
<small id="dateWarning" style="color: red; display: none;">
    You are entering back-dated data. In the future, you can’t enter back date without admin approval.
</small>
<script>
$(function () {
const today = new Date();
today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
const formattedToday = moment(today).format('YYYY-MM-DD');


const minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


// Initialize the datetime picker with max date as today
$('#exchangeDate').datetimepicker({

  format: 'DD-MM-YYYY',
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
$('#exchangeDate').on('change.datetimepicker', function (e) {
  const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

  if (selectedDate && selectedDate < today) {
    $('#dateWarning').show(); // Show the warning
  } else {
    $('#dateWarning').hide(); // Hide the warning
  }
});
});

</script>
</div>


<div class="col-md-6">
    <label for="empcode1">Employee Code</label>
            <input type="password" class="form-control" id="empcode1" name="empcode1" 
                    required>
            <span id="add_form_feedback"></span>
</div>

</div>


  <div class="form-group row">
                            <div class="col-md-12">
                                <label>DO YOU HAVE FMCG D&E THIS MONTH?</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="declaration" id="security_yes"
                                        value="1" required>
                                    <label class="form-check-label" for="declaration_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="declaration" id="security_no"
                                        value="0" checked>
                                    <label class="form-check-label" for="declaration_no">No</label>
                                </div>
                            </div>
</div>

 <table class="table table-bordered table-sm" id="fmcgTable">
            <thead>
                <tr>
                    <th>Division</th>
                    <th>Barcode</th>
                    <th>Reason for D&E</th>
                    <th>Damage Qty</th>
                    <th>Month of Expiry & Damage</th>
                    <th>Remark</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="formBody">
                <tr>
                    <td>
                        <select name="division[]" class="form-control" required>
                            <option value="">Select</option>
                            <option value="FMCG Food">FMCG Food</option>
                            <option value="FMCG Non Food">FMCG Non Food</option>
                            <option value="Staples">Staples</option>
                        </select>
                    </td>
                    <td>
                    <input type="text" class="form-control" name="barcode[]" placeholder="Enter barcode" oninput="this.value = this.value.toUpperCase()" required>
                    </td>
                    <td>
                        <select name="reason[]" class="form-control" required>
                            <option value="">Select</option>
                            <option value="Expired">Expired</option>
                            <option value="Instore Damage">Instore Damage</option>
                            <option value="GIT Damage">GIT Damage</option>
                            <option value="Rat Bite">Rat Bite</option>
                        </select>
                    </td>
                    <td><input type="number" name="qty[]" class="form-control" maxlength="3" max="999" required></td>
                    <td>
                        <select name="month[]" class="form-control" required>
                            <option value="">Select</option>
                            <?php
                            $months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            foreach ($months as $month) {
                                echo "<option value='$month'>$month</option>";
                            }
                            ?>
                        </select>
                    </td>
                    <td><input type="text" name="remark[]" class="form-control"></td>
                    <td>
                        <img src="../img/cancel.png" width="25px"  height="25px" class="removeRow">
                </td>
                </tr>
   </tbody>
                 <tr>
       <td colspan="5"><button type="submit" style="background-color: #CD5D67; color:#fff;" class="btn btn-block" id="fmcg_submit_button">Submit</button></td>
       <td colspan="2"><button type="button" class="btn btn-block btn-secondary" id="addRow" style="float:right">+ Add More</button></td>
       </tr>
         
        </table>
         </form>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const empCodeInput = document.getElementById("empcode1");
    const submitButton = document.getElementById("fmcg_submit_button");
    const barcodePattern = /^(890\d{5,10}|888\d{10}|871\d{10}|843\d{10}|810\d{9,10}|800\d{10}|762\d{10}|694\d{10}|536\d{10}|535\d{10}|537\d{10}|533\d{10}|403\d{8}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7}|498\d{10})$/;
    const barcodeList = new Set();

    function showError(input, message) {
        let errorDiv = input.parentNode.querySelector(".error-message");
        if (!errorDiv) {
            errorDiv = document.createElement("div");
            errorDiv.className = "error-message";
            errorDiv.style.color = "red";
            errorDiv.style.fontSize = "14px";
            input.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = message;
        errorDiv.style.display = "block";
    }

    function clearError(input) {
        let errorDiv = input.parentNode.querySelector(".error-message");
        if (errorDiv) errorDiv.remove();
    }

    // function validateForm() {
    //     let allBarcodesValid = true;
    //     const seenBarcodes = new Set();

    //     document.querySelectorAll("input[name='barcode[]']").forEach(input => {
    //         const value = input.value.trim().toUpperCase();
    //         if (!barcodePattern.test(value)) {
    //             allBarcodesValid = false;
    //             input.style.border = "2px solid red";
    //             showError(input, "Invalid barcode format.");
    //         } 
    //         else {
    //             seenBarcodes.add(value);
    //             input.style.border = "2px solid green";
    //             clearError(input);
    //         }
    //     });

    //     const isEmpValid = empCodeInput.style.border === "2px solid green";
    //     submitButton.disabled = !(allBarcodesValid && isEmpValid);
    // }

function validateForm() {
                                const declarationVal = document.querySelector('input[name="declaration"]:checked')?.value;
                                const isEmpValid = empCodeInput.style.border === "2px solid green";

                                // Only validate barcodes if declaration is YES
                                if (declarationVal === "1") {
                                    let allBarcodesValid = true;
                                    const seenBarcodes = new Set();

                                    document.querySelectorAll("input[name='barcode[]']").forEach(input => {
                                        const value = input.value.trim().toUpperCase();

                                        if (!barcodePattern.test(value)) {
                                            allBarcodesValid = false;
                                            input.style.border = "2px solid red";
                                            showError(input, "Invalid barcode format.");
                                        } else {
                                            seenBarcodes.add(value);
                                            input.style.border = "2px solid green";
                                            clearError(input);
                                        }
                                    });

                                    submitButton.disabled = !(allBarcodesValid && isEmpValid);
                                } else {
                                    // For NO declaration, only check employee
                                    submitButton.disabled = !isEmpValid;
                                }
                            }













    // Employee Code Validation (AJAX)
    empCodeInput.addEventListener("keyup", function () {
        const empCode = empCodeInput.value.trim();

        if (empCode === "") {
            empCodeInput.style.border = "2px solid red";
            showError(empCodeInput, "Employee code is required.");
            validateForm();
            return;
        }

        $.ajax({
            type: "GET",
            url: "../controllers/ajax/ajax_validate_emp_code.php",
            data: { employee_code: empCode },
            success: function (response) {
                const trimmed = response.trim();
                if (trimmed === "1" || trimmed === "true") {
                    empCodeInput.style.border = "2px solid green";
                    clearError(empCodeInput);
                } else {
                    empCodeInput.style.border = "2px solid red";
                    showError(empCodeInput, "Invalid employee code.");
                }
                validateForm();
            },
            error: function () {
                empCodeInput.style.border = "2px solid red";
                showError(empCodeInput, "Server error.");
                validateForm();
            }
        });
    });

    // Barcode Validation (Live)
    document.addEventListener("keyup", function (event) {
        if (event.target && event.target.name === "barcode[]") {
            const val = event.target.value.trim().toUpperCase();
            event.target.value = val;
            validateForm();
        }
    });

      toggleFMCGTableFields(false);

    // Reset barcode error when adding a new row
    document.getElementById("addRow").addEventListener("click", function () {
        let newRow = document.querySelector("#formBody tr").cloneNode(true);
        newRow.querySelectorAll("input, select").forEach(el => {
            el.value = "";
            el.style.border = "";
            clearError(el);
        });
        document.getElementById("formBody").appendChild(newRow);
    });

    // Remove row
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("removeRow")) {
            const row = event.target.closest("tr");
            if (document.querySelectorAll("#formBody tr").length > 1) {
                row.remove();
                validateForm();
            }
        }
    });


function toggleFMCGTableFields(enable) {
                                const tableInputs = document.querySelectorAll("#fmcgTable input, #fmcgTable select");
                                const addButton = document.getElementById("addRow");

                                tableInputs.forEach(el => {
                                    el.disabled = !enable;
                                });

                                if (addButton) {
                                    addButton.style.display = enable ? "block" : "none";
                                }

                                // validateForm(); // Optional: revalidate when toggling
                            }


                            // Radio change handler
                            document.querySelectorAll('input[name="declaration"]').forEach(radio => {
                                radio.addEventListener('change', function () {
                                    if (this.value === "1") {
                                        toggleFMCGTableFields(true);  // Enable if Yes
                                    } else {
                                        toggleFMCGTableFields(false); // Disable if No
                                    }
                                });
                            });







});


document.getElementById('fmcg_form').addEventListener('submit', function (e) {
    const confirmSubmit = confirm("Are you sure you want to submit this FMCG D&E form");
    if (!confirmSubmit) {
        e.preventDefault(); // Stop form submission
    }
});
</script>
</div>
</div>
<div id="view" class="tab-pane container-fluid fade">

<br>
              <table class="table table-bordered table-sm" id="myTable2">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Entry Date</th>
                      <th>DO YOU HAVE FMCG D&E THIS MONTH?</th>
                    <th>Division</th>
                    <th>Barcode</th>
                    <th>Reasons</th>
                    <th>Damage Quantity</th>
                    <th>Month Expiry</th>
                    <th>Remarks</th>
                    <th>S1</th>
                    <th>S1 Created On</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $c=0;
                    $result = $conn->query("SELECT * FROM `fmcg_de_tracker` WHERE store_id='$current_store_id' ORDER BY id DESC");
                    while($row = $result->fetch_assoc()){
                        $c++;

$s1_employee_code=$row['s1'];
$row['s1']=singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');

                  ?>
                  <tr>
                    <td><?php echo $c;?></td>
                    <td><?php echo $row['entry_date']; ?></td>
                    <td><?php echo ($row['do_you_have_fmcg_de'] == 1) ? 'Yes' : 'No'; ?></td>
                                <td><?= empty( $row['division']) ? "-":$row['division']; ?></td>
                                <td> <?= empty($row['barcode']) ? "-" : $row['barcode']; ?> </td>
                                <td><?= empty( $row['reason']) ? "-":$row['reason']; ?></td>
                                <td><?= empty( $row['damage_qty']) ? "-": $row['damage_qty']; ?></td>
                                <td><?=  empty( $row['month_expiry']) ? "-":$row['month_expiry']; ?></td>
                                <td><?= empty( $row['remarks']) ? "-":$row['remarks']; ?></td>
                    
                    <td><?php echo $row['s1']; ?></td>
                    <td><?php echo dateForm($row['s1_created_on']); ?></td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
    
          </div> 
</main></body></html>


