<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Store Incident Log Tracker</title>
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
            <h1 class="pageHeading h2">Store Incident Log Tracker</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Store Incident Log Tracker</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">View </a>
            </li>
         
        </ul>

        <div class="tab-content">





            <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">

                    <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                    <div class="container-fluid">
                        <form action="../controllers/store_incident_log_tracker_insert.php" method="post" id="fmcg_form" autocomplete="off">
                        <div class="row form-group">

                            <div class="col-md-6">
                                <label for="date_of_inciden"> Date of Incident</label>

                                <!-- <input type="text" class="form-control" name="date_of_inciden" id="date_of_inciden"> -->

    <div class="input-group date" id="exchangeDate" data-target-input="nearest">
  <input type="text" class="form-control datetimepicker-input" data-target="#exchangeDate" id="exchangeDate" name="exchangeDate" required/>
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


// $("#incident_bucket").Select2();
</script>




                            </div>

                            <div class="col-md-6">
                                <label for="incident_bucket"> Incident Bucket</label>


                                <select class="form-control" id="incident_bucket" name="incident_bucket" required>
                                      <option value="">Choose Option</option>
                                    <option value="Store Partially Close">Store Partially Close</option>
                                    <option value="Store Half Day Close">Store Half Day Close</option>
                                    <option value="Store Full Day Close">Store Full Day Close</option>
                                    <option value="Shoplifting (Both Internal & Extenal)">Shoplifting (Both Internal & Extenal)</option>
                                    <option value="Accident/ Mishappening">Accident/ Mishappening</option>
                                    <option value="Local Disturbance">Local Disturbance</option>
                                    <option value="Political Disturbance">Political Disturbance</option>
                                    <option value="Strike">Strike</option>
                                    <option value="External Incident Related to Store">External Incident Related to Store</option>
                                    <option value="Landloard Disturbance">Landloard Disturbance</option>
                                    <option value="Customer Disturbance">Customer Disturbance</option>
                                    <option value="Local Authority Issue (Police/ Labour etc)">Local Authority Issue (Police/ Labour etc)</option>
                                    <option value="Night Operation">Night Operation</option>
                                    <option value="Key Missing">Key Missing</option>
                                    <option value="Theft/ Theft Attempt">Theft/ Theft Attempt</option>
                                    <option value="Fire Incident">Fire Incident</option>
                                    <option value="Short Circuit">Short Circuit</option>
                                    <option value="Loss Due to Thunder Storm & Water Log">Loss Due to Thunder Storm & Water Log</option>
                                    <option value="Staff Related incident">Staff Related incident</option>
                                    <option value="Others">Others</option>
                                </select>

                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-6">
                                <label for="write_detail_incident_details"> Write Detail Incident Details</label>
                                <input type="text" class="form-control" name="write_detail_incident_details"
                                    id="write_detail_incident_details" required>
                            </div>

                            <div class="col-md-6">
                                <label for="loss_amount">Loss Amount</label>

                                <input type="text" class="form-control" name="loss_amount" id="loss_amount" oninput="this.value = this.value.replace(/[^0-9]/g, '')">

                            </div>

                        </div>

                        <div class="row form-group">
                            <div class="col-md-6">
                                <label for="recovery_amount">Recovery Amount</label>

                                <input type="text" class="form-control" name="recovery_amount" id="recovery_amount" oninput="this.value = this.value.replace(/[^0-9]/g, '')" >


                            </div>

                            <div class="col-md-6">
                                <label for="remark">Remark</label>

                                <input type="text" class="form-control" name="remark" id="remark">
                            </div>

                        </div>


                        <div class="row form-group">
                        <div class="col-md-12">
                        <label for="employee_code">Employee Code </label>

                         <input type="password" class="form-control" name="employee_code" id="employee_code" >
   <span id="add_form_feedback"></span>
                        </div>
                    </div>




                        <div class="row form-group">
                            <div class="col-md-12">
                               <button class=" btn btn-block" type="submit" id="store_incident" style="background-color: #CD5D67; color:#fff;" disabled>Submit</button>
                            </div>
                        </div>
                        </form>

                        <script>
document.addEventListener("DOMContentLoaded", function () {
    const empCodeInput = document.getElementById("employee_code");
    const submitButton = document.getElementById("store_incident");
    const feedbackSpan = document.getElementById("add_form_feedback");

    // Disable submit initially
    submitButton.disabled = true;

    // Validate employee code on keyup
    empCodeInput.addEventListener("keyup", function () {
        const code = empCodeInput.value.trim();

        if (code === "") {
            empCodeInput.style.border = "2px solid red";
            feedbackSpan.innerText = "Employee code is required.";
            feedbackSpan.style.color = "red";
            submitButton.disabled = true;
            return;
        }

        // AJAX to validate employee code
        $.ajax({
            type: "GET",
            url: "../controllers/ajax/ajax_validate_emp_code.php",
            data: { employee_code: code },
            success: function (response) {
                const valid = response.trim() === "1" || response.trim() === "true";

                if (valid) {
                    empCodeInput.style.border = "2px solid green";
                    feedbackSpan.innerText = "✔ Valid code";
                    feedbackSpan.style.color = "green";
                    submitButton.disabled = false;
                } else {
                    empCodeInput.style.border = "2px solid red";
                    feedbackSpan.innerText = "❌ Invalid or inactive code";
                    feedbackSpan.style.color = "red";
                    submitButton.disabled = true;
                }
            },
            error: function () {
                empCodeInput.style.border = "2px solid red";
                feedbackSpan.innerText = "❌ Server error validating code.";
                feedbackSpan.style.color = "red";
                submitButton.disabled = true;
            }
        });
    });
});


document.getElementById('fmcg_form').addEventListener('submit', function (e) {
    const confirmSubmit = confirm("Are you sure you want to submit this Tracker for Store Incident Log Tracker form");
    if (!confirmSubmit) {
        e.preventDefault(); // Stop form submission
    }
});


</script>

                        </script>
                    </div>











                    <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                </div>
            </div>

            <div class="tab-pane container-fluid" id="menu2">

<?php
                $sql = "SELECT * FROM `store_incident_log_tracker` where `store_id`='$current_store_id' AND `status`='1' ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>


<table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date of Incident</th>                          
                            <th>Incident Bucket</th>
                            <th>Write Detail Incident Details</th>
                            <th>Loss Amount</th>
                            <th>Recovery Amount</th>
                            <th>Remark</th>
                            <th>S1</th>
                            <th>S1 Created on</th>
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
                                echo "<td>" . date('d-m-Y', strtotime($row['date_of_inciden'])) . "</td>";
                                echo "<td>" . $row['incident_bucket'] . "</td>";
                                echo "<td>" . $row['write_detail_incident_details'] . "</td>";
                                echo "<td>" . $row['loss_amount'] . "</td>";
                                echo "<td>" . $row['recovary_amount'] . "</td>";
                                echo "<td>" . $row['remark'] . "</td>";
                                echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                              


                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='14' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                    </table>















            </div>



        </div>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>

</html>