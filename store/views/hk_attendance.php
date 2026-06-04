<?php
ob_start();
include '../includes/check.php';

$serverHour = date('H'); // Get current hour in 24-hour format
$after5PM = ($serverHour >= 17); // 17 means 5 PM

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - HK & SG Attendance</title>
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


           .select2-container .select2-selection--single {
            height: 38px !important;
            line-height: 38px !important;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">HK & SG Attendance</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New HK & SG Attendance</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Pending </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Delivered (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu4">Verified </a>
            </li>
        </ul>


        <div class="tab-content">











            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->





            <div class="tab-pane container-fluid active" id="home">
                <br>
                <div class="form-container">




                    <form method="POST" action="../controllers/hk_attendance_add.php" id="hk_attendance_form"
                        autocomplete="off">

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="hkDate">Date</label>
                                <!-- <input type="date" class="form-control" id="hkDate" name="hkDate"> -->
                                <div class="input-group date" id="hkDate" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" data-target="#hkDate"
                                        id="hkDate" name="hkDate" required />
                                    <div class="input-group-append" data-target="#hkDate" data-toggle="datetimepicker">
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
                                        $('#hkDate').datetimepicker({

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
                                            minDate: minDate // Restrict to today or earlier dates
                                        });

                                        // Add event listener for date changes
                                        $('#hkDate').on('change.datetimepicker', function (e) {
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
                   <span>Are Housekeeping or Security Guard present today?</span>
    
    <div class="form-check">
        <label class="form-check-label">
            <input type="radio" class="form-check-input" value="No" onchange="is_security_present_or_not(this.value);" name="is_security_present_or_not_for_hk" checked>No
        </label>
    </div>

    <div class="form-check">
        <label class="form-check-label">
            <input type="radio" class="form-check-input" value="Yes" onchange="is_security_present_or_not(this.value);" name="is_security_present_or_not_for_hk" >Yes
        </label>
    </div>


</div>
<script>
    function is_security_present_or_not(val){
        console.log(val);
        // alert(val);
        if(val==="No") {
            $('.security_present_today_or_not_check').attr("disabled",true);
        } else {
            $('.security_present_today_or_not_check').attr("disabled",false);
        }
    }
</script>
</div>


<div class="form-group row">
<div class="col-md-6">
                                <label for="dutyInTime">Duty In Time</label>
                                <!-- <input type="time" class="form-control" id="dutyInTime" name="dutyInTime"> -->
                                <div class="input-group time" id="dutyInTime" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" name="dutyInTime"
                                        id="dutyInTime_input" data-target="#dutyInTime" required />
                                    <div class="input-group-append" data-target="#dutyInTime"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                    </div>
                                </div>

                                <script>



                                    $(function () {
                                        const now = new Date();
                                        const formattedTime = moment(now).format('HH:mm'); // Format time as 24-hour format

                                        $('#dutyInTime').datetimepicker({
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
                                        $('#dutyInTime').find('input').val(formattedTime);
                                    });


                                </script>
                            </div>
                            <div class="col-md-6">
                                <label for="houseKeeperName">HouseKeeper/Security Name</label>
                                <input type="text" class="form-control security_present_today_or_not_check" id="houseKeeperName" name="houseKeeperName"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" title="Only letters and spaces are allowed" required>
                            </div>

                        </div>



                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="agencyName">Aadhar NO</label>
                                <input type="text" class="form-control security_present_today_or_not_check" id="adharNo" name="adharNo" maxlength="12"
                                    placeholder="Enter 12-digit Aadhar No." required>
                                <span id="errorText" style="color: red; display: none;">Invalid Aadhar Number</span>
                            </div>


                            <script>

                                document.getElementById("adharNo").addEventListener("input", function () {
                                    let aadharField = this;
                                    let aadharValue = aadharField.value;
                                    let errorText = document.getElementById("errorText");

                                    // Remove non-numeric characters (if typed by mistake)
                                    aadharField.value = aadharValue.replace(/\D/g, '');

                                    // Validate Aadhar Number (12 digits only)
                                    if (aadharField.value.length === 12 && /^\d{12}$/.test(aadharField.value)) {
                                        aadharField.classList.remove("error");
                                        errorText.style.display = "none";
                                    } else {
                                        aadharField.classList.add("error");
                                        errorText.style.display = "inline";
                                    }
                                });

                                // Prevent form submission if Aadhar is incorrect
                                document.getElementById("hk_attendance_add").addEventListener("submit", function (event) {
                                    let aadharField = document.getElementById("adharNo");
                                    if (aadharField.value.length !== 12 || !/^\d{12}$/.test(aadharField.value)) {
                                        alert("Invalid Aadhar Number! Please enter a valid 12-digit number.");
                                        event.preventDefault(); // Prevent form submission
                                    }
                                });


                            </script>

                            <div class="col-md-6">
                                <label for="valuable">Designation</label>
                                <select class="form-control security_present_today_or_not_check" id="designation" name="designation" required>
                                    <option value="">Select</option>
                                    <option value="House Keeping">House Keeping</option>
                                    <option value="Security Guard">Security Guard</option>
                                </select>
                            </div>
                        </div>



                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="agencyName">Agency Name</label>
                                <!-- <input type="text" class="form-control security_present_today_or_not_check" id="agencyName" name="agencyName"  oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" required> -->
                          
                          
                           <select class="form-control security_present_today_or_not_check" id="agencyName" name="agencyName" required>
                                    <option value="">Select Agency</option>
                                    <option value="Zipcon">Zipcon</option>
                                    <option value="Active">Active</option>
                                    <option value="Super Security Service">Super Security Service</option>
                                    <option value="Mejistik Security">Mejistik Security</option>
                                    <option value="Nirmala Associat">Nirmala Associat</option>
                                    <option value="Franknight ( GST)">Franknight ( GST)</option>
                                    <option value="Bharat Security">Bharat Security</option>
                                    <option value="All clean services">All clean services</option>
                                    <option value="M.V.D MANPOWER SERVICES">M.V.D MANPOWER SERVICES</option>
                                    <option value="Nityan Security Pvt Ltd">Nityan Security Pvt Ltd</option>
                                    <option value="Royal Raj Security( GST)">Royal Raj Security( GST)</option>
                                    <option value="Shree vinayak security solution">Shree vinayak security solution </option>
                                    <option value="VISHESH SECURITY SERVICES,ADIPUR">VISHESH SECURITY SERVICES,ADIPUR</option>
                                    <option value="KNIGHT RANGER SECURITY SERVICES PVT LTD">KNIGHT RANGER SECURITY SERVICES PVT LTD</option>
                                    <option value="Z-Plus Eterprises">Z-Plus Eterprises</option>
                                    <option value="Allambic Protect Solution ( GST)">Allambic Protect Solution ( GST)</option>
                                    <option value="S&IB">S&IB</option>
                                    <option value="WORI security">WORI security</option>
                                    <option value="Sai Sarda Manaement Service ( GST)">Sai Sarda Manaement Service (
                                        GST)</option>
                                    <option value="Rudrakesh Security service">Rudrakesh Security service</option>
                                    <option value="JVD Solution">JVD Solution</option>
                                    <option value="Sairam Security Services">Sairam Security Services</option>
                                    <option value="Task Force Solution ( GST)">Task Force Solution ( GST)</option>
                                    <option value="Martinet ( GST)">Martinet ( GST)</option>
                                    <option value="VISUAL LLP ( GST)">VISUAL LLP ( GST)</option>
                                    <option value="Friends Facility Service">Friends Facility Service</option>
                                    <option value="Drove Security Solution Pvt. Ltd.">Drove Security Solution Pvt. Ltd.
                                    </option>
                                    <option value="SAFE SECURITY P SERVICE">SAFE SECURITY P SERVICE</option>
                                    <option value="NEO SECURITY SERVICE">NEO SECURITY SERVICE</option>
                                    <option value="Aditya Security Service (Bihar)">Aditya Security Service (Bihar)
                                    </option>
                                    <option value="IMPRESSIONS">IMPRESSIONS</option>
                                    <option value="ROYAL SECURITY SERVICE">ROYAL SECURITY SERVICE</option>
                                    <option value="HARI KRISHANA GROUP HOUSEKEEPING">HARI KRISHANA GROUP HOUSEKEEPING
                                    </option>
                                    <option value="CARELINE SERVICES PVT">CARELINE SERVICES PVT</option>
                                    <option value="A 2 Z  SECURITY SERVICES">A 2 Z SECURITY SERVICES</option>
                                    <option value="P S G SECURITY SERVICES">P S G SECURITY SERVICES</option>
                                    <option value="Galaxy Security And Services">Galaxy Security And Services</option>
                                    <option value="BLUETIGER SECURITY GUARDS SERVICES PVT.LTD. ( GST)">BLUETIGER
                                        SECURITY GUARDS SERVICES PVT.LTD. ( GST)</option>
                                    <option value="TAMANNA GUARDS AGENCY PVT.LTD ( GST)">TAMANNA GUARDS AGENCY PVT.LTD (
                                        GST)</option>
                                    <option value="LEGENDIGINITY FACILITY">LEGENDIGINITY FACILITY</option>
                                    <option value="DDIS FORCE SECURITY AND HOUSEKEEPIN SERVICES PVT. LTD.( GST)">DDIS
                                        FORCE SECURITY AND HOUSEKEEPIN SERVICES PVT. LTD.( GST)</option>
                                    <option value="CPS SECURITY SERVICE AND HOUSEKEEPING SERVICE PVT.LTD">CPS SECURITY
                                        SERVICE AND HOUSEKEEPING SERVICE PVT.LTD</option>
                                    <option value="ANGEL SKY SECURITY AND HOUSEKEEPING SERVICE PVT.LTD">ANGEL SKY
                                        SECURITY AND HOUSEKEEPING SERVICE PVT.LTD</option>
                                    <option value="STAY SAFE SECURITY SERVICE">STAY SAFE SECURITY SERVICE</option>
                                    <option value="Inovison">Inovison</option>
                                    <option value="Aamaam Hospitality and Support Services">Aamaam Hospitality and
                                        Support Services</option>
                                    <option value="Aalayam Security Service">Aalayam Security Service</option>
                                    <option value="Max Detective and Guarding services (P) limited">Max Detective and
                                        Guarding services (P) limited</option>
                                    <option value="Vprotect">Vprotect</option>
                                    <option value="Ravenback">Ravenback</option>
                                    <option value="Exmen">Exmen</option>
                                    <option value="S&G Security Force">S&G Security Force</option>
                                    <option value="Sectron Services">Sectron Services</option>
                                    <option value="Fortune Security Force">Fortune Security Force</option>
                                    <option value="Matrix">Matrix</option>
                                    <option value="Defensivemen">Defensivemen</option>
                                    <option value="Robo Security">Robo Security</option>
                                    <option value="Clean N Care">Clean N Care</option>
                                    <option value="Smriti Services">Smriti Services</option>
                                    <option value="HOME Facility">HOME Facility</option>
                                    <option value="bidhi Facility Service">bidhi Facility Service</option>
                                </select>
                          
                          
                            </div>


                            <div class="col-md-6">
                                <label for="valuable">Valuable</label>
                                <input type="text" class="form-control security_present_today_or_not_check" id="valuable" name="valuable" required>
                            </div>
                        </div>




                        <div class="form-group row">
                            
                            <div class="col-md-6">
                                <label for="empcode1">Employee Code</label>
                                <input type="password" class="form-control " id="empcode1" name="empcode1"
                                    oninput="disableMainForm(this.value);" required>
                                <span id="add_form_feedback"></span>

                                <script>

                                    function disableMainForm(empCode) {
                                        console.log(empCode);
                                        const feedbackElement = document.getElementById('add_form_feedback');
                                        const submitButton = document.getElementById('hk_attendance_add');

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
                            </div>
                        </div>

                        <button class="btn btn-block" style="background-color: #CD5D67; color:#fff;" type="submit"
                            id="hk_attendance_add">Submit</button>
                    </form>
                </div>
            </div>


<script>
$(document).ready(function() {
    // Make readonly
    $('#dutyInTime_input').attr('readonly', true);
    is_security_present_or_not("No");


      $('#agencyName').select2({
                        placeholder: "Select Agency",
                        allowClear: true,
                        width: '100%'
                    });
});
</script>

























































































































            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////PENDING-DATA//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






            <div class="tab-pane container-fluid fade" id="menu2">
                <br>


                <?php
                $sql = "SELECT * FROM housekeeping_records WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Entry Date</th>
                            <th>HouseKeeper/Security Name</th>
                            <th>Aadhar NO</th>
                            <th>Designation</th>
                            <th>Agency Name</th>
                            <th>Valuable</th>
                            <th>Duty In Time</th>
                            <th>Created By(S1)</th>
                            <th>Created On(S1)</th>
                            <th>Are Housekeeping or Security Guard present today?</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $c = 0;
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $c++;
                                $hk_attendance_id = $row["id"];
                                $is_security_present_or_not_for_hk=$row['is_security_present_or_not_for_hk'];
                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['hk_date'])) . "</td>";
                                echo "<td>" . $row['housekeeper_name'] . "</td>";
                                echo "<td>" . $row['aadhar_no'] . "</td>";
                                echo "<td>" . $row['designation'] . "</td>";
                                echo "<td>" . $row['agency_name'] . "</td>";
                                echo "<td>" . $row['valuable'] . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['duty_in_time'])) . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                // echo "<td>" . $row['is_security_present_or_not_for_hk'] . "</td>";
                                  echo "<td>" .$is_security_present_or_not_for_hk . "</td>";

                                if ($after5PM){
                                echo "<td><button class='btn' data-id='$hk_attendance_id'  data-check_yes_or_no='$is_security_present_or_not_for_hk' hk-attendance-inTime='" . date('H:i', strtotime($row['duty_in_time'])) . "' style='background-color: #CD5D67; color:#fff;' data-toggle='modal' data-target='#actionModal' onclick='setRecordId(this);'>Attendance</button></td>";
                                }else{
                                    echo '<td> <span  style="color:#91171f;">Available after 5 PM</span></td>';
                                }
                                echo "</tr>";


                            }
                        } else {
                            echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>






            <!-- Modal -->
            <div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form id="actionForm" action="../controllers/hk_attendance_delivery_update.php" method="POST"
                            autocomplete="off">
                            <div class="modal-header">
                                <h4 class="modal-title" id="actionModalLabel">Update OUT TIME Status</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group row">
                                    <label for="outTime" class="col-md-4">IN Time</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="inTimeShow" name="inTimeShow"
                                            readonly>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="outTime" class="col-md-4">OUT Time</label>

                                    <div class="col-md-8">
                                        <div class="input-group date" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input"
                                                data-target="#outTime" id="outTime" name="outTime" required />
                                            <div class="input-group-append" data-target="#outTime"
                                                data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label for="empCode" class="col-md-4">Employee Code</label>
                                    <div class="col-md-8"><input type="password" id="empCode"
                                            oninput="disableDeliveryForm(this.value);" name="emp_code"
                                            class="form-control" placeholder="Enter Employee Code" autocomplete="off"
                                            required>
                                        <span id="del_form_feedback"></span>
                                    </div>
                                </div>



                                <input type="hidden" id="recordId" name="record_id">
                                <input type="hidden" id="is_security_present_or_not_for_hk_for_exit_time" name="is_security_present_or_not_for_hk_for_exit_time">
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn " style="background-color: #CD5D67; color:#fff;"
                                    id="submitDeliveryBtn" disabled>Submit</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <script>


                $(function () {
                    $('#outTime').datetimepicker({
                        format: 'HH:mm', // 24-hour format
                        stepping: 1, // Increment by 1 minute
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

                    // Automatically set the current time in the outTime field
                    $('#outTime').datetimepicker('date', moment());

                });

                // Function to dynamically set minTime when the modal is opened
                function setRecordId(button) {
                    const recordId = button.getAttribute("data-id"); // Get the record ID
                    document.getElementById("recordId").value = recordId;


                        const check_yes_or_no = button.getAttribute('data-check_yes_or_no');
    document.getElementById("is_security_present_or_not_for_hk_for_exit_time").value = check_yes_or_no;

    
                    // Get the attendance inTime value
                    const hk_attendanceInTime = button.getAttribute('hk-attendance-inTime');
                    document.getElementById("inTimeShow").value = hk_attendanceInTime;

                    // Ensure that the inTime format is valid
                    if (hk_attendanceInTime) {
                        let inTimeMoment = moment(hk_attendanceInTime, 'HH:mm');

                        // Set minTime for outTime dynamically
                        $('#outTime').datetimepicker('minDate', inTimeMoment);

                        // Fetch and set the current time as default in outTime
                        let currentMoment = moment();
                        $('#outTime').datetimepicker('date', currentMoment);

                        // Ensure outTime is after inTime
                        if (currentMoment.isBefore(inTimeMoment)) {
                            $('#outTime').datetimepicker('date', inTimeMoment.add(1, 'minutes')); // Set it 1 min after inTime
                            alert("Exit time must be greater than entry time.");
                        }
                    } else {
                        // If no inTime is found, set outTime to current time
                        $('#outTime').datetimepicker('date', moment());
                    }
                }




                function disableDeliveryForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('del_form_feedback');
                    const submitButton = document.getElementById('submitDeliveryBtn');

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






























































































































            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////Delivered But NoT VERIFIED////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->








            <div class="tab-pane container-fluid fade" id="menu3">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>

                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <?php
                $sql = "SELECT * FROM housekeeping_records WHERE `store_id`='$current_store_id' AND `status`='2' ORDER BY id DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Entry Date</th>
                            <th>HouseKeeper/Security Name</th>
                            <th>Aadhar NO</th>
                            <th>Designation</th>
                            <th>Agency Name</th>
                            <th>Valuable</th>
                            <th>Duty InTime</th>
                            <th>Duty OutTime</th>
                            <th>Working Hours</th>
                            <th>S1</th>
                            <th>S2</th>

                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>

                            <th class="checkbox-column" style="display: none;">
                                <input type="checkbox" id="selectAllCheckbox">
                            </th>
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
                                // $delivery_status = $row['delivery_status'];
                        

                                $total_hour = calculateTotalTime($row['duty_in_time'], $row['duty_out_time']);



                                echo "<tr>";
                                echo "<td>" . $c . "</td>";
                                echo "<td>" . date('d-m-Y', strtotime($row['hk_date'])) . "</td>";
                                echo "<td>" . $row['housekeeper_name'] . "</td>";
                                echo "<td>" . $row['aadhar_no'] . "</td>";
                                echo "<td>" . $row['designation'] . "</td>";
                                echo "<td>" . $row['agency_name'] . "</td>";
                                echo "<td>" . $row['valuable'] . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['duty_in_time'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['duty_out_time'])) . "</td>";
                                echo "<td>" . $total_hour . "</td>";
                                // echo "<td>" . $row['s1'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                                // echo "<td>" . $row['s2'] . "</td>";
                                echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";
                                echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                                echo "<td>" . dateForm($row['s2_created_on']) . "</td>";
                         

                                echo "<td class='checkbox-column' style='display: none;'>
                                
                                <input type='checkbox' class='row-checkbox' value='" . $id . "'>
                                <span class='btn  edit-btn'
                            data-id='{$row['id']}'
                            data-hk_date='{$row['hk_date']}'
                            data-housekeeper_name='{$row['housekeeper_name']}'
                            data-aadhar_no='{$row['aadhar_no']}'
                            data-designation='{$row['designation']}'
                            data-agency_name='{$row['agency_name']}'
                            data-valuable='{$row['valuable']}'
                            data-duty_in_time='{$row['duty_in_time']}'
                            data-duty_out_time='{$row['duty_out_time']}'
               
                            data-toggle='modal' data-target='#editModal'>
                        <img height='15px' src='../img/pen.png'/>
                        </span>
                                
                                
                                
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>





            <!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Housekeeping Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="../controllers/edit_housekeeping_record_before_verification.php" method="POST" id="edit_aadhar_form" autocomplete="off">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Entry Date</label>
                        <div class="col-md-8">
                            <input type="date" class="form-control" name="hk_date" id="edit_hk_date" readonly >
                        </div>
                    </div>
                    <!--  -->
                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Housekeeper Name</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="housekeeper_name" id="edit_housekeeper_name">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Aadhar No</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="aadhar_no" id="edit_aadhar_no"  maxlength="12"  placeholder="Enter 12-digit Aadhar No.">
                              <span id="edit_errorText" style="color: red; display: none;">Invalid Aadhar  Number</span>
                        </div>
                    </div>

           


                    <div class="form-group row">
    <label class="col-md-4 col-form-label">Designation</label>
    <div class="col-md-8">
        <select class="form-control" name="designation" id="edit_designation">
            <option value="">Select Designation</option>
            <option value="House Keeping">House Keeping</option>
            <option value="Security Guard">Security Guard</option>
          
        </select>
    </div>
</div>




                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Agency Name</label>
                        <div class="col-md-8">
                            <!-- <input type="text" class="form-control" name="agency_name" id="edit_agency_name"> -->


                            <select class="form-control" id="edit_agency_name" name="agency_name">
                                            <option value="">Select Agency</option>
                                            <option value="Zipcon">Zipcon</option>
                                            <option value="Active">Active</option>
                                            <option value="Super Security Service">Super Security Service</option>
                                            <option value="Mejistik Security">Mejistik Security</option>
                                            <option value="Nirmala Associat">Nirmala Associat</option>
                                            <option value="Franknight ( GST)">Franknight ( GST)</option>
                                            <option value="Bharat Security">Bharat Security</option>
                                            <option value="All clean services">All clean services</option>
                                            <option value="M.V.D MANPOWER SERVICES">M.V.D MANPOWER SERVICES</option>
                                            <option value="Nityan Security Pvt Ltd">Nityan Security Pvt Ltd</option>
                                            <option value="Royal Raj Security( GST)">Royal Raj Security( GST)</option>
                                            <option value="Shree vinayak security solution">Shree vinayak security
                                                solution
                                            </option>
                                            <option value="VISHESH SECURITY SERVICES,ADIPUR">VISHESH SECURITY
                                                SERVICES,ADIPUR
                                            </option>
                                            <option value="KNIGHT RANGER SECURITY SERVICES PVT LTD">KNIGHT RANGER
                                                SECURITY
                                                SERVICES PVT LTD</option>
                                            <option value="Z-Plus Eterprises">Z-Plus Eterprises</option>
                                            <option value="Allambic Protect Solution ( GST)">Allambic Protect Solution (
                                                GST)
                                            </option>
                                            <option value="S&IB">S&IB</option>
                                            <option value="WORI security">WORI security</option>
                                            <option value="Sai Sarda Manaement Service ( GST)">Sai Sarda Manaement
                                                Service (
                                                GST)</option>
                                            <option value="Rudrakesh Security service">Rudrakesh Security service
                                            </option>
                                            <option value="JVD Solution">JVD Solution</option>
                                            <option value="Sairam Security Services">Sairam Security Services</option>
                                            <option value="Task Force Solution ( GST)">Task Force Solution ( GST)
                                            </option>
                                            <option value="Martinet ( GST)">Martinet ( GST)</option>
                                            <option value="VISUAL LLP ( GST)">VISUAL LLP ( GST)</option>
                                            <option value="Friends Facility Service">Friends Facility Service</option>
                                            <option value="Drove Security Solution Pvt. Ltd.">Drove Security Solution
                                                Pvt. Ltd.
                                            </option>
                                            <option value="SAFE SECURITY P SERVICE">SAFE SECURITY P SERVICE</option>
                                            <option value="NEO SECURITY SERVICE">NEO SECURITY SERVICE</option>
                                            <option value="Aditya Security Service (Bihar)">Aditya Security Service
                                                (Bihar)
                                            </option>
                                            <option value="IMPRESSIONS">IMPRESSIONS</option>
                                            <option value="ROYAL SECURITY SERVICE">ROYAL SECURITY SERVICE</option>
                                            <option value="HARI KRISHANA GROUP HOUSEKEEPING">HARI KRISHANA GROUP
                                                HOUSEKEEPING
                                            </option>
                                            <option value="CARELINE SERVICES PVT">CARELINE SERVICES PVT</option>
                                            <option value="A 2 Z  SECURITY SERVICES">A 2 Z SECURITY SERVICES</option>
                                            <option value="P S G SECURITY SERVICES">P S G SECURITY SERVICES</option>
                                            <option value="Galaxy Security And Services">Galaxy Security And Services
                                            </option>
                                            <option value="BLUETIGER SECURITY GUARDS SERVICES PVT.LTD. ( GST)">BLUETIGER
                                                SECURITY GUARDS SERVICES PVT.LTD. ( GST)</option>
                                            <option value="TAMANNA GUARDS AGENCY PVT.LTD ( GST)">TAMANNA GUARDS AGENCY
                                                PVT.LTD (
                                                GST)</option>
                                            <option value="LEGENDIGINITY FACILITY">LEGENDIGINITY FACILITY</option>
                                            <option
                                                value="DDIS FORCE SECURITY AND HOUSEKEEPIN SERVICES PVT. LTD.( GST)">
                                                DDIS
                                                FORCE SECURITY AND HOUSEKEEPIN SERVICES PVT. LTD.( GST)</option>
                                            <option value="CPS SECURITY SERVICE AND HOUSEKEEPING SERVICE PVT.LTD">CPS
                                                SECURITY
                                                SERVICE AND HOUSEKEEPING SERVICE PVT.LTD</option>
                                            <option value="ANGEL SKY SECURITY AND HOUSEKEEPING SERVICE PVT.LTD">ANGEL
                                                SKY
                                                SECURITY AND HOUSEKEEPING SERVICE PVT.LTD</option>
                                            <option value="STAY SAFE SECURITY SERVICE">STAY SAFE SECURITY SERVICE
                                            </option>
                                            <option value="Inovison">Inovison</option>
                                            <option value="Aamaam Hospitality and Support Services">Aamaam Hospitality
                                                and
                                                Support Services</option>
                                            <option value="Aalayam Security Service">Aalayam Security Service</option>
                                            <option value="Max Detective and Guarding services (P) limited">Max
                                                Detective and
                                                Guarding services (P) limited</option>
                                            <option value="Vprotect">Vprotect</option>
                                            <option value="Ravenback">Ravenback</option>
                                            <option value="Exmen">Exmen</option>
                                            <option value="S&G Security Force">S&G Security Force</option>
                                            <option value="Sectron Services">Sectron Services</option>
                                            <option value="Fortune Security Force">Fortune Security Force</option>
                                            <option value="Matrix">Matrix</option>
                                            <option value="Defensivemen">Defensivemen</option>
                                            <option value="Robo Security">Robo Security</option>
                                            <option value="Clean N Care">Clean N Care</option>
                                            <option value="Smriti Services">Smriti Services</option>
                                            <option value="HOME Facility">HOME Facility</option>
                                            <option value="bidhi Facility Service">bidhi Facility Service</option>
                                        </select>


                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Valuable</label>
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="valuable" id="edit_valuable">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Duty In Time</label>
                        <div class="col-md-8">
                            <input type="time" class="form-control" name="duty_in_time" id="edit_duty_in_time">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Duty Out Time</label>
                        <div class="col-md-8">
                            <input type="time" class="form-control" name="duty_out_time" id="edit_duty_out_time">
                        </div>
                    </div>

                  


                    <div class="form-group row">
                        <label class="col-md-4 col-form-label">Edited By</label>
                        <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">
                          -->
                          <div class="col-md-8">
                          <input type="password" id="edited_by" oninput="disableEditBeforeVerificationForm(this.value);" name="edited_by" class="form-control" placeholder="Enter Employee Code" autocomplete="off" required>
                          <span id="edit_form_feedback_verificaton"></span>
                          </div>
                    </div>





                    <button type="submit" id="disableEditBeforeVerificationBtn"  class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Proceed</button>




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
            document.getElementById("edit_hk_date").value = this.dataset.hk_date;
            document.getElementById("edit_housekeeper_name").value = this.dataset.housekeeper_name;
            document.getElementById("edit_aadhar_no").value = this.dataset.aadhar_no;
            document.getElementById("edit_agency_name").value = this.dataset.agency_name;
            document.getElementById("edit_valuable").value = this.dataset.valuable;
            document.getElementById("edit_duty_in_time").value = this.dataset.duty_in_time;
            document.getElementById("edit_duty_out_time").value = this.dataset.duty_out_time;
            // document.getElementById("edit_total_working_hrs").value = this.dataset.total_working_hrs;

            // ✅ Populate Select Dropdown for Designation
            var designationSelect = document.getElementById("edit_designation");
            var selectedDesignation = this.dataset.designation.trim(); // Ensure it's a clean string

            console.log("Selected Designation: ", selectedDesignation); // Debugging


  $('#edit_agency_name').select2({
                                width: '100%',
                                allowClear: true,
                                placeholder: "Select Agency"
                            });


            // Loop through options and set selected
            for (var i = 0; i < designationSelect.options.length; i++) {
                console.log("Checking option: ", designationSelect.options[i].value); // Debugging

                if (designationSelect.options[i].value.trim() === selectedDesignation) {
                    designationSelect.options[i].selected = true;
                    console.log("Match found, selecting: ", designationSelect.options[i].value); // Debugging
                    break;
                }
            }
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
                                <label for="inoutLabele" class="col-md-4 col-form-label">Final Checking Done By</label>
                                <div class="col-md-7">
                                    <input type="password" id="inputText" class="form-control" placeholder="Employee Code"
                                        oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>
                            </div>


                            <hr>



                            <!-- <h5>Selected Rows:</h5> -->
                            <table class="table table-sm" id="selectedRowsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>HouseKeeper</th>
                                        <th>Aadhar NO</th>
                                        <th>Designation</th>
                                        <th>Agency Name</th>
                                        <th>Valuable</th>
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
                            a: row.cells[2].innerText,
                            b: row.cells[3].innerText,
                            c: row.cells[4].innerText,
                            d: row.cells[5].innerText,
                            e: row.cells[6].innerText,
                            s1: row.cells[10].innerText,
                            s2: row.cells[11].innerText,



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
                          <td>${row.e}</td>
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

                document.getElementById("proceedButton").addEventListener("click", function () {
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
                    form.action = "../controllers/check_verify_data_for_hk_attendance.php";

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


                document.addEventListener("DOMContentLoaded", function () {
                    const aadharField = document.getElementById("edit_aadhar_no");
                    const errorText = document.getElementById("edit_errorText");
                    const submitButton = document.getElementById("disableEditBeforeVerificationBtn");

                    aadharField.addEventListener("input", function () {
                        const value = aadharField.value.trim();

                        if (
                            value.length === 0 ||
                            (value.length === 12 && /^\d{12}$/.test(value))
                        ) {
                            aadharField.classList.remove("error");
                            errorText.style.display = "none";
                            submitButton.disabled = false;
                        } else {
                            aadharField.classList.add("error");
                            errorText.style.display = "inline";
                            submitButton.disabled = true;
                        }
                    });

                    document.getElementById("edit_aadhar_form").addEventListener("submit", function (event) {
                        const value = aadharField.value.trim();

                        if (
                            !(value.length === 0 ||
                                (value.length === 12 && /^\d{12}$/.test(value)))
                        ) {
                            alert("Invalid Aadhar Number! Please enter a valid 12-digit number or leave it blank.");
                            event.preventDefault();
                        }
                    });
                });










//                 document.addEventListener("DOMContentLoaded", function () {
//     const aadharField = document.getElementById("edit_aadhar_no");
//     const errorText = document.getElementById("edit_errorText");
//     const submitButton = document.getElementById("disableEditBeforeVerificationBtn");
//     const form = document.getElementById("edit_aadhar_form");

//     function validateAadhar(value) {
//         return value === "" || (/^\d{12}$/.test(value));
//     }

//     // Live validation while typing
//     aadharField.addEventListener("input", function () {
//         const value = aadharField.value.trim();

//         if (validateAadhar(value)) {
//             aadharField.classList.remove("error");
//             errorText.style.display = "none";
//             submitButton.disabled = false;
//         } else {
//             aadharField.classList.add("error");
//             errorText.style.display = "inline";
//             submitButton.disabled = true;
//         }
//     });

//     // Final check on form submit
//     form.addEventListener("submit", function (event) {
//         const value = aadharField.value.trim();

//         if (!validateAadhar(value)) {
//             event.preventDefault();
//             alert("Invalid Aadhar Number! Please enter a valid 12-digit number or leave it blank.");
//         }
//     });
// });

            </script>





















































































































































































            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////DELIVERED AND VERIFIED DATa//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






            <div class="tab-pane container-fluid fade" id="menu4">
                <br>
<div class="form-group row">
                    <div class="col-md-1"></div>
                    <label for="datePicker" class="col-md-2 col-form-label">Select Date </label>
                    <div class="col-md-6">
                        <!-- <input type="date" id="datePicker" class="form-control" value="<?php echo $selected_date; ?>"> -->



                        <div class="input-group date" id="hkSearchDate" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#hkSearchDate"
                                id="hkSearchDate" name="hkSearchDate" required />
                            <div class="input-group-append" data-target="#hkSearchDate" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <script>
                            $(function () {
                                const today = new Date();
                                today.setHours(0, 0, 0, 0); // Normalize to midnight

                                const formattedToday = moment(today).format('YYYY-MM-DD');

                                const globalMin = new Date("2025-03-01");

                                const allowedBackDate = new Date(today);
                                allowedBackDate.setDate(allowedBackDate.getDate() - globalMin);

                                const minDate = (allowedBackDate > globalMin)
                                    ? allowedBackDate
                                    : globalMin;

                                // Convert minDate to Moment for datetimepicker
                                const minDateMoment = moment(minDate);
                                const maxDateMoment = moment(today);

                                $('#hkSearchDate').datetimepicker({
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
                                    maxDate: maxDateMoment,
                                    minDate: minDateMoment
                                });
                            });
                        </script>


                    </div>
                </div>

               
                <table class="table table-striped table-sm" id="hk_attendance_table">
                    <thead>
                        <th>#</th>
                        <th>Entry Date</th>
                        <th>House Keeper Name</th>
                        <th>Aadhar NO</th>
                        <th>Designation</th>
                        <th>Agency Name</th>
                        <th>Valuable</th>
                        <th>Duty InTime</th>

                        <th>Duty OutTime</th>
                        <th>Working Hours</th>
                        <th>S1</th>
                        <th>S2</th>
                        <th>Varified By(S3)</th>

                        <th>Created On(S1)</th>
                    <th>Created On(S2)</th>
                    <th>Verified On(S3)</th>


                    </thead>
                    <tbody>
                        <?php

                // $sql = "SELECT * FROM housekeeping_records WHERE `store_id`='$current_store_id' AND `status`='3' ORDER BY id DESC";
                // $result = mysqli_query($conn, $sql);
             
                //         $c = 0;
                //         if (mysqli_num_rows($result) > 0) {
                //             while ($row = mysqli_fetch_assoc($result)) {
                //                 $c++;
                //                 // $key_movement_id=$row["id"];
                //                 $total_hour = calculateTotalTime($row['duty_in_time'], $row['duty_out_time']);
                //                 echo "<tr>";
                //                 echo "<td>" . $c . "</td>";
                //                 echo "<td>" . date('d-m-Y', strtotime($row['hk_date'])) . "</td>";
                //                 echo "<td>" . $row['housekeeper_name'] . "</td>";
                //                 echo "<td>" . $row['aadhar_no'] . "</td>";
                //                 echo "<td>" . $row['designation'] . "</td>";
                //                 echo "<td>" . $row['agency_name'] . "</td>";
                //                 echo "<td>" . $row['valuable'] . "</td>";
                //                 echo "<td>" . date('H:i', strtotime($row['duty_in_time'])) . "</td>";

                //                 echo "<td>" . date('H:i', strtotime($row['duty_out_time'])) . "</td>";
                //                 echo "<td>" . $total_hour . "</td>";
                //                 // echo "<td>" . $row['s1'] . "</td>";
                //                 echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s1']) . "</td>";
                //                 // echo "<td>" . $row['s2'] . "</td>";
                //                 echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s2']) . "</td>";
                //                 // echo "<td>" . $row['s3'] . "</td>";
                //                 echo "<td>" . fetch_employeename_via_employee_code($conn, $row['s3']) . "</td>";

                //                 echo "<td>" . dateForm($row['s1_created_on']) . "</td>";
                //                 echo "<td>" . dateForm($row['s2_created_on']) . "</td>";
                //                 echo "<td>" . dateForm($row['s3_created_on']) . "</td>";
                //                 echo "</tr>";
                //             }
                //         } else {
                //             echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                //         }
                        ?>
                    </tbody>
                </table>
            </div>







































































































        </div>
    </main>










    <?php include '../includes/footer.php'; ?>
</body>



































































<!-- ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////Common Functions/////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////  -->

<script>


    function check_employee_code(empCode,type_of_submit, callback) {
        $.ajax({
            type: "GET", // HTTP method
            // url: "../controllers/ajax/ajax_validate_emp_code.php",
             url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php", // URL of the server-side script
            data: { employee_code: empCode, type:type_of_submit}, // Data to send (as a key-value object)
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



    // to Use

    // check_employee_code(empCode, function (err, data) {
    //         if (err) {
    //             console.error("Error occurred:", err);

    //         } else {
    //             console.log("Employee Code Validation Result:", data);
    //         }
    //     });








    document.addEventListener("DOMContentLoaded", function () {


        const buttonform = document.getElementById('hk_attendance_add');
        buttonform.disabled = true;


        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
        submitDeliveryBtn.disabled = true;



        const proceedButton = document.getElementById('proceedButton');
        proceedButton.disabled = true;

        
        const disableEditBeforeVerificationBtn = document.getElementById('disableEditBeforeVerificationBtn');
disableEditBeforeVerificationBtn.disabled = true;

    });







    // });
</script>
<script>
    // Attach an event listener to the form's submit event
    document.getElementById("hk_attendance_form").addEventListener("submit", function (event) {
        // Show a confirmation dialog
        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

        // Prevent form submission if the user clicks "Cancel"
        if (!userConfirmed) {
            event.preventDefault(); // Stop form submission
        }
    });






    $('#hkSearchDate').on("change.datetimepicker", function (e) {
        const selectedDate = e.date ? e.date.format('DD-MM-YYYY') : '';
        if (selectedDate) {
            loadHKAttendanceTable(selectedDate);
        }
    })

    function loadHKAttendanceTable(date) {
        // alert(date);
        if ($.fn.DataTable.isDataTable('#hk_attendance_table')) {
            $('#hk_attendance_table').DataTable().destroy();
        }

        $('#hk_attendance_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '../controllers/ajax/ajax_hk_attendance_view_table.php',
                type: 'POST',
                data: {
                    selected_date: date,
                    store_id: <?php echo $current_store_id; ?>
                }
            },
            columns: [
                { title: "#" },
                { title: "Date" },
                { title: "Housekeeper" },
                { title: "Aadhar No" },
                { title: "Designation" },
                { title: "Agency Name" },
                { title: "Valuable" },
                { title: "Duty In" },
                { title: "Duty Out" },
                { title: "Total Hour" },
                { title: "S1" },
                { title: "S2" },
                { title: "S3" },
                { title: "S1 Created On" },
                { title: "S2 Created On" },
                { title: "S3 Created On" }
            ],
            pageLength: 10,
            order: [[0, 'desc']]
        });
    }


</script>

</html>