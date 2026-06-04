<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - PI</title>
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
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">PI Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New PI</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Existing Data </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Delivered (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">JUST DATA </a>
            </li> -->
        </ul>

        <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
  <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
<br>
        <form action="../controllers/pi_register_add.php" method="POST" id="pi_register_form" autocomplete="off">

<div class="row">
<div class="col-md-6">
                <label for="pi_date" class="form-label">PI Date</label>
                <!-- <input type="date" class="form-control" id="pi_date" name="pi_date" required max="<?php echo date('Y-m-d'); ?>"> -->

    <div class="input-group date" id="pi_date" data-target-input="nearest">
      <input type="text" class="form-control datetimepicker-input" data-target="#pi_date" id="pi_date_input"
      name="pi_date" required/>
      <div class="input-group-append" data-target="#pi_date" data-toggle="datetimepicker">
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
    $('#pi_date').datetimepicker({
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
    $('#pi_date').on('change.datetimepicker', function (e) {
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
                <label for="fascia_number" class="form-label">Fascia Number / Carton No.</label>
                <input type="text" class="form-control" id="fascia_number" name="fascia_number" required>
            </div>





</div>





<div class="row mt-4">


<div class="col-md-4">

<label for="division" class="form-label">Division</label>



<select class="form-control" id="division" name="division" required>
    <option value="">Select Division</option>
    <?php
    $today = date('j'); // Get day of the month
    $sql = "SELECT DISTINCT d.id, d.division_name 
            FROM pi_control_settings pcs
            JOIN pi_division d ON pcs.division_id = d.id
            WHERE pcs.status = 1 AND pcs.control_date = '$today'
            ORDER BY d.division_name";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['division_name']}</option>";
    }
    ?>
</select>

<script>
   document.getElementById('division').addEventListener('change', function () {
    const divisionId = this.value;
    const selectedDateInput = document.getElementById('pi_date_input').value;

    if (!divisionId || !selectedDateInput) return;

    const controlDate = moment(selectedDateInput).date(); // get day (1-31)

    fetch(`../controllers/ajax/ajax_get_pi_section_new.php?division_id=${divisionId}&control_date=${controlDate}`)
        .then(response => response.json())
        .then(data => {
            const sectionDropdown = document.getElementById('section');
            sectionDropdown.innerHTML = '<option value="">Select Section</option>';
            data.forEach(section => {
                sectionDropdown.innerHTML += `<option value="${section.id}">${section.section_name}</option>`;
            });

            document.getElementById('department').innerHTML = '<option value="">Select Department</option>';
        });
});

</script>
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

      
        



          <hr>

<div class="mb-3">
                <label for="barcode" class="form-label">(SCAN) or (Type & press TAB)</label>
                <input type="text" class="form-control" id="barcode"  placeholder="Starts with 890 max 13 numerics, 
 Starts with VM (Max 7 numeric),
 Starts with VR (Max 7 numeric),
 Starts with  H (Max 7 numeric),
 Starts with  A (Max 7 numeric)
">
            </div>

            <div id="barcode-entries" class="mt-3"></div>

          
<hr>








<div class="mb-3">
      
                <label for="empcode1">Employee Code</label>
                <input type="password" class="form-control" id="empcode1" name="emp_code" 
                       required autocomplete="off">
                       
                        <!--oninput="disableMainForm(this.value);"-->
                <span id="add_form_feedback"></span>
      
        </div>


            <button type="submit" id="submitAddBtn" style="background-color: #CD5D67; color:#fff;" class="btn btn-block">Submit</button>
        </form>
    </div>


     <script>
                $(document).ready(function() {
            //    $('#pi_date_input').attr('readonly', true);
                })
         
         
         document.addEventListener("DOMContentLoaded", function () {
      
            
    const submitButton = document.getElementById('submitAddBtn');
    const empCodeInput = document.getElementById('empcode1');
    const barcodeInput = document.getElementById("barcode");
    const barcodeContainer = document.getElementById('barcode-entries');
    const feedbackElement = document.getElementById('add_form_feedback');

    // Initially disable the submit button
    submitButton.disabled = true;

    // Function to validate both employee code and barcode count
    function validateForm() {
        const barcodeEntries = document.querySelectorAll('#barcode-entries input[name="barcodes[]"]');
        const empCodeValid = feedbackElement.dataset.valid === "true"; // Read hidden flag

        if (barcodeEntries.length > 0 && empCodeValid) {
            submitButton.disabled = false; // Enable submit button
        } else {
            submitButton.disabled = true; // Disable submit button
        }
    }






  if (!barcodeInput || !barcodeContainer) {
        console.error("Barcode input field or barcode-entries div is missing!");
        return;
    }

    let manualTyping = false; // Track manual typing


      // Convert input to uppercase dynamically
      barcodeInput.addEventListener("input", function () {
        this.value = this.value.toUpperCase(); // Ensure uppercase input
        manualTyping = true;
    });

    
    // Handle keydown event for Enter or Tab
    barcodeInput.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault(); // Prevent form submission
            processBarcode(barcodeInput, false);
        }
        if (event.key === "Tab") {
            if (manualTyping) {
                event.preventDefault(); // Prevent focus from jumping to the next field
                processBarcode(barcodeInput, false); // Force re-focus on barcode field
            } else {
                processBarcode(barcodeInput, true); // Allow Tab to move focus if scanned
            }
        }
    });

    // Detect manual typing
    barcodeInput.addEventListener("input", function () {
        manualTyping = true;
    });

    // Process barcode when user clicks away
    barcodeInput.addEventListener("blur", function () {
        if (manualTyping) {
            setTimeout(() => barcodeInput.focus(), 10); // Ensure focus is retained after blur
            processBarcode(barcodeInput, false);
        }
    });

    function processBarcode(inputElement, allowTab) {
        const barcodeValue = inputElement.value.trim().toUpperCase();
        // const barcodePattern = /^(890\d{10}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7})$/i;
        const barcodePattern = /^(890\d{10}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7}|489\d{10}|498\d{10})$/i;

        if (barcodeValue === "") return; // Ignore empty input

        if (barcodePattern.test(barcodeValue)) {
            // ✅ Valid barcode → Add to the list
            const newEntry = document.createElement("div");
            newEntry.classList.add("mb-2", "d-flex", "align-items-center");
            newEntry.innerHTML = `
                        <div class="input-group mb-3"><input type="text" class="form-control me-2" name="barcodes[]" value="${barcodeValue}" readonly>
                       <div class="input-group-append"> <span class="input-group-text"><button type="button" class="btn btn-danger btn-sm btn-block remove-barcode">x</button></span></div>
                    `;

            barcodeContainer.appendChild(newEntry);

            // Add event listener to remove barcode entry
            newEntry.querySelector("button").addEventListener("click", function () {
                newEntry.remove();
                validateForm();
            });

            // Clear input and refocus
            inputElement.value = "";
            manualTyping = false;

            if (allowTab) {
                moveToNextField(inputElement);
            } else {
                // inputElement.focus(); 
                setTimeout(() => inputElement.focus(), 10); // Retain focus on barcode field

            }

            validateForm();
        } else {
            // ❌ Invalid barcode → Show alert, wait for user confirmation
            alert(`❌ Invalid Barcode Entered: ${barcodeValue}\n\nClick OK to clear and try again.`);
            inputElement.value = ""; // Only clear after user presses OK
            // inputElement.focus(); // Keep focus on barcode input

            setTimeout(() => inputElement.focus(), 10); // Ensure focus remains on barcode input
            manualTyping = false;
        }
    }   

    function moveToNextField(inputElement) {
        let formElements = document.querySelectorAll("input, select, textarea");
        let index = Array.prototype.indexOf.call(formElements, inputElement);
        if (index > -1 && index < formElements.length - 1) {
            formElements[index + 1].focus();
        }
    }
    
    
    
    // Employee Code Validation
    function checkEmployeeCode(empCode) {
        if (!empCode.trim()) {
            feedbackElement.textContent = "Employee code is required";
            feedbackElement.style.color = "red";
            feedbackElement.dataset.valid = "false"; // Set flag
            validateForm();
            return;
        }

        $.ajax({
            type: "GET",
            // url: "../controllers/ajax/ajax_validate_emp_code.php",
            url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
            data: { employee_code: empCode, type:"insert" },
            cache: false,
            success: function (data) {
                if (data.trim() === "1") {
                    feedbackElement.textContent = "Employee code exists";
                    feedbackElement.style.color = "green";
                    feedbackElement.dataset.valid = "true"; // Set flag
                } else {
                    feedbackElement.textContent = "Employee code is not valid";
                    feedbackElement.style.color = "red";
                    feedbackElement.dataset.valid = "false"; // Set flag
                }
                validateForm(); // Revalidate after employee code check
            },
            error: function () {
                feedbackElement.textContent = "Error validating employee code";
                feedbackElement.style.color = "red";
                feedbackElement.dataset.valid = "false"; // Set flag
                validateForm();
            }
        });
    }

    // Listen for changes in the employee code input field
    empCodeInput.addEventListener("input", function () {
        checkEmployeeCode(this.value);
    });




    /////////////////////////////////////////////////////////////
 






    //////////////////////////////////////////////////////////////

    

    // Prevent form submission if conditions are not met
    document.querySelector('form').addEventListener('submit', function(event) {
        const barcodeEntries = document.querySelectorAll('#barcode-entries input[name="barcodes[]"]');
        const empCodeValid = feedbackElement.dataset.valid === "true";

        if (barcodeEntries.length === 0) {
            alert("At least one barcode is required to submit the form.");
            event.preventDefault(); // Prevent submission
        }

        if (!empCodeValid) {
            alert("Valid employee code is required.");
            event.preventDefault(); // Prevent submission
        }
    });
});
</script>





    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
    <script>
        // document.getElementById('division').addEventListener('change', function() {
        //     var divisionId = this.value;
        //     fetch('../controllers/ajax/ajax_get_pi_section.php?division_id=' + divisionId)
        //         .then(response => response.json())
        //         .then(data => {
        //             let sectionDropdown = document.getElementById('section');
        //             sectionDropdown.innerHTML = '<option value="">Select Section</option>';
        //             data.forEach(section => {
        //                 sectionDropdown.innerHTML += `<option value="${section.id}">${section.section_name}</option>`;
        //             });
        //         });
        // });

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
    </script>


<script>
    // Attach an event listener to the form's submit event
    document.getElementById("pi_register_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
        
        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });
    
</script>
            

            <div class="tab-pane container-fluid fade" id="menu2">
                <br>

        <table class="table ">
            <thead >
                <tr>
                    <th>#</th>
                    <!-- <th>Store ID</th> -->
                    <th>PI Date</th>
                    <th>Division</th>
                    <th>Section</th>
                    <th>Department</th>
                    <th>Fascia Number</th>
                    <th>Created By(S1)</th>
                    <th>Total Barcodes</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php
             

                // Fetch records with division, section, and department names
                $query = "SELECT r.id, r.store_id, r.pi_date, d.division_name, s.section_name, dep.department_name,
                          r.fascia_number, r.s1_emp_code, r.created_at,
                          (SELECT COUNT(*) FROM pi_records_barcodes b WHERE b.record_id = r.id) AS total_barcodes
                          FROM pi_records r
                          JOIN pi_division d ON r.division_id = d.id
                          JOIN pi_section s ON r.section_id = s.id
                          JOIN pi_department dep ON r.department_id = dep.id  WHERE r.store_id='$current_store_id'  ORDER BY id DESC";
                $result = mysqli_query($conn, $query);
$c=1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$c}</td>
                          
                                <td>{$row['pi_date']}</td>
                                <td>{$row['division_name']}</td>
                                <td>{$row['section_name']}</td>
                                <td>{$row['department_name']}</td>
                                <td>{$row['fascia_number']}</td>
                               
                                <td>".fetch_employeename_via_employee_code($conn, $row['s1_emp_code'])."</td>
                                <td><button class='btn btn-secondary view-barcodes' data-id='{$row['id']}' data-toggle='modal' data-target='#barcodeModal'>{$row['total_barcodes']} Barcode(s) Scanned</button></td>
                              <td>".dateForm($row['created_at'])."</td>
                              </tr>";

                              $c++;
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                }

                mysqli_close($conn);
                ?>
            </tbody>
        </table>
    

    <!-- Barcode Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1" role="dialog" aria-labelledby="barcodeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barcodeModalLabel">Barcodes</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul id="barcode-list" class="list-group"></ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Bootstrap Datepicker
        // $('.datepicker').datepicker({
        //     format: 'yyyy-mm-dd',
        //     autoclose: true,
        //     todayHighlight: true
        // });

        // Fetch barcodes when "Total Barcodes" is clicked
        $(document).on('click', '.view-barcodes', function() {
            const recordId = $(this).data('id');
            $('#barcode-list').html('Loading...');

            $.ajax({
                url: '../controllers/ajax/ajax_get_pi_barcodes.php',
                type: 'GET',
                data: { record_id: recordId },
                success: function(data) {
                    const barcodes = JSON.parse(data);
                    $('#barcode-list').empty();
                    if (barcodes.length > 0) {
                        barcodes.forEach(barcode => {
                            $('#barcode-list').append(`<li class="list-group-item">${barcode}</li>`);
                        });
                    } else {
                        $('#barcode-list').html('<li class="list-group-item">No barcodes found</li>');
                    }
                }
            });
        });
    </script>



       </div>













































        </div>
    </main>










    <?php include '../includes/footer.php'; ?>
</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


function check_employee_code(empCode, callback) {
    $.ajax({
        type: "GET", // HTTP method
        url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
        data: { employee_code: empCode }, // Data to send (as a key-value object)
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
</html>