<?php
ob_start();
include '../includes/check.php';

$serverHour = date('H'); // Get current hour in 24-hour format
$after5PM = ($serverHour >= 17); // 17 means 5 PM


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Generator (Fuel) </title>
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
        -moz-appearance: textfield; /* For Firefox */
    }
</style>
</head>
<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Generator (Fuel) </h1>
        </div>
                

        <ul class="nav nav-tabs nav-justified">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#home">+ New Generator</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu1">Pending</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu2">Completed (Unchecked)</a>
  </li>  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#menu3">Verified</a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane container-fluid active" id="home">
    <br>
            

    <form method="POST" action="../controllers/power_add.php" id="add_power_form" autocomplete="off">


    <div class="form-group row ">
    <div class="col-md-6">


    <div class="form-group">
    <label for="alterationDate">Date</label>

    <div class="input-group date" id="generatorDateWrapper" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#generatorDate" id="generatorDate"
      name="generatorDate" autocomplete="off" required/>
      <div class="input-group-append" data-target="#generatorDate" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
    </div>



    <small id="dateWarning" style="color: red; display: none;">
        You are entering back-dated data. In the future, you cant enter back date without admin approval.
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

</script>

    </div>
    <div class="col-md-6">

<div class="form-group">
<label for="storeOpeningTime">Store Opening Time</label>
<div class="input-group time" id="storeOpeningTime" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" name="storeOpeningTime" id="storeOpeningTime_input" data-target="#storeOpeningTime" required autocomplete="off" />
      <div class="input-group-append" data-target="#storeOpeningTime" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-clock"></i></div>
      </div>
    </div>
    </div>

    </div>
    </div>





































    <div class="form-group row ">
    <div class="col-md-6">
    
    <div class="form-group">
        <label for="genOpeningMeterReading">Generator Opening Meter Reading (Run Hour)</label>
        <!-- <input type="number" class="form-control" id="genOpeningMeterReading" name="genOpeningMeterReading" step="0.01" autocomplete="off"> -->

 <div class="input-group">
    <input type="number" id="genOpeningMeterReading_hourInput" placeholder="Hours" oninput="filterNumbers(this)" name="genOpeningMeterReading_hourInput" class="form-control">
    <div class="input-group-append">
        <span class="input-group-text">:</span>
    </div>
    <input type="number" id="genOpeningMeterReading_minuteInput" name="genOpeningMeterReading_minuteInput" class="form-control" placeholder="Minutes" oninput="filterNumbers(this)">
</div>

<script>
        function filterNumbers(input) {
            input.value = input.value.replace(/\D/g, ""); // Allow only numbers
        }
    </script>

    </div>
    </div>
    <div class="col-md-6">
    <div class="form-group">
        <label for="genClosingMeterReading">Diesel Opening Balance</label>
        <input type="number" class="form-control" id="genClosingMeterReading" min="0" name="dieselOpeningBalance" step="0.01" autocomplete="off">
    </div>
    </div>
    </div>

    

            <div class="form-group row">
                          <div class="col-md-12">
                <label for="empcode1">Employee Code</label>
      
                <input type="password" class="form-control" id="empcode1" name="s1_check_by" 
                       oninput="disableMainForm(this.value);" autocomplete="off" required>
                <span id="add_form_feedback"></span>
                </div>
            </div>
      



    <button class="btn btn-block" id="gen_button" style="background-color: #CD5D67; color:#fff;display:none" type="submit">Submit</button>
    <!-- <p id="submit-msg" style="color: red;"></p> -->

    <p id="submit-msg" align="center" style="color: red; padding-top:10px"></p>
</form>

  </div>


<script>

  // Store List having 2 Generators
var generatorStoreIds = [2, 16, 47, 65, 200, 382, 426, 438, 507];
var current_store_id = '<?php echo $current_store_id; ?>'; // From PHP
var submitted_generators = 0; // Counter for Submitted Generators




function checkGeneratorStatus() {

  var current_store_id = '<?php echo $current_store_id; ?>'; // From PHP
  var isTwoGeneratorStore = generatorStoreIds.includes(parseInt(current_store_id)); // Ensure comparison is with int
    var generatorDate=$("#generatorDate").val();
    console.log("Gen_date"+generatorDate);

  $.ajax({
    url: '../controllers/ajax/ajax_power_check_status.php',
    type: 'POST',
    data: { store_id: current_store_id,generator_date:generatorDate }, 
    success: function (response) {
      var count = parseInt(response);
      console.log("Response Count: " + response);

      if (isTwoGeneratorStore) {
        // Logic for stores having 2 generators
        if (count === 0) {
          $('#generator_no').val(1);
          $('#add_power_form :input').prop('disabled', false);
           $('#generatorDate').prop('disabled', false);
          $('#gen_button').show();
          $('#submit-msg').text('');
        } else if (count === 1) {
          $('#generator_no').val(2);
          $('#add_power_form :input').prop('disabled', false);
           $('#generatorDate').prop('disabled', false);
          $('#gen_button').show();
          $('#submit-msg').text('Generator 1 Entry Done. Please Enter Generator 2.');
        } else {
          $('#add_power_form :input').prop('disabled', true);
        //   document.getElementById('generatorDate').readOnly = false
          $('#generatorDate').prop('disabled', false);
          $('#gen_button').hide();
          $('#submit-msg').text("You have submitted the generator entry for "+ generatorDate);
          console.log(generatorDate);
        }
      }  else {
        // Logic for stores having only 1 generator
        if (count === 0) {
          $('#generator_no').val(1);
          $('#add_power_form :input').prop('disabled', false);
            $('#generatorDate').prop('disabled', false);
          $('#gen_button').show();
          $('#submit-msg').text('');
        } else {
          $('#add_power_form :input').prop('disabled', true);
            $('#generatorDate').prop('disabled', false);
          $('#gen_button').hide();
          $('#submit-msg').text("You have submitted the generator entry for "+ generatorDate);
        }
      }
    }
  });
}










// function checkGeneratorStatus() {

//   var current_store_id = '<?php echo $current_store_id; ?>'; // From PHP
//   var isTwoGeneratorStore = generatorStoreIds.includes(parseInt(current_store_id)); // Ensure comparison is with int
// var generatorDate=$("#generatorDate").val();
// console.log("Gen_date"+generatorDate);
//   $.ajax({
//     url: '../controllers/ajax/ajax_power_check_status.php',
//     type: 'POST',
//     data: { store_id: current_store_id,generator_date:generatorDate}, 
//     success: function (response) {
//       var count = parseInt(response);
//       console.log("Response Count: " + response);

//       if (isTwoGeneratorStore) {
//         // Logic for stores having 2 generators
//         if (count === 0) {
//           $('#generator_no').val(1);
//           $('#add_power_form :input').prop('disabled', false);
//           $('#gen_button').show();
//           $('#submit-msg').text('');
//         } else if (count === 1) {
//           $('#generator_no').val(2);
//           $('#add_power_form :input').prop('disabled', false);
//           $('#gen_button').show();
//           $('#submit-msg').text('Generator 1 Entry Done. Please Enter Generator 2.');
//         } else {
//           $('#add_power_form :input').prop('disabled', true);
//           $('#gen_button').hide();
//           $('#submit-msg').text("You have submitted today's generator entry.");
//         }
//       } else {
//         // Logic for stores having only 1 generator
//         if (count === 0) {
//           $('#generator_no').val(1);
//           $('#add_power_form :input').prop('disabled', false);
//           $('#gen_button').show();
//           $('#submit-msg').text('');
//         } else {
//           $('#add_power_form :input').prop('disabled', true);
//           $('#gen_button').hide();
//           $('#submit-msg').text("You have submitted today's generator entry.");
//         }
//       }
//     }
//   });
// }



  $(document).ready(function() {
    // Make readonly
    // $('#storeOpeningTime_input').attr('readonly', true);
    checkGeneratorStatus(); // Check Status on Page Load
});

    document.addEventListener("DOMContentLoaded", function () {


const buttonform = document.getElementById('gen_button');
buttonform.disabled = true;


const submitUpdateModBtn = document.getElementById('mod_button_update');
submitUpdateModBtn.disabled = true;



const proceedButton = document.getElementById('proceedButton');
proceedButton.disabled = true;



});





  // Attach an event listener to the form's submit event
     document.getElementById("add_power_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });







function check_employee_code(empCode, type_of_submit,callback) {
    $.ajax({
        type: "GET", // HTTP method
        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php", // URL of the server-side script
        data: { employee_code: empCode ,type:type_of_submit }, // Data to send (as a key-value object)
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
    const submitButton = document.getElementById('gen_button');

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



$('#generatorDate').on('change.datetimepicker', function () {
  checkGeneratorStatus();
});


</script>




























































































  <div class="tab-pane container-fluid fade" id="menu1">
    <br> 
<?php

$sql = "SELECT * FROM power_records WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);
$c = $total;

?>
  <table class="table table-sm" id="example">
            <thead >
                <tr>
                    <th>#</th>
                    <th>Generator Date</th>
                    <th>Store Opening Time</th>
                    <th>Generator Opening Meter Reading</th>
                    <th>Diesel Opening Balance</th>
                    <th>Created By(S1)</th>
                    <th>Created On(S1)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                  
                    while ($row = mysqli_fetch_assoc($result)) { 
                    
                    $id=$row['id'];
                    $gen_opening_meter_reading=$row['gen_opening_meter_reading'];
                    $dieselOpeningBalance=$row['dieselOpeningBalance'];
                    
                    ?>
                <tr>
                <td><?= $c--; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['generator_date'])); ?></td>
                    <td><?= date('H:i', strtotime($row['store_opening_time'])); ?></td>
                    <td><?= $row['gen_opening_meter_reading']; ?></td>
                    <td><?= $row['dieselOpeningBalance']; ?></td>
                 <?php
                   $emp_name=fetch_employeename_via_employee_code($conn, $row['s1']);
                   echo "<td>" . $emp_name . "</td>";
                   ?>
                    <td><?= dateForm($row['s1_date_time']); ?></td>

                    <td>
    <?php if ($after5PM): ?>
        <button class="btn" style="background-color: #CD5D67; color:#fff;" data-toggle="modal" data-target="#updateModal"
            onclick="fillForm('<?= $id; ?>','<?= $gen_opening_meter_reading; ?>','<?= $dieselOpeningBalance; ?>')">
            Update
        </button>
    <?php else: ?>
        <span  style="color:#91171f;">Available after 5 PM</span>
    <?php endif; ?>
</td>

                </tr>
                <?php } ?>
            </tbody>
        </table>


  </div>

  <!-- Update Modal -->
  <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="updateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateModalLabel">Update Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            

                <form method="POST" action="../controllers/power_update.php" autocomplete="off">
    <div class="modal-body">
    <input type="hidden" id="recordId" name="recordId">
        <input type="hidden" id="genOpeningMeterReadingmod" name="genOpeningMeterReadingmod">
        <input type="hidden" id="dieselOpeningBalancemod" name="dieselOpeningBalancemod">



        <div class="form-group row">
            <label for="diesel_purchased"  class="col-md-3 col-form-label">Diesel Purchased</label>
           <div class="col-md-8"> 
            <input type="number" class="form-control" id="diesel_purchased" name="diesel_purchased" autocomplete="off" required>
         </div>
        </div> 



        <div class="form-group row">
            <label for="diesel_closing_balance" class="col-md-3 col-form-label">Diesel Closing Balance</label>
            <div class="col-md-8"> 
            <input type="number" class="form-control" id="diesel_closing_balance" name="diesel_closing_balance" autocomplete="off" required>
        </div> </div>


        <div class="form-group row">
            <label for="dieselConsumed" class="col-md-3 col-form-label">Diesel Consumed</label>
            <div class="col-md-8"> 
            <input type="number" class="form-control" id="dieselConsumed" name="dieselConsumed" autocomplete="off" readonly>
        </div> 
    </div>


        <div class="form-group row">
            <label for="gen_closing_reading" class="col-md-3 col-form-label">Closing Reading</label>
            <div class="col-md-8"> 
                 <!-- <input type="number" class="form-control" id="gen_closing_reading" name="gen_closing_reading" autocomplete="off" required> -->
                 



                 <div class="input-group">
    <input type="number" id="gen_closing_reading_hourInput" name="gen_closing_reading_hourInput" class="form-control" placeholder="Hours" oninput="filterNumbers(this)">
    <div class="input-group-append">
        <span class="input-group-text">:</span>
    </div>
    <input type="number" id="gen_closing_reading_minuteInput" name="gen_closing_reading_minuteInput" class="form-control" placeholder="Minutes" oninput="filterNumbers(this)">
</div>

<i><small class="text-danger">Generator Meter Closing Reading  (Run Hour)</small></i>

        </div> 
     </div>


        <div class="form-group row">
            <label for="totalRunHours" class="col-md-3 col-form-label">Total Run Hours</label>
            <div class="col-md-8">
                <input type="text" class="form-control" id="totalRunHours" name="totalRunHours" autocomplete="off" readonly>
                <!-- <input type="text" class="form-control" id="totalRunHours" name="totalRunHours" autocomplete="off" readonly> -->
        </div> </div>


        <div class="form-group row">
            <label for="averageConsumptionPerHour" class="col-md-3 col-form-label">Average Consumption</label>
            <div class="col-md-8"> <input type="number" class="form-control" id="averageConsumptionPerHour" name="averageConsumptionPerHour" autocomplete="off" readonly>
            <small class="text-danger">Average Consumption Per Hour</small>
        </div>   </div>


   



<div class="form-group row">
    <label for="store_closing_time" class="col-md-3 col-form-label">Store Closing Time</label>
    <div class="col-md-8">
    <div class="input-group date" id="store_closing_time" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#store_closing_time" id="store_closing_time"
      name="store_closing_time" autocomplete="off" required/>
      <div class="input-group-append" data-target="#store_closing_time" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
      </div>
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


<div class="form-group row">
            <label for="s2" class="col-md-3 col-form-label"> Employee Code </label>
            <!-- <input type="number" class="form-control" id="s2" name="s2" required> -->
            <div class="col-md-8">
                <input type="password" class="form-control" id="empcodes2" name="s2" 
                       oninput="disableUpdateModalForm(this.value);" autocomplete="off" required>
                <span id="update_form_feedback"></span>  </div>
        </div>

        
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" id="mod_button_update" style="background-color: #CD5D67; color:#fff;" class="btn ">Update</button>
    </div>
</form>

</div>
</div></div>
<script>
    // ? Global variable to store employee code validity
    let isEmpCodeValid = false;

    // ? Update Calculated Fields
    function updateCalculatedFields() {
        const genOpeningRaw = document.getElementById('genOpeningMeterReadingmod').value || "0:0";
        const dieselOpeningBalanceInput = document.getElementById('dieselOpeningBalancemod');
        const dieselPurchasedInput = document.getElementById('diesel_purchased');
        const dieselClosingBalanceInput = document.getElementById('diesel_closing_balance');

        if (!dieselOpeningBalanceInput || !dieselPurchasedInput || !dieselClosingBalanceInput) {
            console.error("Diesel input fields not found.");
            return;
        }

        const dieselOpeningBalance = parseFloat(dieselOpeningBalanceInput.value) || 0;
        const dieselPurchased = parseFloat(dieselPurchasedInput.value) || 0;
        const dieselClosingBalance = parseFloat(dieselClosingBalanceInput.value) || 0;

        const dieselConsumed = (dieselOpeningBalance + dieselPurchased) - dieselClosingBalance;
        document.getElementById('dieselConsumed').value = dieselConsumed >= 0 ? dieselConsumed.toFixed(2) : '';

        const genOpeningParts = genOpeningRaw.split(":");
        const genOpeningHour = parseInt(genOpeningParts[0]) || 0;
        const genOpeningMinute = parseInt(genOpeningParts[1]) || 0;

        const genClosingHourInput = document.getElementById('gen_closing_reading_hourInput');
        const genClosingMinuteInput = document.getElementById('gen_closing_reading_minuteInput');

        if (!genClosingHourInput || !genClosingMinuteInput) {
            console.error("Closing reading input fields not found.");
            return;
        }

        const genClosingHour = parseInt(genClosingHourInput.value) || 0;
        const genClosingMinute = parseInt(genClosingMinuteInput.value) || 0;

        const openingTotalMinutes = (genOpeningHour * 60) + genOpeningMinute;
        const closingTotalMinutes = (genClosingHour * 60) + genClosingMinute;

        let totalRunMinutes = closingTotalMinutes - openingTotalMinutes;

        if (totalRunMinutes < 0) {
            document.getElementById('totalRunHours').value = "Invalid";
            validateFormOnInput(); // ?? Recheck button status when invalid
            return;
        }

        const totalRunHours = Math.floor(totalRunMinutes / 60);
        const totalRunMins = totalRunMinutes % 60;
        document.getElementById('totalRunHours').value = `${totalRunHours}:${totalRunMins.toString().padStart(2, '0')}`;

        const averageConsumptionPerHour = totalRunHours > 0 ? dieselConsumed / totalRunHours : 0;
        document.getElementById('averageConsumptionPerHour').value = totalRunHours > 0 ? averageConsumptionPerHour.toFixed(2) : '0';

        validateFormOnInput(); // ? Recheck button status after recalculations
    }

    // ? Validate Employee Code
    function disableUpdateModalForm(empCode) {
        console.log(empCode);
        const feedbackElement = document.getElementById('update_form_feedback');
        const submitButton = document.getElementById('mod_button_update');

        check_employee_code(empCode,'insert', function (err, data) {
            if (err) {
                console.error("Error occurred:", err);
                feedbackElement.textContent = "Error validating employee code.";
                feedbackElement.style.color = "red";
                submitButton.disabled = true;
                isEmpCodeValid = false;
            } else {
                if (data.trim() === "1") {
                    feedbackElement.textContent = "Employee code exists";
                    feedbackElement.style.color = "green";
                    isEmpCodeValid = true;
                    validateFormOnInput(); // ? Recheck button after validation
                } else {
                    feedbackElement.textContent = "Employee code is not valid";
                    feedbackElement.style.color = "red";
                    submitButton.disabled = true;
                    isEmpCodeValid = false;
                }
            }
        });
    }

    // ? Validate Form and Enable/Disable Button
    function validateFormOnInput() {
        const submitButton = document.getElementById('mod_button_update');

        console.log("Is Employee Code Valid? =>", isEmpCodeValid);
        console.log("Are Calculations Valid? =>", areCalculationsValid());
        if (isEmpCodeValid && areCalculationsValid()) {
            submitButton.disabled = false; // ? Enable button

            // console.log(isEmpCodeValid+"---"+areCalculationsValid);
        } else {
            submitButton.disabled = true; // ?? Disable button
            // console.log(isEmpCodeValid+"---"+areCalculationsValid);
        }
    }


// ? Check Validity of Calculations
function areCalculationsValid() {
    const totalRunHours = document.getElementById('totalRunHours').value.trim();

    const dieselConsumedRaw = document.getElementById('dieselConsumed').value.trim();
    const dieselConsumed = dieselConsumedRaw === "" ? NaN : parseFloat(dieselConsumedRaw);


    // const dieselConsumed = parseFloat(document.getElementById('dieselConsumed').value) || '';

    // Debugging Logs
    console.log("? Debugging areCalculationsValid():");
    console.log("?? Total Run Hours:", totalRunHours);
    console.log("?? Diesel Consumed:", dieselConsumed);

    // Check for invalid or empty totalRunHours
    if (totalRunHours === "Invalid" || totalRunHours === "") {
        console.warn("?? Invalid or empty totalRunHours. Check closing reading or calculations.");
        return false;
    }

    // ?? Properly validate dieselConsumed
    if (isNaN(dieselConsumed)) {
        console.warn("?? Diesel Consumed is empty or invalid.");
        return false; // ? Button should be disabled
    }


    // // Check if dieselConsumed is empty or NaN
    // if (isNaN(dieselConsumed) || dieselConsumed === " ") {
    //     console.warn("?? Diesel Consumed is empty or invalid.");
    //     return false;
    // }



    console.log("? Calculations are valid!");
    return true; // ? Conditions are valid
}

    // ? Check Validity of Calculations
    // function areCalculationsValid() {
    //     const totalRunHours = document.getElementById('totalRunHours').value;
    //     const dieselConsumed = parseFloat(document.getElementById('dieselConsumed').value) || 0;

    //     if (totalRunHours === "Invalid") { // || totalRunHours === ""
    //         return false;
    //         console.log("Runhour Invalid");
    //     }else{
    //         console.log("Runhour valid");
    //     }

    //     if (dieselConsumed ==" ") {
    //         return false;
    //         console.log("disel Invalid");
    //     }else{
    //         console.log("disel valid");
    //     }

    //     return true;
    // }

    // ? Fill Form and Validate Employee Code Initially
    function fillForm(id, genOpeningMeterReading, dieselOpeningBalance) {
        document.getElementById('recordId').value = id;
        document.getElementById('genOpeningMeterReadingmod').value = genOpeningMeterReading;
        document.getElementById('dieselOpeningBalancemod').value = dieselOpeningBalance;

        if (id) {
            disableUpdateModalForm(id);
        }

        updateCalculatedFields();
    }

    // ? Validate Employee Code Only When Changed
    document.getElementById('recordId').addEventListener('change', function () {
        const empCode = this.value.trim();
        if (empCode !== "") {
            disableUpdateModalForm(empCode); // ? Validate only when employee code changes
        } else {
            isEmpCodeValid = false;
            document.getElementById('mod_button_update').disabled = true;
        }
    });

    // ? Attach Listeners for Dynamic Calculation and Validation
    const fieldsToWatch = [
        'genOpeningMeterReadingmod', // Opening meter reading
        'gen_closing_reading_hourInput', 'gen_closing_reading_minuteInput', // Closing meter readings
        'dieselOpeningBalancemod', 'diesel_purchased', 'diesel_closing_balance' // Diesel inputs
    ];

    fieldsToWatch.forEach(id => {
        const inputField = document.getElementById(id);
        if (inputField) {
            inputField.addEventListener('input', updateCalculatedFields);
        } else {
            console.error(`Element with ID "${id}" not found.`);
        }
    });

    // ? Prevent form submission if button is disabled (optional safeguard)
    document.getElementById('mod_button_update').addEventListener('click', function (event) {
        if (this.disabled) {
            event.preventDefault();
            alert("Form cannot be submitted. Please check all required fields.");
        }
    });
</script>







<div class="tab-pane container-fluid fade" id="menu2">
<br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

<?php

$sql = "SELECT * FROM `power_records` WHERE `store_id`='$current_store_id'AND `status`='2' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);
$c = $total;


?>
<table class="table table-sm" >
    <thead>
                    <tr>
                    <th>#</th>
                    <th>Generator Date</th>
                    <th>Store Opening Time</th>
                    <th>Store Closing Time</th>
                    <th>Gen. Opening Meter</th>
                    <th>Gen. Closing Meter</th>
                    <th>Diesel Opening Balance</th>      
                    <th>Diesel Closing Balance</th>     
                    <th>Diesel Purchased</th>
                    <th>Diesel Consumed</th>
                    <th>Total Run Hours</th>
                    <th>Avg. Consumption Per Hour</th>

                    <th>Edit</th>
                    <th>S1</th>
                    <th>S2</th>
                    <th>Created ON(S1)</th>
                    <th>Created ON(S2)</th>
                    <th class="checkbox-column" style="display: none;"><input type="checkbox" id="selectAllCheckbox"></th>
                   </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) {  
            

            ?>
        <tr>
        <td><?= $c--; ?></td>
            <td><?= date('d-m-Y', strtotime($row['generator_date'])); ?></td>
            <td><?= date('H:i', strtotime($row['store_opening_time'])); ?></td>
            <td><?= date('H:i', strtotime($row['store_closing_time'])); ?></td>
            <td><?= $row['gen_opening_meter_reading']; ?></td>
            <td><?= $row['gen_closing_reading']; ?></td>
            <td><?= $row['dieselOpeningBalance']; ?></td>
            <td><?= $row['diesel_closing_balance']; ?></td>
            <td><?= $row['diesel_purchased']; ?></td>
            <td><?= $row['dieselConsumed']; ?></td>
            <td><?= $row['totalRunHours']; ?></td>
            <td><?= $row['averageConsumptionPerHour']; ?></td>
<?php
            echo "<td>
                        <img src='../img/edit.png' width='25px' class='edit-btn'
                            data-id='{$row['id']}'
                            data-store_opening_time='{$row['store_opening_time']}'
                            data-gen_opening_meter_reading='{$row['gen_opening_meter_reading']}'
                            data-diesel_opening_balance='{$row['dieselOpeningBalance']}'
                            data-store_closing_time='{$row['store_closing_time']}'
                            data-diesel_purchased='{$row['diesel_purchased']}'
                            data-diesel_closing_balance='{$row['diesel_closing_balance']}'
                            data-gen_closing_reading='{$row['gen_closing_reading']}'
                            data-diesel_consumed='{$row['dieselConsumed']}'
                            data-total_run_hours='{$row['totalRunHours']}'
                            data-average_consumption_per_hour='{$row['averageConsumptionPerHour']}'
                             data-s1='{$row['s1']}'
                              data-s2='{$row['s2']}'
                            data-toggle='modal' data-target='#editModal'>
                            
                      </td>";
?>
        
<td><?= fetch_employeename_via_employee_code($conn, $row['s1']); ?></td>
 <td><?= fetch_employeename_via_employee_code($conn, $row['s2']); ?></td> 

            
            <td><?= dateForm($row['s1_date_time']); ?></td>
            <td><?= dateForm($row['s2_date_time']); ?></td>


           <?php 
           $id=$row['id'];
           echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>"; ?>
            <td>
      
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>


<script>
            document.getElementById("selectAllCheckbox").addEventListener("change", function() {
                const isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });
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
                        generator_date: row.cells[1].innerText,
                        store_opening_time: row.cells[2].innerText,
                        store_closing_time: row.cells[3].innerText,
                        total_diesel_consumed: row.cells[9].innerText,
                        total_run_hour: row.cells[10].innerText,
                        s1: row.cells[13].innerText,
                        s2: row.cells[14].innerText,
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
                    <td>${row.total_diesel_consumed}</td>
                     <td>${row.total_run_hour}</td>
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







function proceedButtonSubmit(){
    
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
                form.action = "../controllers/check_verify_data_power.php";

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
                                        <th>Store Opening Time</th>
                                        <th>Store Closing Time</th>
                                        <th>Diesel Consumed</th>
                                        <th>Total Run Hours</th>
                                     
                                        <th>Created By(S1)</th>
                                        <th>Delivered By(S2)</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn " onclick="proceedButtonSubmit();" style="background-color: #CD5D67; color:#fff;" id="proceedButton">Proceed</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>







            



<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Update TrackR - Generator (Fuel)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="../controllers/power_record_edit.php" method="POST" autocomplete="off">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="s1" id="edit_s1">
                    <input type="hidden" name="s2" id="edit_s2">

                
                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Opening Time</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="store_opening_time" id="edit_store_opening_time" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Opening Meter Reading</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="gen_opening_meter_reading" id="edit_gen_opening_meter_reading">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Diesel Opening Balance</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="dieselOpeningBalance" id="edit_dieselOpeningBalance">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Closing Time</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="store_closing_time" id="edit_store_closing_time">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Diesel Purchased</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="diesel_purchased" id="edit_diesel_purchased">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Diesel Closing Balance</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="diesel_closing_balance" id="edit_diesel_closing_balance">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Gen Closing Reading</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="gen_closing_reading" id="edit_gen_closing_reading">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Diesel Consumed</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="dieselConsumed" id="edit_dieselConsumed">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Total Run Hours</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="totalRunHours" id="edit_totalRunHours">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Avg Consumption per Hour</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="averageConsumptionPerHour" id="edit_averageConsumptionPerHour">
                        </div>
                    </div>

                    <!-- <div class="form-group row">
                        <label class="col-md-4 col-form-label"></label>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="last_servicing_date" id="edit_last_servicing_date">
                        </div>
                    </div> -->


  <div class="form-group row">
    <label class="col-md-4 col-form-label">Edited By</label>
    <div class="col-md-8">
        <input type="password" class="form-control" name="edited_by" id="edit_edited_by" onkeyup="disableEditForm(this.value)" required>
        <span id="edit_form_feedback"></span>
    </div>
</div>


                    <div class="form-group row">
                        <div class="col-md-4"></div>
                        <div class="col-md-8">
                            <button type="submit" id="updateBtn" style="background-color: #CD5D67; color:#fff;" class="btn btn-success btn-block" disabled>Update Record</button>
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
    check_employee_code(empCode,'verify',function (err, data) {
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















$(document).ready(function () {

    $(".edit-btn").click(function () {

        $("#edit_id").val($(this).data("id"));
        $("#edit_store_opening_time").val($(this).data("store_opening_time"));
        $("#edit_gen_opening_meter_reading").val($(this).data("gen_opening_meter_reading"));
        $("#edit_dieselOpeningBalance").val($(this).data("diesel_opening_balance"));
        
        $("#edit_store_closing_time").val($(this).data("store_closing_time"));
        $("#edit_diesel_purchased").val($(this).data("diesel_purchased"));
        $("#edit_diesel_closing_balance").val($(this).data("diesel_closing_balance"));
        $("#edit_gen_closing_reading").val($(this).data("gen_closing_reading"));
        $("#edit_dieselConsumed").val($(this).data("diesel_consumed"));
        $("#edit_totalRunHours").val($(this).data("total_run_hours"));
        $("#edit_averageConsumptionPerHour").val($(this).data("average_consumption_per_hour"));
        // $("#edit_last_servicing_date").val($(this).data("last_servicing_date"));

        $("#edit_s1").val($(this).data("s1"));
        $("#edit_s2").val($(this).data("s2"));

    });

});



function disableEditForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('edit_form_feedback');
    const submitButton = document.getElementById('updateBtn');


    var s1 = $("#edit_s1").val();
    var s2 = $("#edit_s2").val();

    if (empCode === s1 || empCode === s2) {

                feedbackElement.textContent = "Employee Code cannot be the same as S1 or S2!";
                feedbackElement.style.color = "red";
                submitButton.disabled = true; // Disable the button
            return;
        } else {
        



    // Call the check_employee_code function with a callback
    check_employee_code(empCode,'edit', function (err, data) {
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
}


</script>
























    </div>









































































































    
<div class="tab-pane container-fluid fade" id="menu3">
   



<?php

$sql3 = "SELECT * FROM power_records where store_id='$current_store_id' AND `status`='3' ORDER BY id DESC";
$result3 = mysqli_query($conn, $sql3);

$total = mysqli_num_rows($result3);
$c = $total;

?>
<table class="table table-sm " id="example3">
    <thead>
        <tr>
            <th>#</th>
        <th>Generator Date</th>
                    <th>Store Opening Time</th>
                    <th>Store Closing Time</th>
                    <th>Gen. Opening Meter</th>
                    <th>Gen. Closing Meter</th>
                    <th>Diesel Opening Balance</th>      
                    <th>Diesel Closing Balance</th>                
                    <th>Diesel Purchased</th>
                    <th>Diesel Consumed</th>
                    <th>Total Run Hours</th>
                    <th>Avg. Consumption Per Hour</th>
                  
                    <th>S1</th>
                    <th>S2</th>
                    <th>S3</th>

                    <th>Created ON(S1)</th>
                    <th>Created ON(S2)</th>
                    <th>Created ON(S3)</th>
        </tr>
    </thead>
    <tbody>
        <?php  while ($row3 = mysqli_fetch_assoc($result3)) {  ?>
        <tr>
               <td><?= $c--; ?></td>
               <td><?= date('d-m-Y', strtotime($row3['generator_date'])); ?></td>
            <td><?= date('H:i', strtotime($row3['store_opening_time'])); ?></td>
            <td><?= date('H:i', strtotime($row3['store_closing_time'])); ?></td>
            <td><?= $row3['gen_opening_meter_reading']; ?></td>
            <td><?= $row3['gen_closing_reading']; ?></td>
            <td><?= $row3['dieselOpeningBalance']; ?></td>
            <td><?= $row3['diesel_closing_balance']; ?></td>
            <td><?= $row3['diesel_purchased']; ?></td>
            <td><?= $row3['dieselConsumed']; ?></td>
            <td><?= $row3['totalRunHours']; ?></td>
            <td><?= $row3['averageConsumptionPerHour']; ?></td>
  


                    
<td><?= fetch_employeename_via_employee_code($conn, $row3['s1']); ?></td>
 <td><?= fetch_employeename_via_employee_code($conn, $row3['s2']); ?></td> 
<td><?= fetch_employeename_via_employee_code($conn, $row3['s3']); ?></td> 


            <td><?= dateForm($row3['s1_date_time']); ?></td>
            <td><?= dateForm($row3['s2_date_time']); ?></td>
            <td><?= dateForm($row3['s3_date_time']); ?></td>
         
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

// ✅ Safely close connection after all work is done
if (isset($conn)) {
    mysqli_close($conn);
}


?>

























      















































