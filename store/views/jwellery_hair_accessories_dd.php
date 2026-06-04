<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Jwellery & Hair Accessories D&D</title>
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
            <h1 class="pageHeading h2">Jwellery & Hair Accessories D&D Register</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+New Jwellery & Hair Accessories D&D</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">View </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Delivered (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified </a>
            </li> -->
        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>
                <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                <form action="../controllers/jewllery_hair_acc_dd_insert.php" method="POST" id="jwellary_form" autocomplete="off">
                    <div class="row form-group">
                        <!-- <div class="col-sm-6">
                            <label for="entry_date"></label>
                            <input type="text" name="entry_date" id="entry_date" class="form-control"> -->
                            <!-- <div class="form-group row"> -->
   <div class="col-md-6">   
    <label for="exchangeDate">Entry Date</label>
    <div class="input-group date" id="exchangeDate" data-target-input="nearest">
  <input type="text" class="form-control datetimepicker-input" data-target="#exchangeDate" id="exchangeDate"
  name="exchangeDate" required/>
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

</script>
                        </div>
                        <div class="col-sm-6">
                            <label for="emploee_id">Employee Code</label>
                            <input type="password" name="emploee_id" id="emploee_id" class="form-control">
                        </div>
                    </div>


                     <div class="form-group row">
                        <div class="col-md-12">
                            <label>DO YOU HAVE Jwellery & Hair & Accessories D&D THIS MONTH?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declaration" id="security_yes"
                                    value="1" required>
                                <label class="form-check-label" for="declaration_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declaration" id="security_no"
                                    value="0" checked>
                                <label class="form-check-label" for="declaration_no">No</label>
                            </div>
                        </div>
                    </div>


                    <table class="table table-striped table-sm" id="itemTable">
                        <thead>
                            <tr>
                                <th>#</th>
                               
                                <th>Section</th>
                                <th>Departments</th>
                                <th>Barcode</th>
                                <th>Reason</th>
                                <th> Damage or Defective Qty</th>
                                <th>Month of Declaration</th>
                                <th>Remark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="row-index">1</td>
                                <td> <select name="section[]" class="form-control" onchange="updateDepartmentOptions(this)" required>
                                        <option value="">Choose Option</option>
                                        <option value="FASHION JEWLLERY">FASHION JEWLLERY</option>
                                        <option value="HAIR ACCESSORIES">HAIR ACCESSORIES</option>
                                    </select></td>
                                <td> 
                                    <select name="departments[]" class="form-control department-dropdown" required>
                                        <option value="">Choose Option</option>
                                    </select>

                                </td>
                                <td>
                                    <input type="text" name="barcode[]" class="form-control" required>
                                </td>
                                <td><select name="reason[]" class="form-control" required>
                                        <option value="">Choose Option</option>
                                        <option value="Pair Missing">Pair Missing</option>
                                        <option value="Broken">Broken</option>
                                        <option value="Scratch & Not in Sealable Condition">Scratch & Not in Sealable
                                            Condition</option>
                                    </select></td>
                                <td><input type="number" name="damage_or_defect[]" class="form-control" min="0"
                                        max="999"
                                        oninput="if(this.value.length > 3) this.value = this.value.slice(0, 3);"></td>
                                <td>
                                    <select name="month[]" class="form-control" required>
                            <option value="">Select</option>
                            <?php
                            $months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            foreach ($months as $month) {
                                echo "<option value='$month'>$month</option>";
                            }
                            ?>
                        </select>
                                </td>
                                <td><input type="text" name="remark[]" class="form-control"></td>
                                <td></td>

                            </tr>
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-md-10">
                            <button type="submit" id="submit" class="btn btn-block"
                                style="background-color: #CD5D67; color:#fff;" disabled>Submit</button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="addRow" class="btn btn-secondary btn-block" style="float:right">+ Add Row</button>
                        </div>
                    </div>
                </form>




<script>
document.addEventListener("DOMContentLoaded", function () {
    const empCodeInput = document.getElementById("emploee_id");
    const submitButton = document.getElementById("submit");
    const barcodePattern = /^(890\d{10}|888\d{10}|810\d{10}|536\d{10}|535\d{10}|537\d{10}|533\d{10}|403\d{8}|VM\d{1,7}|VR\d{1,7}|H\d{1,7}|A\d{1,7})$/;

    const sectionDeptMap = {
        "FASHION JEWLLERY": [
            "Anklet[L]",
            "Bangles/ Bracelets[L]",
            "Earrings[L]",
            "Necklace[L]",
            "Rings[L]"
        ],
        "HAIR ACCESSORIES": [
            "Hair Band[G]",
            "Hair Band[L]",
            "Hair Combo[G]",
            "Hair Combo[L]",
            "Pins[G]",
            "Pins[L]",
            "Ponytails[G]",
            "Ponytails[L]"
        ]
    };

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
        const errorDiv = input.parentNode.querySelector(".error-message");
        if (errorDiv) errorDiv.remove();
    }

    // function validateForm() {
    //     let allBarcodesValid = true;
    //     const seenBarcodes = new Set();

    //     document.querySelectorAll("input[name='barcode[]']").forEach(input => {
    //         const value = input.value.trim().toUpperCase();
    //         if (!barcodePattern.test(value)) {
    //             allBarcodesValid = false;
    //             input.style.border = "2px solid red";
    //             showError(input, "Invalid barcode format.");
    //         } else if (seenBarcodes.has(value)) {
    //             allBarcodesValid = false;
    //             input.style.border = "2px solid red";
    //             showError(input, "Duplicate barcode.");
    //         } else {
    //             seenBarcodes.add(value);
    //             input.style.border = "2px solid green";
    //             clearError(input);
    //         }
    //     });

    //     const isEmpValid = empCodeInput.style.border === "2px solid green";
    //     if (submitButton) submitButton.disabled = !(allBarcodesValid && isEmpValid);
    // }  





      function validateForm() {
                            const declarationVal = document.querySelector('input[name="declaration"]:checked')?.value;
                            const isEmpValid = empCodeInput.style.border === "2px solid green";

                            // Only validate barcodes if declaration is YES
                            if (declarationVal === "1") {
                                let allBarcodesValid = true;
                                const seenBarcodes = new Set();

                                document.querySelectorAll("input[name='barcode[]']").forEach(input => {
                                    const value = input.value.trim().toUpperCase();

                                    if (!barcodePattern.test(value)) {
                                        allBarcodesValid = false;
                                        input.style.border = "2px solid red";
                                        showError(input, "Invalid barcode format.");
                                    } else {
                                        seenBarcodes.add(value);
                                        input.style.border = "2px solid green";
                                        clearError(input);
                                    }
                                });

                                submitButton.disabled = !(allBarcodesValid && isEmpValid);
                            } else {
                                // For NO declaration, only check employee
                                submitButton.disabled = !isEmpValid;
                            }
                        }


    // Employee Code Validation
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


       toggleJewllery(false); 
    // Barcode validation
    document.addEventListener("keyup", function (e) {
        if (e.target && e.target.name === "barcode[]") {
            e.target.value = e.target.value.trim().toUpperCase();
            validateForm();
        }
    });

    // Department dropdown based on Section
    function populateDepartment(row) {
        const sectionSelect = row.querySelector("select[name='section[]']");
        const departmentSelect = row.querySelector("select[name='departments[]']");
        const selected = sectionSelect.value;
        const deptList = sectionDeptMap[selected] || [];

        departmentSelect.innerHTML = '<option value="">Choose Option</option>';
        deptList.forEach(dept => {
            const opt = document.createElement("option");
            opt.value = dept;
            opt.textContent = dept;
            departmentSelect.appendChild(opt);
        });
    }

    // Auto-fill department on section change
    document.querySelector("#itemTable").addEventListener("change", function (e) {
        if (e.target && e.target.name === "section[]") {
            const row = e.target.closest("tr");
            populateDepartment(row);
        }
    });

    // Add Row
    document.getElementById("addRow").addEventListener("click", function () {
        const tableBody = document.querySelector("#itemTable tbody");
        const originalRow = tableBody.querySelector("tr");
        const clone = originalRow.cloneNode(true);

        // Reset fields
        clone.querySelectorAll("input, select").forEach(el => {
            el.value = "";
            el.style.border = "";
        });

        // Update index number
        const rowCount = tableBody.querySelectorAll("tr").length + 1;
        clone.querySelector(".row-index").textContent = rowCount;

        // Add remove button
        clone.querySelector("td:last-child").innerHTML =
            '<img src="../img/cancel.png" width="20px" class="removeRow">';

        tableBody.appendChild(clone);
    });

    // Remove Row
    document.querySelector("#itemTable").addEventListener("click", function (e) {
        if (e.target.classList.contains("removeRow")) {
            const row = e.target.closest("tr");
            row.remove();
            updateRowNumbers();
        }
    });

    function updateRowNumbers() {
        document.querySelectorAll("#itemTable tbody tr").forEach((row, index) => {
            row.querySelector(".row-index").textContent = index + 1;
        });
    }
});


function toggleJewllery(enable) {
                            const tableInputs = document.querySelectorAll("#itemTable input, #itemTable select");
                            const addButton = document.getElementById("addRow");

                            tableInputs.forEach(el => {
                                el.disabled = !enable;
                            });

                            if (addButton) {
                                addButton.style.display = enable ? "block" : "none";
                            }

                            // validateForm(); // Optional: revalidate when toggling
                        }


                        // Radio change handler
                        document.querySelectorAll('input[name="declaration"]').forEach(radio => {
                            radio.addEventListener('change', function () {
                                if (this.value === "1") {
                                    toggleJewllery(true);  // Enable if Yes
                                } else {
                                    toggleJewllery(false); // Disable if No
                                }
                            });
                        });


// Submit Confirmation
document.getElementById("jwellary_form").addEventListener("submit", function (e) {
    const confirmed = confirm("Are you sure you want to submit the Jwellery & Hair Accessories D&D Register?");
    if (!confirmed) e.preventDefault();
});
</script>


                

                <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD  ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


            </div>

            <div class="tab-pane container-fluid" id="menu2">

                <?php
                $sql = "SELECT * FROM `jewllery_hair_acc_dd` where `store_id`='$current_store_id' AND `status`='1' ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>


                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                             <th>Entry Date</th>
                             <th>Do you have JHADD in this month</th>
                            <th>Section</th>
                            <th>Departments</th>
                            <th>Barcode</th>
                            <th> Damage or Defective Qty</th>
                            <th>Month of Declaration</th>
                            <th>Reason</th>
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
                                echo "<td>" . $row['entry_date'] . "</td>"; // ✅ Fix
                                // echo "<td>" . $row['section'] . "</td>"; // ✅ Fix
                                // echo "<td>" . $row['department'] . "</td>";
                                // echo "<td>" . $row['barcode'] . "</td>";
                                // echo "<td>" . $row['damage_or_defective_qty'] . "</td>";
                                // echo "<td>" . $row['month_of_declaration'] . "</td>";
                                // echo "<td>" . $row['reason'] . "</td>";


                                echo "<td>" . ($row['do_you_have_jwellery_hair_accessories_de'] == 1 ? 'Yes' : 'No') . "</td>"; 
                                echo "<td>" . ($row['section']=='' ? "-":$row['department']) . "</td>"; 
                                echo "<td>" . ($row['department']=='' ? "-":$row['department']) . "</td>";
                                echo "<td>" . ($row['barcode']== '' ? "-" : $row['barcode']) . "</td>";
                                echo "<td>" . ($row['damage_or_defective_qty']== '0' ? "-" : $row['damage_or_defective_qty']). "</td>";
                                echo "<td>" . ($row['month_of_declaration']== '' ? "-" : $row['month_of_declaration'])  . "</td>";
                                echo "<td>" . ($row['reason'] =='' ? "-" : $row['reason']) . "</td>";
                                echo "<td>" . ($row['remark'] =='' ? "-" : $row['remark']) . "</td>";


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