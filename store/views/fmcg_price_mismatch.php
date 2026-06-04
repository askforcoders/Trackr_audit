<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - FMCG Price Mismatch</title>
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
        input[type="number"] select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 45px;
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
            <h1 class="pageHeading h2">FMCG Price Mismatch Tracker</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New FMCG Price Mismatch</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#view">Update FMCG Price Mismatch (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Verified </a>
            </li>
        </ul>


        <div class="tab-content">

            <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">


                    <form method="POST" action="../controllers/fmcg_price_mismatch_add.php"
                        id="fmcg_price_mismatch_form" autocomplete="off">

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="missmatchDate">Date of Price Mismatch:</label>
                                <div class="input-group date" id="missmatchDate" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#missmatchDate" id="missmatch_input" name="missmatchDate"
                                        required />
                                    <div class="input-group-append" data-target="#missmatchDate"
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
                                        $('#missmatchDate').datetimepicker({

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
                                        $('#missmatchDate').on('change.datetimepicker', function (e) {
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
                                <input type="password" class="form-control" id="empcode1" name="empcode1" required>
                                <span id="add_form_feedback"></span>
                            </div>

                        </div>

                        <table class="table table-bordered table-sm" id="fmcgTable">
                            <thead>
                                <tr>
                                    <th>Division</th>
                                    <th>Department</th>
                                    <th>Barcode</th>
                                    <th>Product Write Price</th>
                                    <th>System Price</th>
                                    <th>Difference</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="formBody">
                                <tr>

                                    <td>
                                        <select name="division_ids[]" class="form-control division_select" required>
                                            <option value="">Select Division</option>
                                            <?php
                                            $sql = "SELECT id, division_id 
                                            FROM fmcg_price_mismatch_division_department_controll_setting 
                                            WHERE date_of_fmcg_price_controll_setting = '" . date('j') . "' AND `permission`='1' AND `status` = 1";

                                            $result = mysqli_query($conn, $sql);
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $division_id = $row['division_id'];
                                                $division = fetch_data($conn, 'pi_division', 'id', $division_id);
                                                $division_name = $division['division_name'];

                                                echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($division_name) . "</option>";
                                            }
                                            ?>
                                        </select>

                                    </td>
                                    <td>
                                        <select name="department_id_add[]" class="form-control department_select"
                                            id="department">
                                            <option value="">Select Department</option>
                                        </select>
                                    </td>


                                    <td>
                                        <input type="text" class="form-control" name="barcode[]"
                                            placeholder="Enter barcode" oninput="this.value = this.value.toUpperCase()"
                                            required>
                                    </td>

                                    <td>
                                        <input type="text" name="product_written_price[]"
                                            class="form-control product-written-price" step="any" required>
                                    </td>
                                    <td>
                                        <input type="text" name="system_price[]" class="form-control system-price"
                                         step="any"   required>
                                    </td>
                                    <td>
                                        <input type="text" name="difference[]" class="form-control difference" step="any" readonly>
                                    </td>

                                    <td>
                                        <img src="../img/cancel.png" width="25px" height="25px" class="removeRow">
                                    </td>
                                </tr>
                            </tbody>
                            <tr>
                                <td colspan="5"><button type="submit" style="background-color: #CD5D67; color:#fff;"
                                        class="btn btn-block" id="fmcg_price_mismatch_submit_button">Submit</button>
                                </td>
                                <td colspan="2"><button type="button" class="btn btn-block btn-secondary" id="addRow"
                                        style="float:right">+ Add More</button></td>
                            </tr>

                        </table>

                    </form>



                    <script>
                        $(document).ready(function () {
                            $('#missmatch_input').attr('readonly', true);
                            // Make readonly
// $('#missmatch_input').prop('readonly', true);


                    // $('#pi_date_input').attr('readonly', true);
              
                        });

                        document.addEventListener("DOMContentLoaded", function () {
                            const empCodeInput = document.getElementById("empcode1");
                            const submitButton = document.getElementById("fmcg_price_mismatch_submit_button");
                            const barcodePattern = /^(890\d{5,10}|888\d{10}|810\d{9,10}|800\d{10}|762\d{10}|694\d{10}|536\d{10}|535\d{10}|537\d{10}|533\d{10}|498\d{10}|491\d{10}|403\d{8}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7})$/;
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

                            function validateForm() {
                                let allBarcodesValid = true;
                                const seenBarcodes = new Set();

                                document.querySelectorAll("input[name='barcode[]']").forEach(input => {
                                    const value = input.value.trim().toUpperCase();
                                    if (!barcodePattern.test(value)) {
                                        allBarcodesValid = false;
                                        input.style.border = "2px solid red";
                                        showError(input, "Invalid barcode format.");
                                    }
                                    // else if (seenBarcodes.has(value)) {
                                    //     allBarcodesValid = true;
                                    //     input.style.border = "2px solid red";
                                    //     showError(input, "Duplicate barcode.");
                                    // } 
                                    else {
                                        seenBarcodes.add(value);
                                        input.style.border = "2px solid green";
                                        clearError(input);
                                    }
                                });

                                const isEmpValid = empCodeInput.style.border === "2px solid green";
                                submitButton.disabled = !(allBarcodesValid && isEmpValid);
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


                            // Reset barcode error when adding a new row
                            // document.getElementById("addRow").addEventListener("click", function () {
                            //     let newRow = document.querySelector("#formBody tr").cloneNode(true);
                            //     newRow.querySelectorAll("input, select").forEach(el => {
                            //         el.value = "";
                            //         el.style.border = "";
                            //         clearError(el);

                            //     });
                            //     document.getElementById("formBody").appendChild(newRow);
                            // });


                            document.getElementById("addRow").addEventListener("click", function () {
                                let newRow = document.querySelector("#formBody tr").cloneNode(true);

                                // Clear values and reset dropdowns
                                newRow.querySelectorAll("input, select").forEach(el => {
                                    el.value = "";
                                    el.style.border = "";
                                    if (el.classList.contains('department_select')) {
                                        el.innerHTML = '<option value="">Select Department</option>';
                                    }
                                });

                                // Remove any Select2 container before appending
                                $(newRow).find('.select2-container').remove(); // prevents duplicate Select2 UIs

                                document.getElementById("formBody").appendChild(newRow);

                                initializeSelect2();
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
                        });

                        $(document).on('input', '.product-written-price, .system-price', function () {
                            // Get the current row
                            let row = $(this).closest('tr');

                            // Get the values from the current row
                            let writtenPrice = parseFloat(row.find('.product-written-price').val()) || 0;
                            let systemPrice = parseFloat(row.find('.system-price').val()) || 0;

                            // Calculate the difference
                            let difference = systemPrice - writtenPrice;

                            // Update the difference field
                            row.find('.difference').val(difference.toFixed(2));
                        });


                        document.getElementById('fmcg_price_mismatch_form').addEventListener('submit', function (e) {
                            const confirmSubmit = confirm("Are you sure you want to submit this FMCG Price Mismatch form");
                            if (!confirmSubmit) {
                                e.preventDefault(); // Stop form submission
                            }

                        });


                        //fetch department_ids by using ajax
                        document.addEventListener('change', function (e) {
                            if (e.target.classList.contains('division_select')) {
                                const divisionSelect = e.target;
                                const departmentSelect = divisionSelect.closest('tr').querySelector('.department_select');
                                const divisionId = divisionSelect.value;
                                if (divisionId) {
                                    fetch(`../controllers/ajax/ajax_get_departments_by_division.php?id=${encodeURIComponent(divisionId)}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            departmentSelect.innerHTML = '<option value="">Select Department</option>';
                                            data.forEach(dept => {
                                                const option = document.createElement('option');
                                                option.value = dept.id;
                                                option.textContent = dept.name;
                                                departmentSelect.appendChild(option);
                                            });

                                        })
                                        .catch(error => {
                                            console.error('Error fetching departments:', error);
                                        });
                                } else {
                                    departmentSelect.innerHTML = '<option value="">Select Department</option>';
                                }
                            }
                        });

                        function initializeSelect2() {
                            $('.department_select').select2({
                                placeholder: "Select Department(s)",
                                allowClear: true,
                                width: '100%',
                            });
                        }

                        $(document).ready(function () {
                            initializeSelect2();
                        });

                    </script>
                </div>
            </div>
            <div id="view" class="tab-pane container-fluid fade">
                <br>
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" Check Data
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>
                <table class="table table-bordered table-sm" id="myTable2">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Price Mismatch Date</th>
                            <th>Division</th>
                            <th>Department</th>
                            <th>Barcode</th>
                            <th>Product Written Price</th>
                            <th>System Price</th>
                            <th>Difference</th>
                            <th>S1</th>
                            <th>S1 Created On</th>
                            <th>Edit</th>
                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                            <!-- <th>S2</th>
                    <th>S2 Created On</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $c = 0;
                        $result = $conn->query("SELECT * FROM `fmcg_price_mismatch` WHERE store_id='$current_store_id' AND status ='1' ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()) {
                            $c++;

                            $s1_employee_code = $row['s1'];
                            $division_id = $row['division'];
                            $department = $row['department'];
                            $row['s1'] = singleRowFromTable($conn, "SELECT * FROM `employee_code` WHERE `user_category_id`='3' AND employee_code='$s1_employee_code'", 'name');


                            $division_department_controll_setting_id = singleRowFromTable($conn, "SELECT * FROM `fmcg_price_mismatch_division_department_controll_setting` WHERE `date_of_fmcg_price_controll_setting`='" . date('j') . "' AND status='1' AND division_id='$division_id'", 'id');


                                    $division_name = singleRowFromTable($conn, "SELECT * FROM `pi_division` WHERE `id`='$division_id'", 'division_name');


                                            $department_name = singleRowFromTable($conn, "SELECT * FROM `pi_department` WHERE `id`='$department'", 'department_name');

                            ?>
                            <tr>
                                <td><?php echo $c; ?></td>
                                <td><?php echo $row['price_mismatch_date']; ?></td>
                                <td><?php echo $division_name; ?></td>
                                <td><?php echo $department_name; ?></td>
                                <td><?php echo $row['barcode']; ?></td>
                                <td><?php echo $row['product_written_price']; ?></td>
                                <td><?php echo $row['system_price']; ?></td>
                                <td><?php echo $row['difference']; ?></td>

                                <td><?php echo $row['s1']; ?></td>
                                <td><?php echo dateForm($row['s1_created_on']); ?></td>

                                <td>
                                    <img src='../img/edit.png' width='20px' class='edit-btn'
                                        data-id="<?php echo $row['id']; ?>"
                                        data-price_mismatch_date="<?php echo $row['price_mismatch_date']; ?>"
                                        data-division_setting_id="<?php echo $division_department_controll_setting_id; ?>"
                                        data-division="<?php echo $row['division']; ?>"
                                        data-department="<?php echo $row['department']; ?>"
                                        data-barcode="<?php echo $row['barcode']; ?>"
                                        data-product_written_price="<?php echo $row['product_written_price']; ?>"
                                        data-system_price="<?php echo $row['system_price']; ?>"
                                        data-difference="<?php echo $row['difference']; ?>"
                                        data-s1="<?php echo $row['s1']; ?>" data-toggle='modal' data-target='#editModal'>
                                </td>
                                <td class='checkbox-column' style='display: none;'>
                                    <input type='checkbox' class='row-checkbox' value="<?php echo $row['id']; ?>">
                                </td>

                            </tr>
                            <?php
                        } ?>
                    </tbody>
                </table>


                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <form method="POST" action="../controllers/fmcg_price_mismatch_update.php" id="editForm"
                            autocomplete="off">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit FMCG Price Mismatch Row</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="editRowIndex" name="id">

                                    <div class="form-group">
                                        <label>Division</label>
                                        <select id="editDivision" class="form-control division_select" name="division_ids"
                                            onchange="department_dropdown_call_setting_id(this)" required>
                                            <option value="">Select Division</option>
                                            <?php
                                            $sql = "SELECT id, division_id 
            FROM fmcg_price_mismatch_division_department_controll_setting 
            WHERE date_of_fmcg_price_controll_setting = '" . date('j') . "' AND `status` = 1";
                                            $result = mysqli_query($conn, $sql);
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $setting_id = $row['id'];
                                                $division_id = $row['division_id'];
                                                $division = fetch_data($conn, 'pi_division', 'id', $division_id);
                                                $division_name = $division['division_name'] ?? 'Unknown';
                                                echo "<option value='{$division_id}|{$setting_id}'>" . htmlspecialchars($division_name) . "</option>";
                                            }
                                            ?>
                                        </select>

                                    </div>

                                    <div class="form-group">
                                        <label>Department</label>
                                        <select id="editDepartment" class="form-control department_select" name="department_ids">



                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Barcode</label>
                                        <input type="text" id="editBarcode" class="form-control" name="barcode"
                                            oninput="this.value = this.value.toUpperCase()" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Product Written Price</label>
                                        <input type="number" id="editWrittenPrice" class="form-control" name="product_written_price" step="any" required>
                                    </div>

                                    <div class="form-group">
                                        <label>System Price</label>
                                        <input type="number" id="editSystemPrice" class="form-control" name="system_price" step="any" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Difference</label>
                                        <input type="text" id="editDifference" class="form-control" name="difference" step="any" readonly>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <label for="empcode1"> Emp Code (edited by)</label>
                                            <input type="password" name="edited_by_emp_code" id="edited_by_emp_code"
                                                class="form-control" oninput="disableMainForm1(this.value);" required>
                                            <span id="edit_form_feedback"></span>
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn " id="updateBtn"
                                        style="background-color: #CD5D67;color:#fff;">Update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>

                            </div>
                        </form>



                        <script>
                            $(document).ready(function () {
                                let selectedDept = '';

                                // ✅ Difference calculator
                                function calculateDifference() {
                                    const written = parseFloat($('#editWrittenPrice').val()) || 0;
                                    const system = parseFloat($('#editSystemPrice').val()) || 0;
                                    const diff = system - written;
                                    $('#editDifference').val(diff.toFixed(2));
                                }

                                // ✅ Trigger on input
                                $('#editWrittenPrice, #editSystemPrice').on('input', calculateDifference);


$(document).on('click', '.edit-btn', function () {
    const $btn = $(this);
    const divisionId = $btn.data('division');
    const departmentVal = $btn.data('department');
    const divisionSettingId = $btn.data('division_setting_id');
    const rowId = $btn.data('id'); // ✅ Make sure data-id is set in the edit button

    const combinedDivisionValue = `${divisionId}|${divisionSettingId}`;

    // ✅ Set hidden field value for ID
    $('#editRowIndex').val(rowId);

    // ✅ Initialize Select2
    $('#editDivision, #editDepartment').select2({
        width: '100%',
        dropdownParent: $('#editModal')
    });

    // ✅ Set division value AFTER Select2 is initialized
    $('#editDivision').val(combinedDivisionValue).trigger('change');

    // ✅ Populate department dropdown
    department_dropdown_call(divisionSettingId, departmentVal);

    // ✅ Other field values
    $('#editBarcode').val($btn.data('barcode'));
    $('#editWrittenPrice').val($btn.data('product_written_price'));
    $('#editSystemPrice').val($btn.data('system_price'));
    $('#editDifference').val($btn.data('difference') || '');

    calculateDifference();
});

                           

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

                                $('#edited_by_emp_code').on('input', function () {
                                    disableMainForm1(this.value);
                                });

                                $('#editModal').on('shown.bs.modal', function () {
                                    const empCode = $('#edited_by_emp_code').val();
                                    if (empCode.trim() !== '') {
                                        disableMainForm1(empCode);
                                    }
                                });
                            });





                            function department_dropdown_call_setting_id(selectElement) {
                                // alert(selectElement);
                                const value = selectElement.value;
                                if (!value) return;

                                const [division_id, setting_id] = value.split("|");

                                console.log("Division ID:HI", division_id);
                                console.log("Setting ID:HI", setting_id);

                                // Now call your dropdown logic
                                department_dropdown_call(setting_id, 0);


                            }


                            function department_dropdown_call(divisionId, selectedDept) {
                                const deptSelect = $('#editDepartment');
                                // alert("Div Id " + divisionId);
                                if (divisionId) {
                                    fetch(`../controllers/ajax/ajax_get_departments_by_division.php?id=${encodeURIComponent(divisionId)}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            deptSelect.html('<option value="">Select Department</option>');

                                            data.forEach(dept => {
                                                deptSelect.append(`<option value="${dept.id}">${dept.name}</option>`);
                                                console.log(`<option value="${dept.id}">${dept.name}</option>`);
                                            });

                                            if (selectedDept) {
                                                deptSelect.val(selectedDept).trigger('change');
                                            }
                                        })
                                        .catch(err => {
                                            console.error("Department fetch error", err);
                                            deptSelect.html('<option value="">Select Department</option>');
                                        });
                                } else {
                                    deptSelect.html('<option value="">Select Department</option>');
                                }
                            }




                                 // ✅ Employee Code Validation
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

                        </script>




                    </div>
                </div>


            </div>



            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                <?php $sql = "SELECT * FROM fmcg_price_mismatch WHERE `status`='2' ORDER BY s2_created_on DESC";
                $result = mysqli_query($conn, $sql);

                ?>

                <?php $sql=""?>

                <table class="table  table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Division</th>
                            <th>Department</th>
                            <th>Barcode</th>
                            <th>Product Written Price</th>
                            <th>System Price</th>
                            <th>Difference</th>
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
                                

     $division_id = $row['division'];
                            $department = $row['department'];
       $division_name = singleRowFromTable($conn, "SELECT * FROM `pi_division` WHERE `id`='$division_id'", 'division_name');


                                            $department_name = singleRowFromTable($conn, "SELECT * FROM `pi_department` WHERE `id`='$department'", 'department_name');

            echo "<tr>
            <td>{$c}</td>
            <td>" . date('d-m-Y', strtotime($row['price_mismatch_date'])) . "</td>
            <td>$division_name</td>
            <td>$department_name</td>
            <td>{$row['barcode']}</td>
            <td>{$row['product_written_price']}</td>
            <td>{$row['system_price']}</td>
            <td>{$row['difference']}</td>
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
                                        <th>Division</th>
                                        <th>Department</th>
                                        <th>Barcode</th>
                                        <th>Product Write Price</th>
                                        <th>System Price</th>
                                        <th>Difference</th>
                                        <th>S1</th>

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
                            id: checkbox.value, // ✅ ID from checkbox value
                            a: row.cells[1].innerText,
                            b: row.cells[2].innerText,
                            c: row.cells[3].innerText,
                            d: row.cells[4].innerText,
                            e: row.cells[5].innerText,
                            f: row.cells[6].innerText,
                            g: row.cells[7].innerText,
                            s1: row.cells[8].innerText,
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
                            const s1 = row.cells[8] ? row.cells[8].innerText.toLowerCase() : '';
                            // const s2 = row.cells[10]?.innerText.toLowerCase();
                            if (s1.includes(text)) {
                                row.style.backgroundColor = "red";
                            } else {
                                row.style.backgroundColor = "";
                            }
                        });
                    });
                });

                // document.getElementById("proceedButton").addEventListener("click", function () {
                //     const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                //     const idsToProceed = [];
                //     // alert(inputText);
                //     document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                //         const s1 = row.cells[8].innerText.toLowerCase();
                //         // const s2 = row.cells[10].innerText.toLowerCase();
                //         if (!(s1.includes(inputText))) {
                //             // idsToProceed.push(row.getAttribute("data-id"));
                //             const rowId = row.getAttribute("data-id");
                //             console.log("Row ID:", rowId);
                //         }
                //     });

                //     if (idsToProceed.length === 0) {
                //         alert("No rows to proceed.");
                //         return;
                //     }

                //     // Redirect to PHP page with allowed IDs and text data
                //     const form = document.createElement("form");
                //     form.method = "POST";
                //     form.action = "../controllers/verify_data_for_fmcg_price_mismatch.php";

                //     // Include allowed IDs
                //     const idsInput = document.createElement("input");
                //     idsInput.type = "hidden";
                //     idsInput.name = "allowed_ids";
                //     idsInput.value = JSON.stringify(idsToProceed);
                //     form.appendChild(idsInput);

                //     // Include entered text
                //     const textInput = document.createElement("input");
                //     textInput.type = "hidden";
                //     textInput.name = "entered_text";
                //     textInput.value = document.getElementById("inputText").value.trim();
                //     form.appendChild(textInput);

                //     document.body.appendChild(form);
                //     form.submit();
                // });


                document.getElementById("proceedButton").addEventListener("click", function () {
                    const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                    const idsToProceed = [];

                    document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row, index) => {
                        const s1 = row.cells[8]?.innerText.toLowerCase() || '';
                        const rowId = row.getAttribute("data-id");

                        console.log(`Row ${index + 1}: ID=${rowId}, S1=${s1}, Input=${inputText}`);

                        if (rowId && !s1.includes(inputText)) {
                            console.log("✅ Added ID to proceed:", rowId);
                            idsToProceed.push(rowId);
                        } else {
                            console.log("❌ Skipped:", rowId);
                        }
                    });

                    console.log("Final allowed_ids array:", idsToProceed);

                    if (idsToProceed.length === 0) {
                        alert("No rows to proceed.");
                        return;
                    }

                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = "../controllers/verify_data_for_fmcg_price_mismatch.php";

                    const idsInput = document.createElement("input");
                    idsInput.type = "hidden";
                    idsInput.name = "allowed_ids";
                    idsInput.value = JSON.stringify(idsToProceed);
                    form.appendChild(idsInput);

                    const textInput = document.createElement("input");
                    textInput.type = "hidden";
                    textInput.name = "entered_text";
                    textInput.value = inputText;
                    form.appendChild(textInput);

                    document.body.appendChild(form);
                    form.submit();
                });





                // <!--  check box Select-All Functionality 

                document.getElementById("selectAllCheckbox").addEventListener("change", function () {
                    const isChecked = this.checked;
                    document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                        checkbox.checked = isChecked;
                    });
                });


            </script>

        </div>
    </main>


</body>

</html>