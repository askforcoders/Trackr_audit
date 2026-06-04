<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Scrap</title>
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
            <h1 class="pageHeading h2">Scrap Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Scrap</a>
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











            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->





            <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">





                    <form method="POST" id="add_scrap_form" action="../controllers/scrap_add.php" autocomplete="off">
                        <div class="form-group row">
                            <div class="col-md-6">

                                <label for="alterationDate">Scrap Entry Date</label>
                                <div class="input-group date" id="scrapDate" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#scrapDate" id="scrapDate" name="scrapDate" required />
                                    <div class="input-group-append" data-target="#scrapDate"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>

                                <small id="dateWarning" style="color: red; display: none;">
                                    You are entering back-dated data. In the future, you can’t enter back date without
                                    admin approval.
                                </small>


                                <script>
                                    $(function () {
                                        const today = new Date();
                                        today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                        const formattedToday = moment(today).format('YYYY-MM-DD');

                                        const minDate = new Date();
                                        minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


                                        // Initialize the datetime picker with max date as today
                                        $('#scrapDate').datetimepicker({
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
                                        $('#scrapDate').on('change.datetimepicker', function (e) {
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


                                <label for="alterationCustomerName">Cashier Name</label>
                                <input type="text" class="form-control" id="cashier_name"
                                    placeholder="Enter Cashier Name" name="cashier_name" autocomplete="off" required>

                            </div>
                        </div>


                        <div class="form-group row">


                            <div class="col-md-6">
                                <label for="bill_no">Scrap POS Bill Number</label>
                                <input type="text" class="form-control" id="scrap_pos_bill_number"
                                    name="scrap_pos_bill_number" required
                                    placeholder="Enter Bill Number (e.g., M024658-1124-E50)" autocomplete="off"
                                    pattern="M\d{6}-\d{4}-[A-Z]\d{2}"
                                    title="Format: M followed by 6 digits, dash, 4 digits, dash, one capital letter followed by 2 digits (e.g., M024658-1124-E50)"
                                    style="text-transform: uppercase;"
                                    oninput="this.value = this.value.toUpperCase()" />
                                <small class="text-danger">Format : M024658-1124-E50</small>
                                <div class="invalid-feedback">Invalid Bill No!</div>
                                <div class="valid-feedback">Looks good!</div>


                            </div>
                            <div class="col-md-6">
                                <label for="scrap_bill_qty">Scrap Bill Quantity</label>
                                <input type="number" class="form-control" id="scrap_bill_qty" name="scrap_bill_qty"
                                    placeholder="Enter Quantity" required>
                            </div>


                        </div>
                        <hr>


                        <div class="form-group row">
                            <div class="form-group col-md-6">
                                <label for="scrap_bill_date">Scrap Bill Date</label>

                                <div class="input-group date" id="scrap_bill_date" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#scrap_bill_date" id="scrap_bill_date" name="scrap_bill_date"
                                        required />
                                    <div class="input-group-append" data-target="#scrap_bill_date"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>

                                <script>
                                    $(function () {
                                        const today = new Date();

                                        $('#scrap_bill_date').datetimepicker({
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
                                            // Replace with your desired minimum date
                                            maxDate: today,
                                            // minDate:minDate
                                        });
                                    });

                                </script>
                            </div>
                            <div class="col-md-6">
                                <label for="total_mrp_value">Total MRP Bill Value</label>
                                <input type="number" class="form-control" id="total_mrp_value" name="total_mrp_value"
                                    placeholder="Enter Total MRP Bill Value" step="any" required>
                            </div>
                        </div>




                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="final_bill_value">Final Bill Value</label>
                                <input type="number" class="form-control" id="final_bill_value" name="final_bill_value"
                                    placeholder="Enter Final Bill Value" step="any" required>
                            </div>
                            <div class="col-md-6">
                                <label for="total_discount_value">Total Discount Value</label>
                                <input type="number" class="form-control" id="total_discount_value"
                                    name="total_discount_value" placeholder="Enter Discount Value" step="any" required>
                            </div>
                        </div>





                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="vendor_phone_no">Scrap Vendor Phone Number</label>
                                <input type="text" class="form-control" id="vendor_phone_no" name="vendor_phone_no"
                                    placeholder="Enter Phone Number" pattern="[6-9]{1}[0-9]{9}" maxlength="10" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vendor_name">Scrap Vendor Name</label>
                                <input type="text" class="form-control" id="vendor_name" name="vendor_name"
                                    placeholder="Enter Vendor Name" required>
                            </div>
                        </div>



                        <div class="form-group row">
                            <div class="col-md-6">


                                <label for="empcode1">Approved By(Your Employee Code)</label>
                                <input type="password" class="form-control" id="empcode1" name="empcode1"
                                    oninput="disableMainForm(this.value);" required>
                                <span id="add_form_feedback"></span>



                            </div>

                            <div class="col-md-6">
                                <label for="scrap_details">Scrap Details</label>
                                <select class="form-control" id="scrap_details" name="scrap_details"
                                    placeholder="Enter Scrap Details" required>
                                    <option value="">Select</option>
                                    <option value="Regular Scrap Items">Regular Scrap Items</option>
                                    <option value="FMCG D&E">FMCG D&E</option>
                                    <option value="Non-Apps Damage">Non-Apps Damage</option>
                                    <option value="TSO Damage">TSO Damage</option>
                                </select>
                            </div>


                        </div>

                        <!-- <div class="form-group row">
            <div class="col-md-12">
                <label for="empcode1">Approved By(Your Employee Code)</label>
                <input type="text" class="form-control" id="empcode1" name="empcode1" 
                       oninput="disableMainForm(this.value);" required>
                <span id="add_form_feedback"></span>
            </div>
        </div> -->

                </div>

                <div class="row">

                    <div class="col-md-12 d-flex align-items-end">
                        <button class="btn btn-block" id="add_scrap_btn" style="background-color: #CD5D67; color:#fff;"
                            type="submit">Submit</button>
                    </div>
                </div>


                </form>
            </div>
            <!-- </div> -->


            <script>
                // Get references to input fields and button
                const billNoInput = document.getElementById("scrap_pos_bill_number");
                const empCodeInput = document.getElementById("empcode1");
                const feedbackElement = document.getElementById("add_form_feedback");
                const submitButton = document.getElementById("add_scrap_btn");
                const vendorMobileInput = document.getElementById("vendor_phone_no");
                const totalMrpValueInput = document.getElementById("total_mrp_value");
                const totalDiscountValueInput = document.getElementById("total_discount_value");
                const finalBillValueInput = document.getElementById("final_bill_value");

                // Validation patterns
                const billNoPattern = /^M\d{6}-\d{4}-[A-Z]\d{2}$/; // Bill No pattern
                const mobilePattern = /^[6-9]\d{9}$/; // Mobile number must start with 6-9 and be 10 digits
                const consecutiveDigitsPattern = /(.)\1{7}/; // Prevents four identical consecutive digits

                // Create error messages for discount and mobile validation
                const discountError = document.createElement("div");
                discountError.style.color = "red";
                discountError.style.fontSize = "14px";
                discountError.style.marginTop = "5px";
                discountError.style.display = "none"; // Initially hidden
                discountError.textContent = "❌ Discount cannot be greater than Total MRP Bill!";

                const mobileError = document.createElement("div");
                mobileError.style.color = "red";
                mobileError.style.fontSize = "14px";
                mobileError.style.marginTop = "5px";
                mobileError.style.display = "none"; // Initially hidden
                mobileError.textContent = " Invalid Mobile Number (must be 10 digits, start with 6-9, and no 8 consecutive identical digits).";

                // Append error messages below respective input fields
                totalDiscountValueInput.parentNode.appendChild(discountError);
                vendorMobileInput.parentNode.appendChild(mobileError);

                // Function to validate Bill No
                function validateBillNo() {
                    const isValid = billNoPattern.test(billNoInput.value);
                    toggleValidationClass(billNoInput, isValid);
                    return isValid;
                }

                // Function to validate Vendor Mobile Number
                function validateVendorMobile() {
                    const mobileValue = vendorMobileInput.value.trim();
                    const isValid = mobilePattern.test(mobileValue) && !consecutiveDigitsPattern.test(mobileValue);

                    if (!isValid) {
                        vendorMobileInput.classList.add("is-invalid");
                        mobileError.style.display = "block"; // Show error
                        submitButton.disabled = true;
                        return false;
                    } else {
                        vendorMobileInput.classList.remove("is-invalid");
                        mobileError.style.display = "none"; // Hide error
                        return true;
                    }
                }

                // Function to validate discount value
                function validateDiscountValue() {
                    const mrpValue = parseFloat(totalMrpValueInput.value) || 0;
                    const discountValue = parseFloat(totalDiscountValueInput.value) || 0;

                    if (discountValue > mrpValue) {
                        totalDiscountValueInput.classList.add("is-invalid"); // Add error styling
                        discountError.style.display = "block"; // Show error message
                        finalBillValueInput.value = "0.00"; // Reset final bill value
                        submitButton.disabled = true; // Disable form submission
                        return false;
                    } else {
                        totalDiscountValueInput.classList.remove("is-invalid");
                        discountError.style.display = "none"; // Hide error message
                        calculateFinalBillValue(); // Ensure final bill updates
                        return true;
                    }
                }

                // Function to calculate final bill value
                function calculateFinalBillValue() {
                    const mrpValue = parseFloat(totalMrpValueInput.value) || 0;
                    const discountValue = parseFloat(totalDiscountValueInput.value) || 0;

                    if (discountValue > mrpValue) {
                        finalBillValueInput.value = "0.00";
                    } else {
                        finalBillValueInput.value = (mrpValue - discountValue).toFixed(2);
                    }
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

                // Combined form validation
                function validateForm() {
                    const isBillNoValid = validateBillNo();
                    const isMobileValid = validateVendorMobile();
                    const isDiscountValid = validateDiscountValue();

                    validateEmployeeCode(function (isEmployeeCodeValid) {
                        // Enable or disable the Submit button based on all validations
                        submitButton.disabled = !(isBillNoValid && isMobileValid && isDiscountValid && isEmployeeCodeValid);
                    });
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

                // Attach event listeners to inputs
                billNoInput.addEventListener("input", validateForm);
                empCodeInput.addEventListener("input", validateForm);
                vendorMobileInput.addEventListener("input", validateForm);
                totalDiscountValueInput.addEventListener("input", validateForm);
                totalMrpValueInput.addEventListener("input", validateForm);

                // Form submission handler (Final Check Before Submission)
                document.getElementById("validation_form").addEventListener("submit", function (event) {
                    if (!validateDiscountValue()) {
                        event.preventDefault(); // Prevent form submission
                        alert("❌ Error: Total Discount Value cannot be greater than Total MRP Bill.");
                    }

                    if (!validateVendorMobile()) {
                        event.preventDefault(); // Prevent form submission
                        alert("❌ Error: Invalid Vendor Mobile Number.");
                    }

                    if (!validateBillNo()) {
                        event.preventDefault(); // Prevent form submission
                        alert("❌ Error: Invalid Bill Number Format.");
                    }
                });

            </script>





































































            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////PENDING-DATA//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






            <div class="tab-pane container-fluid fade" id="menu2">
                <br>


                <?php
                $sql = "SELECT * FROM `scrap_records` where `store_id`='$current_store_id' AND `status`='1' ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Vendor Name</th>
                            <th>Vendor Phone</th>
                            <th>Scrap Details</th>
                            <!-- <th>Item Details</th> -->
                            <th>POS Bill Number</th>
                            <th>POS Bill Date</th>

                            <th>Bill Qty</th>
                            <th>Bill MRP</th>
                            <th>Disc. Value</th>
                            <th>Total Amount</th>
                            <th>Created By(S1)</th>
                            <th>Created On(S1)</th>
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
                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['scrap_date'])) . "</td>";
                                echo "<td>" . $row['vendor_name'] . "</td>";
                                echo "<td>" . $row['vendor_phone_number'] . "</td>";
                                echo "<td>" . $row['scrap_details'] . "</td>";
                                // echo "<td>" . $row['item_details'] . "</td>";
                                echo "<td>" . $row['pos_bill_number'] . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['pos_bill_date'])) . "</td>";
                                echo "<td>" . $row['bill_qty'] . "</td>";
                                echo "<td>" . $row['total_mrp_value'] . "</td>";
                                echo "<td>" . $row['total_discount_value'] . "</td>";
                                echo "<td>" . $row['final_bill_value'] . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                echo "<td><button class='btn' data-id='$id' data-scrap-date='" . date('Y-m-d', strtotime($row['scrap_date'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Deliver</button></td>";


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
            <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form id="actionForm" action="../controllers/scrap_delivery_update.php" method="POST"
                            autocomplete="off">
                            <div class="modal-header">
                                <h4 class="modal-title" id="actionModalLabel">Scrap Delivery Status</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group row">
                                    <label for="scarp_delivery_date" class="col-md-4 col-form-label">Delivery
                                        Date</label>
                                    <div class="col-md-7">

                                        <div class="input-group time" id="scarp_delivery_date"
                                            data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input"
                                                name="scarp_delivery_date" id="scarp_delivery_date"
                                                data-target="#scarp_delivery_date" required />
                                            <div class="input-group-append" data-target="#scarp_delivery_date"
                                                data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="security_name" class="col-md-4 col-form-label">Security Name</label>
                                    <div class="col-md-7">
                                        <input type="text" id="security_name" name="security_name" class="form-control"
                                            required>
                                        <i><span class="text-danger">At the time of goods out</span></i>
                                    </div>
                                </div>
                                <!-- -->

                                <div class="form-group row">
                                    <label for="empCode" class="col-md-4 col-form-label">Filled By</label>
                                    <div class="col-md-7">
                                        <input type="password" id="empCode" oninput="disableDeliveryForm(this.value);"
                                            name="emp_code" class="form-control" placeholder="Enter Your Employee Code"
                                            required autocomplete="off">
                                        <span id="del_form_feedback"></span>
                                    </div>
                                </div>
                                <input type="hidden" id="recordId" name="record_id">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn " style="background-color: #CD5D67; color:#fff;"
                                    id="submitDeliveryBtn" disabled>Submit</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <script>


                $(function () {
                    const today = new Date(); // Get current date

                    $('#scarp_delivery_date').datetimepicker({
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
                        maxDate: today, // Set max date to today
                        defaultDate: today // Set default date to today
                    });
                });

                // Function to dynamically set minDate
                function setRecordId(button) {
                    const recordId = button.getAttribute("data-id"); // Get the record ID from the button
                    document.getElementById("recordId").value = recordId;
                    const issuanceDate = button.getAttribute('data-scrap-date'); // Get key-issuance-date
                    const datePickerInput = $('#scarp_delivery_date'); // Reference the input field

                    if (issuanceDate) {
                        // Dynamically update the minDate of the datetime picker
                        datePickerInput.datetimepicker('minDate', moment(issuanceDate));
                        datePickerInput.datetimepicker('defaultDate', moment(issuanceDate)); // Set default to issuanceDate if available
                        console.log('Min date dynamically set to:', issuanceDate); // Debugging
                    } else {
                        console.error('No issuance date found!');
                    }
                }




                function disableDeliveryForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('del_form_feedback');
                    const submitButton = document.getElementById('submitDeliveryBtn');

                    // Call the check_employee_code function with a callback
                    check_employee_code(empCode, 'insert', function (err, data) {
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






























































































































            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////Delivered But NoT VERIFIED////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->








            <div class="tab-pane container-fluid fade" id="menu3">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>

                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php
                $sql = "SELECT * FROM `scrap_records` WHERE `store_id`='$current_store_id' AND `status`='2' ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Scrap Date</th>
                            <th>Vendor Name</th>
                            <th>Vendor Phone</th>
                            <th>Scrap Details</th>
                            <!-- <th>Item Details</th> -->
                            <th>POS Bill Number</th>
                            <th>POS Bill Date</th>
                            <th>Bill Qty</th>
                            <th>Bill MRP</th>
                            <th>Disc. Value</th>
                            <th>Total Amount</th>
                            <th>Created By(S1)</th>
                            <th>Delivered By(S2)</th>
                            <th>Created On(S1)</th>
                            <th>Delivered On(S2)</th>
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
                                // $delivery_status = $row['delivery_status'];
                        



                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['scrap_date'])) . "</td>";
                                echo "<td>" . $row['vendor_name'] . "</td>";
                                echo "<td>" . $row['vendor_phone_number'] . "</td>";
                                echo "<td>" . $row['scrap_details'] . "</td>";
                                // echo "<td>" . $row['item_details'] . "</td>";
                                echo "<td>" . $row['pos_bill_number'] . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['pos_bill_date'])) . "</td>";
                                echo "<td>" . $row['bill_qty'] . "</td>";
                                echo "<td>" . $row['total_mrp_value'] . "</td>";
                                echo "<td>" . $row['total_discount_value'] . "</td>";
                                echo "<td>" . $row['final_bill_value'] . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo  "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                // echo "<td>" . $row['s2'] . "</td>";
                                echo  "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                echo "<td>" . dateForm($row['s2_created_on']) . "</td>";


                                echo "<td class='checkbox-column' style='display: none; text-align:right;'>

 <input type='checkbox' class='row-checkbox' value='" . $id . "'>
                                <span class='btn  edit-btn' 
                            data-id='{$row['id']}'
                            data-vendor_name='{$row['vendor_name']}'
                            data-vendor_phone='{$row['vendor_phone_number']}'
                            data-scrap_details='{$row['scrap_details']}'
                            data-pos_bill_number='{$row['pos_bill_number']}'
                            data-pos_bill_date='{$row['pos_bill_date']}'
                            data-bill_qty='{$row['bill_qty']}'
                            data-total_mrp_value='{$row['total_mrp_value']}'
                            data-total_discount_value='{$row['total_discount_value']}'
                            data-final_bill_value='{$row['final_bill_value']}'
                            data-toggle='modal' data-target='#editModal'>
                            <img height='15px' src='../img/pen.png'/>
                        </span>

 
                       
                        </td>";
                                echo "</tr>";



                            }
                        } else {
                            echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <script>
                $(document).ready(function () {
                    $(".edit-btn").click(function () {
                        $("#edit_id").val($(this).data("id"));
                        $("#edit_vendor_name").val($(this).data("vendor_name"));
                        $("#edit_vendor_phone").val($(this).data("vendor_phone"));
                        $("#edit_scrap_details").val($(this).data("scrap_details"));
                        $("#edit_pos_bill_number").val($(this).data("pos_bill_number"));
                        $("#edit_pos_bill_date").val($(this).data("pos_bill_date"));
                        $("#edit_bill_qty").val($(this).data("bill_qty"));
                    });
                });
            </script>


            <!-- Edit Modal -->
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Scrap Record</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <form id="editForm" action="../controllers/edit_scrap_record_before_verification.php"
                                method="POST">
                                <input type="hidden" name="id" id="edit_id">

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Vendor Name</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="vendor_name" id="edit_vendor_name"
                                            required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Vendor Phone</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="vendor_phone"
                                            id="edit_vendor_phone" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Scrap Details</label>
                                    <div class="col-md-8">
                                        <textarea class="form-control" name="scrap_details"
                                            id="edit_scrap_details"></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">POS Bill Number</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="pos_bill_number"
                                            id="edit_pos_bill_number">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">POS Bill Date</label>
                                    <div class="col-md-8">
                                        <input type="date" class="form-control" name="pos_bill_date"
                                            id="edit_pos_bill_date">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Bill Qty</label>
                                    <div class="col-md-8">
                                        <input type="number" class="form-control" name="bill_qty" id="edit_bill_qty">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Total MRP Value</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="total_mrp_value"
                                            id="edit_total_mrp_value">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Discount Value</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="total_discount_value"
                                            id="edit_total_discount_value">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Total Amount</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="final_bill_value"
                                            id="edit_final_bill_value">
                                    </div>
                                </div>





                                <div class="form-group row">
                                    <label class="col-md-4 col-form-label">Edited By</label>
                                    <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">
                          -->
                                    <div class="col-md-8">
                                        <input type="password" id="edited_by"
                                            oninput="disableEditBeforeVerificationForm(this.value);" name="edited_by"
                                            class="form-control" placeholder="Enter Employee Code" autocomplete="off"
                                            required>
                                        <span id="edit_form_feedback_verificaton"></span>
                                    </div>
                                </div>





                                <button type="submit" id="disableEditBeforeVerificationBtn" class="btn btn-block"
                                    style="background-color: #CD5D67; color:#fff;">Proceed</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    var editButtons = document.querySelectorAll(".edit-btn");

                    editButtons.forEach(function (button) {
                        button.addEventListener("click", function () {
                            document.getElementById("edit_id").value = this.dataset.id;
                            document.getElementById("edit_vendor_name").value = this.dataset.vendor_name;
                            document.getElementById("edit_vendor_phone").value = this.dataset.vendor_phone;
                            document.getElementById("edit_scrap_details").value = this.dataset.scrap_details;
                            document.getElementById("edit_pos_bill_number").value = this.dataset.pos_bill_number;
                            document.getElementById("edit_pos_bill_date").value = this.dataset.pos_bill_date;
                            document.getElementById("edit_bill_qty").value = this.dataset.bill_qty;
                            document.getElementById("edit_total_mrp_value").value = this.dataset.total_mrp_value;
                            document.getElementById("edit_total_discount_value").value = this.dataset.total_discount_value;
                            document.getElementById("edit_final_bill_value").value = this.dataset.final_bill_value;
                        });
                    });
                });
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


            <script>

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
                                    <input type="password" id="inputText" class="form-control" placeholder="Employee Code"
                                        oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>
                            </div>


                            <hr>



                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Scrap Details</th>
                                        <!-- <th>Item Details</th> -->
                                        <th>POS Bill Number</th>
                                        <th>POS Bill Date</th>
                                        <th>Bill Qty</th>
                                        <th>Total MRP Bill</th>
                                        <th>Created By(S1)</th>
                                        <th>Delivered By(S2)</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;"
                                id="proceedButton">Proceed</button>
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
                    check_employee_code(empCode, 'verify', function (err, data) {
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

                document.getElementById("toggleCheckboxes").addEventListener("click", function () {
                    const checkboxColumns = document.querySelectorAll(".checkbox-column");
                    checkboxColumns.forEach((column) => {
                        column.style.display = column.style.display === "none" ? "" : "none";
                    });

                    document.getElementById("submitChecked").style.display =
                        checkboxColumns[0].style.display === "" ? "inline-block" : "none";
                });

                document.getElementById("submitChecked").addEventListener("click", function () {
                    selectedRows.length = 0; // Clear previous selections
                    document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                        const row = checkbox.closest("tr");
                        const rowData = {
                            id: checkbox.value,
                            a: row.cells[4].innerText,
                            b: row.cells[5].innerText,
                            c: row.cells[6].innerText,
                            d: row.cells[7].innerText,
                            e: row.cells[8].innerText,
                            s1: row.cells[11].innerText,
                            s2: row.cells[12].innerText,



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
                    inputText.addEventListener("input", function () {
                        const text = inputText.value.trim().toLowerCase();
                        modalTableBody.querySelectorAll("tr").forEach((row) => {
                            const s1 = row.cells[6].innerText.toLowerCase();
                            const s2 = row.cells[7].innerText.toLowerCase();
                            if (s1.includes(text) || s2.includes(text)) {
                                row.style.backgroundColor = "red";
                            } else {
                                row.style.backgroundColor = "";
                            }
                        });
                    });
                });

                document.getElementById("proceedButton").addEventListener("click", function () {
                    const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                    const idsToProceed = [];

                    document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                        const s1 = row.cells[6].innerText.toLowerCase();
                        const s2 = row.cells[7].innerText.toLowerCase();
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
                    form.action = "../controllers/check_verify_scrap_data.php";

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
                document.getElementById("selectAllCheckbox").addEventListener("change", function () {
                    const isChecked = this.checked;
                    document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                        checkbox.checked = isChecked;
                    });
                });
            </script>





















































































































































































            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////DELIVERED AND VERIFIED DATa//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






            <div class="tab-pane container-fluid fade" id="menu4">
                <br>


                <?php
                $sql = "SELECT * FROM scrap_records where store_id='$current_store_id' AND `status`='3'  ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Vendor Name</th>
                            <th>Vendor Phone</th>
                            <th>Scrap Details</th>
                            <!-- <th>Item Details</th> -->
                            <th>POS Bill Number</th>
                            <th>POS Bill Date</th>

                            <th>Bill Qty</th>
                            <th>Bill MRP</th>
                            <th>Disc. Value</th>
                            <th>Total Amount</th>
                            <th>Created By(S1)</th>
                            <th>Delivered By(S2)</th>
                            <th>Verified By(S3)</th>
                            <th>Created On(S1)</th>
                            <th>Claimed On(S2)</th>
                            <th>Verified On(S3)</th>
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
                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['scrap_date'])) . "</td>";
                                echo "<td>" . $row['vendor_name'] . "</td>";
                                echo "<td>" . $row['vendor_phone_number'] . "</td>";
                                echo "<td>" . $row['scrap_details'] . "</td>";
                                // echo "<td>" . $row['item_details'] . "</td>";
                                echo "<td>" . $row['pos_bill_number'] . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['pos_bill_date'])) . "</td>";
                                echo "<td>" . $row['bill_qty'] . "</td>";
                                echo "<td>" . $row['total_mrp_value'] . "</td>";
                                echo "<td>" . $row['total_discount_value'] . "</td>";
                                echo "<td>" . $row['final_bill_value'] . "</td>";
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
                            }
                        } else {
                            echo "<tr><td colspan='15' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>







































































































        </div>
    </main>










    <?php include '../includes/footer.php'; ?>
</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


    function check_employee_code(empCode, type_of_submit, callback) {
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



    // to Use

    // check_employee_code(empCode, function (err, data) {
    //         if (err) {
    //             console.error("Error occurred:", err);

    //         } else {
    //             console.log("Employee Code Validation Result:", data);
    //         }
    //     });








    document.addEventListener("DOMContentLoaded", function () {


        const buttonform = document.getElementById('add_scrap_btn');
        buttonform.disabled = true;


        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
        submitDeliveryBtn.disabled = true;



        const proceedButton = document.getElementById('proceedButton');
        proceedButton.disabled = true;



        const disableEditBeforeVerificationBtn = document.getElementById('disableEditBeforeVerificationBtn');
        disableEditBeforeVerificationBtn.disabled = true;


    });





    // Attach an event listener to the form's submit event
    document.getElementById("add_scrap_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });

</script>

</html>