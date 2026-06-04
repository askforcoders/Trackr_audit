<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>TrackR - Unloading Payment Tracker</title>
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
            <h1 class="pageHeading h2">Unloading Payment Tracker</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Unloading Payment Tracker</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Pending (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified</a>
            </li>

        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>

                <form action="../controllers/unloading_payment_tracker_add.php" method="POST"
                    id="unload_payment_tracker" autocomplete="off">

                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="exchangeDate">Date :</label>
                            <div class="input-group date" id="exchangeDate" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#exchangeDate"
                                    id="exchangeDate" name="uploading_date" required />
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
                            <label for="empcode1">S1 Emp Code</label>
                            <input type="password" class="form-control" id="emp_code" name="emp_code"
                                oninput="disableMainForm(this.value);" required>
                            <span id="add_form_feedback"></span>

                        </div>
                    </div>


                    <div class="form-group row mt-2">

                        <div class="col-md-4">
                            <label for="transfer_doc_number" class="form-label">Transfer Number</label>
                            <input type="text" class="form-control" name="transfer_number" id="transfer_doc_number"
                                oninput="validateTransferNumber()" required>
                            <small class="text-muted">Format: PWLS-99-99-999999</small>
                            <div id="documentFeedback" class="text-danger mt-1"></div>
                        </div>

                        <div class="col-md-4">
                            <label for="section" class="form-label">Stock Received from</label>
                            <select class="form-control" id="section" name="stoct_received" required>
                                <option value="">Select Section</option>
                                <option value="Palwal WH">Palwal WH </option>
                                <option value="Bangalore WH">Bangalore WH</option>
                                <option value="Guwahati WH">Guwahati WH</option>
                            </select>

                        </div>

                        <div class="col-md-4">
                            <label for="department" class="form-label">(How Many) FMCG Packets Unloaded</label>
                            <input type="number" class="form-control" id="total_fmcg_qty" name="fmcg_qty" step="any"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                placeholder="Enter up to 3 digits" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-4">
                            <label for="division" class="form-label">(How Many) Apparels Packets Unloaded</label>
                            <input type="number" class="form-control" id="total_apparels_qty" name="apparels_qty"
                                step="any" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                placeholder="Enter up to 3 digits" required>
                        </div>


                        <div class="col-md-4">
                            <label for="section" class="form-label">(How Many) Other & Ownuse Packets Unloaded</label>
                            <input type="number" class="form-control" id="ownuse_qty" name="ownuse_qty" step="any"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                placeholder="Enter up to 3 digits" required>


                        </div>

                        <div class="col-md-4">
                            <label for="department" class="form-label">Total packets</label>
                            <input type="number" class="form-control" id="total_packets_qty" name="packets_qty"
                                step="any" readonly="" required>
                        </div>
                    </div>

                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            function updatePhysicalCount() {
                                let damageQty = parseFloat(document.getElementById("total_fmcg_qty").value) || 0;
                                let testerQty = parseFloat(document.getElementById("total_apparels_qty").value) || 0;
                                let goodQty = parseFloat(document.getElementById("ownuse_qty").value) || 0;

                                let totalPhysicalCount = damageQty + testerQty + goodQty;
                                document.getElementById("total_packets_qty").value = totalPhysicalCount;
                            }

                            function validateInput(event) {
                                let inputValue = event.target.value;
                                if (!/^\d*\.?\d*$/.test(inputValue)) {
                                    event.target.value = inputValue.slice(0, -1); // Remove last invalid character
                                }
                            }
                            document.getElementById("total_fmcg_qty").addEventListener("input", function (event) {
                                validateInput(event);
                                updatePhysicalCount();
                            });

                            document.getElementById("total_apparels_qty").addEventListener("input", function (event) {
                                validateInput(event);
                                updatePhysicalCount();
                            });

                            document.getElementById("ownuse_qty").addEventListener("input", function (event) {
                                validateInput(event);
                                updatePhysicalCount();
                            });
                        });
                    </script>


                    <div class="card">
                        <div id="employeeContainer" class="card-header">

                        </div>
                    </div>


                    <script>
                        function fetchEmployeeName(empCode) {
                            const nameField = document.getElementById("employee_name");

                            if (!empCode.trim()) {
                                nameField.value = "";
                                return;
                            }

                            fetch("get_employee_name.php?code=" + encodeURIComponent(empCode))
                                .then(response => response.text())
                                .then(name => {
                                    nameField.value = name.trim() || "Not Found";
                                })
                                .catch(() => {
                                    nameField.value = "Error";
                                });
                        }
                    </script>
                    <hr>
                    <div class="form-group row">
                        <div class="btn col-md-10 btn-block">
                            <button type="submit" style="background-color: #CD5D67; color:#fff;" class="btn btn-block"
                                id="submitUploadingPayment" disabled>Submit</button>
                        </div>
                        <div class="col-md-2 btn-block">
                            <button type="button" class="btn btn-secondary add-row btn-block"
                                onclick="addEmpCodeName();">+Add More</button>
                        </div>
                    </div>
                </form>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    function updatePhysicalCount() {
                        let damageQty = parseFloat(document.getElementById("fmcg_packets").value) || 0;
                        let testerQty = parseFloat(document.getElementById("apparels_packets").value) || 0;
                        let goodQty = parseFloat(document.getElementById("other_ownuse_packets").value) || 0;

                        let totalPhysicalCount = damageQty + testerQty + goodQty;
                        document.getElementById("total_packets").value = totalPhysicalCount;
                    }

                    function validateInput(event) {
                        let inputValue = event.target.value;
                        if (!/^\d*\.?\d*$/.test(inputValue)) {
                            event.target.value = inputValue.slice(0, -1);
                        }
                    }
                    const fmcg = document.getElementById("fmcg_packets");
                    const apparels = document.getElementById("apparels_packets");
                    const ownuse = document.getElementById("other_ownuse_packets");

                    if (fmcg && apparels && ownuse) {
                        [fmcg, apparels, ownuse].forEach(field => {
                            field.addEventListener("input", function (event) {
                                validateInput(event);
                                updatePhysicalCount();
                            });
                        });
                    }
                });


            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const buttonform = document.getElementById('submitUploadingPayment');
                    buttonform.disabled = true;
                    const proceedButton = document.getElementById('proceedButton');
                    proceedButton.disabled = true;
                });
            </script>



            <div class="tab-pane container-fluid fade mt-5" id="menu2">
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>
                <table class="table table-sm table-bordered  table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Unloading Date</th>
                            <th>Transfer Number</th>
                            <th>Stock Received from </th>
                            <th>FMCG Packets</th>
                            <th>Apparels Packets</th>
                            <th>Other & Ownuse Packets</th>
                            <th>Total packets</th>
                            <!-- <th>Total Unloading Amount</th> -->
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Created By(S1)</th>
                            <th>Created On(S1)</th>
                            <th>Edit</th>
                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM uploading_payment_tracker WHERE store_id = '$current_store_id' AND `status` = '1' ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        $c = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = $row["id"];
                                echo "<tr>
            
            <td>{$c}</td>
            <td>" . date('d-m-Y', strtotime($row['uploading_date'])) . "</td>
            <td>{$row['transfer_number']}</td>
            <td>{$row['stock_receives_from']}</td>
            <td>{$row['fmcg_packets']}</td>
            <td>{$row['apparels_packets']}</td>
            <td>{$row['other_ownuse_packets']}</td>
            <td>{$row['total_packets']}</td>
            <td>{$row['employee_code']}</td>
            <td>{$row['employee_name']}</td>
               <td>" . fetch_employeename_via_employee_code($conn, $row['s1_emp_code']) . "</td>
            <td>" . dateForm($row['s1_created_on']) . "</td>

            <td>
            <img src='../img/edit.png' width='20px' class='edit-btn'
                data-id='{$row['id']}'
                data-uploading_date='{$row['uploading_date']}'
                data-transfer_number='{$row['transfer_number']}'
                data-fmcg_packets='{$row['fmcg_packets']}'
                data-apparels_packets='{$row['apparels_packets']}'
                data-other_ownuse_packets='{$row['other_ownuse_packets']}'
                data-total_packets='{$row['total_packets']}'
                data-employee_code='{$row['employee_code']}'
                data-employee_name='{$row['employee_name']}'
                data-s1_emp_code='{$row['s1_emp_code']}'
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
                    </tbody>
                </table>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Unloading Payment</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body ">
                                <form method="POST" action="../controllers/unloading_payment_tracker_update.php"
                                    autocomplete="off">
                                    <input type="hidden" id="edit_id" name="id">

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="transfer_number">Transfer Number</label>
                                            <input type="text" class="form-control" id="edit_transfer_number"
                                                name="transfer_number">

                                            <div id="editDocumentFeedback" class="text-danger mt-1"></div>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="fmcg_packets">FMCG Packets</label>
                                            <input type="number" class="form-control" id="fmcg_packets" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                                name="fmcg_packets">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="apparels_packets">Apparels Packets</label>
                                            <input type="number" class="form-control" id="apparels_packets" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                                name="apparels_packets">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="other_ownuse_packets">Other Own Use Packets</label>
                                            <input type="number" class="form-control" id="other_ownuse_packets" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                                name="other_ownuse_packets">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="total_packets">Total Packets</label>
                                            <input type="number" class="form-control" id="total_packets"
                                                name="total_packets" readonly>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="s1_emp_code">Emp Code (created by)</label>
                                            <input type="password" class="form-control" id="edited_by_emp_code"
                                                name="edited_by_emp_code" onblur="editDisableMainForm(this.value)"
                                                required>
                                            <span id="edit_add_form_feedback"></span>
                                        </div>

                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="employee_code">Employee Code</label>
                                            <input type="text" class="form-control" id="employee_code"
                                                name="employee_code">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="employee_name">Employee Name</label>
                                            <input type="text" class="form-control" id="employee_name"
                                                name="employee_name" readonly>
                                        </div>
                                    </div>

                                    <button type="submit" id="editupdateBtn" class="btn btn-primary" disabled
                                        style="background-color: #CD5D67; color:#fff;">Update</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    $(document).ready(function () {
                        $('.edit-btn').click(function () {
                            var id = $(this).data('id');
                            let empCode = $(this).data('employee_code');
                            let empName = $(this).data('employee_name');
                            // Fetch record using AJAX
                            $.ajax({
                                url: '../controllers/ajax/ajax_fetch_unloading_payment_record.php', // backend script
                                type: 'POST',
                                data: { id: id },
                                dataType: 'json',
                                success: function (data) {
                                    if (data.success) {
                                        $('#edit_id').val(data.record.id);
                                        $('#uploading_date').val(data.record.uploading_date);
                                        $('#edit_transfer_number').val(data.record.transfer_number);
                                        $('#fmcg_packets').val(data.record.fmcg_packets);
                                        $('#apparels_packets').val(data.record.apparels_packets);
                                        $('#other_ownuse_packets').val(data.record.other_ownuse_packets);
                                        $('#total_packets').val(data.record.total_packets);
                                        $('#total_unloading_amount').val(data.record.total_unloading_amount);
                                        $('#employee_code').val(empCode).trigger('keyup');;
                                        $('#employee_name').val(empName);
                                        $('#s1_emp_code').val(data.record.s1_emp_code);
                                    } else {
                                        alert("Record not found!");
                                    }
                                },
                                error: function () {
                                    alert("Error fetching data.");
                                }
                            });
                        });

                        $(document).on('keyup', '#employee_code', function () {
                            let empCode = $(this).val().trim();

                            if (empCode.length >= 2) {
                                $.ajax({
                                    url: '../controllers/ajax/ajax_fetch_employee_name.php',
                                    type: 'POST',
                                    data: { employee_code: empCode },
                                    success: function (response) {
                                        $('#employee_name').val(response.trim());
                                    },
                                    error: function () {
                                        $('#employee_name').val('Error');
                                    }
                                });
                            } else {
                                $('#employee_name').val('');
                            }
                        });
                    });
                </script>



            </div>


            <div class="tab-pane container-fluid fade" id="menu3">
                <br>
                <?php $sql = "SELECT * FROM uploading_payment_tracker WHERE store_id='$current_store_id' AND `status`='2' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);

                ?>

                <table class="table table-sm table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Unloading Date</th>
                            <th>Transfer Number</th>
                            <th>Stock Received from</th>
                            <th>FMCG Packets</th>
                            <th>Apparels Packets</th>
                            <th>Other & Ownuse Packets</th>
                            <th>Total packets</th>
                            <th>Employee Code</th>
                            <th>Employee Name</th>
                            <th>Created By(S1)</th>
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
            <td>" . date('d-m-Y', strtotime($row['uploading_date'])) . "</td>
            <td>{$row['transfer_number']}</td>
            <td>{$row['stock_receives_from']}</td>
            <td>{$row['fmcg_packets']}</td>
            <td>{$row['apparels_packets']}</td>
            <td>{$row['other_ownuse_packets']}</td>
            <td>{$row['total_packets']}</td>
            <td>{$row['employee_code']}</td>
            <td>{$row['employee_name']}</td>
              <td>" . fetch_employeename_via_employee_code($conn, $row['s1_emp_code']) . "</td>
                <td>" . fetch_employeename_via_employee_code($conn, $row['s2_emp_code']) . "</td> 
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
                                        <th>Unloading Date</th>
                                        <th>Transfer Number</th>
                                        <th>Stock Received from</th>
                                        <th>FMCG Packets</th>
                                        <th>Apparels Packets</th>
                                        <th>Employee Code</th>
                                        <th>Employee Name</th>
                                        <th>S1(Created By)</th>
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

                function disableCheckerForm(empCode) {
                    const feedbackElement = document.getElementById('checker_form_feedback');
                    const submitButton = document.getElementById('proceedButton');

                    if (!empCode.trim()) {
                        feedbackElement.textContent = "Employee code cannot be empty";
                        feedbackElement.style.color = "red";
                        submitButton.disabled = true;
                        return;
                    }

                    check_employee_code(empCode, function (err, data) {
                        if (err) {
                            console.error("Error occurred:", err);
                            feedbackElement.textContent = "Validation error";
                            feedbackElement.style.color = "red";
                            submitButton.disabled = true;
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
                            a: row.cells[1].innerText,
                            b: row.cells[2].innerText,
                            c: row.cells[3].innerText,
                            d: row.cells[4].innerText,
                            e: row.cells[6].innerText,
                            f: row.cells[8].innerText,
                            g: row.cells[9].innerText,
                            h: row.cells[10].innerText,
                            s1: row.cells[12].innerText,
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
                <td>${row.h}</td>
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
                    form.action = "../controllers/check_data_for_uploading_payment_count.php";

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
    </main>

    <script>
        $(document).ready(function () {

            // Fetch employee name on keyup
            $(document).on('keyup', '.empcode_code', function () {
                let empCode = $(this).val().trim();
                let nameField = $(this).closest('.employee-row').find('.employee_name');

                if (empCode.length >= 2) {
                    $.ajax({
                        url: "../controllers/ajax/ajax_fetch_employee_name.php",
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
        function addEmpCodeName() {
            let newRow = `
                <div class="form-group row employee-row mb-2">
            <div class="col-md-6">
                <label>Employee Code</label>
                <input type="password" class="form-control empcode_code" name="empcode_code[]" required>
            </div>
            <div class="col-md-5">
                <label>Employee Name</label>
                <input type="text" class="form-control employee_name" name="employee_name[]" readonly required>
            </div>
             <div class="col-md-1 ">
               <label>-</label><br>
                <img src="../img/cancel.png" width="25px" height="25px" class="remove-row" >
            </div>
           </div>`;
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

    </script>

    <script>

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
                $('#fmcg_submit_button').prop('disabled', !allValid);
            }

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
     


        // Attach an event listener to the form's submit event
        document.getElementById("unload_payment_tracker").addEventListener("submit", function (event) {
            // Show a confirmation dialog
            const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

            // Prevent form submission if the user clicks "Cancel"
            if (!userConfirmed) {
                event.preventDefault(); // Stop form submission
            }
        });

    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let isEmpCodeValid = false;
            let isTransferNumberValid = false;

            function updateSubmitButtonState() {
                document.getElementById('editupdateBtn').disabled = !(isEmpCodeValid && isTransferNumberValid);
            }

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

            function editDisableMainForm(empCode) {
                const feedbackElement = document.getElementById('edit_add_form_feedback');
                isEmpCodeValid = false;

                if (!empCode.trim()) {
                    feedbackElement.textContent = "Employee code cannot be empty.";
                    feedbackElement.style.color = "red";
                    updateSubmitButtonState();
                    return;
                }

                check_employee_code(empCode, function (err, data) {
                    if (err) {
                        feedbackElement.textContent = "Error validating employee code.";
                        feedbackElement.style.color = "red";
                    } else if (data.trim() === "1") {
                        feedbackElement.textContent = "Employee code exists.";
                        feedbackElement.style.color = "green";
                        isEmpCodeValid = true;
                    } else {
                        feedbackElement.textContent = "Employee code is not valid.";
                        feedbackElement.style.color = "red";
                    }
                    updateSubmitButtonState();
                });
            }

            function editValidateTransferNumber() {
                const input = document.getElementById("edit_transfer_number");
                const feedback = document.getElementById("editDocumentFeedback");
                const value = input.value.trim().toUpperCase();

                input.value = value;

                const pattern = /^(PWLS|BLRS|GHIS)-\d{2}-\d{2}-\d{6}$|^GT-\d{5}-\d{4}-[A-Z]\d{2}$|^PWLS\d{2}-\d{2}-\d{6}$|^BLRS\d{2}-\d{2}-\d{6}$|^SIC\d{4}-\d{4}GHI$/;

                if (!pattern.test(value)) {
                    feedback.textContent = " Enter Valid Format.";
                    input.classList.add("is-invalid");
                    input.classList.remove("is-valid");
                    isTransferNumberValid = false;
                } else {
                    feedback.textContent = "";
                    input.classList.remove("is-invalid");
                    input.classList.add("is-valid");
                    isTransferNumberValid = true;
                }

                updateSubmitButtonState();
            }

            // Trigger validations on blur or change
            document.getElementById('edit_transfer_number').addEventListener('blur', editValidateTransferNumber);
            document.getElementById('edit_transfer_number').addEventListener('change', editValidateTransferNumber);
            document.getElementById('edited_by_emp_code').addEventListener('blur', function () {
                editDisableMainForm(this.value);
            });

            // Validate when modal is shown
            $('#editModal').on('shown.bs.modal', function () {
                const empInput = document.getElementById('edited_by_emp_code');
                const transferInput = document.getElementById('edit_transfer_number');

                if (empInput && empInput.value.trim()) {
                    editDisableMainForm(empInput.value.trim());
                }

                if (transferInput && transferInput.value.trim()) {
                    editValidateTransferNumber();
                }
            });
        });
    </script>




    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let isEmpCodeValid = false;
            let isTransferNumberValid = false;

            function updateSubmitButtonState() {
                const submitBtn = document.getElementById("submitUploadingPayment");
                submitBtn.disabled = !(isEmpCodeValid && isTransferNumberValid);
            }

            // Validate Employee Code via AJAX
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
                        console.error("AJAX Error: ", error);
                        callback(error);
                    }
                });
            }

            // Main employee validation function
            window.disableMainForm = function (empCode) {
                const feedbackElement = document.getElementById("add_form_feedback");
                isEmpCodeValid = false;

                if (!empCode.trim()) {
                    feedbackElement.textContent = "Employee code cannot be empty.";
                    feedbackElement.style.color = "red";
                    updateSubmitButtonState();
                    return;
                }

                check_employee_code(empCode, function (err, data) {
                    if (err) {
                        feedbackElement.textContent = "Error validating employee code.";
                        feedbackElement.style.color = "red";
                    } else if (data.trim() === "1") {
                        feedbackElement.textContent = "Employee code exists.";
                        feedbackElement.style.color = "green";
                        isEmpCodeValid = true;
                    } else {
                        feedbackElement.textContent = "Employee code is not valid.";
                        feedbackElement.style.color = "red";
                    }
                    updateSubmitButtonState();
                });
            };

            // Transfer number validation
            window.validateTransferNumber = function () {
                const input = document.getElementById("transfer_doc_number");
                const feedback = document.getElementById("documentFeedback");
                const value = input.value.trim().toUpperCase();

                input.value = value;

                // const pattern = /^(PWLS|BLRS|GHIS)-\d{2}-\d{2}-\d{6}$|^GT-\d{5}-\d{4}-[A-Z]\d{2}$|^PWLS\d{2}-\d{2}-\d{6}$|^BLRS\d{2}-\d{2}-\d{6}$|^SIC\d{4}-\d{4}GHI$/;


                 const pattern = /^(PWLS|BLRS|GHIS)-\d{2}-\d{2}-\d{6}$|^GT-\d{5}-\d{4}-[A-Z]\d{2}$|^PWLS\d{2}-\d{2}-\d{6}$|^GHOS\d{2}-\d{2}-\d{6}$|^BLRS\d{2}-\d{2}-\d{6}$|^SIC\d{4,5}-\d{4}GHI$/;

                if (!pattern.test(value)) {
                    feedback.textContent = "Enter Valid Format.";
                    input.classList.add("is-invalid");
                    input.classList.remove("is-valid");
                    isTransferNumberValid = false;
                } else {
                    feedback.textContent = "";
                    input.classList.remove("is-invalid");
                    input.classList.add("is-valid");
                    isTransferNumberValid = true;
                }
                updateSubmitButtonState();
            };
        });
    </script>




</body>

</html>