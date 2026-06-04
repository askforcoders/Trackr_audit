<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Exchange / Customer Return Register</title>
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
            <h1 class="pageHeading h2">Exchange / Customer Return Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New Exchange/Customer Return</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Pending Verification (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified </a>
            </li>
        </ul>


        <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">




<form method="POST" action="../controllers/exchange_add.php" id="exchange_form" autocomplete="off"> 

<div class="form-group row">
   <div class="col-md-4">   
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





<div class="col-md-4">
<label for="billNo">Bill No:</label>
                    <input type="text" class="form-control" id="billNo" name="billNo" placeholder="Enter Bill No" oninput="this.value = this.value.toUpperCase()" required>
                    <small class="text-muted">Format : M123456-1234-X12 | Z1234567P1234567 </small>
</div>


                <!-- Bill Date -->
                <div class="col-md-4">
                    <label for="billDate">Bill Date:</label>
                    <!-- <input type="text" class="form-control datepicker" id="billDate" name="billDate"  required> -->
                    <div class="input-group date" id="billDate" data-target-input="nearest">
  <input type="text" class="form-control datetimepicker-input" data-target="#billDate" id="billDate"
  name="billDate" required/>
  <div class="input-group-append" data-target="#billDate" data-toggle="datetimepicker">
    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
  </div>
</div>
                    <script>
$(function () {
const today = new Date();
// today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
// const formattedToday = moment(today).format('YYYY-MM-DD');

// Initialize the datetime picker with max date as today
$('#billDate').datetimepicker({

  format: 'DD-MM-YYYY',
  icons: {
    time: 'fa fa-clock',
    date: 'fa fa-calendar',
    up: 'fa fa-arrow-up',
    down: 'fa fa-arrow-down',
    previous: 'fa fa-chevron-left',
    next: 'fa fa-chevron-right',
    // today: 'fa fa-sun',
    clear: 'fa fa-trash',
    close: 'fa fa-times'
  },
  maxDate: today // Restrict to today or earlier dates
});


});

</script>


                </div>

            </div>



                
            <div class="form-group row">
                
                <!-- Credit Note -->
                <div class="col-md-4">
                    <label for="creditNote">Credit Note:</label>
                    <input type="text" class="form-control" id="creditNote" name="creditNote" placeholder="XX12345-1234-X12" oninput="this.value = this.value.toUpperCase()" required>
                </div>
            

                <!-- Gate Pass No -->
                <div class="col-md-4">
                    <label for="gatePass">Gate Pass No:</label>
                    <input type="text" class="form-control" id="gatePass" name="gatePass" required>
                </div>

                <!-- Customer Mobile No -->
                <div class="col-md-4">
                    <label for="customerMobile">Customer Mobile No:</label>
                    <input type="number" class="form-control" id="customerMobile" name="customerMobile" maxlength="10" pattern="[0-9]{10}" required>
                </div>
            </div>



             <!-- Dynamic Table -->
   
        <!-- <div class="card-title">Exchange Product</div> -->
     <table class="table table-bordered table-sm table-striped" id="exchangeTable">
 
        <thead>
          <tr>
          <th>Scan/Type Barcode</th>
            <th>Reason</th>
        
            <th>Division</th>
            <th>Exchange Quantity</th>
            <th>MRP</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
          <td><input type="text" class="form-control" name="barcode[]" placeholder="Enter barcode" oninput="this.value = this.value.toUpperCase()" required></td>
            <td>
            <select class="form-control" id="exchangeReason" name="exchangeReason[]" required>
                        <option value="">Select Reason</option>
        <option value="Colour Fade">Colour Fade</option>
        <option value="Damage/Defective">Damage/Defective</option>
        <option value="Offer Issue">Offer Issue</option>
        <option value="Colour Exchange">Colour Exchange</option>
        <option value="Size Exchange">Size Exchange</option>
        <option value="Wrong Billing">Wrong Billing</option>
        <option value="Oneclick Exchange">Oneclick Exchange</option>
        <option value="Other">Other</option>
                    </select>
            </td>
         
            <td>
              <select class="form-control" name="division[]" required>
                <option value="">Select Division</option>
                <option value="Mens">Mens</option>
                <option value="Ladies">Ladies</option>
                <option value="Boys">Boys</option>
                <option value="Girls">Girls</option>
                <option value="Infant">Infant</option>
                <option value="Footmart">Footmart</option>
                <option value="HomeMart">HomeMart</option>
                <option value="Lifestyle">Lifestyle</option>
                <option value="Lifestyle NonApps">Lifestyle NonApps</option>
                <option value="Toys n Games">Toys n Games</option>
                <option value="Smart Gadgets">Smart Gadgets</option>
                <option value="FMCG Food">FMCG Food</option>
                <option value="FMCG Non Food">FMCG Non Food</option>
                <option value="FMCG Staple">FMCG Staple</option>
              </select>
            </td>
            <td><input type="number" class="form-control" name="exchangeQty[]" min="0" step="0.01" required></td>
            <td><input type="number" class="form-control" name="mrp[]" step="0.01" min="0" required></td>
            <td><img src="../img/cancel.png" width="25px" class="removeRow"></td>
          </tr>

         
        </tbody>
        <tr>
       <td colspan="4"></td>
       <td colspan="2"><button type="button" class="btn btn-sm btn-block btn-secondary" id="addRow" style="float:right">+ Add More</button></td>
       </tr>

      </table>
    
    






            <div class="form-group row">

            <div class="col-md-6">
<label for="gatePass">Merchandise handed over to after fixing sensor tag</label>
<input type="text" class="form-control" id="sensor_tag" name="sensor_tag">
</div>


<div class="col-md-6">
    <label for="empcode1">Employee Code</label>
            <input type="password" class="form-control" id="empcode1" name="empcode1" autocomplete="new_password"
                    required>
            <span id="add_form_feedback"></span>
</div>

</div>

<button class="btn btn-block" style="background-color: #CD5D67; color:#fff;" type="submit" id="exchange_add">Submit</button>
</form>
</div>
</div>




<script>


document.addEventListener("DOMContentLoaded", function () {
    let billNoInput = document.getElementById("billNo");
    let creditNoteInput = document.getElementById("creditNote");
    let mobileInput = document.getElementById("customerMobile");
    let empCodeInput = document.getElementById("empcode1");
    let submitButton = document.getElementById("exchange_add");
    let barcodeContainer = document.querySelector("#exchangeTable tbody");
    let barcodeList = new Set(); // Prevent duplicate barcodes

    // const billNoPattern = /^M\d{6}-\d{4}-[A-Z]\d{2}$/;
    // const billNoPattern = /^(M\d{6}-\d{4}-[A-Z]\d{2}|Z\d{7}[A-Z]\d{7})$/;

    const billNoPattern = /^(M\d{6}-\d{4}-[A-Z]\d{2}|Z[A-Z0-9]{15})$/;
    // const creditNotePattern = /^[A-Z]{2}\d{5}-\d{4}-[A-Z]\d{2}$/;
    const creditNotePattern = /^([A-Z]{2}\d{5}-\d{4}-[A-Z]\d{2}|[A-Z]{2}\d{5}-\d{4}[A-Z]\d{2})$/;

    const mobilePattern = /^[6-9]\d{9}$/; // Must start with 6-9 and be 10 digits long
    const consecutivePattern = /(.)\1{7}/; // Restrict 5 consecutive identical digits
    const barcodePattern = /^(893\d{10}|890\d{10}|888\d{10}|843\d{10}|810\d{9,10}|843\d{9}|820\d{9}|762\d{10}|536\d{10}|535\d{10}|538\d{10}|537\d{10}|533\d{10}|498\d{10}|403\d{8}|VM\d{4,7}|VR\d{4,7}|H\d{4,7}|A\d{4,7})$/; // Example barcode pattern


     // Convert input values to uppercase
     function forceUppercase(event) {
        event.target.value = event.target.value.toUpperCase();
    }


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
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    function validateInput(input, pattern, errorMsg) {
        let value = input.value.trim();
        if (!pattern.test(value)) {
            input.style.border = "2px solid red";
            showError(input, errorMsg);
        } else {
            input.style.border = "2px solid green";
            clearError(input);
        }
        validateForm();
    }


    // ✅ Mobile Number Validation (Prevent 5 Consecutive Digits)
    function validateMobile(input) {
    let value = input.value.trim();


    if (!mobilePattern.test(value)) {
        showError(input, "Invalid Mobile No (must start with 6-9 and be 10 digits)");
        input.style.border = "2px solid red";
    } else if (consecutivePattern.test(value)) {
        showError(input, "Mobile number cannot contain 8 consecutive identical digits.");
        input.style.border = "2px solid red";
    } else {
        input.style.border = "2px solid green";
        clearError(input);
        input.blur(); // ✅ Blur only when the input is fully valid
    }

    validateForm();
}


// Restrict input to numbers only
document.getElementById("customerMobile").addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, "").slice(0, 10); // Allow only numbers, max 10 digits
});

    function validateForm() {
        let allBarcodesValid = true;

        document.querySelectorAll("input[name='barcode[]']").forEach(input => {
            let value = input.value.trim();
            if (!barcodePattern.test(value) || input.style.border === "2px solid red") {
                allBarcodesValid = false;
            }
        });

        let isValid = billNoPattern.test(billNoInput.value) &&
                      creditNotePattern.test(creditNoteInput.value) &&
                      mobilePattern.test(mobileInput.value) && !consecutivePattern.test(mobileInput.value) &&
                      empCodeInput.style.border === "2px solid green" &&
                      allBarcodesValid;

        submitButton.disabled = !isValid;
    }

    // Validate Bill No, Credit Note, and Mobile No on Keyup (Real-time)
    billNoInput.addEventListener("keyup", () => validateInput(billNoInput, billNoPattern, "Invalid Bill No"));
    creditNoteInput.addEventListener("keyup", () => validateInput(creditNoteInput, creditNotePattern, "Invalid Credit Note format (XX12345-1234-X12)"));
    // mobileInput.addEventListener("keyup", () => validateInput(mobileInput, mobilePattern, "Invalid Mobile No (must start with 6-9 and be 10 digits)"));
    mobileInput.addEventListener("keyup", () => validateMobile(mobileInput)); 


    // Validate Employee Code with AJAX
    empCodeInput.addEventListener("keyup", function () {
        let empCode = empCodeInput.value.trim();
        
        if (empCode === "") {
            empCodeInput.style.border = "2px solid red";
            showError(empCodeInput, "Employee code is required.");
            validateForm();
            return;
        }

        $.ajax({
            type: "GET",
            // url: "../controllers/ajax/ajax_validate_emp_code.php", 
            url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
            data: { employee_code: empCode, type: "insert"},
            success: function (response) {
                let trimmedResponse = response.trim();
                if (trimmedResponse === "1") { 
                    empCodeInput.style.border = "2px solid green";
                    clearError(empCodeInput);
                } else {
                    empCodeInput.style.border = "2px solid red";
                    showError(empCodeInput, "Invalid Employee Code.");
                }
                validateForm();
            },
            error: function () {
                empCodeInput.style.border = "2px solid red";
                showError(empCodeInput, "Error checking Employee Code.");
                validateForm();
            }
        });
    });

    // Validate Barcodes (Prevent Duplicates, Check Format)
    document.addEventListener("keyup", function (event) {
        if (event.target && event.target.name === "barcode[]") {
            let barcodeValue = event.target.value.trim().toUpperCase();

            if (!barcodePattern.test(barcodeValue)) {
                showError(event.target, "Invalid barcode format!");
                event.target.style.border = "2px solid red";
            } else {
                barcodeList.add(barcodeValue);
                event.target.style.border = "2px solid green";
                clearError(event.target);
            }
            validateForm();
        }
    });

    // Add More Rows
    document.getElementById("addRow").addEventListener("click", function () {
        let newRow = `<tr>
            <td><input type="text" class="form-control barcode" name="barcode[]" placeholder="Enter barcode" oninput="this.value = this.value.toUpperCase()" required></td>
            <td>
                <select class="form-control" name="exchangeReason[]" required>
                    <option value="">Select Reason</option>
                    <option value="Colour Fade">Colour Fade</option>
                    <option value="Damage/Defective">Damage/Defective</option>
                    <option value="Offer Issue">Offer Issue</option>
                    <option value="Colour Exchange">Colour Exchange</option>
                    <option value="Size Exchange">Size Exchange</option>
                    <option value="Wrong Billing">Wrong Billing</option>
                    <option value="Oneclick Exchange">Oneclick Exchange</option>
                    <option value="Other">Other</option>
                </select>
            </td>
<td>
              <select class="form-control" name="division[]" required>
                <option value="">Select Division</option>
                <option value="Mens">Mens</option>
                <option value="Ladies">Ladies</option>
                <option value="Boys">Boys</option>
                <option value="Girls">Girls</option>
                <option value="Infant">Infant</option>
                <option value="Footmart">Footmart</option>
                <option value="HomeMart">HomeMart</option>
                <option value="Lifestyle">Lifestyle</option>
                <option value="Lifestyle NonApps">Lifestyle NonApps</option>
                <option value="Toys n Games">Toys n Games</option>
                <option value="Smart Gadgets">Smart Gadgets</option>
                <option value="FMCG Food">FMCG Food</option>
                <option value="FMCG Non Food">FMCG Non Food</option>
                <option value="FMCG Staple">FMCG Staple</option>
              </select>
            </td>
     

            <td><input type="number" class="form-control" name="exchangeQty[]" placeholder="Qty"  min="0" step="0.01" required></td>
            <td><input type="number" class="form-control" name="mrp[]" step="0.01" min="0" placeholder="MRP" required></td>
            <td><img src="../img/cancel.png" class="removeRow" width="25px"></td>
        </tr>`;
        barcodeContainer.insertAdjacentHTML("beforeend", newRow);
    });

    // Remove Row
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("removeRow") && event.target.closest("#exchangeTable")) {
            if (barcodeContainer.childElementCount > 1) {
                let barcodeInput = event.target.closest("tr").querySelector("input[name='barcode[]']");
                if (barcodeInput) barcodeList.delete(barcodeInput.value);
                event.target.closest("tr").remove();
            } else {
                alert("At least one row is required.");
            }
        }
        validateForm();
    });

});










// -----------------------------------------------------------------------------------------------------------------------------------



</script> 








            <div class="tab-pane container-fluid fade" id="menu3">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>

                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php

$sql = "SELECT 
            er.id AS exchange_id, 
            er.exchange_date, 
            er.bill_no, 
            er.bill_date, 
            er.credit_note, 
            er.gate_pass, 
            er.customer_mobile, 
            er.sensor_tag, 
            er.store_id, 
            er.s1 AS s1_created_by, 
            er.s1_created_on  AS s1_created_on,  
            er.status AS exchange_status,
            epd.id AS product_id, 
            epd.record_id, 
            epd.exchange_reason, 
            epd.barcode, 
            epd.division, 
            epd.exchange_qty, 
            epd.mrp, 
            epd.s1 AS product_s1, 
            epd.s1_created_on AS product_s1_created_on, 
            epd.s2, 
            epd.s2_created_on, 
            epd.status AS product_status
        FROM exchange_records er
        JOIN exchange_record_product_details epd ON er.id = epd.record_id
        WHERE er.store_id = '$current_store_id' 
        AND epd.status = '1' ORDER BY epd.id DESC";


$result = mysqli_query($conn, $sql);
    ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                


             <th>#</th>
            <th>Exchange Date</th>
            <th>Bill No</th>
            <th>Bill Date</th>
            <th>Credit Note</th>
            <th>Gate Pass</th>
            <th>Customer Mobile</th>
            <th>Sensor Tag</th>
            <th>Exchange Reason</th>
            <th>Barcode</th>
            <th>Division</th>
            <th>Exchange Qty</th>
            <th>MRP</th>
            <th>Created By(S1)</th>
            <th>Created on</th>
            <th>Edit</th>


           
                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            $c = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $exchange_product_id = $row['product_id'];
                    $store_id = $row['store_id'];
                    $exchange_id=$row["exchange_id"];
                   
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                 echo   "<td>".date('d-m-Y', strtotime($row['exchange_date']))."</td>";
                  echo   "<td>".$row['bill_no']."</td>";
                  echo  "<td>".date('d-m-Y', strtotime($row['bill_date']))."</td>";
                   echo "<td>{$row['credit_note']}</td>
                    <td>{$row['gate_pass']}</td>
                    <td>{$row['customer_mobile']}</td>
                    <td>{$row['sensor_tag']}</td>
                    <td>{$row['exchange_reason']}</td>
                    <td>{$row['barcode']}</td>
                    <td>{$row['division']}</td>
                    <td>{$row['exchange_qty']}</td>
                    <td>{$row['mrp']}</td>
                    <td>{$row['s1_created_by']}</td>";
                   echo "<td>".dateForm($row['s1_created_on'])."</td>";

                   echo '<td><img src="../img/edit.png" width="20px"  class="editExchangeBtn" data-id="'.$exchange_id.'">';

                    echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $exchange_product_id . "'></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
            </div>





            <div class="modal fade" id="editExchangeModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Exchange Record</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body" id="editModalBody">
        <!-- The form will be loaded here via AJAX -->
      </div>
    </div>
  </div>
</div>


<script>
$(document).on('click', '.editExchangeBtn', function () {
    const recordId = $(this).data('id');
// alert(recordId);
    $.ajax({
        url: '../controllers/ajax/ajax_exchange_edit_page.php',
        method: 'POST',
        data: { id: recordId },
        success: function (response) {
            $('#editModalBody').html(response);
            $('#editExchangeModal').modal('show');


 const billNo = document.getElementById("editBillNo");
const creditNote = document.getElementById("editCreditNote");
const mobile = document.getElementById("editCustomerMobile");
const empCode = document.getElementById("editEmpcode1");



const billNoPattern = /^(M\d{6}-\d{4}-[A-Z]\d{2}|Z[A-Z0-9]{15})$/;
    const creditNotePattern = /^[A-Z]{2}\d{5}-\d{4}-[A-Z]\d{2}$/;
    const mobilePattern = /^[6-9]\d{9}$/; // Must start with 6-9 and be 10 digits long
    const consecutivePattern = /(.)\1{8}/; // Restrict 8 consecutive identical digits
    const barcodePattern = /^(890\d{10}|888\d{10}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7})$/; // Example barcode pattern



// Bill No Validation
billNo.addEventListener("input", () => {
    if (!billNoPattern.test(billNo.value.trim())) {
        billNo.style.border = "2px solid red";
        billNo.setCustomValidity("Invalid Bill No (M123456-1234-X12 or Z1234567P1234567)");
    } else {
        billNo.style.border = "2px solid green";
        billNo.setCustomValidity("");
    }
});

// Credit Note Validation
creditNote.addEventListener("input", () => {
    if (!creditNotePattern.test(creditNote.value.trim())) {
        creditNote.style.border = "2px solid red";
        creditNote.setCustomValidity("Invalid Credit Note format (e.g. XX12345-1234-X12)");
    } else {
        creditNote.style.border = "2px solid green";
        creditNote.setCustomValidity("");
    }
});

// Mobile No Validation
mobile.addEventListener("input", () => {
    const value = mobile.value.trim();
    if (!mobilePattern.test(value)) {
        mobile.style.border = "2px solid red";
        mobile.setCustomValidity("Mobile must be 10 digits and start with 6-9");
    } else if (consecutivePattern.test(value)) {
        mobile.style.border = "2px solid red";
        mobile.setCustomValidity("Mobile number can't contain 5 or more repeating digits");
    } else {
        mobile.style.border = "2px solid green";
        mobile.setCustomValidity("");
    }
});

// Employee Code AJAX Validation
empCode.addEventListener("input", () => {
    const value = empCode.value.trim();
    if (value === "") {
        empCode.style.border = "2px solid red";
        empCode.setCustomValidity("Employee code required");
        return;
    }

    $.get("../controllers/ajax/ajax_validate_emp_code_category_wise.php", 
    { employee_code: value, type:"edit" }, function (response) {
        if (response.trim() === "1") {
            empCode.style.border = "2px solid green";
            empCode.setCustomValidity("");
        } else {
            empCode.style.border = "2px solid red";
            empCode.setCustomValidity("Invalid Employee Code");
        }
    });
});

// Prevent submit if any field is invalid
const form = document.getElementById("exchange_edit_form");
form.addEventListener("submit", function (e) {
    if (!billNo.checkValidity() || !creditNote.checkValidity() || !mobile.checkValidity() || !empCode.checkValidity()) {
        e.preventDefault();
        billNo.reportValidity();
        creditNote.reportValidity();
        mobile.reportValidity();
        empCode.reportValidity();
    }
});















        // ?? Rebind after modal content is loaded
        const tableBody = document.querySelector("#editExchangeTable tbody");
        const addBtn = document.getElementById("addMoreItem");

        if (addBtn) {
          addBtn.addEventListener("click", function () {
            const newRow = document.createElement("tr");

            newRow.innerHTML = `
              <td><input type="text" name="barcode[]" oninput="this.value = this.value.toUpperCase();" class="form-control" required></td>
              <td>
                <select name="exchangeReason[]" class="form-control" required>
                  <option value="">Select Reason</option>
                  <option value="Colour Fade">Colour Fade</option>
                  <option value="Damage/Defective">Damage/Defective</option>
                  <option value="Offer Issue">Offer Issue</option>
                  <option value="Colour Exchange">Colour Exchange</option>
                  <option value="Size Exchange">Size Exchange</option>
                  <option value="Wrong Billing">Wrong Billing</option>
                  <option value="Oneclick Exchange">Oneclick Exchange</option>
                  <option value="Other">Other</option>
                </select>
              </td>
              <td>
                <select name="division[]" class="form-control" required>
                  <option value="">Select Division</option>
                  <option value="Mens">Mens</option>
                  <option value="Ladies">Ladies</option>
                  <option value="Boys">Boys</option>
                  <option value="Girls">Girls</option>
                  <option value="Infant">Infant</option>
                  <option value="Footmart">Footmart</option>
                  <option value="HomeMart">HomeMart</option>
                  <option value="Lifestyle">Lifestyle</option>
                  <option value="Lifestyle NonApps">Lifestyle NonApps</option>
                  <option value="Toys n Games">Toys n Games</option>
                  <option value="Smart Gadgets">Smart Gadgets</option>
                  <option value="FMCG Food">FMCG Food</option>
                  <option value="FMCG Non Food">FMCG Non Food</option>
                  <option value="FMCG Staple">FMCG Staple</option>
                </select>
              </td>
              <td><input type="number" name="exchangeQty[]" class="form-control" required></td>
              <td><input type="number" name="mrp[]" class="form-control" step="any" required></td>
              <td><img src="../img/cancel.png" width="20px" class="removeRow"></td>
            `;

            tableBody.appendChild(newRow);
          });
        }

        if (tableBody) {
  tableBody.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow")) {
      const rows = tableBody.querySelectorAll("tr");

      if (rows.length <= 1) {
        alert("At least one row is required.");
        return; // prevent deletion
      }

      e.target.closest("tr").remove();
    }
  });
}
    }
    });
});




</script>







            <!-- ///////////////////////////////EDIT SCRIPT///////////////////////////////// -->


            <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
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
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);" autocomplete="new_password">
                                    <span id="checker_form_feedback"></span>
                            </div>  
                        </div>
                            

<hr>



                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Bill No</th>
                        <th>Bill Date</th>
                        <th>Barcode</th>
                        <th>Division</th>
                        <th>Exchange Qty</th>
                        <th>MRP</th>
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

<script>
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

</script>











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

            document.getElementById("submitChecked").addEventListener("click", function() {
                selectedRows.length = 0; // Clear previous selections
                document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                    const row = checkbox.closest("tr");
                    const rowData = {
                        id: checkbox.value,
                        a: row.cells[2].innerText,
                        b: row.cells[3].innerText,
                        c: row.cells[9].innerText,  
                        d: row.cells[10].innerText,
                        e: row.cells[11].innerText,
                        f: row.cells[12].innerText,
                        s1: row.cells[13].innerText,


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
                    <td>${row.a}</td>
                    <td>${row.b}</td>
                      <td>${row.c}</td>
                        <td>${row.d}</td>
                          <td>${row.e}</td>
                              <td>${row.f}</td>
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
                        const s1 = row.cells[7].innerText.toLowerCase();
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
                    const s1 = row.cells[7].innerText.toLowerCase();
                    // const s2 = row.cells[7].innerText.toLowerCase();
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
                form.action = "../controllers/check_verify_data_for_exchange.php";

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







    
    <div class="modal fade" id="barcodeModal" tabindex="-1" role="dialog" aria-labelledby="barcodeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

     <!-- Modal Header  -->
      <div class="modal-header">
        <h4 class="modal-title" id="barcodeModalLabel">Barcodes</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
      <ul id="barcode-list" class="list-group"></ul>
      </div>

      <!-- Modal footer -->
     <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div> 


    <script>
        // Fetch barcodes when "Total Barcodes" is clicked
        $(document).on('click', '.view-barcodes', function() {
            const recordId = $(this).data('id');
            $('#barcode-list').html('Loading...');

            $.ajax({
                url: '../controllers/ajax/ajax_get_exchange_barcodes.php',
                type: 'GET',
                data: { record_id: recordId },
                success: function(data) {
                    const barcodes = JSON.parse(data);
                    $('#barcode-list').empty();
                    if (barcodes.length > 0) {
                        barcodes.forEach(barcode => {
                            $('#barcode-list').append(`<li class="list-group-item">${barcode}</li>`);
                        });
                    } else {
                        $('#barcode-list').html('<li class="list-group-item">No barcodes found</li>');
                    }

                    // $("#barcodeModal").show();
                }
            });

          
        });



        // Fix close button issue
$(document).ready(function () {
    $(".close, .btn-danger").click(function () {
        $("#barcodeModal").modal("hide");
    });
});
</script>

















































































































































































<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////DELIVERED AND VERIFIED DATa//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




            

<div class="tab-pane container-fluid fade" id="menu4">
                <br>
       

                <?php
   

$sql = "SELECT 
            er.id AS exchange_id, 
            er.exchange_date, 
            er.bill_no, 
            er.bill_date, 
            er.credit_note, 
            er.gate_pass, 
            er.customer_mobile, 
            er.sensor_tag, 
            er.store_id, 
            er.s1 AS s1_created_by, 
            er.s1_created_on AS s1_created_on, 
            er.status AS exchange_status,
            epd.id AS product_id, 
            epd.record_id, 
            epd.exchange_reason, 
            epd.barcode, 
            epd.division, 
            epd.exchange_qty, 
            epd.mrp, 
            epd.s1 AS product_s1, 
            epd.s1_created_on AS product_s1_created_on, 
            epd.s2 AS product_s2, 
            epd.s2_created_on AS product_s2_created_on, 
            epd.status AS product_status
        FROM exchange_records er
        JOIN exchange_record_product_details epd ON er.id = epd.record_id
        WHERE er.store_id = '$current_store_id' 
        AND epd.status = '2' ORDER BY epd.id DESC";
$result = mysqli_query($conn, $sql);
    ?>
                <table class="table table-striped table-sm">
                    <thead>
                    <th>#</th>
            <th>Exchange Date</th>
            <th>Bill No</th>
            <th>Bill Date</th>
            <th>Credit Note</th>
            <th>Gate Pass</th>
            <th>Customer Mobile</th>
            <th>Sensor Tag</th>
            <th>Exchange Reason</th>
            <th>Barcode</th>
            <th>Division</th>
            <th>Exchange Qty</th>
            <th>MRP</th>
            <th>Created By(S1)</th>
            <th>Created ON(S1)</th>
            <th>Checked By(S2)</th>
            <th>Created ON(S2)</th>
                    </thead>
                    <tbody>
                        <?php
            $c = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
              
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo   "<td>".date('d-m-Y', strtotime($row['exchange_date']))."</td>";
                    echo   "<td>".$row['bill_no']."</td>";
                    echo  "<td>".date('d-m-Y', strtotime($row['bill_date']))."</td>";
                     echo "<td>{$row['credit_note']}</td>
                      <td>{$row['gate_pass']}</td>
                      <td>{$row['customer_mobile']}</td>
                      <td>{$row['sensor_tag']}</td>
                      <td>{$row['exchange_reason']}</td>
                      <td>{$row['barcode']}</td>
                      <td>{$row['division']}</td>
                      <td>{$row['exchange_qty']}</td>
                      <td>{$row['mrp']}</td>
                      <td>{$row['s1_created_by']}</td>";
                     echo "<td>".dateForm($row['s1_created_on'])."</td>";
                    echo "<td>" . $row['product_s2'] . "</td>";
                    echo "<td>".dateForm($row['product_s2_created_on'])."</td>";

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='16' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
            </div>







         































































































        </div>
    </main>










</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


function check_employee_code(empCode,type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
          url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        data: { employee_code: empCode,type: type_of_submit }, // Data to send (as a key-value object)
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





    document.addEventListener("DOMContentLoaded", function () {


        const buttonform = document.getElementById('exchange_add');
        buttonform.disabled = true;


        const proceedButton = document.getElementById('proceedButton');
        proceedButton.disabled = true;
        


});










    // });
</script>
<script>
    // Attach an event listener to the form's submit event
    document.getElementById("exchange_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    
</script>
</html>

    <?php include '../includes/footer.php'; ?>
<?php
// ✅ Safely close connection after all work is done
if (isset($conn)) {
    mysqli_close($conn);
}
?>