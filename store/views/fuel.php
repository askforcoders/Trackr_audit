<?php

ob_start();
include '../includes/check.php';

$serverHour = date('H'); // Get current hour in 24-hour format
$after5PM = ($serverHour >= 10); // 17 means 5 PM


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Electricity </title>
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


    <style>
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
            <h1 class="pageHeading h2">Electricity REGISTER</h1>
        </div>











        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New Electricity Register</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Completed (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified</a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>


                <form method="POST" action="../controllers/fuel_add.php" id="add_fuel_form" id="fuel_form"
                    autocomplete="off">


                    <div class="form-group row ">
                        <div class="col-md-6">


                            <div class="form-group">
                                <label for="alterationDate">Electricity Register Recording Date</label>

                                <div class="input-group date" id="generatorDateWrapper" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#generatorDate" id="generatorDate" name="generatorDate"
                                        autocomplete="off" required />
                                    <div class="input-group-append" data-target="#generatorDate"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>



                                <small id="dateWarning" style="color: red; display: none;">
                                    You are entering back-dated data. In the future, you can’t enter back date without
                                    admin approval.
                                </small>
                            </div>

                            <script>



                                $(function () {
                                    const today = new Date();
                                    today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                    const formattedToday = moment(today).format('YYYY-MM-DD');

                                    const minDate = new Date();
                                    minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


                                    // Initialize the datetime picker with max date as today
                                    $('#generatorDate').datetimepicker({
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
                                    $('#generatorDate').on('change.datetimepicker', function (e) {
                                        const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

                                        if (selectedDate && selectedDate < today) {
                                            $('#dateWarning').show(); // Show the warning
                                        } else {
                                            $('#dateWarning').hide(); // Hide the warning
                                        }
                                    });
                                });




                                $(function () {
                                    const now = new Date();
                                    const formattedTime = moment(now).format('HH:mm'); // Format time as 24-hour format

                                    $('#storeOpeningTime').datetimepicker({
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
                                    $('#storeOpeningTime').find('input').val(formattedTime);
                                });









                                $(function () {


                                    const today = new Date();
                                    // today.setHours(0, 0, 0, 0); 

                                    $('#last_servicing_date').datetimepicker({

                                        format: 'YYYY-MM-DD',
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
                                        },
                                        maxDate: today // Restrict to today or earlier dates
                                    });
                                });


                            </script>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="storeOpeningTime">Store Opening Time</label>
                                <div class="input-group time" id="storeOpeningTime" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" name="storeOpeningTime"
                                        id="storeOpeningTime_input" data-target="#storeOpeningTime" required
                                        autocomplete="off" readonly />
                                    <div class="input-group-append" data-target="#storeOpeningTime"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                    </div>
                                </div>
                            </div>


                        </div>



                    </div>

                    <div class="form-group row ">
                        <div class="col-md-6">
                            <label for="closingElectricMeterReading">Opening Electric Meter KWH Reading </label>
                            <input type="number" class="form-control" id="kwh" name="kwh" required step="any">
                        </div>
                        <div class="col-md-6">
                            <label for="closingElectricMeterReading">Opening Electric Meter KVAH Reading</label>
                            <input type="number" class="form-control" id="kvah" name="kvah" step="any" required>
                        </div>
                    </div>




                    <div class="form-group row">
                        <div class="col-md-12">
                            <label for="empcode1">Employee Code</label>

                            <input type="password" class="form-control" id="empcode1" name="empcode1"
                                oninput="disableMainForm(this.value);" autocomplete="new-password" required>
                            <span id="add_form_feedback"></span>
                        </div>
                    </div>




                    <button class="btn btn-block" id="fuel_button" style="background-color: #CD5D67; color:#fff;"
                        type="submit">Submit</button>
                    <p id="submit-msg" style="color: red;"></p>
                </form>

            </div>


            <script>


                $(document).ready(function () {
                    // Make readonly
                    $('#storeOpeningTime_input').attr('readonly', true);
                });


                document.addEventListener("DOMContentLoaded", function () {


                    const buttonform = document.getElementById('fuel_button');
                    buttonform.disabled = true;


                    const submitUpdateModBtn = document.getElementById('mod_button_update');
                    submitUpdateModBtn.disabled = true;



                    const proceedButton = document.getElementById('proceedButton');
                    proceedButton.disabled = true;



                });





                // Attach an event listener to the form's submit event
                document.getElementById("add_fuel_form").addEventListener("submit", function (event) {
                    // Show a confirmation dialog
                    const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

                    // Prevent form submission if the user clicks "Cancel"
                    if (!userConfirmed) {
                        event.preventDefault(); // Stop form submission
                    }
                });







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















                function disableMainForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('add_form_feedback');
                    const submitButton = document.getElementById('fuel_button');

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


function checkSubmissionStatus(generator_date) {
    let storeId = <?php echo (int)$current_store_id; ?>;
    let tableName = "electric_meter_records";
    let messageElement = document.getElementById("submit-msg");
    let submitButton = document.getElementById("fuel_button");

    fetch(`../controllers/ajax/check_submission.php?table=${encodeURIComponent(tableName)}&store_id=${encodeURIComponent(storeId)}&date_column=generator_date&generator_date=${encodeURIComponent(generator_date)}`)
        .then(response => response.json())
        .then(data => {
            if (parseInt(data.submitted) === 1) {
                submitButton.style.display = "none";
                messageElement.innerHTML = "You have already submitted the form for this date.";
            } else {
                submitButton.style.display = "block";
                messageElement.innerHTML = "";
            }
        })
        .catch(error => {
            console.error("Error checking submission status:", error);
            submitButton.style.display = "block"; // Fail-safe
            messageElement.innerHTML = "Could not verify submission status.";
        });
}



$('#generatorDate').on('change.datetimepicker', function (e) {
    const selectedDate = e.date ? e.date.format('YYYY-MM-DD') : "";
    checkSubmissionStatus(selectedDate); // ⬅️ Call the function to re-check backend
});



const generatorDateInput = document.getElementById("generatorDate");
if (generatorDateInput && generatorDateInput.value) {
    checkSubmissionStatus(generatorDateInput.value);
}









        // document.addEventListener("DOMContentLoaded", function () {
        //     // Define dynamic values
        //     let tableName = "electric_meter_records";
        //     let storeId = <?php echo $current_store_id; ?>;
        //     let dateColumn = "generator_date";
        //     let generator_date=$("#generatorDate").val();
        //      console.log("Geneartor Date "+generator_date);
        //     let submitButton = document.getElementById("fuel_button");
        //     let messageElement = document.getElementById("submit-msg");

        //     // Ensure the button starts hidden
        //     if (submitButton) {
        //         submitButton.style.display = "none";
        //     } else {
        //         console.error("Submit button (gen_button) not found in the DOM!");
        //         return; // Stop execution if button does not exist
        //     }

        //     // Fetch submission status from backend
        //     fetch(`../controllers/ajax/check_submission.php?table=${tableName}&store_id=${storeId}&date_column=${dateColumn}&generator_date=${generator_date}`)
        //         .then(response => response.json())
        //         .then(data => {
        //             console.log("Fetch response received:", data); // Debugging log

        //             if (data.submitted) {
        //                 console.log("Form already submitted. Keeping button hidden.");
        //                 submitButton.style.display = "none";
        //                 messageElement.innerHTML = "You have already submitted the form today.";
        //             } else {
        //                 console.log("Form NOT submitted today. Showing button.");
        //                 submitButton.style.display = "block"; // ? Make button visible
        //             }
        //         })
        //         .catch(error => {
        //             console.error("Fetch error:", error);
        //             messageElement.innerHTML = "An error occurred while checking submission.";

        //             // Ensure button is visible in case of fetch error
        //             submitButton.style.display = "block";
        //             console.log("Fetch failed, showing button as a fallback.");
        //         });
        // });






        
    </script>








<script>
    // document.addEventListener("DOMContentLoaded", function () {
    //     let tableName = "electric_meter_records";
    //     let storeId = <?php echo $current_store_id; ?>;
    //     let dateColumn = "generator_date";
    //     let submitButton = document.getElementById("fuel_button");
    //     let messageElement = document.getElementById("submit-msg");

    //     // Run initial check on today's date
    //     const today = moment().format('YYYY-MM-DD');
    //     checkSubmissionStatus(today);

    //     // Listen for changes on date picker
    //     $('#generatorDate').on('change.datetimepicker', function (e) {
    //         const selectedDate = e.date ? e.date.format('YYYY-MM-DD') : null;
    //         if (selectedDate) {
    //             checkSubmissionStatus(selectedDate);
    //         }
    //     });

    //     function checkSubmissionStatus(date) {
    //         if (!submitButton || !messageElement) return;

    //         // Reset UI
    //         submitButton.disabled = true;
    //         submitButton.style.display = "none";
    //         messageElement.innerHTML = "";

    //         fetch(`../controllers/ajax/check_submission.php?table=${tableName}&store_id=${storeId}&date_column=${dateColumn}&date=${date}`)
    //             .then(response => response.json())
    //             .then(data => {
    //                 console.log("Check result:", data);
    //                 if (data.submitted) {
    //                     submitButton.style.display = "none";
    //                     messageElement.innerHTML = `<p class="text-danger font-weight-bold">You have already submitted the generator entry for ${date}.</p>`;
    //                 } else {
    //                     submitButton.style.display = "inline-block";
    //                     submitButton.disabled = false;
    //                     messageElement.innerHTML = "";
    //                 }
    //             })
    //             .catch(error => {
    //                 console.error("Error during fetch:", error);
    //                 messageElement.innerHTML = `<p class="text-danger">An error occurred while checking submission.</p>`;
    //                 submitButton.style.display = "inline-block";
    //                 submitButton.disabled = false; // Fallback: allow submit
    //             });
    //     }
    // });
</script>














































































            <div class="tab-pane container-fluid fade" id="menu1">
                <br>
                <?php

                $sql = "SELECT * FROM `electric_meter_records` WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                $total = mysqli_num_rows($result);
                $c = $total;


                ?>
                <table class="table table-sm" id="example">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Generator Date</th>
                            <th>Store Opening Time</th>
                            <th>Opening KWH</th>
                            <th>Opening KVAH</th>
                            <th>Created By(S1)</th>
                            <th>Created On(S1)</th>
                            <th>Action</th>
                            <!-- <th>Created By(S1)</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        while ($row = mysqli_fetch_assoc($result)) {

                            $id = $row['id'];
                            $opening_electric_meter_reading_kwh = $row['opening_electric_meter_reading_kwh'];
                            $opening_electric_meter_reading_kvah = $row['opening_electric_meter_reading_kvah'];
                            $store_opening_time = $row['store_opening_time'];
                            ?>
                            <tr>
                                <td><?= $c--; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['generator_date'])); ?></td>
                                <td><?= date('H:i', strtotime($row['store_opening_time'])); ?></td>
                                <td><?= $row['opening_electric_meter_reading_kwh']; ?></td>
                                <td><?= $row['opening_electric_meter_reading_kvah']; ?></td>
                                <!-- <td><?= $row['s1']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s1']) ?></td>
                                <td><?= dateForm($row['s1_created_on']); ?></td>
                                <td>
                                    <?php if ($after5PM): ?>
                                        <button class="btn " style="background-color: #CD5D67; color:#fff;" data-toggle="modal"
                                            data-target="#updateModal"
                                            onclick="fillForm('<?= $id; ?>','<?= $opening_electric_meter_reading_kwh; ?>','<?= $opening_electric_meter_reading_kvah; ?>','<?= $store_opening_time; ?>')">
                                            Close Electric Meter Reading
                                        </button>
                                    <?php else: ?>
                                        <span style="color:#91171f;">Available after 5 PM</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>


            </div>

            <!-- Update Modal -->
            <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateModalLabel">ELECTRICITY RECORDING REGISTER CLOSING READING
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>


                        <form method="POST" action="../controllers/fuel_update.php" autocomplete="off">
                            <div class="modal-body">
                                <input type="hidden" id="recordId" name="recordId">


                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="open_kwh" class="col-md-4 col-form-label">KWH</label>
                                            <div class="col-md-8">

                                                <input type="number" class="form-control" id="open_kwh" name="open_kwh"
                                                    step="any" readonly>
                                                <i><small class="text-muted">Opening KWH electric meter
                                                        reading</small></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="diesel_closing_balance"
                                                class="col-md-4 col-form-label">KVAH</label>
                                            <div class="col-md-8">

                                                <input type="number" class="form-control" id="open_kvah"
                                                    name="open_kvah" step="any" autocomplete="off" readonly>
                                                <i><small class="text-muted">Opening KVAH electric meter
                                                        reading</small></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <!-- 
<h6>Closing Electric Meter Reading</h6>
<hr> -->

                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="closing_kwh" class="col-md-4 col-form-label">KWH</label>
                                            <div class="col-md-8">
                                                <input type="number" class="form-control" id="closing_kwh"
                                                    name="closing_kwh" step="any" placeholder="Enter Closing meter KWH"
                                                    required>
                                                <i><small class="text-muted">Closing KWH electric meter
                                                        reading</small></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="closing_kvah" class="col-md-4 col-form-label">KVAH</label>
                                            <div class="col-md-8">
                                                <input type="number" class="form-control" id="closing_kvah"
                                                    name="closing_kvah" step="any"
                                                    placeholder="Enter Closing meter KVAH" required>
                                                <i><small class="text-muted">Closing KVAH electric meter
                                                        reading</small></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="kwh_consumed" class="col-md-4 col-form-label">Consumed</label>
                                            <div class="col-md-8">
                                                <input type="number" class="form-control" id="kwh_consumed"
                                                    name="kwh_consumed" step="any" autocomplete="off" readonly>
                                                <i><small class="text-danger"> Total KWH unit consumption</small></i>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="kvah_consumed" class="col-md-4 col-form-label">Consumed</label>
                                            <div class="col-md-8">
                                                <input type="number" class="form-control" id="kvah_consumed"
                                                    name="kvah_consumed" step="any" required readonly>
                                                <i><small class="text-danger"> Total KVAH unit consumption</small></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>





                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <label for="power_factor" class="col-md-2 col-form-label">Reading</label>
                                            <div class="col-md-10">
                                                <!--<input type="text" class="form-control" id="power_factor" name="power_factor" autocomplete="off" readonly>-->
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="power_factor"
                                                        name="power_factor" autocomplete="off" step="any" readonly>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                                <i><small class="text-danger"> Total Power Factor Reading</small></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>







                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="KWH_total_consumed" class="col-md-4 col-form-label">Time</label>
                                            <div class="col-md-8">
                                                <!-- <input type="number" class="form-control" id="KWH_total_consumed" name="KWH_total_consumed" placeholder=""> -->
                                                <div class="input-group date" id="store_closing_time"
                                                    data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input"
                                                        data-target="#store_closing_time" id="store_closing_time"
                                                        name="store_closing_time" autocomplete="off" required />
                                                    <div class="input-group-append" data-target="#store_closing_time"
                                                        data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <i><small class="text-danger"> Store Closing Time</small></i>
                                            </div>
                                        </div>


                                        <script>
                                            $(function () {
                                                const now = new Date();
                                                const formattedTime = moment(now).format('HH:mm'); // Format time as 24-hour format

                                                $('#store_closing_time').datetimepicker({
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
                                                $('#store_closing_time').find('input').val(formattedTime);
                                            });
                                        </script>


                                    </div>



                                    <div class="col-md-6">
                                        <div class="row">
                                            <label for="totalRunHours" class="col-md-4 col-form-label">Emp
                                                Code(S2)</label>
                                            <div class="col-md-8">
                                                <input type="password" class="form-control" id="empcodes2" name="s2"
                                                    oninput="disableUpdateModalForm(this.value);"
                                                    autocomplete="new-password" required>
                                                <span id="update_form_feedback"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- </div>  
    </div> -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" id="mod_button_update"
                                    style="background-color: #CD5D67; color:#fff;" class="btn ">Update</button>
                            </div>
                        </form>
                        <script>


                            function updateCalculatedFields() {
                                // Get input values and parse them as numbers
                                const openKWHInput = parseFloat(document.getElementById('open_kwh').value) || 0; // A
                                const closingKWHInput = parseFloat(document.getElementById('closing_kwh').value) || 0; // C
                                const openKVAHInput = parseFloat(document.getElementById('open_kvah').value) || 0; // B
                                const closingKVAHInput = parseFloat(document.getElementById('closing_kvah').value) || 0; // D

                                // Clear any previous invalid indicators
                                document.querySelectorAll('.form-control').forEach(input => input.classList.remove('is-invalid'));

                                // KWH Consumed Calculation (C - A)
                                const kwhConsumed = closingKWHInput - openKWHInput;
                                if (kwhConsumed < 0) {
                                    document.getElementById('kwh_consumed').classList.add('is-invalid');
                                    document.getElementById('kwh_consumed').value = ''; // Clear invalid result
                                } else {
                                    document.getElementById('kwh_consumed').value = kwhConsumed.toFixed(2);
                                }

                                // KVAH Consumed Calculation (D - B)
                                const kvahConsumed = closingKVAHInput - openKVAHInput;
                                if (kvahConsumed < 0) {
                                    document.getElementById('kvah_consumed').classList.add('is-invalid');
                                    document.getElementById('kvah_consumed').value = ''; // Clear invalid result
                                } else {
                                    document.getElementById('kvah_consumed').value = kvahConsumed.toFixed(2);
                                }

                                // Power Factor Calculation ((C - A) / (D - B)) * 100 (Converted to percentage)
                                // Power Factor Calculation ((C - A) / (D - B)) * 100

                                // Declare powerFactorTotal outside the if block to avoid reference errors
                                let powerFactorTotal = "0.00";


                                if (kvahConsumed > 0) {
                                    const powerFactorTotal = ((kwhConsumed / kvahConsumed) * 100);
                                    // var tot=powerFactorTotal.toFixed(2) + "%";
                                    document.getElementById('power_factor').value = powerFactorTotal.toFixed(2);
                                    console.log("Power Factor hi" + powerFactorTotal);
                                } else {
                                    document.getElementById('power_factor').value = "0.00"; // Ensure a default value is shown
                                    console.log("Power Factor" + powerFactorTotal);
                                }
                            }



                            // Attach event listeners to update calculated fields dynamically
                            ['closing_kwh', 'closing_kvah'].forEach(id => {
                                document.getElementById(id).addEventListener('input', updateCalculatedFields);
                            });

                            // Function to pre-fill form with default data and trigger calculations
                            function fillForm(id, open_kwh, open_kvah, store_opening_time) {
                                console.log(`ID: ${id}, Opening KWH: ${open_kwh}, Opening KVAH: ${open_kvah}, Store Opening Time: ${store_opening_time}`);

                                // Pre-fill opening meter values
                                document.getElementById('recordId').value = id;
                                document.getElementById('open_kwh').value = parseFloat(open_kwh) || 0; // Default to 0 if not a valid number
                                document.getElementById('open_kvah').value = parseFloat(open_kvah) || 0; // Default to 0 if not a valid number

                                // Set the store opening time if provided
                                if (store_opening_time) {
                                    const storeOpeningMoment = moment(store_opening_time, 'HH:mm');

                                    // Set minTime for the datetime picker dynamically
                                    $('#store_closing_time').datetimepicker('minDate', storeOpeningMoment);

                                    // Check and reset store closing time if it violates minTime
                                    const selectedClosingTime = $('#store_closing_time').data('DateTimePicker').date();
                                    if (selectedClosingTime && selectedClosingTime.isBefore(storeOpeningMoment)) {
                                        $('#store_closing_time').data('DateTimePicker').date(null); // Clear invalid value
                                        alert("Store closing time must be greater than or equal to store opening time.");
                                    }
                                } else {
                                    console.warn("Store opening time is missing or invalid. Min time for store closing time won't be set.");
                                }

                                // Trigger recalculation after populating the form
                                updateCalculatedFields();
                            }


                        </script>
                    </div>
                </div>
            </div>












            <script>

                function disableUpdateModalForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('update_form_feedback');
                    const submitButton = document.getElementById('mod_button_update');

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










































































            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php

                $sql = "SELECT * FROM `electric_meter_records` WHERE `store_id`='$current_store_id'AND `status`='2' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                $total = mysqli_num_rows($result);
                $c = $total;


                ?>
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Generator Date</th>
                            <th>Opening Time</th>
                            <th>Closing Time</th>
                            <th>Opening KWH</th>
                            <th>Closing KWH</th>
                            <th>KWH Consumed</th>
                            <th>Opening KVAH</th>
                            <th>Closing KVAH</th>
                            <th>KVAH Consumed</th>
                            <th>Power Factor</th>
                            <th>S1</th>
                            <th>S2</th>
                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>
                            <th>Edit</th>
                            <th class="checkbox-column" style="display: none;"><input type="checkbox"
                                    id="selectAllCheckbox"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) {


                            $kwhConsumed = (isset($row['closing_electric_meter_reading_kwh']) && isset($row['opening_electric_meter_reading_kwh']) &&
                                is_numeric($row['closing_electric_meter_reading_kwh']) && is_numeric($row['opening_electric_meter_reading_kwh']))
                                ? ($row['closing_electric_meter_reading_kwh'] - $row['opening_electric_meter_reading_kwh'])
                                : null;

                            $kvahConsumed = (isset($row['closing_electric_meter_reading_kvah']) && isset($row['opening_electric_meter_reading_kvah']) &&
                                is_numeric($row['closing_electric_meter_reading_kvah']) && is_numeric($row['opening_electric_meter_reading_kvah']))
                                ? ($row['closing_electric_meter_reading_kvah'] - $row['opening_electric_meter_reading_kvah'])
                                : null;

                            // Format based on value type
                            $kwhConsumed = ($kwhConsumed !== null && fmod($kwhConsumed, 1) != 0) ? round($kwhConsumed, 2) : intval($kwhConsumed);
                            $kvahConsumed = ($kvahConsumed !== null && fmod($kvahConsumed, 1) != 0) ? round($kvahConsumed, 2) : intval($kvahConsumed);
                            ?>
                            <tr>
                                <td><?= $c--; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['generator_date'])); ?></td>
                                <td><?= date('H:i', strtotime($row['store_opening_time'])); ?></td>
                                <td><?= date('H:i', strtotime($row['store_closing_time'])); ?></td>
                                <td><?= $row['opening_electric_meter_reading_kwh']; ?></td>
                                <td><?= $row['closing_electric_meter_reading_kwh']; ?></td>
                                <td><?= $kwhConsumed; ?></td>
                                <td><?= $row['opening_electric_meter_reading_kvah']; ?></td>
                                <td><?= $row['closing_electric_meter_reading_kvah']; ?></td>
                                <td><?= $kvahConsumed; ?></td>
                                <td><?= $row['power_factor_reading']; ?></td>
                                <!-- <td><?= $row['s1']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s1']) ?></td>
                                <!-- <td><?= $row['s2']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s2']) ?></td>
                                <td><?= dateForm($row['s1_created_on']); ?></td>
                                <td><?= dateForm($row['s2_created_on']); ?></td>

                                <td><img src="../img/edit.png" width="20px"
                                        onclick="openEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)">
                                </td>
                                <?php
                                $id = $row['id'];
                                echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>"; ?>
                                <td>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>


                <script>
                    document.getElementById("selectAllCheckbox").addEventListener("change", function () {
                        const isChecked = this.checked;
                        document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                            checkbox.checked = isChecked;
                        });
                    });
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
                                generator_date: row.cells[1].innerText,
                                store_opening_time: row.cells[2].innerText,
                                store_closing_time: row.cells[3].innerText,
                                power_factor_reading: row.cells[10].innerText,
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
                    <td>${row.generator_date}</td>
                    <td>${row.store_opening_time}</td>
                    <td>${row.store_closing_time}</td>
                    <td>${row.power_factor_reading}</td>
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







                    function proceedButtonSubmit() {
                        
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

                        // Redirect to PHP page with allowed IDs and text data
                        const form = document.createElement("form");
                        form.method = "POST";
                        form.action = "../controllers/check_verify_fuel.php";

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
                                    <input type="password" id="inputText" class="form-control" autocomplete="off"
                                        placeholder="Employee Code" oninput="disableCheckerForm(this.value);">
                                    <span id="checker_form_feedback"></span>
                                </div>


                                <hr>



                                <h5>Selected Rows:</h5>
                                <table class="table table-sm" id="selectedRowsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Generator Date</th>
                                            <th>Opening Time</th>
                                            <th>Closing Time</th>
                                            <th>Power Factor</th>
                                            <th>S1</th>
                                            <th>S2</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn " onclick="proceedButtonSubmit();"
                                    style="background-color: #CD5D67; color:#fff;" id="proceedButton">Proceed</button>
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












                <!-- Bootstrap Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Record</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="editForm" action="../controllers/fuel_edit.php" method="POST">
                                    <input type="hidden" id="recordId_edit" name="recordId_edit">
                                    <!-- ../controllers/fuel_edit.php -->


                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Opening Time</label>
                                            <input type="time" class="form-control" id="store_opening_time"
                                                name="store_opening_time">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Closing Time</label>
                                            <input type="time" class="form-control" id="store_closing_time_for_edit"
                                                name="store_closing_time_for_edit">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Edited By</label>
                                            <input type="password" class="form-control" id="edit_emp_code"
                                                name="edit_emp_code" autocomplete="new-password">
                                            <small id="empCodeError" class="text-danger"></small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Opening KWH</label>
                                            <input type="number" class="form-control"
                                                id="opening_electric_meter_reading_kwh"
                                                name="opening_electric_meter_reading_kwh" step="any"
                                                onkeyup="calculateConsumption()">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Closing KWH</label>
                                            <input type="number" class="form-control"
                                                id="closing_electric_meter_reading_kwh"
                                                name="closing_electric_meter_reading_kwh" step="any"
                                                onkeyup="calculateConsumption()">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Consumed KWH</label>
                                            <input type="number" class="form-control" step="any" id="consumed_kwh"
                                                name="consumed_kwh" readonly>
                                        </div>

                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Opening KVAH</label>
                                            <input type="number" class="form-control"
                                                id="opening_electric_meter_reading_kvah"
                                                name="opening_electric_meter_reading_kvah" step="any"
                                                onkeyup="calculateConsumption()">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Closing KVAH</label>
                                            <input type="number" class="form-control"
                                                id="closing_electric_meter_reading_kvah"
                                                name="closing_electric_meter_reading_kvah" step="any"
                                                onkeyup="calculateConsumption()">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Consumed KVAH</label>
                                            <input type="number" class="form-control" step="any" id="consumed_kvah"
                                                name="consumed_kvah" readonly>
                                        </div>

                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label>Power Factor</label>
                                            <input type="text" class="form-control" id="power_factor_reading"
                                                name="power_factor_reading" readonly>
                                        </div>

                                    </div>



                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="saveButton">Save changes</button>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>





                <script>
                    function calculateConsumption() {
                        let openingKWH = parseFloat(document.getElementById('opening_electric_meter_reading_kwh').value) || 0;
                        let closingKWH = parseFloat(document.getElementById('closing_electric_meter_reading_kwh').value) || 0;
                        let consumedKWH = closingKWH - openingKWH;
                        document.getElementById('consumed_kwh').value = consumedKWH.toFixed(2);

                        let openingKVAH = parseFloat(document.getElementById('opening_electric_meter_reading_kvah').value) || 0;
                        let closingKVAH = parseFloat(document.getElementById('closing_electric_meter_reading_kvah').value) || 0;
                        let consumedKVAH = closingKVAH - openingKVAH;
                        document.getElementById('consumed_kvah').value = consumedKVAH.toFixed(2);

                        if (consumedKVAH !== 0) {
                            document.getElementById('power_factor_reading').value = ((consumedKWH / consumedKVAH) * 100).toFixed(2);
                        } else {
                            document.getElementById('power_factor_reading').value = '';
                        }
                    }

                    function openEditModal(rowData) {
                        // alert(rowData.id);
                        document.getElementById('recordId_edit').value = rowData.id;
                        document.getElementById('opening_electric_meter_reading_kwh').value = rowData.opening_electric_meter_reading_kwh;
                        document.getElementById('closing_electric_meter_reading_kwh').value = rowData.closing_electric_meter_reading_kwh;
                        document.getElementById('opening_electric_meter_reading_kvah').value = rowData.opening_electric_meter_reading_kvah;
                        document.getElementById('closing_electric_meter_reading_kvah').value = rowData.closing_electric_meter_reading_kvah;
                        document.getElementById('power_factor_reading').value = rowData.power_factor_reading;
                        document.getElementById('store_opening_time').value = rowData.store_opening_time;
                        document.getElementById('store_closing_time_for_edit').value = rowData.store_closing_time;
                        $('#editModal').modal('show');
                        calculateConsumption();
                    }




                    $("#saveButton").prop("disabled", true);

                    // Validate Employee Code
                    $("#edit_emp_code").on("keyup", function () {
                        var empCode = $(this).val();
                        // var s1 = $("#edit_s1").val();
                        // var s2 = $("#edit_s2").val();

                        if (empCode.length > 3) { // Check only if at least 4 characters entered

                            $.ajax({
                                //  url: "../controllers/ajax/ajax_validate_emp_code.php",
                                url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
                                type: "GET",
                                data: { employee_code: empCode, type: "edit" },
                                cache: false,
                                success: function (response) {
                                    if (response.trim() === "1") {
                                        $("#empCodeError").text("");
                                        $("#saveButton").prop("disabled", false);
                                    } else {
                                        $("#empCodeError").text("Invalid Employee Code!");
                                        $("#saveButton").prop("disabled", true);
                                    }
                                }
                            });
                        }
                    });

                </script>





            </div>










































































































            <div class="tab-pane container-fluid fade" id="menu3">
                <?php

                $sql3 = "SELECT * FROM `electric_meter_records` WHERE `store_id`='$current_store_id' AND `status`='3' ORDER BY id DESC";
                $result3 = mysqli_query($conn, $sql3);

                $total = mysqli_num_rows($result3);
                $c = $total;

                ?><br>
                <table class="table table-sm" id="example3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Generator Date</th>
                            <th>Opening Time</th>
                            <th>Closing Time</th>
                            <th>Opening KWH</th>
                            <th>Closing KWH</th>
                            <th>KWH Consumed</th>
                            <th>Opening KVAH</th>
                            <th>Closing KVAH</th>
                            <th>KVAH Consumed</th>
                            <th>Power Factor</th>
                            <th>S1</th>
                            <th>S2</th>
                            <th>S3</th>

                            <th>Created ON(S1)</th>
                            <th>Created ON(S2)</th>
                            <th>Created ON(S3)</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result3)) {

                            $kwhConsumed = (isset($row['closing_electric_meter_reading_kwh']) && isset($row['opening_electric_meter_reading_kwh']) &&
                                is_numeric($row['closing_electric_meter_reading_kwh']) && is_numeric($row['opening_electric_meter_reading_kwh']))
                                ? ($row['closing_electric_meter_reading_kwh'] - $row['opening_electric_meter_reading_kwh'])
                                : null;

                            $kvahConsumed = (isset($row['closing_electric_meter_reading_kvah']) && isset($row['opening_electric_meter_reading_kvah']) &&
                                is_numeric($row['closing_electric_meter_reading_kvah']) && is_numeric($row['opening_electric_meter_reading_kvah']))
                                ? ($row['closing_electric_meter_reading_kvah'] - $row['opening_electric_meter_reading_kvah'])
                                : null;

                            // Format based on value type
                            $kwhConsumed = ($kwhConsumed !== null && fmod($kwhConsumed, 1) != 0) ? round($kwhConsumed, 2) : intval($kwhConsumed);
                            $kvahConsumed = ($kvahConsumed !== null && fmod($kvahConsumed, 1) != 0) ? round($kvahConsumed, 2) : intval($kvahConsumed);

                            ?>
                            <tr>
                                <td><?= $c--; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['generator_date'])); ?></td>
                                <td><?= date('H:i', strtotime($row['store_opening_time'])); ?></td>
                                <td><?= date('H:i', strtotime($row['store_closing_time'])); ?></td>
                                <td><?= $row['opening_electric_meter_reading_kwh']; ?></td>
                                <td><?= $row['closing_electric_meter_reading_kwh']; ?></td>
                                <td><?= $kwhConsumed; ?></td>
                                <td><?= $row['opening_electric_meter_reading_kvah']; ?></td>
                                <td><?= $row['closing_electric_meter_reading_kvah']; ?></td>
                                <td><?= $kvahConsumed; ?></td>
                                <td><?= $row['power_factor_reading']; ?></td>
                                <!-- <td><?= $row['s1']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s1']) ?></td>
                                <!-- <td><?= $row['s2']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s2']) ?></td>
                                <!-- <td><?= $row['s3']; ?></td> -->
                                <td> <?= fetch_employeename_via_employee_code($conn, $row['s3']) ?></td>

                                <td><?= dateForm($row['s1_created_on']); ?></td>
                                <td><?= dateForm($row['s2_created_on']); ?></td>
                                <td><?= dateForm($row['s3_created_on']); ?></td>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>


            </div>



































        </div>


    </main>


    <?php
    include '../includes/footer.php';
    ?>