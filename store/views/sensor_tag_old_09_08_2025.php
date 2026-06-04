<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Sensrmatic Tag & Pin Tracker</title>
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
            <h1 class="pageHeading h2">Sensrmatic Tag & Pin Tracker</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Sensrmatic Tag & Pin Tracker</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Pending </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Unchecked</a>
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


                    <form method="POST" id="add_scrap_form" action="../controllers/sensor_tag_add.php"
                        autocomplete="off">
                        <div class="form-group row">
                            <div class="col-md-6">

                                <label for="alterationDate">Sensrmatic Tag Entry Date</label>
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
                                <label for="empcode1">S1 (Your Employee Code)</label>
                                <input type="password" class="form-control" id="empcode1" name="empcode1"
                                    oninput="disableDeliveryForm(this.value);" required>
                                <span id="add_form_feedback"></span>
                            </div>
                        </div>


                        <div class="card">
                            <div class="card-body">
                                <div class='form-group row'>
                                    <?php
                                    $c = 0;
                                    $qRes = mysqli_query($conn, "SELECT * FROM sensor_tag_questions WHERE status = 1 AND `question_set_no`='1' ORDER BY id ASC");
                                    while ($q = mysqli_fetch_assoc($qRes)) {
                                        $c++;
                                        $qId = $q['id'];
                                        $label = htmlspecialchars($q['question_text']);
                                        $inputName = "q[$qId]";
                                        $inputType = $q['input_type']; // text, number, dropdown
                                        $inputLimit = intval($q['input_limit'] ?? 10);
                                        $conditionType = $q['condition_type'];

                                        echo "<div class='col-md-6'>";
                                        echo "<label><strong>$c. $label</strong></label>";

                                        if ($inputType === 'dropdown') {
                                            $options = explode('/', $q['condition_value']);
                                            echo "<select name='$inputName' class='form-control' required>";
                                            echo "<option value=''>-- Select --</option>";
                                            foreach ($options as $opt) {
                                                echo "<option value='$opt'>$opt</option>";
                                            }
                                            echo "</select>";
                                        } else {
                                            // Render input (text or number)
                                            $typeAttr = "text"; // always use text for stricter JS control
                                            $pattern = '';
                                            $inputmode = '';
                                            $extraAttr = '';
                                            $class = '';

                                            if ($inputType === 'number') {
                                                $pattern = '\\d*';
                                                $inputmode = 'numeric';
                                                $class = 'number-only';
                                                $extraAttr .= " maxlength='$inputLimit'";
                                                if ($conditionType === 'numeric_length') {
                                                    $extraAttr .= " minlength='$inputLimit'";
                                                }
                                            } else {
                                                $extraAttr .= " maxlength='$inputLimit'";
                                            }

                                            echo "<input type='$typeAttr' 
                                                    name='$inputName' 
                                                    class='form-control $class' 
                                                    required 
                                                    pattern='$pattern' 
                                                    inputmode='$inputmode' 
                                                    $extraAttr>";
                                        }

                                        echo "</div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div><br>

                        <div class="row">
                            <div class="col-md-12 d-flex align-items-end">
                                <button class="btn btn-block" id="add_sensor_tag_btn"
                                style="background-color: #CD5D67; color:#fff;" type="submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <script>
                // Remove non-digit characters
                $(document).on('input', '.number-only', function () {
                    this.value = this.value.replace(/\D/g, '');
                });

                // Prevent pasting letters/symbols
                $(document).on('paste', '.number-only', function (e) {
                    const pasted = e.originalEvent.clipboardData.getData('text');
                    if (/\D/.test(pasted)) {
                        e.preventDefault();
                    }
                });

                // Prevent typing non-numeric keys
                $(document).on('keypress', '.number-only', function (e) {
                    if (e.which < 48 || e.which > 57) {
                        e.preventDefault();
                    }
                });
            </script>


            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////PENDING-DATA//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

            <div class="tab-pane container-fluid fade" id="menu2">
<br>
                <?php
                // Get all questions for header
                $questions = [];
                $qres = mysqli_query($conn, "SELECT id, question_text FROM sensor_tag_questions WHERE status = 1 AND question_set_no = 1 ORDER BY id ASC");
                while ($q = mysqli_fetch_assoc($qres)) {
                    $questions[$q['id']] = $q['question_text'];
                }

                // Fetch joined result
                $sql = "
        SELECT
        m.id AS sensor_tag_id,
        m.sensor_tag_date,
        m.s1,
        m.s1_created_on,
        e.name AS s1_name,
        GROUP_CONCAT(CONCAT(q.id, ':', a.answer) ORDER BY q.id SEPARATOR '|') AS answer_map
    FROM sensor_tag_main m
    LEFT JOIN employee_code e ON m.s1 = e.employee_code
    LEFT JOIN sensor_tag_answers a ON m.id = a.sensor_tag_id
    LEFT JOIN sensor_tag_questions q ON a.question_id = q.id AND q.question_set_no = 1 AND q.status = 1
    WHERE m.status = 1 AND m.store_id='$current_store_id'
    GROUP BY m.id
    ORDER BY m.store_id, m.id;
    ";
                $res = mysqli_query($conn, $sql);
                // Render table
                echo "<table class='table table-bordered table-sm'>";
                echo "<thead><tr><th>#</th><th>Sensrmatic Tag Date</th>";
                foreach ($questions as $qid => $qtext) {
                    echo "<th>" . htmlspecialchars($qtext) . "</th>";
                }
                echo "<th>S1</th><th>S1 Created ON</th><th>Action</th></tr></thead><tbody>";

                $count = 1;
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>";
                    echo "<td>{$count}</td>";
                    echo "<td>" . htmlspecialchars($row['sensor_tag_date']) . "</td>";


                    // Parse answer_map into associative array
                    $ansMap = [];
                    foreach (explode('|', $row['answer_map']) as $pair) {
                        list($qid, $ans) = explode(':', $pair);
                        $ansMap[$qid] = $ans;
                    }

                    foreach ($questions as $qid => $qtext) {
                        $answer = $ansMap[$qid] ?? '';
                        echo "<td>" . htmlspecialchars($answer) . "</td>";
                    }
                    echo "<td>" . htmlspecialchars($row['s1_name']) . "</td>";
                    echo "<td>" . date('d-m-Y h:i A', strtotime($row['s1_created_on'])) . "</td>";

                    echo "<td><button class='btn btn-sm btn-danger' onclick='setRecordId(this)' data-id='{$row['sensor_tag_id']}'>Deliver</button></td>";
                    echo "</tr>";
                    $count++;
                }
                echo "</tbody></table>";
                ?>

            
</div>





            <!-- Modal -->
            <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content p-2">
                        <form id="actionForm" action="../controllers/sensor_tag_delivery_add.php" method="POST"
                            autocomplete="off">

                            <input type="hidden" name="sensor_id" id="sensor_id">

                            <div class="modal-header">
                                <h4 class="modal-title" id="actionModalLabel">Sensrmatic Delivery Status</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
 <div class="modal-body">
                            <div class="form-group row">
                                <!-- <input type="hidden" name="sensor_id" id="sensor_id"> -->
                                <label for="empCode" class="col-sm-3 col-form-label">Employee Code</label>
                                <div class="col-sm-9">
                                <input type="password" oninput="sensorDisableDeliveryForm(this.value);"
                                    name="emp_code_for_delivery" class="form-control emp_code_for_delivery"
                                    placeholder="Enter Employee Code" onfocus="this.removeAttribute('readonly');"
                                    autocomplete="new-password" required>
                                <span id="sensor_form_feedback"></span>
                            </div>
</div>
                            <table class="table table-bordered table-sm table-lg" id="sensor_tag_deliver">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <!-- <th>How many tag packet issued & to whom?</th> -->
                                        <th>Tag & Pin issued to(Emp Code)</th>
                                        <th>How many tag packet issued ?</th>
                                        <th>How many pin packet issued ?</th>
                                        <!-- <th>EMP CODE</th> -->
                                        <th>EMP Name</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody id="formBody">

                                    <tr>

                                        <td>
                                            <input type="number" class="form-control sl-number" name="sl_number[]"
                                            readonly>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control packet_issued_to_whom" name="packet_issued_to_whom[]"
                                            required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="tag_packet_issued[]" required>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" name="pin_packet_issued[]" required>
                                        </td>

                                        <!-- <td>
                                            <input type="number" class="form-control emp_code" name="emp_code[]"
                                            required>
                                        </td> -->
                                        <td>
                                            <input type="text" name="emp_name[]" class="form-control emp_name" readonly
                                                required>
                                        </td>

                                        <td>
                                            <img src="../img/cancel.png" width="25px" height="25px" class="removeRow">
                                        </td>
                                    </tr>

                                </tbody>
                                <tr>
                                    <td colspan="5"><button type="submit" style="background-color: #CD5D67; color:#fff;"
                                            class="btn btn-block" id="sensor_submit_button">Submit</button></td>
                                    <td colspan="2"><button type="button" class="btn btn-block btn-secondary"
                                            id="addRow" style="float:right">+ Add </button></td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>

            
            <script>


                $(function () {
                    const today = new Date();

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



                function disableDeliveryForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('add_form_feedback');
                    const submitButton = document.getElementById('add_sensor_tag_btn');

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



                function sensorDisableDeliveryForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('sensor_form_feedback');
                    const submitButton = document.getElementById('sensor_submit_button');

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


            <script>
                $(document).ready(function () {
                    // Update SL
                    function updateSLNumbers() {
                        $('#formBody tr').each(function (index) {
                            $(this).find('.sl-number').val(index + 1);
                        });
                    }

                    // Add Row
                    $('#addRow').on('click', function () {
                        var newRow = $('#formBody tr:first').clone();
                        newRow.find('input').val('');
                        $('#formBody').append(newRow);
                        updateSLNumbers();
                    });

                    // Remove Row
                    $('#formBody').on('click', '.removeRow', function () {
                        if ($('#formBody tr').length > 1) {
                            $(this).closest('tr').remove();
                            updateSLNumbers();
                        } else {
                            alert("At least one row is required.");
                        }
                    });


                    $(document).on('keyup', '.packet_issued_to_whom', function () {
                        let empCode = $(this).val().trim();
                        let nameField = $(this).closest('tr').find('.emp_name');

                        if (empCode.length >= 2) {
                            $.ajax({
                                url: '../controllers/ajax/ajax_fetch_employee_name.php',
                                type: 'POST',
                                data: { employee_code: empCode },
                                success: function (response) {
                                    nameField.val(response.trim());
                                    checkAllEmployeeCodesValid();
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

                    updateSLNumbers();
                });

                function setRecordId(button) {
                    const sensorId = button.getAttribute('data-id');
                    $("#sensor_id").empty();
                    $("#sensor_id").val(sensorId);
                    // Open the Bootstrap modal
                    $("#actionModal").modal('show');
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
                // Step 1: Get all questions for header
                $questions = [];
                $qResult = mysqli_query($conn, "SELECT id, question_text FROM sensor_tag_questions WHERE question_set_no = 1 ORDER BY id ASC");
                while ($row = mysqli_fetch_assoc($qResult)) {
                    $questions[$row['id']] = $row['question_text'];
                }
                ?>

                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sensrmatic Tag & Pin Tracker Date</th>
                            <!-- <th>Emp Code</th> -->
                            <th>How many tag packet issued & to whom?</th>
                            <th>Tag Pkt Count</th>
                            <th>Pin Pkt Count</th>
                            <?php
                            $questions = [];
                            $qResult = mysqli_query($conn, "SELECT id, question_text FROM sensor_tag_questions WHERE question_set_no = 1");
                            while ($row = mysqli_fetch_assoc($qResult)) {
                                $questions[$row['id']] = $row['question_text'];
                                echo "<th>" . htmlspecialchars($row['question_text']) . "</th>";
                            }
                            ?>
                            <th>Created By(S1)</th>
                            <th>S1 Created On</th>
                            <th>Delivered By(S2)</th>
                            <th>S2 Created On</th>
                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $c = 1;

                        // Pre-fetch all questions (already done above)
                        // Re-use $questions array
                        
                        // Pre-fetch all answers
                        $answers = [];
                        $aResult = mysqli_query($conn, "SELECT * FROM sensor_tag_answers WHERE status = 1");
                        while ($row = mysqli_fetch_assoc($aResult)) {
                            $answers[$row['sensor_tag_id']][$row['question_id']] = $row['answer'];
                        }

                        // JOIN query to get all required fields in one go
                        $query = "
            SELECT 
                i.*,
                m.sensor_tag_date,
                m.s1,
                m.s1_created_on,
                e1.name AS emp_name,
                e2.name AS s1_name,
                e3.name AS s2_name
            FROM sensor_tag_issuance i
            LEFT JOIN sensor_tag_main m ON i.sensor_tag_id = m.id
            LEFT JOIN employee_code e1 ON i.emp_code = e1.employee_code
            LEFT JOIN employee_code e2 ON m.s1 = e2.employee_code
            LEFT JOIN employee_code e3 ON i.s2 = e3.employee_code
            WHERE i.status = 2 AND m.store_id='$current_store_id'
            ORDER BY m.sensor_tag_date DESC
        ";
                        $res = mysqli_query($conn, $query);

                        while ($row = mysqli_fetch_assoc($res)) {

                            $sensor_tag_issuence_id = $row['id'];
                            $tag_id = $row['sensor_tag_id'];
                            echo "<tr>";
                            echo "<td>{$c}</td>";
                            echo "<td>" . htmlspecialchars($row['sensor_tag_date']) . "</td>";

                            // Emp name or fallback
                            $empDisplay = htmlspecialchars($row['tag_packet_issued_to_whom'] ?: 'Not in Master') . " ({$row['emp_code']})";
                            echo "<td>{$empDisplay}</td>";

                            // echo "<td>" . htmlspecialchars($row['tag_packet_issued_to_whom']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['tag_packet_issued_count']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['pin_packet_issued_count']) . "</td>";

                            // Dynamic question answers
                            foreach ($questions as $qid => $qtext) {
                                $ans = $answers[$tag_id][$qid] ?? '-';
                                echo "<td>" . htmlspecialchars($ans) . "</td>";
                            }

                            // Created by, delivered by, timestamps
                            echo "<td>" . htmlspecialchars($row['s1_name']) . "</td>";
                            echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['s2_name']) . "</td>";
                            echo "<td>" . dateForm($row['s2_created_on']) . "</td>";

                    echo "<td class='checkbox-column' style='display: none; text-align:right;'>
                    <input type='checkbox' class='row-checkbox' value='" . $sensor_tag_issuence_id . "'>
                  </td>";

                            echo "</tr>";
                            $c++;
                        }
                        ?>
                    </tbody>
                </table>

           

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
                                        <input type="text" id="edited_by"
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
                                <label for="inoutLabele" class="col-md-4 col-form-label">Final Checking Done
                                    By</label>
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
                                        <th>Sensor Date</th>
                                        <th>How many tag packet issued & to whom?</th>
                                        <th>Tag Pkt Count</th>
                                        <th>Pin Pkt Count</th>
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


                    check_employee_code(empCode, 'verify', function (err, data) {
                        if (err) {
                            console.error("Error occurred:", err);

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

            </script>



            <script>
                const selectedRows = [];

                document.getElementById("toggleCheckboxes").addEventListener("click", function () {
                    const checkboxColumns = document.querySelectorAll(".checkbox-column");
                    checkboxColumns.forEach((column) => {
                        column.style.display = column.style.display === "none" ? "" : "none";
                    });

                    document.getElementById("submitChecked").style.display =
                        checkboxColumns[0].style.display === "" ? "inline-block" : "none";
                });


                const STATIC_COLUMNS_BEFORE_QUESTIONS = 5;


                const QUESTION_COUNT = <?= count($questions); ?>;

                document.getElementById("submitChecked").addEventListener("click", function () {
                    selectedRows.length = 0;

                    document.querySelectorAll(".row-checkbox:checked").forEach((checkbox) => {
                        const row = checkbox.closest("tr");

                        const rowData = {
                            id: checkbox.value,
                            a: row.cells[1].innerText,
                            b: row.cells[3].innerText,
                            c: row.cells[4].innerText,
                            d: row.cells[5].innerText,
                            s1: row.cells[STATIC_COLUMNS_BEFORE_QUESTIONS + QUESTION_COUNT + 1].innerText,
                            s2: row.cells[STATIC_COLUMNS_BEFORE_QUESTIONS + QUESTION_COUNT + 3].innerText, // skip timestamp
                        };

                        selectedRows.push(rowData);
                    });

                    if (selectedRows.length === 0) {
                        alert("Please select at least one row.");
                        return;
                    }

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
                <td>${row.s1}</td>
                <td>${row.s2}</td>
            </tr>
        `;
                        modalTableBody.insertAdjacentHTML("beforeend", newRow);
                    });

                    $("#confirmationModal").modal("show");

                    const inputText = document.getElementById("inputText");
                    inputText.addEventListener("input", function () {
                        const text = inputText.value.trim().toLowerCase();
                        modalTableBody.querySelectorAll("tr").forEach((row) => {
                            const s1 = row.cells[5].innerText.toLowerCase();
                            const s2 = row.cells[6].innerText.toLowerCase();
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
                        const s1 = row.cells[5].innerText.toLowerCase();
                        const s2 = row.cells[6].innerText.toLowerCase();
                        if (!(s1.includes(inputText) || s2.includes(inputText))) {
                            idsToProceed.push(row.getAttribute("data-id"));
                        }
                    });

                    if (idsToProceed.length === 0) {
                        alert("No rows to proceed.");
                        return;
                    }

                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = "../controllers/check_verify_sensor_data.php";

                    const idsInput = document.createElement("input");
                    idsInput.type = "hidden";
                    idsInput.name = "allowed_ids";
                    idsInput.value = JSON.stringify(idsToProceed);
                    form.appendChild(idsInput);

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

            <div class="tab-pane container-fluid fade" id="menu4">
                <br>
                <div class="form-group row">
                    <div class="col-md-1"></div>
                    <label for="sensotTagDateInput" class="col-md-2 col-form-label">Select Date</label>
                    <div class="col-md-6">
                        <div class="input-group date" id="sensotTagDate" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" id="sensotTagDateInput"
                                name="sensotTagDate" data-target="#sensotTagDate" required />
                            <div class="input-group-append" data-target="#sensotTagDate" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                </div>



                <script>
                    $(function () {
                        const today = new Date();
                        const formattedToday = moment(today).format('DD-MM-YYYY');
                        const globalMin = new Date("2025-03-01");

                        const minDate = (today > globalMin) ? globalMin : today;

                        $('#sensotTagDate').datetimepicker({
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
                            maxDate: moment(today),
                            minDate: moment(minDate)
                        });
                    });
                </script>





                <table id="sensorTagTable" class="table table-bordered table-striped table-sm"  style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sensor Date</th>
                            <th>Emp Code</th>
                            <th>How many tag packet issued & to whom?</th>
                            <th>Tag Pkt Count</th>
                            <th>Pin Pkt Count</th>
                            <?php foreach ($questions as $qtext): ?>
                                <th><?= htmlspecialchars($qtext) ?></th>
                            <?php endforeach; ?>
                            <th>S1</th>
                            <th>S1 Created On</th>
                            <th>S2</th>
                            <th>S2 Created On</th>
                            <th>S3</th>
                            <th>S3 Created On</th>
                        </tr>
                    </thead>
                    <tbody id="sensorTagBody">
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {
            const todayFormatted = moment().format('DD-MM-YYYY');
            $('#sensotTagDateInput').val(todayFormatted);
            var current_store_id="<?php echo $current_store_id;?>";
            // alert(todayFormatted);
            const table = $('#sensorTagTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '../controllers/ajax/fetch_sensor_tag_data.php',
                    type: 'POST',
                    data: function (d) {
                        d.sensotTagDate = $('#sensotTagDateInput').val();
                        d.current_store_id =current_store_id;
                    }
                }
            });

            $('#sensotTagDate').on('change.datetimepicker', function () {
                table.ajax.reload();
            });
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>


<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


    // function check_employee_code(empCode, callback) {
    //     $.ajax({
    //         type: "GET",
    //         url: "../controllers/ajax/ajax_validate_emp_code.php",
    //         data: { employee_code: empCode },
    //         cache: false,
    //         success: function (data) {
    //             callback(null, data);
    //         },
    //         error: function (xhr, status, error) {
    //             console.error("Error: " + error);
    //             callback(error);
    //         }
    //     });
    // }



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

    document.getElementById("add_scrap_form").addEventListener("submit", function (event) {
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        if (!userConfirmed) {
            event.preventDefault();
        }
    });

    function check_employee_code(empCode, type_of_submit, callback) {
        $.ajax({
            type: "GET",
            url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
            data: { employee_code: empCode, type: type_of_submit },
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
    // $(document).ready(function () {
        // $('#sensorTagTable').DataTable({
        //     pageLength: 25, // Optional: sets default number of rows per page
        //     lengthMenu: [10, 25, 50, 100],
        //     ordering: true,
        // });


    // }); 

</script>

</html>