<?php
    // Include database connection and authentication check
    ob_start();
    include '../includes/check.php';
    include '../includes/functions.php';





    // Fetch existing footfall data for the current date
    $current_date = date('Y-m-d');
    
  
    $query = "SELECT * FROM footfall WHERE date = '$current_date' AND store_id='$current_store_id'";
    $result = mysqli_query($conn, $query);

    $existing_data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $existing_data[$row['slot']] = $row['customer_count'];
            $verified_by[$row['slot']]=$row['verified_by'];
        }
    }

    // Define slot start times (24-hour format)
    $slot_times = [
        1 => "11:00",  2 => "12:00",  3 => "13:00",  4 => "14:00",
        5 => "15:00",  6 => "16:00",  7 => "17:00",  8 => "18:00",
        9 => "19:00", 10 => "20:00", 11 => "21:00", 12 => "22:00",
        13 => "23:00",14 => "23:59"
    ];

    // Get the current time
    $current_time = date('H:i');
    // $current_time = "9:10";
    ?>
    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <title>TrackR - Footfall</title>
           
   <?php include '../includes/header.php';
    include '../includes/navbar.php';
    ?>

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
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="pageHeading h2">Footfall Register</h1>
            </div>






            <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ Add Footfall Data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Existing </a>
            </li>

</ul>



<div class="tab-content">
     























































<div class="tab-pane container-fluid active" id="home">
    <br>
            <div class="container">
                <!-- <h3 class="text-center">Customer Footfall Count</h3>
                <br> -->

                <?php for ($slot_no = 1; $slot_no <= 13; $slot_no++): ?>
    <?php
        // Get existing value and verified by (if any)
        $existing_value = isset($existing_data[$slot_no]) ? $existing_data[$slot_no] : null;
        $verified_by_d = isset($verified_by[$slot_no]) ? $verified_by[$slot_no] : null;
        $readonly = $existing_value !== null ? 'readonly' : '';
        // $readonly =
        // Default placeholder text (will be overwritten if needed)
        $placeholder = "Enter count";

        // For slot 12 and 13, if slot 11 is complete, we override the time and previous-slot conditions.
        if (($slot_no == 12 || $slot_no == 13) && isset($existing_data[11])) {
            // If slot 11 is complete, then enable slot 12 and 13 immediately (unless already filled)
            $is_disabled = ($existing_value !== null);
            $placeholder = $existing_value !== null ? "Slot filled with $existing_value" : "Enter count";
        } else {
            // Normal behavior for other slots (or for slots 12/13 if slot 11 is not filled)
            $slot_time_passed = $current_time >= $slot_times[$slot_no];
            $previous_slot_filled = $slot_no === 1 || isset($existing_data[$slot_no - 1]);
            $is_disabled = $existing_value !== null || !$slot_time_passed || !$previous_slot_filled;

            // Extra check: if the immediate previous slot is not filled, force disable.
            if ($slot_no > 1 && !isset($existing_data[$slot_no-1])) {
                $is_disabled = true;
            }

            // Set an appropriate placeholder based on conditions
            if ($existing_value !== null) {
                $placeholder = "Slot filled with $existing_value";
            } elseif (!$slot_time_passed) {
                $placeholder = "Slot not yet available";
            } elseif (!$previous_slot_filled) {
                $placeholder = "Complete previous slot first";
            } else {
                $placeholder = "Enter count";
            }
        }

        // Determine button text (shows verified employee if already verified)
        $buttonText = $verified_by_d !== null ? "Verified by $verified_by_d (S".$slot_no.")" : 'Update';
    ?>
    <form id="slotForm<?= $slot_no ?>" method="POST" action="../controllers/footfall_add.php" class="mb-3" autocomplete="off">
        <input type="hidden" class="verified_emp_code" name="verified_emp_code">
        <input type="hidden" id="slot_no" name="slot_no" value="<?= $slot_no ?>">
        <div class="row align-items-center">
            <div class="col-md-4">
                <label for="slot<?= $slot_no ?>" class="font-weight-bold">
                    <?= match($slot_no) {
                        1 => 'Opening to 11 AM',
                        2 => '11 AM - 12 PM',
                        3 => '12 PM - 1 PM',
                        4 => '1 PM - 2 PM',
                        5 => '2 PM - 3 PM',
                        6 => '3 PM - 4 PM',
                        7 => '4 PM - 5 PM',
                        8 => '5 PM - 6 PM',
                        9 => '6 PM - 7 PM',
                        10 => '7 PM - 8 PM',
                        11 => '8 PM - 9 PM',
                        12 => '9 PM - 10 PM',
                        13 => '10 PM - Closing',
                    } ?>
                </label>
            </div>
            <div class="col-md-4">
                <input type="number" class="form-control" id="slot<?= $slot_no ?>" name="customer_count"
                    min="0" placeholder="<?= $placeholder ?>" value="<?= $existing_value ?>"
                    <?= $is_disabled ? 'disabled' : '' ?>  oninput="validateCustomerCount(this); checkCurrentTimeFunction(this.value, <?= $slot_no ?>)">
            </div>
            <div class="col-md-4">
                <?php if (!$is_disabled): ?>
                    <button type="button" style="background-color: #CD5D67; color:#fff;" class="btn btn-block"
                        onclick="openEmployeeCodeModal(<?= $slot_no ?>);">
                        <?= $buttonText ?>
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary btn-block">
                        <?= $buttonText ?>
                    </button>
                <?php endif; ?>
            </div>
            <div class="col-md-4"></div> 
            <div class="col-md-8">
                <small id="dateWarning<?= $slot_no ?>" style="color: red; display: none;">
                    You are entering data delayed more than 30 minutes. Be mindful that in future you can not enter any data beyond 30 minute delay without admin approval
                </small>
            </div>
        </div>
    </form>
<?php endfor; ?>
            </div>

            <script>
 
    // Define the slot array with corresponding timings in 24-hour format
    const slotTimings = {
        1: "11:00", // Opening to 11 AM
        2: "12:00", // 11 AM - 12 PM
        3: "13:00", // 12 PM - 1 PM
        4: "14:00", // 1 PM - 2 PM
        5: "15:00", // 2 PM - 3 PM
        6: "16:00", // 3 PM - 4 PM
        7: "17:00", // 4 PM - 5 PM
        8: "18:00", // 5 PM - 6 PM
        9: "19:00", // 6 PM - 7 PM
        10: "20:00", // 7 PM - 8 PM
        11: "21:00", // 8 PM - 9 PM
        12: "22:00", // 9 PM - 10 PM
        13: "23:59", // 10 PM - Closing
    };


    // Restrict input to a maximum of 3 digits
    function validateCustomerCount(input) {
    if (input.value.length > 3) {
        input.value = input.value.slice(0, 3); // Limit input to 3 digits
    }
}

    function checkCurrentTimeFunction(customer_count,slot_no) {

        // Ensure customer_count does not exceed 999
 if (parseInt(customer_count) > 999 || isNaN(customer_count)) {
        alert("Customer count cannot exceed 999.");
        return;
    }

        const slotTime = slotTimings[slot_no]; // Get the timing for the slot
        const currentDate = new Date(); // Get current date and time

        // Create Date object for the slot time (today)
        const [slotHour, slotMinute] = slotTime.split(":").map(Number);
        const slotDate = new Date(
            currentDate.getFullYear(),
            currentDate.getMonth(),
            currentDate.getDate(),
            slotHour,
            slotMinute,
            0
        );
        
    
    

        // Calculate the time difference in minutes
        const diffInMinutes = (currentDate - slotDate) / (1000 * 60);

        // Get the <small> tag for the warning
        const dateWarning = document.getElementById("dateWarning"+slot_no);

        // Show or hide the warning based on the condition
        if (diffInMinutes > 30) {
            dateWarning.style.display = "block";
        } else {
            dateWarning.style.display = "none";
        }
    }
</script>






















            <div class="container">
                <?php
                $total_footfall_count = array_sum(array_slice($existing_data, 0, 13, true));
                if (isset($existing_data[13])){ ?>
                <hr>
                <div class="row align-items-center">
                    <div class="col-md-4">

                        <label class="font-weight-bold">Total Footfall</label>
                    </div>

                    <div class="col-md-4">

                        <input type="text" class="form-control" value="<?= $total_footfall_count ?>" readonly>
                    </div>


                    <div class="col-md-4">
                        <?php 
    // Check if all 13 slots are filled for S14 validation
    if (count($existing_data) >= 13 && count($existing_data) < 14) {
        ?>
                        <button type="button" class="btn  btn-block"  style="background-color: #CD5D67; color:#fff;" onclick="openTotalFootfallModal();">
                            Check (S14)
                        </button>
                        <?php 
    }
    // Check if S14 has already been verified
    else if (count($existing_data) >= 14) {

       
        ?>
                        <button type="button" class="btn btn-secondary btn-block">
                            Verified By <?php echo $verified_by[14]?> (S14)
                        </button>
                        <?php
    } 
    ?>
                    </div>




                </div>
                <?php
                } 
                ?>
            </div>
            <!-- Total Footfall Modal -->
            <div class="modal fade" id="totalFootfallModal" tabindex="-1" role="dialog"
                aria-labelledby="totalFootfallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="totalFootfallModalLabel">Total Footfall Verification</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="totalFootfallForm" method="POST" action="../controllers/footfall_check.php" autocomplete="off">
                                <input type="hidden" name="store_id" value="<?= $current_store_id ?>">
                                <input type="hidden" name="slot" value="14">
                                

                                <div id="slotDataPreview"></div>
<hr>

<div class="form-group row">
    <div class="col-md-6">
<label for="totalFootfallEmployeeCode">Checked By</label>
                                    <input type="password" class="form-control" id="totalFootfallEmployeeCode"
                                        name="verified_by" required>
                                    <span id="totalFootfallFeedback" class="text-danger"></span>                    
                                </div>
                                <div class="col-md-6">
                                    <label for="totalFootfallCount">Total Footfall Count</label>
                                    <input type="number" class="form-control" id="totalFootfallCount"
                                        name="total_footfall_count" value="<?= $total_footfall_count ?>" readonly>
                              
                                </div> </div>

                                <div class="form-group row">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-block btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                    <div class="col-md-6">
                                    <button type="button" class="btn  btn-block"  style="background-color: #CD5D67; color:#fff;" id="verifyTotalFootfallButton"
                                        disabled>Verify</button>
                                        </div>
                                </div>




                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <script>

const slotData = <?= json_encode($existing_data); ?>;
const slotLabels = {
    1: 'Opening to 11 AM',
    2: '11 AM - 12 PM',
    3: '12 PM - 1 PM',
    4: '1 PM - 2 PM',
    5: '2 PM - 3 PM',
    6: '3 PM - 4 PM',
    7: '4 PM - 5 PM',
    8: '5 PM - 6 PM',
    9: '6 PM - 7 PM',
    10: '7 PM - 8 PM',
    11: '8 PM - 9 PM',
    12: '9 PM - 10 PM',
    13: '10 PM - Closing'
};


            function openTotalFootfallModal() {

                // Clear previous content
    const container = document.getElementById("slotDataPreview");
    container.innerHTML = "";

    // Loop over slots 1 to 13
    for (let i = 1; i <= 13; i++) {
        const label = slotLabels[i] || `Slot ${i}`;
        const value = slotData[i] ?? '';

        const inputId = `slotInput${i}`;
        const row = document.createElement("div");
        row.className = "form-group row";
        // <input type="number" class="form-control" id="${inputId}" value="${value}" disabled>

        // <input type="number" class="form-control slot-input" id="slotInput${i}" value="${value}" disabled oninput="updateTotalFootfall()">
        row.innerHTML = `
            <label class="col-sm-4 col-form-label font-weight-bold">${label}</label>
            <div class="col-sm-6">
            <input type="number" class="form-control slot-input" id="slotInput${i}" value="${value}" disabled oninput="updateTotalFootfall()">
            </div>
            <div class="col-sm-2">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="enableSlotInput('${inputId}', this)">Edit</button>
            </div>
        `;

        container.appendChild(row);
    }

    
                $('#totalFootfallModal').modal('show');
            }

            function verifyTotalFootfallEmployeeCode(empCode) {
                check_employee_code(empCode,'insert', function(error, data) {
                    if (error || data == 0) {
                        $('#totalFootfallFeedback').text('Invalid employee code.').removeClass(
                                'text-success')
                            .addClass('text-danger');
                        $('#verifyTotalFootfallButton').prop('disabled', true);
                    } else {
                        $('#totalFootfallFeedback').text('Valid employee code.').removeClass('text-danger')
                            .addClass('text-success');
                        $('#verifyTotalFootfallButton').prop('disabled', false);
                    }
                });
            }

            $('#totalFootfallEmployeeCode').on('input', function() {
                verifyTotalFootfallEmployeeCode(this.value);
            });

            // $('#verifyTotalFootfallButton').on('click', function() {
            //     $('#totalFootfallModal').modal('hide');
            //     document.querySelector('#totalFootfallForm').submit();
            // });


  function enableSlotInput(inputId, button) {
    const input = document.getElementById(inputId);
    if (input.disabled) {
        input.disabled = false;
        button.innerText = "Lock";
        button.classList.remove("btn-outline-primary");
        button.classList.add("btn-outline-danger");
    } else {
        input.disabled = true;
        button.innerText = "Edit";
        button.classList.remove("btn-outline-danger");
        button.classList.add("btn-outline-primary");
    }

    updateTotalFootfall(); // Calculate initial total
}

function updateTotalFootfall() {
    let total = 0; // Use a number, not string
    const inputs = document.querySelectorAll(".slot-input");

    inputs.forEach(input => {
        const val = parseInt(input.value);
        if (!isNaN(val)) {
            total += val;
        }
    });

    document.getElementById("totalFootfallCount").value = total;
}




document.getElementById('verifyTotalFootfallButton').addEventListener('click', function (e) {
    // Prevent accidental default behavior just in case
    e.preventDefault();

    if (confirm("Are you sure you want to verify and update total footfall?")) {
        const form = document.querySelector('#totalFootfallForm');
        const slotInputs = document.querySelectorAll('.slot-input');

        // Clean previously added hidden inputs
        document.querySelectorAll('.slot-hidden-input').forEach(e => e.remove());

        // Append all visible inputs
        slotInputs.forEach((input, index) => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = `slot_values[${index + 1}]`;
            hiddenInput.value = input.value;
            hiddenInput.classList.add('slot-hidden-input');
            form.appendChild(hiddenInput);
        });

        // Now manually submit the form
        $('#totalFootfallModal').modal('hide');
        form.submit();
    }
});








            </script>
























































            <?php 
                $queryx = "SELECT verified_by FROM footfall WHERE date = '$current_date' AND store_id='$current_store_id'";

                // echo 
                $resultx = mysqli_query($conn, $queryx);
            
                // Initialize an array to store employee codes
                $employeeCodes = [];

            
                // Loop through the result set
                while ($row = mysqli_fetch_assoc($resultx)) {
                    $verified_byx = $row['verified_by'];
            
                    // Skip empty or null employee codes
                    if (!empty($verified_byx) && !in_array($verified_byx, $employeeCodes)) {
                        $employeeCodes[] = $verified_byx; // Add the employee code to the array
                    }

                }

                // print_r($employeeCodes);


                if (isset($existing_data[14])){
                    // echo count($existing_data);
                    
                    ?>

            <div class="container">

                <hr>
                <div class="row align-items-center">
                    <div class="col-md-4">


                        <label class="font-weight-bold">Checked By</label>
                    </div>



                    <div class="col-md-4">
                        <input type="text" class="form-control" value="<?= $total_footfall_count ?>" readonly>
                    </div>

                    <div class="col-md-4">
                        <?php if(count($existing_data) == 14){?>
                        <button type="button" class="btn  btn-block"  style="background-color: #CD5D67; color:#fff;"  onclick="finalcheckmodal();">
                            Check (S15)
                        </button>
                        <?php }
                    elseif(count($existing_data) >= 15){
?>
                         <button type="button" class="btn btn-secondary btn-block">
            Verified By <?php echo $verified_by[15]; ?> (S15)
        </button>

                        <?php
                    }
                    ?>
                    </div>












                </div>
                </div>
                <?php } ?>

            <!-- </div> -->





            <!-- Total Footfall Modal -->
            <div class="modal fade" id="finalcheckmodal" tabindex="-1" role="dialog"
                aria-labelledby="finalcheckmodalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="totalFootfallModalLabel">Total Footfall Verification</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="finalcheckmodalForm" method="POST" action="../controllers/footfall_check.php" autocomplete="off">
                                <input type="hidden" name="store_id" value="<?= $current_store_id ?>">
                                <input type="hidden" name="slot" value="15">
                                <div class="form-group">
                                    <label for="totalFootfallEmployeeCode">Checked By</label>
                                    <input type="password" class="form-control" id="finalcheckEmployeeCode"
                                        name="verified_by" required>
                                    <span id="finalcheckmodalFeedback" class="text-danger"></span>
                                </div>
                                <div class="form-group">
                                    <label for="totalFootfallCount">Total Footfall Count</label>
                                    <input type="number" class="form-control" id="totalFootfallCount"
                                        name="total_footfall_count" value="<?= $total_footfall_count ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <button type="button" class="btn btn-block btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn  btn-block"  style="background-color: #CD5D67; color:#fff;" id="finalcheckmodalButton"
                                        disabled>Verify</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



            <script>
            function finalcheckmodal() {



                $('#finalcheckmodal').modal('show');
            }

            // function verifyfinalcheckEmployeeCode(empCode) {





            //     check_employee_code(empCode, function (error, data) {
            //         if (error || data == 0) {
            //             $('#finalcheckmodalFeedback').text('Invalid employee code.').removeClass('text-success').addClass('text-danger');
            //             $('#finalcheckmodalButton').prop('disabled', true);
            //         } else {
            //             $('#finalcheckmodalFeedback').text('Valid employee code.').removeClass('text-danger').addClass('text-success');
            //             $('#finalcheckmodalButton').prop('disabled', false);
            //         }
            //     });
            // }

            function verifyfinalcheckEmployeeCode(empCode) {
                const existingEmployeeCodes = <?= json_encode($employeeCodes); ?>;
                console.log(existingEmployeeCodes);


                // Check if the empCode is in the existingEmployeeCodes array
                if (existingEmployeeCodes.includes(empCode)) {
                    $('#finalcheckmodalFeedback').text('This employee code is already in use.').removeClass(
                        'text-success').addClass('text-danger');
                    $('#finalcheckmodalButton').prop('disabled', true);
                    return; // Exit the function
                }

                // Perform the usual AJAX check
                check_employee_code(empCode,'verify', function(error, data) {
                    if (error || data == 0) {
                        $('#finalcheckmodalFeedback').text('Invalid employee code.').removeClass(
                                'text-success')
                            .addClass('text-danger');
                        $('#finalcheckmodalButton').prop('disabled', true);
                    } else {
                        $('#finalcheckmodalFeedback').text('Valid employee code.').removeClass(
                                'text-danger')
                            .addClass('text-success');
                        $('#finalcheckmodalButton').prop('disabled', false);
                    }
                });
            }

            $('#finalcheckEmployeeCode').on('input', function() {
                verifyfinalcheckEmployeeCode(this.value);
            });

            $('#finalcheckmodalButton').on('click', function() {
                $('#finalcheckmodal').modal('hide');
                document.querySelector('#finalcheckmodalForm').submit();
            });
            </script>

























            <!-- Employee Code Modal -->
            <div class="modal fade" id="employeeCodeModal" tabindex="-1" role="dialog"
                aria-labelledby="employeeCodeModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="employeeCodeModalLabel">Employee Verification</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="employeeCodeForm" autocomplete="off">
                                <div class="form-group">
                                    <label for="employeeCodeInput">Verified By</label>
                                    <input type="password" class="form-control" id="employeeCodeInput" name="employee_code"
                                        required>
                                    <span id="employeeCodeFeedback" class="text-danger"></span>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;"
                                id="verifyEmployeeCodeButton" disabled>Verify</button>
                        </div>
                    </div>
                </div>
            </div>

            <script>
            let currentSlot = null;

            // function openEmployeeCodeModal(slot) {
            //     currentSlot = slot;
            //     $('#employeeCodeModal').modal('show');
            // }

            function openEmployeeCodeModal(slot) {
                // Get the value of the input field for the specified slot
                const inputField = document.querySelector(`#slot${slot}`);
                const inputValue = inputField ? inputField.value : '';

                // Check if the input field is blank
                if (!inputValue) {
                    alert('Please enter customer count before proceeding.');
                    return; // Prevent the modal from opening
                }

                // If value is present, open the modal
                currentSlot = slot;
                $('#employeeCodeModal').modal('show');
            }


            function verifyEmployeeCode(empCode) {

                check_employee_code(empCode,'insert', function(error, data) {
                    if (error || data == 0) {
                        console.log("no" + data);
                        $('#employeeCodeFeedback').text('Invalid employee code.').removeClass(
                                'text-success')
                            .addClass('text-danger');
                        $('#verifyEmployeeCodeButton').prop('disabled', true);

                    } else {
                        console.log("yes" + data);
                        $('#employeeCodeFeedback').text('Valid employee code.').removeClass('text-danger')
                            .addClass(
                                'text-success');
                        $('#verifyEmployeeCodeButton').prop('disabled', false);
                        $('.verified_emp_code').val(empCode);
                    }
                });
            }

            $('#employeeCodeInput').on('input', function() {
                verifyEmployeeCode(this.value);
            });

            $('#verifyEmployeeCodeButton').on('click', function() {
                $('#employeeCodeModal').modal('hide');
                if (currentSlot) {
                    document.querySelector(`#slotForm${currentSlot}`).submit();
                }
            });

            function check_employee_code(empCode,type_of_submit, callback) {
                $.ajax({
                    type: "GET",
                    // url: "../controllers/ajax/ajax_validate_emp_code.php", 
                        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
                    data: {
                        employee_code: empCode,type: type_of_submit
                    },
                    cache: false,
                    success: function(data) {
                        callback(null, data);
                    },
                    error: function(xhr, status, error) {
                        callback(error);
                    }
                });
            }
            </script>



        </div>



        

        <div class="tab-pane container-fluid fade" id="menu2">
                <br>

                <?php

// Get current date or selected date
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Query to fetch data for store_id 2 and the selected date
$query = "SELECT * FROM footfall WHERE store_id = '$current_store_id' AND date = '$selected_date' ORDER BY slot ASC";
// echo $query;
$result = mysqli_query($conn, $query);

// Fetch data into an array
$data = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}
?>





<div class="container-fluid">

    <!-- Date Picker -->
    <div class="form-group row">
        <label for="datePicker" class="col-md-2 col-form-label font-weight-bold">Select Date:</label>
        <div class="col-md-10">
            <input type="date" id="datePicker" class="form-control" value="<?php echo $selected_date; ?>">
        </div>
    </div>

    <!-- Data Table -->
    <table class="table table-bordered table-sm table-striped">
        <thead>
            <tr>
                <th>Slot</th>
                <th>Customer Count</th>
                <th>Verified By</th>
                <th>Verified Date Time</th>
            </tr>
        </thead>
        <tbody id="footfall_table_body"></tbody>
    </table>
</div>



<script>

      // Restrict future dates
      document.addEventListener("DOMContentLoaded", function () {
        const datePicker = document.getElementById("datePicker");
        const today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
        datePicker.setAttribute("max", today); // Set the max attribute to today's date
    });

    
    $(document).ready(function () {
        // Function to fetch data for the current date
        function fetchTableData(date) {
            $.ajax({
                url: '../controllers/footfall_table_view_data.php',
                type: 'POST',
                data: { selected_date: date },
                success: function (response) {
                    $('#footfall_table_body').html(response);
                    console.log(response);
                },
                error: function () {
                    $('#footfall_table_body').html('<tr><td colspan="4" class="text-center">Error fetching data.</td></tr>');
                }
            });
        }

        // Load data for the current date on page load
        const currentDate = $('#datePicker').val();
        fetchTableData(currentDate);

        // Load data when a new date is selected
        $('#datePicker').on('change', function () {
            const selectedDate = $(this).val();
            fetchTableData(selectedDate);
        });
    });
</script>

        </div>




















































<!-- end of tab content -->
            </div>
            </div>
        </main>

        <?php 
        
        if (isset($conn)) {
    mysqli_close($conn);
}

        include '../includes/footer.php'; 
        
        
        
        ?>


    </body>

    </html>