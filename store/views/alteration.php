<?php
ob_start();
include '../includes/check.php';

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Alteration</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <?php include '../includes/backdate_otp_component.php'; ?>
   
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



    </style>


</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Alteration Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Alteration</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Pending </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Delivered (Unchecked)</a>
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




                  


 <form method="POST" id="add_alterations_form"  action="../controllers/alteration_add.php" autocomplete="off">
    <div class="row">
        <div class="col-md-6">


            <div class="form-group">
    <label for="alterationDate">Date</label>
  
    
     <div class="input-group date" id="alterationDate" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#alterationDate" id="alterationDate"
      name="alterationDate" required/>
      <div class="input-group-append" data-target="#alterationDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>
    
    
    <small id="dateWarning" style="color: red; display: none;">
        You are entering back-dated data.  In the future, you can’t enter back date without admin approval. 
    </small>
</div>

<script>
    

$(function () {
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize current date to ignore time

    const minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit

    // Initialize the datetime picker with max date as today
    $('#alterationDate').datetimepicker({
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

    // Initialize the Planned Delivery Date picker (default min = today)
    $('#alterationDeliveryDate').datetimepicker({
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
        minDate: today // Block old dates
    });

    // Add event listener for alterationDate changes
    $('#alterationDate').on('change.datetimepicker', function (e) {
        const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

        if (selectedDate && selectedDate < today) {
            $('#dateWarning').show(); // Show the warning

               
            //    $('#add_alterations_btn').hide();
            //    $('#page_name').empty('');
            //    $('#page_name').val('Alteration Register');
            //    $('#backdateApprovalModal').modal('show');
        } else {
            $('#dateWarning').hide(); // Hide the warning
            // $('#add_alterations_btn').show();
        }

        // Update the minimum date for Planned Delivery Date based on Alteration Date
        if (selectedDate) {
            $('#alterationDeliveryDate').datetimepicker('minDate', selectedDate);
        }
    });

    // Add event listener for alterationDeliveryDate changes
    $('#alterationDeliveryDate').on('change.datetimepicker', function (e) {
        const alterationDate = $('#alterationDate').data("datetimepicker").date();
        const selectedDeliveryDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

        if (alterationDate && selectedDeliveryDate && selectedDeliveryDate < alterationDate.toDate()) {
            alert("Planned Delivery Date cannot be before the Alteration Date.");
            $('#alterationDeliveryDate').val(''); // Clear invalid date
        }
    });
});



</script>
        </div>
        <div class="col-md-6">
            <div class="form-group">
            <label for="bill_no">Bill No</label>
                <input
                    type="text"
                    class="form-control"
                    id="bill_no"
                    name="bill_no"
                    required
                    placeholder="M123456-1234-A12" style="text-transform: uppercase;"
    oninput="this.value = this.value.toUpperCase()"
                />
                <div class="invalid-feedback">Invalid Bill No! Format: M123456-1234-A12.</div>
                <div class="valid-feedback">Looks good!</div>
            </div>
        </div>
    </div>





<hr>

    <div class="row">
       
 
        <div class="col-md-6">
            <div class="form-group">
                <label for="alterationCustomerName">Customer Name</label>
                <input type="text" class="form-control" id="alterationCustomerName" required name="alterationCustomerName">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="alterationCustomerMobNo">Customer Mob No</label>
                
                 <input type="text" class="form-control" id="alterationCustomerMobNo" name="alterationCustomerMobNo" 
        required pattern="^[6-9][0-9]{9}$" maxlength="10"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
        
        
                <!--<input type="number" class="form-control" min="6000000000" max="9999999999"  id="alterationCustomerMobNo" name="alterationCustomerMobNo" required>-->
                    <!-- Customer Mobile Validation Error -->
<!--<p id="mobileError" class="error text-danger mt-2" style="display:none;">Invalid Mobile Number (must be 10 digits and start with 6-9).</p>-->
            </div>
        </div>

    </div>
<hr>






    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="alterationItemName">Item Name</label>
                <input type="text" class="form-control" id="alterationItemName" required name="alterationItemName">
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


        <div class="col-md-3">
            <div class="form-group">
                <label for="alterationQty">Qty</label>
                <input type="number" min="1" class="form-control" required id="alterationQty" name="alterationQty">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="alterationRemark">Alteration Remark</label>
                <select class="form-control" id="alterationRemark" required name="alterationRemark">
                    <option value="">Select</option>
                    <option value="Length Alteration">Length Alteration</option>
                    <option value="Side Tapering">Side Tapering</option>
                </select>
            </div>
        </div>

    </div>








    <div class="row">
    <div class="col-md-12">


                <label for="barcode" class="form-label">(SCAN) or (Type & press TAB)</label>
                <input type="text" class="form-control" id="barcode"  placeholder="Starts with 890 max 13 numerics, 
 Starts with VM (Max 7 numeric),
 Starts with VR (Max 7 numeric),
 Starts with  H (Max 7 numeric),
 Starts with  A (Max 7 numeric)">
<!-- Barcode Validation Error -->
<p id="barcodeError" class="error text-danger mt-2" style="display:none;">At least one barcode is required.</p>

            <div id="barcode-entries" class="mt-3"></div>




    </div>
</div>

<hr>



    <div class="row">
    
        <div class="col-md-6">
            <div class="form-group">
                <label for="alterationDeliveryDate">Planned Delivery Date</label>
                <!-- <input type="date" class="form-control" id="alterationDeliveryDate" required name="alterationDeliveryDate"> -->

                <div class="input-group date" id="alterationDeliveryDate" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#alterationDeliveryDate" id="alterationDeliveryDate"
      name="alterationDeliveryDate" required/>
      <div class="input-group-append" data-target="#alterationDeliveryDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>


            </div>
        </div>




        <div class="col-md-6">
            <div class="form-group">
                <label for="empcode1">Employee Code</label>
                <input type="password" class="form-control" id="empcode1" name="emp_code" 
                        required onfocus="this.removeAttribute('readonly');"  autocomplete="new-password">
                        <!-- oninput="disableMainForm(this.value);" -->
                <span id="add_form_feedback"></span>
            </div>
        </div>

    </div>



    <div class="row">
        
        <div class="col-md-12 d-flex align-items-end">
            <button class="btn btn-block" id="add_alterations_btn" style="background-color: #CD5D67; color:#fff;"
                type="submit">Submit</button>
        </div>
    </div>
</form>
                </div>
            </div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    let barcodeInput = document.getElementById("barcode");
    let barcodeContainer = document.getElementById("barcode-entries");
    let submitButton = document.getElementById("add_alterations_btn");
    let empCodeInput = document.getElementById("empcode1");
    let billNoInput = document.getElementById("bill_no");
    let mobileInput = document.getElementById("alterationCustomerMobNo");
    let feedbackElement = document.getElementById("add_form_feedback");

    const billNoPattern = /^M\d{6}-\d{4}-[A-Z]\d{2}$/;
    const mobilePattern = /^[6-9]\d{9}$/;
    const consecutiveDigitsPattern = /(.)\1{7}/; // Prevents seven identical consecutive digits

    let barcodeError = document.createElement("div");
    barcodeError.style.color = "red";
    barcodeError.style.fontSize = "14px";
    barcodeError.style.display = "none";
    barcodeError.textContent = "At least one barcode is required.";
    barcodeContainer.parentNode.appendChild(barcodeError);

    let mobileError = document.createElement("div");
    mobileError.style.color = "red";
    mobileError.style.fontSize = "14px";
    mobileError.style.display = "none";
    mobileError.textContent = "Mobile Number must be 10 digits and start with 6-9 and No 8 consecutive identical digits.";
    mobileInput.parentNode.appendChild(mobileError);



    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



    

  if (!barcodeInput || !barcodeContainer) {
        console.error("Barcode input field or barcode-entries div is missing!");
        return;
    }

    let manualTyping = false; // Track manual typing


      // Convert input to uppercase dynamically
      barcodeInput.addEventListener("input", function () {
        this.value = this.value.toUpperCase(); // Ensure uppercase input
        manualTyping = true;
    });

    
    // Handle keydown event for Enter or Tab
    barcodeInput.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault(); // Prevent form submission
            processBarcode(barcodeInput, false);
        }
        if (event.key === "Tab") {
            if (manualTyping) {
                event.preventDefault(); // Prevent focus from jumping to the next field
                processBarcode(barcodeInput, false); // Force re-focus on barcode field
            } else {
                processBarcode(barcodeInput, true); // Allow Tab to move focus if scanned
            }
        }
    });

    // Detect manual typing
    barcodeInput.addEventListener("input", function () {
        manualTyping = true;
    });

    // Process barcode when user clicks away
    barcodeInput.addEventListener("blur", function () {
        if (manualTyping) {
            setTimeout(() => barcodeInput.focus(), 10); // Ensure focus is retained after blur
            processBarcode(barcodeInput, false);
        }
    });

    function processBarcode(inputElement, allowTab) {
        const barcodeValue = inputElement.value.trim().toUpperCase();
        const barcodePattern = /^(890\d{10}|VM\d{4,7}|VR\d{4,7}|H\d{4,7}|A\d{4,7})$/i;

        if (barcodeValue === "") return; // Ignore empty input

        if (barcodePattern.test(barcodeValue)) {
            // ✅ Valid barcode → Add to the list
            const newEntry = document.createElement("div");
            newEntry.classList.add("mb-2", "d-flex", "align-items-center");
            newEntry.innerHTML = `
                        <div class="input-group mb-3"><input type="text" class="form-control me-2" name="barcodes[]" value="${barcodeValue}" readonly>
                       <div class="input-group-append"> <span class="input-group-text"><button type="button" class="btn btn-danger btn-sm btn-block remove-barcode">x</button></span></div>
                    `;

            barcodeContainer.appendChild(newEntry);

            // Add event listener to remove barcode entry
            newEntry.querySelector("button").addEventListener("click", function () {
                newEntry.remove();
                validateForm();
            });

            // Clear input and refocus
            inputElement.value = "";
            manualTyping = false;

            if (allowTab) {
                moveToNextField(inputElement);
            } else {
                // inputElement.focus(); 
                setTimeout(() => inputElement.focus(), 10); // Retain focus on barcode field

            }
            validateBarcodeList();
            validateForm();
        } else {
            // ❌ Invalid barcode → Show alert, wait for user confirmation
            alert(`❌ Invalid Barcode Entered: ${barcodeValue}\n\nClick OK to clear and try again.`);
            inputElement.value = ""; // Only clear after user presses OK
            // inputElement.focus(); // Keep focus on barcode input

            setTimeout(() => inputElement.focus(), 10); // Ensure focus remains on barcode input
            manualTyping = false;
        }
    }   

    function moveToNextField(inputElement) {
        let formElements = document.querySelectorAll("input, select, textarea");
        let index = Array.prototype.indexOf.call(formElements, inputElement);
        if (index > -1 && index < formElements.length - 1) {
            formElements[index + 1].focus();
        }
    }
    




//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    function validateMobile() {
    

        let mobileValue = mobileInput.value.trim();
        let isValid = mobilePattern.test(mobileValue) && !consecutiveDigitsPattern.test(mobileValue);

        if (!isValid) {
            mobileError.style.display = "block";
            mobileInput.style.border = "2px solid red";
        } else {
            mobileError.style.display = "none";
            mobileInput.style.border = "2px solid green";
        }
        return isValid;


    }



    document.getElementById("add_alterations_form").addEventListener("submit", function (event) {
        if (barcodeContainer.children.length === 0) {
            barcodeError.style.display = "block";
            barcodeContainer.style.border = "2px solid red";
            event.preventDefault();
        }
        if (!validateMobile()) {
            event.preventDefault();
        }
    });

    function validateForm() {
        // let barcodeCount = barcodeContainer.children.length;
        const barcodeEntries = document.querySelectorAll('#barcode-entries input[name="barcodes[]"]');
        let barcodeCount=barcodeEntries.length;
        let empCode = empCodeInput.value.trim();
        let billNoValue = billNoInput.value.trim();
        let mobileValid = validateMobile();
        let isBillNoValid = billNoPattern.test(billNoValue);
        submitButton.disabled = barcodeCount === 0;
        if (isBillNoValid) {
            billNoInput.classList.remove("is-invalid");
            billNoInput.classList.add("is-valid");
        } else {
            billNoInput.classList.remove("is-valid");
            billNoInput.classList.add("is-invalid");
        }
        check_employee_code_type_of_submit(empCode,'insert', function (isEmpCodeValid) {
            submitButton.disabled = !(isBillNoValid && isEmpCodeValid && barcodeCount > 0 && mobileValid);
        });
    }

    function check_employee_code_type_of_submit(empCode,type_of_submit,callback) {
        if (!empCode) {
            feedbackElement.textContent = "Employee code is required.";
            feedbackElement.style.color = "red";
            callback(false);
            return;
        }
        $.ajax({
            type: "GET",
            // url: "../controllers/ajax/ajax_validate_emp_code.php",
            url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
            data: { employee_code: empCode,type:type_of_submit},
            cache: false,
            success: function (data) {
                if (data.trim() === "1") {
                    feedbackElement.textContent = "Employee code exists.";
                    feedbackElement.style.color = "green";
                    callback(true);
                } else {
                    feedbackElement.textContent = "Employee code is not valid.";
                    feedbackElement.style.color = "red";
                    callback(false);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error: " + error);
                feedbackElement.textContent = "Error checking employee code.";
                feedbackElement.style.color = "red";
                callback(false);
            }
        });
    }

    empCodeInput.addEventListener("input", function () {
        let empCode = empCodeInput.value.trim();
        check_employee_code_type_of_submit(empCode,'insert', function () {
            validateForm();
        });
    });

    billNoInput.addEventListener("input", validateForm);
    mobileInput.addEventListener("input", validateForm);
    barcodeContainer.addEventListener("DOMSubtreeModified", validateForm);
});
  
  

  console.log("Original"+maxBackDaysForEntryDateAllRegister);
</script>
























































































































<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////PENDING-DATA//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




            

            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
       

                <?php
    // $sql = "SELECT * FROM alteration_records where `store_id`='$current_store_id' AND `status`='1' ORDER BY `id` DESC";
    $sql="SELECT 
    ar.*, 
    COUNT(arb.id) AS total_barcode 
FROM 
    alteration_records ar
LEFT JOIN 
    alteration_records_barcodes arb 
ON 
    ar.id = arb.record_id
WHERE 
    ar.store_id = '$current_store_id' 
    AND ar.status = '1'
GROUP BY 
    ar.id
ORDER BY 
    ar.id DESC";
    $result = mysqli_query($conn, $sql);
    ?>
                <table class="table display table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date Created</th>
                            <th>Bill No</th>
                            <th>Item Name</th>
                            <th>Qty</th>
                            <th>Remark</th>
                            <th>Customer Name</th>
                            <th>Customer Mob No</th>
                            <th>Planned Delivery Date</th>
                            <th>Created By(S1)</th>
                            <th>Barcode</th>
                            <th>S1 Created</th>
                            <th>Action</th>
                           
                    
                        </tr>
                    </thead>
                  
                    <tbody>
                        <?php
            $c = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $id = $row['id'];
                    $store_id = $row['store_id'];
                    $delivery_status = $row['delivery_status'];
                    $total_barcodes=$row["total_barcode"];
$s1=$row['s1'];

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['alteration_date'])) . "</td>";
                    echo "<td>" . $row['bill_no'] . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";    
                    echo "<td>" . $row['remark'] . "</td>";
                    echo "<td>" . $row['customer_name'] . "</td>";
                    echo "<td>" . $row['customer_mob_no'] . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['expected_delivery_date'])) . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                    $emp_name=fetch_employeename_via_employee_code($conn, $row['s1']);
                   echo "<td>" . $emp_name . "</td>";
                     
                  
                    echo "<td><button class='btn btn-secondary btn-sm view-barcodes' data-id='{$id}' data-toggle='modal' data-target='#barcodeModal'>{$total_barcodes}</button></td>";

                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s1_created_on'])) . "</td>";

                          echo "<td><button class='btn' data-id='$id' data-alteration-date='" . date('Y-m-d', strtotime($row['alteration_date'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Deliver</button></td>";
                  
                   
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='14' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
            </div>






            <!-- Modal -->
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
          
            <form id="actionForm" action="../controllers/alteration_delivery_update.php" method="POST" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Update Delivery Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="deliveryDate">Delivery Date</label>
                        <!-- <input type="date" id="deliveryDate" name="delivery_date" class="form-control" required> -->

                        <div class="input-group date" id="deliveryDate" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#deliveryDate" id="deliveryDate"
      name="delivery_date" required/>
      <div class="input-group-append" data-target="#deliveryDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>


                    </div>
                     <!-- autocomplete="new-password" id="empCode" --> 
                    <div class="form-group">
                        <label for="empCode">Employee Code</label>
                        <input type="password"  oninput="disableDeliveryForm(this.value);" name="emp_code_for_delivery" class="form-control" placeholder="Enter Employee Code" onfocus="this.removeAttribute('readonly');"  autocomplete="new-password" required>
                        <span id="del_form_feedback"></span>
                    </div>

                    <input type="hidden" id="recordId" name="record_id">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn " style="background-color: #CD5D67; color:#fff;" id="submitDeliveryBtn" disabled>Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </form>

        </div>
    </div>
</div>







    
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
$(function () {
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Normalize time

    // Initialize the datetime picker globally
    $('#deliveryDate').datetimepicker({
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
        defaultDate: today,
    });
});

function setRecordId(button) {
    const recordId = button.getAttribute("data-id"); // Get record ID
    const alterationDate = button.getAttribute("data-alteration-date"); // Get alteration date

    // Set the hidden input value for record ID
    document.getElementById("recordId").value = recordId;

    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];

    // Get reference to the datetimepicker input
    const deliveryDateInput = $('#deliveryDate');

    // **Update existing datetimepicker instance instead of destroying it**
    deliveryDateInput.datetimepicker('minDate', alterationDate);
    deliveryDateInput.datetimepicker('maxDate', today);
    
    // **Set default value to today’s date**
    deliveryDateInput.val(today);

    console.log("Record ID set to:", recordId); // Debugging
    console.log("Date range set from:", alterationDate, "to:", today); // Debugging
}





function disableDeliveryForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('del_form_feedback');
    const submitButton = document.getElementById('submitDeliveryBtn');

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





        // Fetch barcodes when "Total Barcodes" is clicked
        $(document).on('click', '.view-barcodes', function() {
            const recordId = $(this).data('id');
            $('#barcode-list').html('Loading...');

            $.ajax({
                url: '../controllers/ajax/ajax_get_alteration_barcodes.php',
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

         




























































































































<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////Delivered But NoT VERIFIED////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->








            <div class="tab-pane container-fluid fade" id="menu3">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php
    // $sql = "SELECT * FROM alteration_records where store_id='$current_store_id' AND delivery_status='2' AND s3 ='0' ORDER BY `id` DESC";
   
   
    $sql="SELECT 
    ar.*, 
    COUNT(arb.id) AS total_barcode 
FROM 
    alteration_records ar
LEFT JOIN 
    alteration_records_barcodes arb 
ON 
    ar.id = arb.record_id
WHERE 
    ar.store_id = '$current_store_id' 
    AND ar.status = '2'
GROUP BY 
    ar.id
ORDER BY 
    ar.id DESC";
    $result = mysqli_query($conn, $sql);
    ?>
                <table class="table table-sm display" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Alteration Date</th>
                            <th>bill NO.</th>
                            <th>Item Name</th>
                            <th>Qty</th>
                            <th>Remark</th>
                            <th>Customer Name</th>
                            <th>Customer Mob No</th>
                            <th>Planned Delivery Date</th>
                            <th>Delivery Date</th>
                            <th>Created By(S1)</th>
                            <th>Delivered By(S2)</th>
                            <th>Edit</th>
                            <th>Barcode</th>
                            <th>S1 Created</th>
                            <th>S2 Created</th>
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
                    $id = $row['id'];
                    $store_id = $row['store_id'];
                    $delivery_status = $row['delivery_status'];
                    $total_barcodes=$row["total_barcode"];

                    echo "<tr id='row-".$id."'>";
                    echo "<td>" . $c . "</td>";
                    echo "<td class='alteration_date'>" . date('d-m-Y', strtotime($row['alteration_date'])) . "</td>";
                    echo "<td>" . $row['bill_no'] . "</td>";
                    echo "<td class='item_name'>" . $row['item_name'] . "</td>";
                    echo "<td class='qty'>" . $row['qty'] . "</td>";
                    echo "<td class='remark'>" . $row['remark'] . "</td>";
                    echo "<td class='customer_name'>" . $row['customer_name'] . "</td>";
                    echo "<td class='customer_mob_no'>" . $row['customer_mob_no'] . "</td>";
                    echo "<td class='expected_delivery_date'>" . date('d-m-Y', strtotime($row['expected_delivery_date'])) . "</td>";
                    echo "<td class='delivery_date'>" . date('d-m-Y', strtotime($row['delivery_date'])) . "</td>";

                      $emp_name_s1=fetch_employeename_via_employee_code($conn, $row['s1']);
                      $emp_name_s2=fetch_employeename_via_employee_code($conn, $row['s2']);

                   echo "<td>" . $emp_name_s1 . "</td>";
                   echo "<td>" . $emp_name_s2 . "</td>";

                    // echo "<td>" . $row['s1'] . "</td>";
                    // echo "<td>" . $row['s2'] . "</td>";


                    echo "<td><img src='../img/edit.png' width='25px'  class='edit-btn' 
                data-id='{$id}' 
                data-alteration_date='{$row['alteration_date']}' 
                data-item_name='{$row['item_name']}' 
                data-qty='{$row['qty']}' 
                data-remark='{$row['remark']}' 
                data-customer_name='{$row['customer_name']}' 
                data-customer_mob_no='{$row['customer_mob_no']}' 
                data-expected_delivery_date='{$row['expected_delivery_date']}' 
                data-delivery_date='{$row['delivery_date']}' 
                data-s1='{$row['s1']}' 
                data-s2='{$row['s2']}'
                data-toggle='modal' 
                data-target='#editModal'></td>";
                    echo "<td><button class='btn btn-secondary btn-sm view-barcodes' data-id='{$id}' data-toggle='modal' data-target='#barcodeModal'>{$total_barcodes}</button></td>";

                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s1_created_on'])) . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s2_created_on'])) . "</td>";

                    echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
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
                                <label for="inputText">Final Checking Done By</label>
                                <input type="password" id="inputText" class="form-control"
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);" onfocus="this.removeAttribute('readonly');"  autocomplete="new-password">
                                    <span id="checker_form_feedback"></span>
                            </div>
                            

<hr>



                            <h5>Selected Rows:</h5>
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Bill No</th>
                                        <th>Item Name</th>
                                        <th>Quantity</th>
                                        <th>Created By(S1)</th>
                                        <th>Delivered By(S2)</th>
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
                        bill_no: row.cells[2].innerText,
                        itemName: row.cells[3].innerText,
                        barcode: row.cells[4].innerText,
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
                        <td>${row.bill_no}</td>
                    <td>${row.itemName}</td>
                    <td>${row.barcode}</td>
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
                form.action = "../controllers/check_verify_data.php";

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
<!-- ------------------------------------------------------------------------------------  -->


<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Update TrackR - Alteration Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="../controllers/alteration_edit.php" method="POST" autocomplete="off">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="s1" id="edit_s1">
                    <input type="hidden" name="s2" id="edit_s2">

                    











   <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Item Name</label>
                    <div class="col-sm-6">
                    <input type="text" class="form-control" name="item_name" id="edit_item_name" required>
 </div>
                    </div>


                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Quantity:</label>
                    <div class="col-sm-6">
                    <input type="number" class="form-control" name="qty" id="edit_qty" required>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">
                    Remark </label>
                    <div class="col-sm-6">
                    <input type="text" class="form-control" name="remark" id="edit_remark">
                    </div>
                    </div>



                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Customer Name </label>
                    <div class="col-sm-6">
                    <input type="text" class="form-control" name="customer_name" id="edit_customer_name" required>
                    </div>
                    </div>

                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Customer Mobile</label>
                    <div class="col-sm-6">
                    <input type="text" class="form-control" name="customer_mob_no" id="edit_customer_mob_no" required>
                    </div>
                    </div>


                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Planned Delivery Date</label>
                    <div class="col-sm-6">
                    <input type="date" class="form-control" name="expected_delivery_date" id="edit_expected_delivery_date" required>
                    </div>
                    </div>

                   <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label">Delivery Date</label>
                    <div class="col-sm-6">
                    <input type="date" class="form-control" name="delivery_date" id="edit_delivery_date">
                    </div>
                    </div>


                    <div class="form-group row">
    <label for="emp_code" class="col-sm-4 col-form-label">Employee Code</label>
    <div class="col-sm-6">
        <input type="password" class="form-control" name="emp_code_for_edit" id="edit_emp_code"  autocomplete="new-password" required>
        <small id="empCodeError" class="text-danger"></small>
    </div>
</div>


                    <div class="form-group row">
                    <label for="inputField" class="col-sm-4 col-form-label"></label>
                    <div class="col-sm-6">
                    <button type="submit" id="updateBtn" class="btn btn-block" style="background-color: #CD5D67; color:#fff;" disabled>Update Record</button>
                    </div>
                    </div>

           
                </form>
            </div>
        </div>
    </div>
</div>




<script>
$(document).ready(function () {


    $("#updateBtn").prop("disabled", true);

// Validate Employee Code
$("#edit_emp_code").on("keyup", function () {
    var empCode = $(this).val();
    // var s1 = $("#edit_s1").val();
    // var s2 = $("#edit_s2").val();
console.log(empCode);
    // if (empCode.length > 2) { // Check only if at least 4 characters entered
    
        // if (empCode === s1 || empCode === s2) {
        //     $("#empCodeError").text("Employee Code cannot be the same as S1 or S2!");
        //     $("#updateBtn").prop("disabled", true);
        //     return;
        // } else{
           //  url: "../controllers/ajax/ajax_validate_emp_code.php",
        var type='verify';
        $.ajax({
                 url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
                 type: "GET",
                data: { employee_code: empCode,type:type},
                cache: false,
                success: function (response) {
                    console.log(response);
                    if (response.trim() === "1") {
                        $("#empCodeError").text("");
                        $("#updateBtn").prop("disabled", false);
                    } else {
                        $("#empCodeError").text("Invalid Employee Code!");
                        $("#updateBtn").prop("disabled", true);
                    }
                }
            });
        // }
    // } else {
    //     $("#empCodeError").text("Enter at least 3 characters.");
    //     $("#updateBtn").prop("disabled", true);
    // }
});




    $(".edit-btn").click(function () {
        $("#edit_id").val($(this).data("id"));
        $("#edit_alteration_date").val($(this).data("alteration_date"));
        $("#edit_item_name").val($(this).data("item_name"));
        $("#edit_qty").val($(this).data("qty"));
        $("#edit_remark").val($(this).data("remark"));
        $("#edit_customer_name").val($(this).data("customer_name"));
        $("#edit_customer_mob_no").val($(this).data("customer_mob_no"));
        $("#edit_expected_delivery_date").val($(this).data("expected_delivery_date"));
        $("#edit_delivery_date").val($(this).data("delivery_date"));
        $("#edit_s1").val($(this).data("s1"));
        $("#edit_s2").val($(this).data("s2"));
    });
});
</script>














































































































































































<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////DELIVERED AND VERIFIED DATa//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




            

<div class="tab-pane container-fluid fade" id="menu4">
                <br>
       

                <?php
    // $sql = "SELECT * FROM alteration_records where store_id='$current_store_id' AND delivery_status='2' AND s3 <>'0' ORDER BY `id` DESC";


    $sql="SELECT 
    ar.*, 
    COUNT(arb.id) AS total_barcode 
FROM 
    alteration_records ar
LEFT JOIN 
    alteration_records_barcodes arb 
ON 
    ar.id = arb.record_id
WHERE 
    ar.store_id = '$current_store_id' 
    AND ar.status = '3'
GROUP BY 
    ar.id
ORDER BY 
    ar.id DESC";

    $result = mysqli_query($conn, $sql);
    ?>
                <table class="table table-sm display" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date Created</th>
                            <th>Bill No</th>
                            <th>Item Name</th>
                            <th>Qty</th>
                            <th>Remark</th>
                            <th>Customer Name</th>
                            <th>Customer Mob No</th>
                            <th>Planned Delivery Date</th>
                            <th>Delivery Date</th>
                            <th>Created By(S1)</th>
                            <th>S1 Created</th>
                            <th>Delivered By(S2)</th>
                            <th>S2 Created</th>
                            <th>Verified By(S3)</th>
                            <th>S3 Created</th>
                            <th>Barcode</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
            $c = 0;
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $c++;
                    $id = $row['id'];
                    $store_id = $row['store_id'];
                    $delivery_status = $row['delivery_status'];
                    $total_barcodes=$row["total_barcode"];

                     $emp_name_s1=fetch_employeename_via_employee_code($conn, $row['s1']);
                      $emp_name_s2=fetch_employeename_via_employee_code($conn, $row['s2']);
$emp_name_s3=fetch_employeename_via_employee_code($conn, $row['s3']);

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['alteration_date'])) . "</td>";
                    echo "<td>" . $row['bill_no'] . "</td>";
                    echo "<td>" . $row['item_name'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>" . $row['remark'] . "</td>";
                    echo "<td>" . $row['customer_name'] . "</td>";
                    echo "<td>" . $row['customer_mob_no'] . "</td>";

                    echo "<td>" . date('d-m-Y', strtotime($row['expected_delivery_date'])) . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['delivery_date'])) . "</td>";
                    echo "<td>" . $emp_name_s1 . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s1_created_on'])) . "</td>";
                    echo "<td>" . $emp_name_s2 . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s2_created_on'])) . "</td>";
                    echo "<td>" . $emp_name_s3 . "</td>";
                    echo "<td>" . date('d-m-Y H:i', strtotime($row['s3_created_on'])) . "</td>";
                    echo "<td><button class='btn btn-secondary btn-sm view-barcodes' data-id='{$id}' data-toggle='modal' data-target='#barcodeModal'>{$total_barcodes}</button></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>
            </div>







         































































































        </div>
    </main>
    <?php 
    
    if (isset($conn)) {
    $conn->close(); // ✅ Close BEFORE footer
}
    
    include '../includes/footer.php'; ?>
</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


// function check_employee_code(empCode, callback) {
//     $.ajax({
//         type: "GET", // HTTP method
//         url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
//         data: { employee_code: empCode }, // Data to send (as a key-value object)
//         cache: false, // Prevent caching
//         success: function (data) { // Callback for successful response
//             callback(null, data); // Pass data to the callback
//         },
//         error: function (xhr, status, error) { // Callback for errors
//             console.error("Error: " + error);
//             callback(error); // Pass error to the callback
//         }
//     });
// }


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






    document.addEventListener("DOMContentLoaded", function () {


        const buttonform = document.getElementById('add_alterations_btn');
        buttonform.disabled = true;


        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
        submitDeliveryBtn.disabled = true;



        const proceedButton = document.getElementById('proceedButton');
        proceedButton.disabled = true;
        


});







    // });
</script>
<script>
    // Attach an event listener to the form's submit event
    document.getElementById("add_alterations_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    


</script>
</html>