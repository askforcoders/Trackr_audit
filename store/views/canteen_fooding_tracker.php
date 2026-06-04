<?php
ob_start();
include '../includes/check.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Canteen Fooding Tracker</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .form-control[readonly] {
            background-color: #e9ecef;
        }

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
            <h1 class="pageHeading h2">Canteen Fooding Tracker</h1>
        </div>

        <!-- Tab Nav -->
        <ul class="nav nav-tabs nav-justified" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home" role="tab">+ New Canteen Fooding Tracker</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#view">Update Canteen (Unchecked)</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2" role="tab">View</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Home Tab -->
            <div class="tab-pane container-fluid active" id="home" role="tabpanel">
                <br>
                <form method="POST" action="../controllers/canteen_fooding_tracker_add.php" id="canteen_fooding_form"
                    autocomplete="off">
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="exchangeDate">Date:</label>
                            <div class="input-group date" id="exchangeDate" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#exchangeDate"
                                    id="exchangeDate" name="canteen_fooding_tracker_date" required />
                                <div class="input-group-append" data-target="#exchangeDate"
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
                            <label for="how_emp">How Many Employee Staying in Canteen</label>
                            <input type="number" class="form-control" name="hpw_emp" required
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);"
                                placeholder="Enter up to 2 digits">
                        </div>
                    </div>

                    <div class="form-group row employee-row">
                        <div class="col-md-12">
                            <label for="empcode1">S1 Emp Code</label>
                            <input type="password" name="s1_emp_code" id="s1_emp_code" class="form-control"
                                oninput="disableMainForm(this.value);" required placeholder="Enter employee code" autocomplete="new-password">
                            <span id="add_form_feedback"></span>
                        </div>
                    </div>

                    <!-- Dynamic Employee Section -->
                    <div class="card">
                        <div id="employeeContainer" class="card-header">

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-10">
                            <button type="submit" style="background-color: #CD5D67; color:#fff;" class="btn btn-block"
                                id="canteen_submit_button" disabled>Submit</button>

                        </div>
                        <div class="col-md-2 d-flex align-items-end">

                            <button type="button" class="btn btn-secondary btn-block add-row"
                                onclick="addEmpCodeName();">+ Add More</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- View Tab -->
            <div class="tab-pane container-fluid fade" id="view" role="tabpanel">
                <br>
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"Check Data
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>
                <!-- <div class="table-container"></div> -->
                <table class="table table-bordered table-sm" id="myTable2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>How Many Employees Staying in Canteen</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Canteen Attendance</th>
                            <th>S1</th>
                            <th>S1 Created On</th>
                            <th>Edit</th>
                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                     
                        $query = "SELECT * FROM `canteen_fooding_tracker` WHERE  `status` = '1' AND store_id='$current_store_id' ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        $c = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row["id"];
                                echo "<tr>
                                
                        <td>{$c}</td>
                        <td>" . date('d-m-Y', strtotime($row['date'])) . "</td>
                        <td>{$row['how_many_emp']}</td>
                        <td>{$row['employee_code']}</td>
                        <td>{$row['employee_name']}</td>
                         <td>{$row['canteen_attendance']}</td>
                          <td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>
                        <td>" . dateForm($row['s1_created_on']) . "</td>

                        <td>
                        <img src='../img/edit.png' width='20px' class='edit-btn'
                        data-id='{$row['id']}'
                        data-date='{$row['date']}'
                        data-how_many_emp='{$row['how_many_emp']}'
                        data-employee_code='{$row['employee_code']}'
                        data-employee_name='{$row['employee_name']}'
                        data-canteen_attendance='{$row['canteen_attendance']}'
                        data-s1='{$row['s1']}'
                        data-toggle='modal' data-target='#editModal'>
                        </td>


                             <td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>  
          
                         </tr>";
                                $c++;
                            }
                        } else {
                            echo "<tr><td colspan='16' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    <tbody>

                </table>


                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <form method="POST" action="../controllers/canteen_fooding_tracker_update.php" autocomplete="off">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Canteen Fooding Tracker</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span>&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body">
                                    <input type="hidden" name="id" id="edit-id">
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>How Many Employees Staying in Canteen</label>
                                            <input type="number" name="how_many_emp" id="edit-how-many-emp"
                                                class="form-control" required>
                                        </div>
<div class="col-md-6">
                                            <!-- <label for="empcode1"> Emp Code (edited by)</label>
                                            <input type="password" name="edited_by_emp_code" id="edited_by_emp_code"
                                                class="form-control" oninput="disableMainForm1(this.value);" required>
                                            <span id="edit_form_feedback"></span> -->




                                            <label>Canteen Attendance</label>
                                            <input type="number" name="edit_canteen_attendance" id="edit_canteen_attendance"
                                                class="form-control" max="99"  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);"
                                placeholder="Enter up to 2 digits" required>


                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label>Employee Code</label>
                                            <input type="text" name="employee_code" id="edit-employee-code"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label>Employee Name</label>
                                            <input type="text" name="employee_name" id="edit-employee-name"
                                                class="form-control" required readonly>
                                        </div>
                                    </div>

                                        <div class="form-group row">
                                        <div class="col-md-12">
                                            <label for="empcode1"> Emp Code (edited by)</label>
                                            <input type="password" name="edited_by_emp_code" id="edited_by_emp_code"
                                                class="form-control" oninput="disableMainForm1(this.value);" required>
                                            <span id="edit_form_feedback"></span>
                                        </div>
                                    </div>

                                    <div class="form-group row"></div>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn text-light" id="updateBtn"
                                        style="background-color: #CD5D67;">Update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    $(document).ready(function () {
                        $('.edit-btn').on('click', function () {

                            // let incidentBucket = $(this).data('incident_bucket');
                            // console.log("Incident Bucket:", incidentBucket); // Debugging

                            // $('#edit-incident-bucket').val(incidentBucket);



                            let empCode = $(this).data('employee_code');
                            let empName = $(this).data('employee_name');

                            $('#edit-id').val($(this).data('id'));
                            $('#edit-date').val($(this).data('date'));
                            $('#edit-how-many-emp').val($(this).data('how_many_emp'));
                            $('#edit-employee-code').val(empCode).trigger('keyup');
                            $('#edit_canteen_attendance').val($(this).data('canteen_attendance'));
                            $('#edit-employee-name').val(empName);
                            $('#edit-s1').val($(this).data('s1'));
                        });

                        // Auto-fill employee name from employee code
                        $(document).on('keyup', '#edit-employee-code', function () {
                            let empCode = $(this).val().trim();

                            if (empCode.length >= 2) {
                                $.ajax({
                                    url: '../controllers/ajax/ajax_fetch_employee_name.php',
                                    type: 'POST',
                                    data: { employee_code: empCode },
                                    success: function (response) {
                                        $('#edit-employee-name').val(response.trim());
                                    },
                                    error: function () {
                                        $('#edit-employee-name').val('Error');
                                    }
                                });
                            } else {
                                $('#edit-employee-name').val('');
                            }
                        });
                    });

                </script>
            </div>

            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                
                <?php $sql = "SELECT * FROM canteen_fooding_tracker WHERE `status`='2' AND store_id='$current_store_id' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                ?>
                <table class="table  table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>How Many Employees Staying in Canteen</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Canteen Attendance</th>
                            <th>S1</th>
                            <th>S2</th>
                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Check if any data was fetched
                        if (mysqli_num_rows($result) > 0) {
                            $c = 0;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;

                                $id = $row["id"];
                                echo "<tr>
                           <td>{$c}</td>
            <td>" . date('d-m-Y', strtotime($row['date'])) . "</td>
            <td>{$row['how_many_emp']}</td>
            <td>{$row['employee_code']}</td>
            <td>{$row['employee_name']}</td>
            <td>{$row['canteen_attendance']}</td>
              <td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>
               <td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td> 
                            <td>" . dateForm($row['s1_created_on']) . "</td>
                            <td>" . dateForm($row['s2_created_on']) . "</td>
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
                                        placeholder="Employee Code" oninput="disableCheckerForm(this.value);"
                                        autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>
                            </div>

                            <hr>


                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>How Many Employees Staying in Canteen</th>
                                        <th>Employee Code</th>
                                        <th>Employee Name</th>
                                         <th>Canteen Attendance</th>
                                        <th>S1</th>
                                        <th>Created On(S1)</th>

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
                    let total_packets = 0; // Initialize total packets count

                    document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                        const row = checkbox.closest("tr");
                        const rowData = {

                            id: checkbox.value,
                            a: row.cells[1].innerText, // Date
                            b: row.cells[2].innerText, // How Many Employees Staying in Canteen
                            c: row.cells[3].innerText, // Employee Code
                            // c: row.cells[3].innerText, // Employee Code
                            d: row.cells[4].innerText, // Employee Name
                            e: row.cells[5].innerText, // S1
                            f: row.cells[6].innerText, // S2
                            g: row.cells[7].innerText, // Created On (S1)
                            s1: row.cells[8].innerText, // Created On (S2)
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
                document.getElementById("proceedButton").addEventListener("click", function () {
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
                    form.action = "../controllers/verify_data_for_canteen_food.php";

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
        </div>
        </div>
    </main>

    <script>
        function check_employee_code(empCode, callback) {
            $.ajax({
                type: "GET",
                url: "../controllers/ajax/ajax_validate_emp_code.php",
                data: { employee_code: empCode },
                cache: false,
                success: function (data) {
                    callback(null, data);
                },
                error: function (xhr, status, error) {
                    console.error("Error: " + error);
                    callback(error);
                }
            });
        }
        function disableMainForm(empCode) {
            const feedbackElement = document.getElementById('add_form_feedback');
            const submitButton = document.getElementById('canteen_submit_button');
            check_employee_code(empCode, function (err, data) {
                if (err) {
                    console.error("Error occurred:", err);
                } else {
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
        // ✅ jQuery: Add/Remove row & Fetch employee name




        function addEmpCodeName() {
            let newRow = `
        <div class="row employee-row mb-2">
            <div class="col-md-5">
                <label>Employee Code (Staying in Canteen)</label>
                <input type="number" class="form-control empcode_code" name="empcode_code[]" required>
            </div>
            <div class="col-md-4">
                <label>Employee Name</label>
                <input type="text" class="form-control employee_name" name="employee_name[]" readonly required >
            </div>

              <div class="col-md-2">
                <label>Canteen Attendance</label>
                <input type="number" class="form-control canteen_attendance" name="canteen_attendance[]" max="99" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);"
                                placeholder="Enter up to 2 digits">
            </div>

            <div class="col-md-1 ">
               <label>-</label><br>
                <img src="../img/cancel.png" width="25px" height="25px" class="remove-row" >
            </div>
        </div>
    `;
            $('#employeeContainer').append(newRow);

            // Bind remove event after each add
            $('.remove-row').off('click').on('click', function () {
                let parent = $(this).closest('.employee-row');
                // Check if this is first row
                if (parent.is(':first-child')) {
                    alert("First row cannot be removed.");
                    return;
                }
                parent.remove();
            });
        }



        $(document).ready(function () {

            addEmpCodeName();



        });

        // Remove row
        $(document).ready(function () {
            // Fetch employee name on keyup
            $(document).on('keyup', '.empcode_code', function () {
                let empCode = $(this).val().trim();
                let nameField = $(this).closest('.employee-row').find('.employee_name');

                if (empCode.length >= 2) {
                    $.ajax({
                        url: '../controllers/ajax/ajax_fetch_employee_name.php',
                        type: 'POST',
                        data: { employee_code: empCode },
                        success: function (response) {
                            nameField.val(response.trim());
                        },
                        error: function () {
                            nameField.val('Error');
                        }
                    });
                } else {
                    nameField.val('');
                }
            });
        });


    </script>


    <script>
        $(document).ready(function () {
            function checkAllEmployeeCodesValid() {
                let allValid = true;
                $('.employee-row').each(function () {
                    const empCode = $(this).find('.empcode_code').val().trim();
                    const empName = $(this).find('.employee_name').val().trim();
                    // Check if employee code is filled and employee name is NOT empty or 'Not Found' or 'Error'
                    if (empCode === '' || empName === '' || empName === 'Not Found' || empName === 'Error') {
                        allValid = false;
                        return false; // break out of .each loop
                    }
                });
                $('#canteen_submit_button').prop('disabled', !allValid);
            }

            // Fetch employee name on keyup
            $(document).on('keyup', '.empcode_code', function () {
                let empCode = $(this).val().trim();
                let nameField = $(this).closest('.employee-row').find('.employee_name');

                if (empCode.length >= 1) {
                    $.ajax({
                        url: '../controllers/ajax/ajax_fetch_employee_name.php',
                        type: 'POST',
                        data: { employee_code: empCode },
                        success: function (response) {
                            nameField.val(response.trim());
                            checkAllEmployeeCodesValid();  // Check validity after updating the name
                        },
                        error: function () {
                            nameField.val('Error');
                            checkAllEmployeeCodesValid();
                        }
                    });
                } else {
                    nameField.val('');
                    checkAllEmployeeCodesValid();
                }
            });

            // Also check validity when rows are added or removed
            $(document).on('click', '.add-row, .remove-row', function () {
                checkAllEmployeeCodesValid();
            });

        });
    </script>


    <script>
        function check_employee_code(empCode, callback) {
            $.ajax({
                type: "GET",
                url: "../controllers/ajax/ajax_validate_emp_code.php",
                data: { employee_code: empCode },
                cache: false,
                success: function (data) {
                    callback(null, data);
                },
                error: function (xhr, status, error) {
                    console.error("Error: " + error);
                    callback(error);
                }
            });
        }

        function disableMainForm1(empCode) {
            const feedbackElement = document.getElementById('edit_form_feedback');
            const submitButton = document.getElementById('updateBtn');

            feedbackElement.textContent = "";
            submitButton.disabled = true;

            if (!empCode.trim()) {
                feedbackElement.textContent = "Employee code cannot be empty.";
                feedbackElement.style.color = "red";
                return;
            }

            check_employee_code(empCode, function (err, data) {
                if (err) {
                    feedbackElement.textContent = "Error validating employee code.";
                    feedbackElement.style.color = "red";
                    submitButton.disabled = true;
                } else {
                    if (data.trim() === "1") {
                        feedbackElement.textContent = "Employee code exists.";
                        feedbackElement.style.color = "green";
                        submitButton.disabled = false;

                    } else {
                        feedbackElement.textContent = "Employee code is not valid.";
                        feedbackElement.style.color = "red";
                        submitButton.disabled = true;
                    }
                }
            });
        }

        $('#editModal').on('shown.bs.modal', function () {
            // Get the employee code value inside the modal
            const empCode = document.getElementById('edited_by_emp_code').value;
            if (empCode.trim() !== '') {
                disableMainForm1(empCode);
            }
        });


        // Attach an event listener to the form's submit event
        document.getElementById("canteen_fooding_form").addEventListener("submit", function (event) {
            // Show a confirmation dialog
            const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

            // Prevent form submission if the user clicks "Cancel"
            if (!userConfirmed) {
                event.preventDefault(); // Stop form submission
            }
        });



    </script>



</body>

</html>