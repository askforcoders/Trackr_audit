<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Key Movement </title>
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


        /* Remove number sliders (up/down arrows) */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
            /* For Firefox */
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Key Movement </h1>
        </div>






        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New Key Movement</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Pending </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Delivered (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified </a>
            </li>
        </ul>





        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>

                <form method="POST" action="../controllers/key_issuance_add.php" autocomplete="off"
                    id="key_movement_add_form">
                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="keyIssuanceDate">Key Issuance Date</label>
                            <!-- <input type="date" class="form-control" id="keyIssuanceDate" name="keyIssuanceDate" required> -->


                            <div class="input-group date" id="keyIssuanceDate" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#keyIssuanceDate" id="keyIssuanceDate" name="keyIssuanceDate"
                                    required />
                                <div class="input-group-append" data-target="#keyIssuanceDate"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>


                            <small id="dateWarning" style="color: red; display: none;">
                                You are entering back-dated data. In the future, you can’t enter back date without admin
                                approval.
                            </small>


                            <script>

                                $(function () {
                                    const today = new Date();
                                    today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                    const formattedToday = moment(today).format('YYYY-MM-DD');

                                    const minDate = new Date();
                                    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit



                                    // Initialize the datetime picker with max date as today
                                    $('#keyIssuanceDate').datetimepicker({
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
                                    $('#keyIssuanceDate').on('change.datetimepicker', function (e) {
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
                            <label for="keyIssuanceTime">Key Issuance Time</label>
                            <!-- <input type="time" class="form-control" id="keyIssuanceTime" name="keyIssuanceTime" required>      -->
                            <div class="input-group time" id="keyIssuanceTime" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" name="keyIssuanceTime"
                                    id="keyIssuanceTime_input" data-target="#keyIssuanceTime" required />
                                <div class="input-group-append" data-target="#keyIssuanceTime"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                </div>
                            </div>



                            <script>

                                $(function () {
                                    const now = new Date();
                                    const formattedTime = moment(now).format('HH:mm'); // Format time as 24-hour format

                                    $('#keyIssuanceTime').datetimepicker({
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
                                    $('#keyIssuanceTime').find('input').val(formattedTime);
                                });


                            </script>

                        </div>
                    </div>


                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="keyName">Key Name</label>
                            <select class="form-control" id="keyName" name="keyName" required>
                                <option value="">Select Key Name</option>
                                <option value="opening_key">Opening Key</option>
                                <option value="closing_key">Closing Key</option>
                                <option value="safe_tijori_key">Safe/Tijori Key</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="keyReason">Reason for Key Issuance</label>
                            <select type="text" class="form-control" id="keyReason" name="keyReason" required>
                                <option value="">Select Reason </option>
                                <option value="store_opening">Store Opening </option>
                                <option value="store_closing">Store Closing</option>
                            </select>
                        </div>
                    </div>



                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="keyHandlerSignature">Key Issued To (Emp Code)</label>
                            <!-- <input type="text" class="form-control" id="keyHandlerSignature" name="keyHandlerSignature" required> -->

                            <input type="number" class="form-control" id="keyHandlerSignature"
                                name="keyHandlerSignature" oninput="disableMainFormIssuedTo(this.value);" required>
                            <span id="add_form_feedback_issued_to"></span>

                        </div>

                        <div class="col-md-6">
                            <label for="keyIssuedTo">Key Issued To (Name)</label>
                            <input type="text" class="form-control" id="keyIssuedTo" name="keyIssuedTo"
                                oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>

                    </div>


                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="keyIssuerSignature">Key Issued By (Emp Code)</label>
                            <!-- <input type="text" class="form-control" id="keyIssuerSignature" name="keyIssuerSignature" required> -->
                            <input type="password" class="form-control" id="empcode1" name="empcode1"
                                oninput="disableMainForm(this.value);" autocomplete="off" required>
                            <span id="add_form_feedback"></span>

                        </div>

                        <div class="col-md-6">

                            <label for="keyIssuer">Key Issued By (Name)</label>
                            <input type="text" class="form-control" id="keyIssuer" name="keyIssuer"
                                oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                        </div>


                    </div>


                    <div class="form-group row ">
                        <div class="col-md-12">
                            <label for="keyBag_Locked_or_sealed">IS THE KEY BAG LOCKED & SEALED BY SECURITY
                                GUARD</label>
                            <select class="form-control" id="keyBag_Locked_or_sealed" name="keyBag_Locked_or_sealed"
                                required>
                                <option value="">Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">NO</option>
                            </select>

                        </div>
                        <div class="col-md-6"></div>
                    </div>



                    <button class="btn btn-block" style="background-color: #CD5D67; color:#fff;" type="submit"
                        id="key_movement_add">Submit</button>



                </form>

                <script>
                    function disableMainForm(empCode) {
                        empCode = empCode.replace(/\D/g, ''); // Remove non-numeric characters
                        $('#empcode1').val(empCode); //Set the cleaned value back

                        console.log("Checking Employee Code:", empCode);
                        const feedbackElement = $('#add_form_feedback');

                        check_employee_code(empCode,'insert', function (err, data) {
                            if (err) {
                                console.error("Error occurred:", err);
                            } else {
                                console.log("Employee Code Validation Result:", data);

                                if ($.trim(data) === "1") {
                                    feedbackElement.text("Employee code exists").css("color", "green");
                                } else {
                                    feedbackElement.text("Employee code is not valid").css("color", "red");
                                }
                                validateSubmitButton(); // Check both inputs before enabling submit button
                            }
                        });
                    }

                    function disableMainFormIssuedTo(empCode) {

                        // Allow only numeric values
                        empCode = empCode.replace(/\D/g, ''); // Remove non-numeric characters
                        $('#keyHandlerSignature').val(empCode); // Set the cleaned value back



                        console.log("Checking Issued To Employee Code:", empCode);
                        const feedbackElement = $('#add_form_feedback_issued_to');

                        check_employee_code(empCode,'view', function (err, data) {
                            if (err) {
                                console.error("Error occurred:", err);
                            } else {
                                console.log("Issued To Employee Code Validation Result:", data);

                                if ($.trim(data) === "1") {
                                    feedbackElement.text("Employee code exists").css("color", "green");
                                } else {
                                    feedbackElement.text("Employee code is not valid").css("color", "red");
                                }
                                validateSubmitButton(); // Check both inputs before enabling submit button
                            }
                        });
                    }


                    // Function to enable/disable submit button
                    function validateSubmitButton() {
                        const empcode1 = $('#empcode1').val().trim();
                        const keyHandlerSignature = $('#keyHandlerSignature').val().trim();
                        const submitButton = $('#key_movement_add');

                        const isEmpcode1Valid = $('#add_form_feedback').text() === "Employee code exists";
                        const isEmpcode2Valid = $('#add_form_feedback_issued_to').text() === "Employee code exists";

                        if (isEmpcode1Valid && isEmpcode2Valid && empcode1 !== keyHandlerSignature) {
                            submitButton.prop('disabled', false);
                        } else {
                            if (empcode1 === keyHandlerSignature) {
                                $('#add_form_feedback_issued_to').text("Employee codes must be different").css("color", "red");
                            }
                            submitButton.prop('disabled', true);
                        }
                    }

                    // Attach event listeners
                    $(document).ready(function () {

                        $('#keyIssuanceTime_input').attr('readonly', true);

                        $('#empcode1').on('input', function () {
                            disableMainForm($(this).val());
                        });

                        $('#keyHandlerSignature').on('input', function () {
                            disableMainFormIssuedTo($(this).val());
                        });
                    });

                </script>



            </div>
            <div class="tab-pane container-fluid fade" id="menu1">
                <br>
                <?php

                $sql = "SELECT id, key_issuance_date, key_issuance_time, key_name, reason, key_issued_to, key_issuer, key_return_date, key_return_time, created_at,s1,s1_created_on FROM key_issuance_records WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                ?>
                <table class="table table-bordered table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Key Issuance Date</th>
                            <th>Key Issuance Time</th>
                            <th>Key Name</th>
                            <th>Reason for Issuance</th>
                            <th>Key Issued To Name</th>
                            <th>Key Issued By Name</th>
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
                            $c = 0;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;
                                $key_movement_id = $row["id"];
                                $key_name = "";
                                if ($row['key_name'] === "opening_key") {
                                    $key_name = "Open Key";
                                } elseif ($row['key_name'] === "closing_key") {
                                    $key_name = "Closing Key";

                                } elseif ($row['key_name'] === "safe_tijori_key") {
                                    $key_name = "Safe/Tijori Key";
                                } else {
                                    $key_name = "";
                                }


                                $keyReason = "";

                                if ($row['reason'] === "store_opening") {
                                    $reason = "Store Opening ";
                                } elseif ($row['reason'] === "store_closing") {
                                    $reason = "Store Closing";
                                } else {
                                    $reason = "";
                                }



                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['key_issuance_date'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['key_issuance_time'])) . "</td>";
                                echo "<td>" . $key_name . "</td>";
                                echo "<td>" . $reason . "</td>";
                                echo "<td>" . $row['key_issued_to'] . "</td>";
                                echo "<td>" . $row['key_issuer'] . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                echo "<td><button class='btn btn-sm' data-id='$key_movement_id' key-issuance-date='" . date('Y-m-d', strtotime($row['key_issuance_date'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Key Return</button></td>";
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
                            <form id="actionForm" action="../controllers/key_movement_delivery_update.php"
                                method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="actionModalLabel">Update Key Return Status</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="form-group">
                                        <label for="keyReturnDate">Key Return Date</label>
                                        <!-- <input type="date" class="form-control" id="keyReturnDate" name="keyReturnDate"> -->

                                        <div class="input-group time" id="keyReturnDate" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input"
                                                name="keyReturnDate" id="keyReturnDate" data-target="#keyReturnDate"
                                                required />
                                            <div class="input-group-append" data-target="#keyReturnDate"
                                                data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="keyReturnTime">Key Return Time</label>
                                        <!-- <input type="time" class="form-control" id="keyReturnTime" name="keyReturnTime"> -->


                                        <div class="input-group date" id="keyReturnTime" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input"
                                                data-target="#keyReturnTime" id="keyReturnTime" name="keyReturnTime"
                                                required />
                                            <div class="input-group-append" data-target="#keyReturnTime"
                                                data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label for="empCode">Employee Code</label>
                                        <input type="password" id="empCode" oninput="disableDeliveryForm(this.value);"
                                            name="emp_code" class="form-control" placeholder="Enter Employee Code"
                                            autocomplete="off" required>
                                        <span id="del_form_feedback"></span>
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
                        const now = new Date();
                        // Format the current time as 24-hour format using moment.js
                        const formattedTime = moment(now).format('HH:mm');

                        $('#keyReturnTime').datetimepicker({
                            format: 'HH:mm',         // 24-hour format
                            stepping: 1,             // Increments by 1 minute
                            defaultDate: moment(now),// Automatically set the current time as default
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
                        $('#keyReturnTime').find('input').val(formattedTime);

                    });



                    // $(function () {
                    //     const now = new Date();
                    //     const formattedTime = moment(now).format('HH:mm'); // Format time as 24-hour format



                    //     $('#keyReturnTime').datetimepicker({
                    //       format: 'HH:mm', // 24-hour format
                    //       stepping: 1, // Optional: increments by 1 minute
                    //       icons: {
                    //         time: 'fa fa-clock',
                    //         date: 'fa fa-calendar',
                    //         up: 'fa fa-arrow-up',
                    //         down: 'fa fa-arrow-down',
                    //         previous: 'fa fa-chevron-left',
                    //         next: 'fa fa-chevron-right',
                    //         today: 'fa fa-sun',
                    //         clear: 'fa fa-trash',
                    //         close: 'fa fa-times'
                    //       }
                    //     });

                    //         // Set the current time in the input box
                    //         // $('#storeOpeningTime').find('input').val(formattedTime);
                    //  });






                    $(function () {
                        // Use moment() to get the current date as a Moment object
                        const today = moment();

                        $('#keyReturnDate').datetimepicker({
                            format: 'YYYY-MM-DD',
                            defaultDate: today, // Set the default date to today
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
                            maxDate: today // Set the maximum selectable date to today
                        });
                    });




                    //   $(function () {
                    // //  const today = new Date();
                    //   const today = moment();

                    //     $('#keyReturnDate').datetimepicker({
                    //         format: 'YYYY-MM-DD',
                    //         icons: {
                    //             time: 'fa fa-clock',
                    //             date: 'fa fa-calendar',
                    //             up: 'fa fa-arrow-up',
                    //             down: 'fa fa-arrow-down',
                    //             previous: 'fa fa-chevron-left',
                    //             next: 'fa fa-chevron-right',
                    //             today: 'fa fa-sun',
                    //             clear: 'fa fa-trash',
                    //             close: 'fa fa-times'
                    //         },
                    // // Replace with your desired minimum date
                    // maxDate: today,
                    // // minDate:minDate
                    //     });
                    // });






                    // Function to dynamically set minDate
                    function setRecordId(button) {
                        const recordId = button.getAttribute("data-id"); // Get the record ID from the button
                        document.getElementById("recordId").value = recordId;
                        const issuanceDate = button.getAttribute('key-issuance-date'); // Get key-issuance-date
                        const datePickerInput = $('#keyReturnDate'); // Reference the input field

                        if (issuanceDate) {
                            // Dynamically update the minDate of the datetime picker
                            datePickerInput.datetimepicker('minDate', moment(issuanceDate));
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

            </div>





            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>
                <?php

                $sql = "SELECT id, key_issuance_date, key_issuance_time, key_name, reason, key_issued_to, key_issuer, key_return_date, key_return_time, created_at, s1, s2,s1_created_on,s2_created_on
        FROM key_issuance_records 
        WHERE store_id='$current_store_id' AND `status`='2'";
                $result = mysqli_query($conn, $sql);

                ?>
                <table class="table table-bordered table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Key Issuance Date</th>
                            <th>Key Issuance Time</th>
                            <th>Key Name</th>
                            <th>Reason for Issuance</th>
                            <th>Key Issued To Name</th>
                            <th>Key Issued By Name</th>
                            <th>Created By (S1)</th>
                            <th>Key Return Date</th>
                            <th>Key Return Time</th>
                            <th>Returned By (S2)</th>
                            <th>Created On (S1)</th>
                            <th>Returned On (S2)</th>

                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            $c = 0;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;

                                $key_movement_id = $row["id"];

                                $key_name = "";
                                if ($row['key_name'] === "opening_key") {
                                    $key_name = "Open Key";
                                } elseif ($row['key_name'] === "closing_key") {
                                    $key_name = "Closing Key";

                                } elseif ($row['key_name'] === "safe_tijori_key") {
                                    $key_name = "Safe/Tijori Key";
                                } else {
                                    $key_name = "";
                                }


                                $keyReason = "";

                                if ($row['reason'] === "store_opening") {
                                    $reason = "Store Opening ";
                                } elseif ($row['reason'] === "store_closing") {
                                    $reason = "Store Closing";
                                } else {
                                    $reason = "";
                                }

                                if ($row['s2_created_on'] == '0000-00-00 00:00:00') {
                                    $s2_co = '-';
                                } else {
                                    $s2_co = dateForm($row['s2_created_on']);
                                }



                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['key_issuance_date'])) . "</td>";
                                echo "<td>" . $row['key_issuance_time'] . "</td>";
                                echo "<td>" . $row['key_name'] . "</td>";
                                echo "<td>" . $row['reason'] . "</td>";
                                echo "<td>" . $row['key_issued_to'] . "</td>";
                                echo "<td>" . $row['key_issuer'] . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['key_return_date'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['key_return_time'])) . "</td>";
                                // echo "<td>" . $row['s2'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";

                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                echo "<td>" . $s2_co . "</td>";

                                echo "<td class='checkbox-column' style='display: none;'>
                    
                    <input type='checkbox' class='row-checkbox' value='" . $key_movement_id . "'>
                    <span class='btn edit-btn' 
                            data-id='{$row['id']}'
                            data-time='{$row['key_issuance_time']}'
                            data-name='{$row['key_name']}'
                            data-reason='{$row['reason']}'
                            data-issued_to='{$row['key_issued_to']}'
                            data-issuer='{$row['key_issuer']}'
                            data-return_date='{$row['key_return_date']}'
                            data-return_time='{$row['key_return_time']}'
                            data-toggle='modal' data-target='#editModal'
                            
                            >
                             <img height='15px' src='../img/pen.png'/>
                            </span>
                    
                    
                    </td>";
                                // echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $key_movement_id . "'></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <!-- Bootstrap Modal for Editing -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Key Issuance Record</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="../controllers/edit_key_issuance_before_verification.php" method="POST">
                                <div class="modal-body">
                                    <input type="hidden" id="edit_id" name="id">

                                    <div class="form-group">
                                        <label>Key Issuance Time</label>
                                        <input type="time" class="form-control" id="edit_time" name="key_issuance_time">
                                    </div>

                                    <div class="form-group">
                                        <label>Key Name</label>
                                        <input type="text" class="form-control" id="edit_name" name="key_name">
                                    </div>

                                    <div class="form-group">
                                        <label>Reason for Issuance</label>
                                        <input type="text" class="form-control" id="edit_reason" name="reason">
                                    </div>

                                    <div class="form-group">
                                        <label>Key Issued To</label>
                                        <input type="text" class="form-control" id="edit_issued_to"
                                            name="key_issued_to">
                                    </div>

                                    <div class="form-group">
                                        <label>Key Issuer</label>
                                        <input type="text" class="form-control" id="edit_issuer" name="key_issuer">
                                    </div>

                                    <div class="form-group">
                                        <label>Key Return Date</label>
                                        <input type="date" class="form-control" id="edit_return_date"
                                            name="key_return_date">
                                    </div>

                                    <div class="form-group">
                                        <label>Key Return Time</label>
                                        <input type="time" class="form-control" id="edit_return_time"
                                            name="key_return_time">
                                    </div>

                                    <div class="form-group">
                                        <label>Edited By</label>
                                        <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">
                          -->
                                        <input type="password" id="edited_by"
                                            oninput="disableEditBeforeVerificationForm(this.value);" name="edited_by"
                                            class="form-control" placeholder="Enter Employee Code" autocomplete="off"
                                            required>
                                        <span id="edit_form_feedback_verificaton"></span>
                                    </div>








                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" id="disableEditBeforeVerificationBtn" class="btn "
                                        style="background-color: #CD5D67; color:#fff;">Proceed</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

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





                    document.addEventListener("DOMContentLoaded", function () {
                        document.querySelectorAll(".edit-btn").forEach(button => {
                            button.addEventListener("click", function () {
                                document.getElementById("edit_id").value = this.dataset.id;
                                document.getElementById("edit_time").value = this.dataset.time;
                                document.getElementById("edit_name").value = this.dataset.name;
                                document.getElementById("edit_reason").value = this.dataset.reason;
                                document.getElementById("edit_issued_to").value = this.dataset.issued_to;
                                document.getElementById("edit_issuer").value = this.dataset.issuer;
                                document.getElementById("edit_return_date").value = this.dataset.return_date;
                                document.getElementById("edit_return_time").value = this.dataset.return_time;
                            });
                        });
                    });
                </script>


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
                                    <input type="password" id="inputText" class="form-control" placeholder="Employee Code"
                                        oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>


                                <table class="table table-sm" id="selectedRowsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Key Issuance DateTime</th>
                                            <th>Key Name</th>
                                            <th>Reason for Issuance</th>
                                            <th>S1</th>
                                            <th>S2</th>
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
                                keyIssuenceDate: row.cells[1].innerText,
                                keyIssuenceTime: row.cells[2].innerText,
                                keyName: row.cells[3].innerText,
                                reasonForIssuence: row.cells[4].innerText,
                                s1: row.cells[7].innerText,
                                s2: row.cells[10].innerText,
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
                            const newRow = `<tr data-id="${row.id}">
                    <td>${index + 1}</td>
                    <td>${row.keyIssuenceDate} ${row.keyIssuenceTime}</td>
                    <td>${row.keyName}</td>
                    <td>${row.reasonForIssuence}</td>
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
                                const s1 = row.cells[4].innerText.toLowerCase();
                                const s2 = row.cells[5].innerText.toLowerCase();
                                if (s1.includes(inputText) || s2.includes(inputText)) {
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
                        // alert(inputText);
                        document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                            const s1 = row.cells[4].innerText.toLowerCase();
                            const s2 = row.cells[5].innerText.toLowerCase();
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
                        form.action = "../controllers/check_verify_data_for_key_movement.php";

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






















                    document.addEventListener("DOMContentLoaded", function () {


                        const buttonform = document.getElementById('key_movement_add');
                        buttonform.disabled = true;


                        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
                        submitDeliveryBtn.disabled = true;



                        const proceedButton = document.getElementById('proceedButton');
                        proceedButton.disabled = true;




                        const disableEditBeforeVerificationBtn = document.getElementById('disableEditBeforeVerificationBtn');
                        disableEditBeforeVerificationBtn.disabled = true;




                    });




                    // Attach an event listener to the form's submit event
                    document.getElementById("key_movement_add_form").addEventListener("submit", function (event) {
                        // Show a confirmation dialog
                        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

                        // Prevent form submission if the user clicks "Cancel"
                        if (!userConfirmed) {
                            event.preventDefault(); // Stop form submission
                        }
                    });
                </script>





            </div>
















            <div class="tab-pane container-fluid fade" id="menu3">

                <?php

                $sql = "SELECT id, key_issuance_date, key_issuance_time, key_name, reason, key_issued_to, key_issuer, key_return_date, key_return_time, created_at,s1,s2,s3,s1_created_on,s2_created_on,s3_created_on FROM key_issuance_records where store_id='$current_store_id' AND `status`='3' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                ?><BR>
                <table class="table table-bordered table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Key Issuance Date</th>
                            <th>Key Issuance Time</th>
                            <th>Key Name</th>
                            <th>Reason for Issuance</th>
                            <th>Key Issued To</th>
                            <th>Key Issued By</th>
                            <th>Created By(S1)</th>
                            <th>Key Return Date</th>
                            <th>Key Return Time</th>
                            <th>Returned By(S2)</th>
                            <th>Verified By(S3)</th>

                            <th>Created On (S1)</th>
                            <th>Returned On (S2)</th>
                            <th>Verified On(S3)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Check if any data was fetched
                        if (mysqli_num_rows($result) > 0) {
                            // Output data for each row
                            $c = 0;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;
                                $key_movement_id = $row["id"];

                                $key_name = "";
                                if ($row['key_name'] === "opening_key") {
                                    $key_name = "Open Key";
                                } elseif ($row['key_name'] === "closing_key") {
                                    $key_name = "Closing Key";

                                } elseif ($row['key_name'] === "safe_tijori_key") {
                                    $key_name = "Safe/Tijori Key";
                                } else {
                                    $key_name = "";
                                }


                                $keyReason = "";

                                if ($row['reason'] === "store_opening") {
                                    $reason = "Store Opening ";
                                } elseif ($row['reason'] === "store_closing") {
                                    $reason = "Store Closing";
                                } else {
                                    $reason = "";
                                }


                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['key_issuance_date'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['key_issuance_time'])) . "</td>";
                                echo "<td>" . $key_name . "</td>";
                                echo "<td>" . $reason . "</td>";
                                echo "<td>" . $row['key_issued_to'] . "</td>";
                                echo "<td>" . $row['key_issuer'] . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['key_return_date'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['key_return_time'])) . "</td>";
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
                            echo "<tr><td colspan='16' class='text-center'>No records found</td></tr>";
                        }
                        ?>




<script>

    // PENDING DIV  SCRIPT START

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




    // PENDING DIV  SCRIPT END
</script>
                    </tbody>
                </table>




            </div>

        </div>


    </main>








    <?php include '../includes/footer.php'; 
    
    if (isset($conn)) {
    $conn->close();
}
    ?>
</body>


</html>