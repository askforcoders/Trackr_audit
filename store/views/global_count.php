<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Global Count</title>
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
        -moz-appearance: textfield; /* For Firefox */
    }

    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">GLOBAL COUNT REGISTER</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Global Count Register</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Existing Data (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Checked</a>
            </li>
        </ul>

        <div class="tab-content">
            
   <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
<br>
        <form action="../controllers/global_count_register_add.php" method="POST" id="global_count_register_form" autocomplete="off">

<div class="row">
<div class="col-md-12">
                <label for="pi_date" class="form-label">Physical Count Date</label>
                <!-- <input type="date" class="form-control" id="pi_date" name="pi_date" required max="<?php echo date('Y-m-d'); ?>"> -->

                <div class="input-group date" id="physical_count_date" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#physical_count_date" id="physical_count_date_input"
      name="physical_count_date" required/>
      <div class="input-group-append" data-target="#physical_count_date" data-toggle="datetimepicker">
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
    $('#physical_count_date').datetimepicker({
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
    $('#physical_count_date').on('change.datetimepicker', function (e) {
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









</div>





<div class="row mt-4">


<div class="col-md-4">

<label for="division" class="form-label">Division</label>
                <select class="form-control" id="division" name="division" required>
                    <option value="">Select Division</option>
                    <?php
                   
                    $sql = "SELECT id, division_name FROM pi_division";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "'>" . $row['division_name'] . "</option>";
                    }
                    ?>
                </select>
</div>


<div class="col-md-4">
<label for="section" class="form-label">Section</label>
                <select class="form-control" id="section" name="section" required>
                    <option value="">Select Section</option>
                </select>

</div>

<div class="col-md-4">
<label for="department" class="form-label">Department</label>
                <select class="form-control" id="department" name="department" required>
                    <option value="">Select Department</option>
                </select>

</div>

</div>

      



 <!-- /////////////////////////////////////////////////////////////////////////////////////////////// -->


    <div class="row mt-4">


<div class="col-md-4">

<label for="division" class="form-label">Total Damage Qty</label>
                <input type="number" class="form-control" id="total_damage_qty" name="total_damage_qty" step="any" required>

</div>


<div class="col-md-4">
<label for="section" class="form-label">Total Tester Qty (Only Beauty)</label>
<input type="number" class="form-control" id="total_tester_qty" name="total_tester_qty" step="any" required>
                  

</div>

<div class="col-md-4">
<label for="department" class="form-label">Total Good Qty</label>
<input type="number" class="form-control" id="total_good_qty" name="total_good_qty" step="any" required>
                

</div>

</div>




        
<script>
document.addEventListener("DOMContentLoaded", function () {
    function updatePhysicalCount() {
        let damageQty = parseFloat(document.getElementById("total_damage_qty").value) || 0;
        let testerQty = parseFloat(document.getElementById("total_tester_qty").value) || 0;
        let goodQty = parseFloat(document.getElementById("total_good_qty").value) || 0;
        
        let totalPhysicalCount = damageQty + testerQty + goodQty;
        document.getElementById("physical_count_qty").value = totalPhysicalCount;
    }

    function validateInput(event) {
        let inputValue = event.target.value;
        if (!/^\d*\.?\d*$/.test(inputValue)) {
            event.target.value = inputValue.slice(0, -1); // Remove last invalid character
        }
    }

    document.getElementById("total_damage_qty").addEventListener("input", function(event) {
        validateInput(event);
        updatePhysicalCount();
    });

    document.getElementById("total_tester_qty").addEventListener("input", function(event) {
        validateInput(event);
        updatePhysicalCount();
    });

    document.getElementById("total_good_qty").addEventListener("input", function(event) {
        validateInput(event);
        updatePhysicalCount();
    });
});
</script>










    <!-- ////////////////////////////////////////////////////////////////////////////////////////////// -->





<div class="row mt-4">


<div class="col-md-4">

<label for="division" class="form-label">Physical Count Qty</label>
                <input type="number" class="form-control" id="physical_count_qty" name="physical_count_qty" step="any" readonly="" required>

</div>


<div class="col-md-4">
<label for="section" class="form-label">System Qty</label>
<input type="number" class="form-control" id="system_qty" name="system_qty" step="any" required>
                  

</div>

<div class="col-md-4">
<label for="department" class="form-label">Difference Qty</label>
<input type="number" class="form-control" id="difference_qty" name="difference_qty" step="any" readonly required>
                

</div>

</div>



        



          <hr>



<div class="mb-3">
                <label for="empcode1">Physical Count Done By(Emp Code) </label>
                <input type="password" class="form-control" id="empcode1" name="empcode1"  oninput="disableMainForm(this.value);" required autocomplete="new-password">
                <span id="add_form_feedback"></span>
 
        </div>


            <button type="submit" id="submitGlobalCount" style="background-color: #CD5D67; color:#fff;" class="btn btn-block">Submit</button>
        </form>
    </div>

    <script>
        
        
        $(document).ready(function() {

            // Make readonly
    // $('#physical_count_date_input').attr('readonly', true);
            
    const submitBtn = $("#submitGlobalCount");

    // Function to validate and calculate Difference Qty
    function validateStock() {
        let physicalQty = parseFloat($("#physical_count_qty").val()) || 0;
        let systemQty = parseFloat($("#system_qty").val()) || 0;

        // Calculate the difference without restriction
      let difference = (physicalQty - systemQty).toFixed(2);
      
              // Remove .00 if present, but keep decimals if not zero
        let formattedDifference = parseFloat(difference) % 1 === 0 ? parseInt(difference) : difference;
        
        $("#difference_qty").val(formattedDifference);
        
        // $("#difference_qty").val(difference);

        $("#systemQtyError").text(""); // Clear error message

    }

    // Attach real-time validation on keyup
    $("#physical_count_qty, #system_qty").on("keyup", validateStock);

    // Form Validation & Submit Confirmation
    $("#global_count_register_form").on("submit", function(event) {
        let userConfirmed = confirm("Are you sure all data is correctly entered?");
        if (!userConfirmed) {
            event.preventDefault();
        }
    });
});






function disableMainForm(empCode) {
    console.log(empCode);
    const feedbackElement = document.getElementById('add_form_feedback');
    const submitButton = document.getElementById('submitGlobalCount');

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



    </script>

<script>
       document.getElementById('division').addEventListener('change', function() {
            var divisionId = this.value;
            fetch('../controllers/ajax/ajax_get_pi_section.php?division_id=' + divisionId)
                .then(response => response.json())
                .then(data => {
                    let sectionDropdown = document.getElementById('section');
                    sectionDropdown.innerHTML = '<option value="">Select Section</option>';
                    data.forEach(section => {
                        sectionDropdown.innerHTML += `<option value="${section.id}">${section.section_name}</option>`;
                    });
                });
        });

        document.getElementById('section').addEventListener('change', function() {
            var sectionId = this.value;
            fetch('../controllers/ajax/ajax_get_pi_departments.php?section_id=' + sectionId)
                .then(response => response.json())
                .then(data => {
                    let departmentDropdown = document.getElementById('department');
                    departmentDropdown.innerHTML = '<option value="">Select Department</option>';
                    data.forEach(department => {
                        departmentDropdown.innerHTML += `<option value="${department.id}">${department.department_name}</option>`;
                    });
                });
        });


        
document.addEventListener("DOMContentLoaded", function () {


const buttonform = document.getElementById('submitGlobalCount');
buttonform.disabled = true;


// const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
// submitDeliveryBtn.disabled = true;



const proceedButton = document.getElementById('proceedButton');
proceedButton.disabled = true;



});


</script>
            

            <div class="tab-pane container-fluid fade" id="menu2">
            <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes" style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

        <table class="table table-sm table-striped">
            <thead >
                <tr>
                    <th>#</th>
                    <th>Physical Count Date</th>
                    <th>Division</th>
                    <th>Section</th>
                    <th>Department</th>
             
                    
                    <th>Total Damage Qty</th>
                    <th>Total Tester Qty (Only Beauty)</th>
                    <th>Total Good Qty</th>
                    
                    
                    <th>Physical Count Qty</th>
                    <th>System Qty</th>
                    <th>Difference Qty</th>
                    <th>Created By(S1)</th>
                    <th>Created On(S1)</th>
                    <th class="checkbox-column" style="display: none;">
                    <input type="checkbox" id="selectAllCheckbox">
                </tr>
            </thead>
            <tbody>
                <?php
$query = "SELECT g.*, 
                 d.division_name AS division_name_join, 
                 s.section_name AS section_name_join, 
                 dep.department_name AS department_name_join  
          FROM global_count_records g
          JOIN pi_division d ON g.division_id = d.id
          JOIN pi_section s ON g.section_id = s.id
          JOIN pi_department dep ON g.department_id = dep.id  WHERE g.store_id='$current_store_id' AND g.status='1'
          ORDER BY g.id DESC";



                $result = mysqli_query($conn, $query);
$c=1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $id=$row["id"];
                        
                        $physical_qty = floatval($row['physical_count_qty']);
        $physical_qty_val= ($physical_qty == floor($physical_qty)) ? intval($physical_qty) : number_format($physical_qty, 2);
        
        $system_qty = floatval($row['system_qty']);
        $system_qty_val= ($system_qty == floor($system_qty)) ? intval($system_qty) : number_format($system_qty, 2);
                        
                        $difference = floatval($row['diffrence_qty']);
                       $difference_val = ($difference == floor($difference)) ? intval($difference) : number_format($difference, 2);
        
        
        
                        echo "<tr>
                                <td>{$c}</td>
                                <td>".date('d-m-Y', strtotime($row['physical_count_date']))."</td>
                                <td>{$row['division_name_join']}</td>
                                <td>{$row['section_name_join']}</td>
                                <td>{$row['department_name_join']}</td>
                      
                                
                                 <td>{$row['total_damage_qty']}</td>
                                <td>{$row['total_tester_qty']}</td>
                                <td>{$row['total_good_qty']}</td>
                                
                                
                                <td>{$physical_qty_val}</td>
                                <td>{$system_qty_val}</td>
                                <td>".$difference_val."</td>
                               <td>".fetch_employeename_via_employee_code($conn,  $row['s1_emp_code'])."</td>
                                <td>".dateForm($row['s1_created_on'])."</td>
                               <td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $id . "'></td>
                              </tr>";

                              $c++;
                    }
                } else {
                    echo "<tr><td colspan='14' class='text-center'>No records found</td></tr>";
                }

             
                ?>
            </tbody>
        </table>
    




        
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
                                    <input type="password" id="inputText" class="form-control"
                                    placeholder="Employee Code" oninput="disableCheckerForm(this.value);" autocomplete="new-password">
                                    <span id="checker_form_feedback"></span>
                            </div>  
                        </div>
                            

<hr>



                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                    <th>Physical Count Date</th>
                    <th>Division</th>
                    <th>Section</th>
                    <th>Department</th>
               
                    <th>Physical Count Qty</th>
                    <th>System Qty</th>
                    <th>Difference Qty</th>
                    <th>Created By(S1)</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;" id="proceedButton">Proceed</button>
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
    check_employee_code(empCode,'verify', function (err, data) {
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
                        b: row.cells[2].innerText,
                        c: row.cells[3].innerText,  
                        d: row.cells[4].innerText,
                        // e: row.cells[5].innerText,
                        f: row.cells[8].innerText,
                        g: row.cells[9].innerText,
                        h: row.cells[10].innerText,
                        s1: row.cells[11].innerText,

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
                          
                          <td>${row.f}</td>
                          <td>${row.g}</td>
                    <td>${row.h}</td>
                    <td>${row.s1}</td>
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
                        // const s2 = row.cells[7].innerText.toLowerCase();
                        if (s1.includes(text)) {
                            row.style.backgroundColor = "red";
                        } else {
                            row.style.backgroundColor = "";
                        }
                    });
                });
            });

            document.getElementById("proceedButton").addEventListener("click", function() {
                const inputText = document.getElementById("inputText").value.trim().toLowerCase();
                const idsToProceed = [];

                document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                    const s1 = row.cells[8].innerText.toLowerCase();
                    // const s2 = row.cells[7].innerText.toLowerCase();
                    if (!(s1.includes(inputText) )) {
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
                form.action = "../controllers/check_verify_data_for_global_count.php";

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
            document.getElementById("selectAllCheckbox").addEventListener("change", function() {
                const isChecked = this.checked;
                document.querySelectorAll(".row-checkbox").forEach((checkbox) => {
                    checkbox.checked = isChecked;
                });
            });
            </script>


       </div>




       <div class="tab-pane container-fluid fade" id="menu3">
                <br>

        <table class="table table-sm table-striped">
            <thead >
                <tr>
                    <th>#</th>
                    <th>Physical Count Date</th>
                    <th>Division</th>
                    <th>Section</th>
                    <th>Department</th>
       
                    
                                        
                    <th>Total Damage Qty</th>
                    <th>Total Tester Qty (Only Beauty)</th>
                    <th>Total Good Qty</th>
                    
                    
                    <th>Physical Count Qty</th>
                    <th>System Qty</th>
                    <th>Difference Qty</th>
                    <th>Created By(S1)</th>
                    <th>Verified By(S2)</th>

                    <th>Created ON(S1)</th>
                    <th>Verified ON(S2)</th>
                </tr>
            </thead>
            <tbody>
                <?php


          $query="SELECT g.*, 
                 d.division_name AS division_name_join, 
                 s.section_name AS section_name_join, 
                 dep.department_name AS department_name_join  
          FROM global_count_records g
          JOIN pi_division d ON g.division_id = d.id
          JOIN pi_section s ON g.section_id = s.id
          JOIN pi_department dep ON g.department_id = dep.id  
          WHERE g.store_id ='$current_store_id' AND g.status = '2'
          ORDER BY g.id DESC";
 $result = mysqli_query($conn, $query);
$c=1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        
                        
                        
                             $physical_qty = floatval($row['physical_count_qty']);
        $physical_qty_val= ($physical_qty == floor($physical_qty)) ? intval($physical_qty) : number_format($physical_qty, 2);
        
        $system_qty = floatval($row['system_qty']);
        $system_qty_val= ($system_qty == floor($system_qty)) ? intval($system_qty) : number_format($system_qty, 2);
                        
                        $difference = floatval($row['diffrence_qty']);
                       $difference_val = ($difference == floor($difference)) ? intval($difference) : number_format($difference, 2);
                       
                       
                       
                        echo "<tr>
                                <td>{$c}</td>
                                <td>".date('d-m-Y', strtotime($row['physical_count_date']))."</td>
                                <td>{$row['division_name_join']}</td>
                                <td>{$row['section_name_join']}</td>
                                <td>{$row['department_name_join']}</td>
                   
                                
                                 <td>{$row['total_damage_qty']}</td>
                                <td>{$row['total_tester_qty']}</td>
                                <td>{$row['total_good_qty']}</td>
                                
                                
                                  <td>{$physical_qty_val}</td>
                                <td>{$system_qty_val}</td>
                                <td>".$difference_val."</td>
                              <td>" . fetch_employeename_via_employee_code($conn, $row['s1_emp_code']) . "</td>
                                 <td>" . fetch_employeename_via_employee_code($conn, $row['s2_emp_code']) . "</td>
                                 <td>".dateForm($row['s1_created_on'])."</td>
                                  <td>".dateForm($row['s2_created_on'])."</td>
                              </tr>";

                              $c++;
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







</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


function check_employee_code(empCode,type_of_submit, callback) {
    $.ajax({
        type: "GET", // HTTP method
        // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
         url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
        //  url: "../controllers/ajax/ajax_validate_emp_code_category_wise_access_matrix.php",
        data: { employee_code: empCode , type :type_of_submit  }, // Data to send (as a key-value object)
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





    // Attach an event listener to the form's submit event
    document.getElementById("submitAddBtn").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    






    // });
</script>


    <?php 
    
    include '../includes/footer.php';
    if (isset($conn)) {
    $conn->close();
}
    ?>

    </html>