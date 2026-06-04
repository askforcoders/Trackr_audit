<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Visitors </title>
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
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Visitors </h1>
        </div>











        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ Visitors Data Creation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Unchecked </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>

                <form method="POST" action="../controllers/visitor_add.php" autocomplete="off"
                    id="visitor_add_btn_form">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="visitorDate">Visit Date</label>

                                <div class="input-group date" id="visitorDate" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#visitorDate" id="visitorDate" name="visitorDate" required />
                                    <div class="input-group-append" data-target="#visitorDate"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>


                                <small id="dateWarning" style="color: red; display: none;">
                                    You are entering back-dated data. In the future, you cant enter back date without
                                    admin approval.
                                </small>
                            </div>




                            <script>
                            $(function() {
                                const today = new Date();
                                today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                const formattedToday = moment(today).format('YYYY-MM-DD');

                                const minDate = new Date();
    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit

                                // Initialize the datetime picker with max date as today
                                $('#visitorDate').datetimepicker({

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
                                $('#visitorDate').on('change.datetimepicker', function(e) {
                                    const selectedDate = e.date ? new Date(e.date.format(
                                        'YYYY-MM-DD')) : null;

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
                            <div class="form-group">


                                <label for="entryTime">Visit Time</label>
                                <div class="input-group time" id="entryTime" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" name="entryTime"
                                        id="entryTime_input" data-target="#entryTime" required />
                                    <div class="input-group-append" data-target="#entryTime"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                    </div>
                                </div>

                                <script>
                                $(function() {
                                    const now = new Date();
                                    const formattedTime = moment(now).format(
                                    'HH:mm'); // Format time as 24-hour format

                                    $('#entryTime').datetimepicker({
                                        format: 'HH:mm', // 24-hour format
                                        stepping: 1, // Optional: increments by 1 minute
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

                                    // Set the current time in the input box
                                    $('#entryTime').find('input').val(formattedTime);
                                });
                                </script>



                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">


                                <label for="visitorName">Visitor Name</label>
                                <input type="text" class="form-control"
                                    oninput="this.value = this.value.replace(/[0-9]/g, '')" id="visitorName"
                                    name="visitorName" required>






                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <label for="contactNumber">Visitor Mobile</label>
                                <input type="text" class="form-control" id="contactNumber" name="contactNumber"
                                    maxlength="10" required>
                                <span id="add_mobile_no_feedback"></span>


                                <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    let contactInput = document.getElementById("contactNumber");

                                    contactInput.addEventListener("input", function() {
                                        // Remove any non-numeric characters
                                        this.value = this.value.replace(/\D/g, '');

                                        // Limit to 10 digits
                                        if (this.value.length > 10) {
                                            this.value = this.value.slice(0, 10);
                                        }
                                    });

                                    contactInput.addEventListener("blur", function() {
                                        if (this.value.length !== 10) {
                                            alert("Please enter a valid 10-digit contact number.");
                                            this.focus();
                                        }
                                    });
                                });
                                </script>

                            </div>

                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purpose">Purpose</label>
                                <input type="text" class="form-control" id="purpose" name="purpose" required>
                            </div>

                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purpose">Valuables</label>
                                <input type="text" class="form-control" id="valuables" name="valuables">




                            </div>
                        </div>
                    </div>


                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="visitor_type">Visitor Type</label>
                            <select class="form-control" id="visitor_type" name="visitor_type" required>
                                <option value="">Select</option>
                                <option value="Internal">Internal</option>
                                <option value="External">External</option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <!-- Placeholder to Append the Dropdown Dynamically -->
                            <div id="dynamic_dropdown"></div>
                        </div>

                    </div>

                    <script>
                    $(document).ready(function() {

//     // Make readonly
    $('#entryTime_input').attr('readonly', true);



                        // Define dropdown options for Vmart Employee and External Visitor
                        const internalOptions = [{
                                value: "RM & ROM",
                                text: "RM & ROM"
                            },
                            {
                                value: "Zonal Function",
                                text: "Zonal Function"
                            },
                            {
                                value: "HO",
                                text: "HO"
                            },
                            {
                                value: "Warehouse",
                                text: "Warehouse"
                            },
                            {
                                value: "Stores",
                                text: "Stores"
                            }
                        ];

                        const externalOptions = [{
                                value: "Courier (Pick-Up)",
                                text: "Courier (Pick-Up)"
                            },
                            {
                                value: "CMS Deposit",
                                text: "CMS Deposit"
                            },
                            {
                                value: "Vendor",
                                text: "Vendor"
                            },
                            {
                                value: "Auditor",
                                text: "Auditor"
                            },
                            {
                                value: "Casual Staff/ Labour",
                                text: "Casual Staff/ Labour"
                            },
                            {
                                value: "Courier (Return)",
                                text: "Courier (Return)"
                            }
                        ];

                        // Function to dynamically create a dropdown
                        function createDropdown(options, id, labelText) {
                            // Create label
                            const label = $('<label>', {
                                for: id,
                                text: labelText
                            });

                            // Create select element
                            const select = $('<select>', {
                                class: 'form-control',
                                id: 'visitor_type_data',
                                name: 'visitor_type_data',
                                required: true
                            });

                            // Add default option
                            select.append('<option value="">Select</option>');

                            // Add options dynamically
                            $.each(options, function(index, option) {
                                select.append($('<option>', {
                                    value: option.value,
                                    text: option.text
                                }));
                            });

                            // Append label and select to the dynamic dropdown container
                            $('#dynamic_dropdown').empty().append(label).append(select);
                        }

                        // Handle change event for visitor_type dropdown
                        $('#visitor_type').on('change', function() {
                            const selectedValue = $(this).val();

                            // Check the selected value and create corresponding dropdown
                            if (selectedValue === "Internal") {
                                createDropdown(internalOptions, 'internal_type', 'Internal Type');
                            } else if (selectedValue === "External") {
                                createDropdown(externalOptions, 'external_type', 'External Type');
                            } else {
                                $('#dynamic_dropdown').empty(); // Clear dropdown if no selection
                            }
                        });
                    });
                    </script>

                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="emp_code">Employee Code</label>
                            <input type="password" class="form-control" id="empcode1" name="empcode1"
                                oninput="disableMainForm(this.value);" required>
                            <span id="add_form_feedback"></span>

                        </div>


                         <div class="col-md-6">

                          <div id="rm_rom_wrapper" style="display: none;">
                                    <label for="emp_code">RM & ROM Name</label>
                            <select id="rm_rom_name" name="rm_rom_name" class="form-control" >
                                <?php
                                $sql="SELECT rm, rm_mail_id, rm_mobile_number, rom, rom_mail_id, rom_mobile_number FROM stores WHERE id = '$current_store_id'";

          $result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$rm_name = $row['rm'];
$rom_name = $row['rom'];

echo "<option value='{$rm_name}'>{$row['rm']}(RM)</option>";
echo "<option value='{$rom_name}'>{$rom_name}(ROM)</option>";


                                ?>
                            </select>
                            </div>
  </div>

                    </div>



                    <button class="btn btn-block" style="background-color: #CD5D67; color:#fff;" type="submit"
                        id="visitor_add_btn" disabled>Submit</button>
                </form>








                <script>
                document.addEventListener("DOMContentLoaded", function() {


                    // const buttonform = document.getElementById('visitor_add_btn');
                    // buttonform.disabled = true;


                    const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
                    submitDeliveryBtn.disabled = true;



                    const proceedButton = document.getElementById('proceedButton');
                    proceedButton.disabled = true;



                });




                document.addEventListener("DOMContentLoaded", function() {
                    let contactInput = document.getElementById("contactNumber");
                    let empCodeInput = document.getElementById("empcode1"); // Employee code input field
                    let submitButton = document.getElementById("visitor_add_btn");

                    const feedbackElement = document.getElementById("add_form_feedback");
                    const feedbackElementMobileNo = document.getElementById("add_mobile_no_feedback");

                    // Regular expression to validate Indian mobile numbers
                    function isValidMobile(number) {
                        // return /^[6-9]\d{9}$/.test(number); // Starts with 6-9 and has exactly 10 digits

                        const mobilePattern = /^[6-9]\d{9}$/; // Starts with 6-9 and has exactly 10 digits
                        const consecutiveDigitsPattern =
                        /(\d)\1{7}/; // Prevents 8 identical consecutive digits
                        if (!mobilePattern.test(number)) {
                            feedbackElementMobileNo.textContent =
                                "Invalid mobile number. Must start with 6-9 and be 10 digits long.";
                            feedbackElementMobileNo.style.color = "red";
                            return false;
                        } else if (consecutiveDigitsPattern.test(number)) {
                            feedbackElementMobileNo.textContent =
                                "Invalid mobile number. Cannot contain 8 consecutive identical digits.";
                            feedbackElementMobileNo.style.color = "red";
                            return false;
                        } else {
                            feedbackElementMobileNo.textContent = "";
                            return true;
                        }

                    }


                    // Function to validate Employee Code
                    function validateEmployeeCode(callback) {
                        const empCode = empCodeInput.value.trim();

                        if (empCode.length === 0) {
                            feedbackElement.textContent = "Employee code is required.";
                            feedbackElement.style.color = "red";
                            callback(false);
                            return;
                        }

                        // Simulate an API call to check employee code
                        check_employee_code(empCode,'insert',function(err, data) {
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


                    // Function to check if both fields are valid
                    function validateForm() {
                        let contactValue = contactInput.value.replace(/\D/g, '').slice(0,
                        10); // Ensure only digits
                        contactInput.value = contactValue;
                        let isMobileValid = isValidMobile(contactValue);

                        contactInput.style.border = isMobileValid ? "2px solid green" : "2px solid red";

                        validateEmployeeCode(function(isValidEmpCode) {
                            submitButton.disabled = !(isMobileValid && isValidEmpCode);
                        });
                    }

                    // Validate contact number
                    contactInput.addEventListener("input", function() {
                        this.value = this.value.replace(/\D/g, '').slice(0,
                        10); // Remove non-numeric characters, limit to 10 digits
                        validateForm(); // Check both conditions
                    });

                    // Validate employee code when entered
                    empCodeInput.addEventListener("input", function() {
                        validateForm(); // Check both conditions
                    });

                    // Revalidate when losing focus
                    contactInput.addEventListener("blur", validateForm);
                    empCodeInput.addEventListener("blur", validateForm);


                });








                // Attach an event listener to the form's submit event
                document.getElementById("visitor_add_btn_form").addEventListener("submit", function(event) {
                    // Show a confirmation dialog
                    const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

                    // Prevent form submission if the user clicks "Cancel"
                    if (!userConfirmed) {
                        event.preventDefault(); // Stop form submission
                    }
                });




                    // Event delegation to handle dynamically added #visitor_type_data
$(document).on('change', '#visitor_type_data', function () {
    const selectedValue = $(this).val();
    
    if (selectedValue === 'RM & ROM') {
        $('#rm_rom_wrapper').show();  // Show the dropdown
        $('#rm_rom_name').attr('required', true);
    } else {
        $('#rm_rom_wrapper').hide();  // Hide if any other value
        $('#rm_rom_name').val('');
        $('#rm_rom_name').removeAttr('required');
    }
});


                </script>


            </div>


            <div class="tab-pane container-fluid fade" id="menu1">
                <br>
                <?php

$sql = "SELECT * FROM `visitor_records` WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
                <table class="table table-sm table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Visit Date</th>
                            <th>Visit Time</th>
                            <th>Visitor Name</th>
                            <th>Visitor Mobile</th>
                            <th>Purpose</th>
                            <th>Valuables</th>
                            <th>Visitor Type</th>
                            <th>Visitor Data</th>
                             <th>RM & ROM</th>
                            <th>Created By(S1)</th>
                            <th>Created On(S1)</th>
                            <th>Action</th>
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
                    $visitor_id=$row["id"];


                    $rm_rom_name="";
                    if(empty($row['rm_rom_name'])){
                       $rm_rom_name='-';
                    }else{
                        
                         $rm_rom_name=$row['rm_rom_name'];
                    }

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['visitor_date'])) . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['entry_time'])) . "</td>";
                    echo "<td>" . $row['visitor_name'] . "</td>";
                    echo "<td>" . $row['contact_number'] . "</td>";

                    echo "<td>" . $row['purpose'] . "</td>";
                    echo "<td>" . $row['valuables'] . "</td>";
                    echo "<td>" . $row['visitor_type'] . "</td>";
                    echo "<td>" . $row['visitor_type_data'] . "</td>";
                     echo "<td>" . $rm_rom_name . "</td>";
                    // echo "<td>" . $row['s1'] . "</td>";
                     echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td><button class='btn' data-id='$visitor_id' visitor-exit-time='" . date('H:i', strtotime($row['entry_time'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Exit Time</button></td>";
                    
                    echo "</tr>";
                }
            } else {
                // If no records were found
                echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>





                <!-- FOR 2ND DIV ---PENDING DIV  -->

                <!-- Modal -->
                <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form id="actionForm" action="../controllers/visitor_exit_update.php" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="actionModalLabel">Update Visitors Exit Detail</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">


                                    <div class="form-group row">
                                        <label for="exitTime" class="col-md-4 col-form-label">Exit Time</label>
                                        <div class="col-md-8">
                                            <div class="input-group date" id="exitTime" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#exitTime" id="exitTime" name="exitTime" required />
                                                <div class="input-group-append" data-target="#exitTime"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="empCode" class="col-md-4 col-form-label">Emp Code (S2)</label>
                                        <div class="col-md-8">
                                            <input type="password" id="empCode"
                                                oninput="disableDeliveryForm(this.value);" name="emp_code_s2"
                                                class="form-control" placeholder="Enter Employee Code"
                                                autocomplete="off" required>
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
                $(function() {
                    const now = new Date();
                    const formattedTime = moment(now).format('HH:mm');

                    $('#exitTime').datetimepicker({
                        format: 'HH:mm', // 24-hour format
                        stepping: 1, // Increments by 1 minute
                        defaultDate: moment(now), // Set the current time as default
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

                    $('#exitTime').find('input').val(formattedTime);
                });

                // Function to dynamically set minTime
                function setRecordId(button) {
                    const recordId = button.getAttribute("data-id");
                    const visitorExitTime = button.getAttribute("visitor-exit-time"); // This is in HH:mm format
                    // alert(visitorExitTime);
                    document.getElementById("recordId").value = recordId;

                    if (visitorExitTime) {
                        const exitMoment = moment(visitorExitTime, "HH:mm"); // Ensure correct format
                        $('#exitTime').datetimepicker('minDate', exitMoment);
                        $('#exitTime').datetimepicker('defaultDate', exitMoment);

                        console.log('Min time dynamically set to:', exitMoment.format("HH:mm"));
                    } else {
                        console.error('No exit time found!');
                    }
                }



                function disableDeliveryForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('del_form_feedback');
                    const submitButton = document.getElementById('submitDeliveryBtn');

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



                function check_employee_code(empCode,type_of_submit, callback) {
                    $.ajax({
                        type: "GET", // HTTP method
                        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
                         url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
                        data: {
                            employee_code: empCode , type: type_of_submit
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
                </script>

            </div>


            <div class="tab-pane container-fluid fade" id="menu2">


                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php

$sql = "SELECT * FROM `visitor_records` WHERE `store_id`='$current_store_id' AND `status`='2' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
                <table class="table table-bordered table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Visit Date</th>
                            <th>Visit Time</th>
                            <th>Visitor Name</th>
                            <th>Visitor Mobile</th>
                            <th>Purpose</th>
                            <th>Valuables</th>
                            <th>Visitor Type</th>
                            <th>Visitor Data</th>
                                <th>RM & ROM</th>
                            <th>Exit Time</th>
                            <th>Edit</th>
                            <th>Created By(S1)</th>
                            <th>S2</th>
                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>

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

                  $rm_rom_name="";
                    if(empty($row['rm_rom_name'])){
                       $rm_rom_name='-';
                    }else{
                        
                         $rm_rom_name=$row['rm_rom_name'];
                    }

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['visitor_date'])) . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['entry_time'])) . "</td>";
                    echo "<td>" . $row['visitor_name'] . "</td>";
                    echo "<td>" . $row['contact_number'] . "</td>";
                    echo "<td>" . $row['purpose'] . "</td>";
                    echo "<td>" . $row['valuables'] . "</td>";
                    echo "<td>" . $row['visitor_type'] . "</td>";
                    echo "<td>" . $row['visitor_type_data'] . "</td>";
                     echo "<td>" . $rm_rom_name . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['exit_time'])). "</td>";
                
                    echo "<td>
                       <img src='../img/edit.png' width='20px' class='edit-btn'
                            data-id='{$row['id']}'
                            data-visitor_date='{$row['visitor_date']}'
                            data-visitor_name='{$row['visitor_name']}'
                            data-contact_number='{$row['contact_number']}'
                            data-purpose='{$row['purpose']}'
                            data-valuables='{$row['valuables']}'
                            data-entry_time='{$row['entry_time']}'
                            data-exit_time='{$row['exit_time']}'
                            data-visitor_type='{$row['visitor_type']}'
                            data-visitor_type_data='{$row['visitor_type_data']}'
                            data-s1='{$row['s1']}'
                            data-s2='{$row['s2']}'
                            data-toggle='modal' data-target='#editModal'>
                      </td>";


                    // echo "<td>" . $row['s1'] . "</td>";
                     echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                    // echo "<td>" . $row['s2'] . "</td>";
                     echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";

                    echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                    echo "<td>" . dateForm($row['s2_created_on']) . "</td>";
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
                                        placeholder="Employee Code" oninput="disableCheckerForm(this.value);"
                                        autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>


                                <table class="table table-sm" id="selectedRowsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Visitor Date</th>
                                            <th>Visitor Name</th>
                                            <th>Visitor Mobile</th>
                                            <th>Purpose</th>
                                            <th>Valuables</th>
                                            <th>Visitor Type</th>
                                            <th>Visitor Data</th>
                                            <th>S1</th>
                                            <th>S2</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;"
                                    id="proceedButton" onclick="proceedButtonSubmit();">Proceed</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>




                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update TrackR - Visitor Record</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="editForm" action="../controllers/visitor_register_edit.php" method="POST"
                                    autocomplete="off">
                                    <input type="hidden" name="id" id="edit_id">
                                    <input type="hidden" name="s1" id="edit_s1">
                                    <input type="hidden" name="s2" id="edit_s2">

                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Name</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="visitor_name"
                                                id="edit_visitor_name" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Mobile</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="contact_number"
                                                id="edit_contact_number" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Purpose</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="purpose" id="edit_purpose" required>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Valuables</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="valuables"
                                                id="edit_valuables" required>
                                        </div>
                                    </div>



                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Time</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="entry_time"
                                                id="edit_entry_time" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Exit Time</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="exit_time"
                                                id="edit_exit_time" required>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Type</label>
                                        <div class="col-md-8">
                                            <select class="form-control" id="visitor_type_edit" name="edit_visitor_type" required>
                                                <option value="">Select</option>
                                                <option value="Internal">Internal</option>
                                                <option value="External">External</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Visitor Data</label>
                                        <div class="col-md-8">
                                            <select class="form-control" id="visitor_data_edit" name="edit_visitor_data" required>
                                            
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Main Dropdown for Visitor Type -->





                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label">Edited By (Employee Code)</label>
                                        <div class="col-md-8">
                                            <input type="password" class="form-control" name="edited_by"
                                                id="edit_edited_by" onkeyup="disableEditForm(this.value)" required>
                                            <span id="edit_form_feedback"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-4 col-form-label"></label>
                                        <div class="col-md-8">
                                            <button type="submit" id="updateBtn" class="btn  btn-block"
                                                style="background-color: #CD5D67; color:#fff;">Update Record</button>
                                        </div>
                                    </div>
                                </form>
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
                    check_employee_code(empCode, 'verify',function(err, data) {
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
                            a: row.cells[1].innerText,
                            b: row.cells[3].innerText,
                            c: row.cells[4].innerText,
                            d: row.cells[5].innerText,
                            e: row.cells[6].innerText,
                            f: row.cells[7].innerText,
                            g: row.cells[8].innerText,
                            s1: row.cells[11].innerText,
                            s2: row.cells[12].innerText,
                        };

                        console.log(rowData);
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
                    <td>${row.a} </td>
                    <td>${row.b}</td>
                    <td>${row.c}</td>
                    <td>${row.d}</td>
                    <td>${row.e}</td>
                    <td>${row.f}</td>
                     <td>${row.g}</td>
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
                            const s1 = row.cells[8].innerText.toLowerCase();
                            const s2 = row.cells[9].innerText.toLowerCase();
                            if (s1.includes(text) || s2.includes(text)) {
                                row.style.backgroundColor = "red";
                            } else {
                                row.style.backgroundColor = "";
                            }
                        });
                    });
                });







                function proceedButtonSubmit() {

                    const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                    const idsToProceed = [];

                    document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                        const s1 = row.cells[8].innerText.toLowerCase();
                        const s2 = row.cells[9].innerText.toLowerCase();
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
                    form.action = "../controllers/check_verify_data_visitor.php";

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
                }

                function disableEditForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('edit_form_feedback');
                    const submitButton = document.getElementById('updateBtn');

                    let s1 = $("#edit_s1").val();
                    let s2 = $("#edit_s2").val();

                    // Check if empCode matches S1 or S2
                    if (empCode === s1 || empCode === s2) {
                        feedbackElement.textContent = "Employee Code cannot be the same as S1 or S2!";
                        feedbackElement.style.color = "red";
                        submitButton.disabled = true;
                        return;
                    }

                    // Check if empCode exists in the database
                    check_employee_code(empCode,'edit', function(err, data) {
                        if (err) {
                            console.error("Error occurred:", err);
                            feedbackElement.textContent = "Error validating Employee Code";
                            feedbackElement.style.color = "red";
                            submitButton.disabled = true;
                        } else {
                            console.log("Employee Code Validation Result:", data);

                            if (data.trim() === "1") {
                                feedbackElement.textContent = "Employee code exists";
                                feedbackElement.style.color = "green";
                                submitButton.disabled = false;
                            } else {
                                feedbackElement.textContent = "Employee code is not valid";
                                feedbackElement.style.color = "red";
                                submitButton.disabled = true;
                            }
                        }
                    });
                }






                $(document).ready(function () {
    // Define options for Internal and External visitor types
    const internalOptions = [
        { value: "RM & ROM", text: "RM & ROM" },
        { value: "Zonal Function", text: "Zonal Function" },
        { value: "HO", text: "HO" },
        { value: "Warehouse", text: "Warehouse" },
        { value: "Stores", text: "Stores" }
    ];

    const externalOptions = [
        { value: "Courier (Pick-Up)", text: "Courier (Pick-Up)" },
        { value: "CMS Deposit", text: "CMS Deposit" },
        { value: "Vendor", text: "Vendor" },
        { value: "Auditor",text: "Auditor" },
        { value: "Courier (Return)", text: "Courier (Return)" }
    ];

    // Function to populate visitor_data_edit dynamically
    function populateVisitorDataEdit(visitorType, selectedValue) {
        let options = [];

        // Get the correct options based on visitor type
        if (visitorType === "Internal") {
            options = internalOptions;
        } else if (visitorType === "External") {
            options = externalOptions;
        }

        // Clear existing options and add new options
        const visitorDataDropdown = $("#visitor_data_edit");
        visitorDataDropdown.empty();
        visitorDataDropdown.append('<option value="">Select</option>');

        $.each(options, function (index, option) {
            visitorDataDropdown.append($('<option>', {
                value: option.value,
                text: option.text
            }));
        });

        // Pre-select the value if it's available
        if (selectedValue) {
            visitorDataDropdown.val(selectedValue);
        }
    }

    // Handle edit button click to set values
    $(".edit-btn").click(function () {
        const visitorType = $(this).data("visitor_type");
        const visitorTypeData = $(this).data("visitor_type_data");

        // Set the visitor_type_edit dropdown
        $("#visitor_type_edit").val(visitorType);

        // Populate and select the correct value for visitor_data_edit
        populateVisitorDataEdit(visitorType, visitorTypeData);

        // Set other form values
        $("#edit_id").val($(this).data("id"));
        $("#edit_visitor_name").val($(this).data("visitor_name"));
        $("#edit_contact_number").val($(this).data("contact_number"));
        $("#edit_valuables").val($(this).data("valuables"));
        $("#edit_purpose").val($(this).data("purpose"));
        $("#edit_entry_time").val($(this).data("entry_time"));
        $("#edit_exit_time").val($(this).data("exit_time"));
        $("#edit_s1").val($(this).data("s1"));
        $("#edit_s2").val($(this).data("s2"));

        $("#edit_edited_by").val(""); // Clear previous input for edited_by
        $("#edit_form_feedback").text(""); // Clear previous feedback
        $("#updateBtn").prop("disabled", true); // Initially disable submit button
    });

    // Handle change event to update visitor_data_edit when visitor_type_edit is changed
    $("#visitor_type_edit").on("change", function () {
        const selectedType = $(this).val();
        populateVisitorDataEdit(selectedType, ""); // Clear and repopulate
    });
});


                </script>





















            </div>
            <div class="tab-pane container-fluid fade" id="menu3">

                <?php

$sql = "SELECT * FROM visitor_records where store_id='$current_store_id' AND `status`='3' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?><BR>
                <table class="table table-sm table-bordered table-striped">
                    <thead>
                        <tr>
                        <th>#</th>
                        <th>Visit Date</th>
                            <th>Visitor Name</th>
                            <th>Visitor Mobile</th>
                            <th>Purpose</th>
                            <th>Valuables</th>
                            <th>Visitor Type</th>
                            <th>Visitor Data</th>
                            <th>RM & ROM</th>
                            <th>Visit Time</th>
                            <th>Exit Time</th>
                            <th>S1</th>
                            <th>S2</th>
                            <th>S3</th>

                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>
                            <th>Created On(S3)</th>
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
                  $rm_rom_name="";
                    if(empty($row['rm_rom_name'])){
                       $rm_rom_name='-';
                    }else{
                        
                         $rm_rom_name=$row['rm_rom_name'];
                    }

                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . date('d-m-Y', strtotime($row['visitor_date'])) . "</td>";
                    echo "<td>" . $row['visitor_name'] . "</td>";
                    echo "<td>" . $row['contact_number'] . "</td>";
                    echo "<td>" . $row['purpose'] . "</td>";
                    echo "<td>" . $row['valuables'] . "</td>";
                    echo "<td>" . $row['visitor_type'] . "</td>";
                    echo "<td>" . $row['visitor_type_data'] . "</td>";
                     echo "<td>" . $rm_rom_name . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['entry_time'])) . "</td>";
                    echo "<td>" . date('H:i', strtotime($row['exit_time'])). "</td>";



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
                // If no records were found
                echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
            }
            ?>
                    </tbody>
                </table>




            </div>


        </div>


    </main>


    <?php
include '../includes/footer.php';
?>