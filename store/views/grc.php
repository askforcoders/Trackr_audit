<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - GRC (Inward Register)</title>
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

        /* Remove arrows in Chrome, Safari, Edge, Opera */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Remove arrows in Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }





        /* Container to hold each table */
        .table-container {
            position: relative;
            margin-bottom: 50px;
            /* Space between tables */
        }

        /* Table wrapper: Scrollable tbody */
        .table-wrapper {
            max-height: 700px;
            /* Fixed height for the entire table container */
            height: 500px;
            /* Ensures a fixed height */
            overflow-y: auto;
            /* Enable vertical scrolling */
            overflow-x: auto;
            /* Enable horizontal scrolling */
            position: relative;
            /* background: white; */
            border: 1px solid #ddd;
            border-radius: 10px;
            /* Add rounded corners */
        }

        /* Ensure table takes full width */
        .table-wrapper table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Fixed table header */
        .table-wrapper thead {
            position: sticky;
            /* top: 0;
    background: white;
    z-index: 10; */
        }

        /* Fixed bottom scrollbar */
        .fixed-scrollbar {
            position: relative;
            width: 100%;
            height: 150px;
            /* Height of scrollbar */
            background: #f1f1f1;
            overflow-x: auto;
            overflow-y: hidden;
        }

        /* Scrollbar content that syncs with the table */
        .scrollbar-content {
            width: 200%;
            /* Adjust width based on table content */
            height: 100%;
        }

        /* Custom scrollbar styles */
        .fixed-scrollbar::-webkit-scrollbar {
            /* height: 25px; */
        }

        .fixed-scrollbar::-webkit-scrollbar-track {
            background: #ddd;
        }

        .fixed-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }

        .fixed-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }





        tfoot {
            display: table-header-group;
        }

        tfoot input {
            width: 100%;
            /* background: #868E85; */
            border: none;
            border: 1px solid #868E85;
            padding: 0px 5px;
        }

        table #example tr td {
            padding: 9px;
            font-weight: bold;
        }

        /* thead{
    background: #2A4747;
  } */

        thead tr td {
            text-align: center;
        }
    </style>
    <script>


        $(function () {
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
            const formattedToday = moment(today).format('YYYY-MM-DD');

            const minDate = new Date();
            minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


            // Initialize the datetime picker with max date as today
            $('#physicalReceivingDate').datetimepicker({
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
            $('#physicalReceivingDate').on('change.datetimepicker', function (e) {
                const selectedDate = e.date ? new Date(e.date.format('YYYY-MM-DD')) : null;

                if (selectedDate && selectedDate < today) {
                    $("#dateWarning").text(
                        "You are entering back-dated data. Be mindful that in the future you cannot enter back-dated data without admin approval."
                    );
                } else {
                    $('#dateWarning').text("");
                }
            });
        });



        document.addEventListener("DOMContentLoaded", function () {
            function syncScroll(tableId, scrollbarId) {
                const tableWrapper = document.getElementById(tableId);
                const scrollbar = document.getElementById(scrollbarId);

                scrollbar.addEventListener("scroll", function () {
                    tableWrapper.scrollLeft = this.scrollLeft;
                });

                tableWrapper.addEventListener("scroll", function () {
                    scrollbar.scrollLeft = this.scrollLeft;
                });
            }

            // Sync scroll for each table independently
            syncScroll("table1", "scrollbar1");
            syncScroll("table2", "scrollbar2");
            syncScroll("table3", "scrollbar3");
        });

    </script>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">GRC Register</h1>
        </div>











        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New GRC</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Existing data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu2">Update GRC (Unchecked)</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu3">Verified </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane container-fluid active" id="home">
                <br>


                <form id="grc_add_form" method="POST" action="../controllers/grc_add.php" autocomplete="off">

                    <!-- <form id="grc_add_form"> -->
                    <!-- Physical Receiving Date -->



                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="physicalReceivingDate">Physical Receiving Date</label>

                            <div class="input-group date" id="physicalReceivingDate" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#physicalReceivingDate" id="physicalReceivingDate"
                                    name="physicalReceivingDate" required />
                                <div class="input-group-append" data-target="#physicalReceivingDate"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                            <small class="form-text text-danger" id="dateWarning"></small>


                        </div>

                        <!-- LR No. / POD No. -->
                        <div class="col-md-6">
                            <label for="vehicle_no">Vehicle NO.</label>
                            <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" required>
                        </div>


                    </div>



                    <!-- Document No. -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="documentNo">Seal No.</label>
                            <input type="text" class="form-control" id="sealNo" name="sealNo" required>

                        </div>

                        <!-- Sender Detail -->
                        <div class="col-md-6">
                            <label for="transporterName">Transporter Name</label>
                            <input type="text" class="form-control" id="transporterName" name="transporterName"
                                required>
                        </div>


                    </div>


                    <!-- Document No. -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="documentNo">Document No.</label>
                            <input type="text" class="form-control" id="documentNo"
                                oninput="this.value = this.value.toUpperCase();disableMainForm();" name="documentNo"
                                required>
                            <small class="form-text text-muted">Format: PWLS-99-99-999999,
                                BLRS-99-99-999999,BLRS99-99-999999,
                                GHIS-99-99-999999, GT-99999-9999-A99 , PWLS24-25-054058</small>
                            <div id="documentFeedback" class=" mt-2"></div>
                        </div>

                        <!-- Sender Detail -->
                        <div class="col-md-6">
                            <label for="lrNo">LR No. / POD No.</label>
                            <input type="text" class="form-control" id="lrNo" name="lrNo" required>
                        </div>


                    </div>



                    <!-- Document No. -->


                    <!-- Total Packets Count -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="packetsCount">Total Packets Count as per Document</label>
                            <input type="number" class="form-control" id="packetsCount" name="packetsCount" required>
                        </div>

                        <!-- Total Quantity -->
                        <div class="col-md-6">
                            <label for="totalQty">Total Quantity as per Document</label>
                            <input type="number" class="form-control" id="totalQty" name="totalQty" oninput="this.value = this.value.replace(/\D/g, '')" required>
                        </div>
                    </div>




                    <div class="form-group row">
                        <div class="col-md-12">

                            <label>All the document checked by security guard?</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="security_check" id="security_yes"
                                    value="1" required>
                                <label class="form-check-label" for="security_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="security_check" id="security_no"
                                    value="0">
                                <label class="form-check-label" for="security_no">No</label>
                            </div>
                        </div>
                    </div>
                    <!-- style="display: none;" -->
                    <div id="securityDetails" style="display: none;">
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label for="security_name">Security Name</label>
                                <input type="text" class="form-control" id="security_name" name="security_name"
                                    pattern="^[A-Za-z ]+$" title="Only letters and spaces are allowed" oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')">
                            </div>

                            <div class="col-md-6">
                                <label for="aadhaar_no">Security Aadhaar No (12 digits)</label>
                                <input type="text" class="form-control" id="aadhaar_no" name="aadhaar_no" maxlength="12"
                                    pattern="\d{12}" title="Aadhaar number must be exactly 12 digits" oninput="this.value = this.value.replace(/\D/g, '')">
                            </div>
                        </div>

                    </div>




                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="employeeCode">Employee Code</label>
                            <input type="password" class="form-control" id="empCode" oninput="disableMainForm();"
                                name="s1employeeCode" required>
                            <small class="mt-2" id="empCodeWarning"></small>
                        </div>

                        <!-- Sender Detail -->
                        <div class="col-md-6">
                            <label for="senderDetail">Sender Detail (Warehouse Name/Vendor Name)</label>
                            <input type="text" class="form-control" id="senderDetail" name="senderDetail" oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')" required>
                        </div>


                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" class="btn btn-block"
                        style="background-color: #CD5D67; color:#fff;" disabled>Submit</button>
                </form>
            </div>

            <script>

                $(document).ready(function () {
                    // Listen for radio changes
                    $('input[name="security_check"]').change(function () {
                        const securityCheck = $(this).val();
// alert()
                        if (securityCheck == 1) {
                            $('#securityDetails').slideDown();
                            // Make fields required
                            $('#security_name').attr('required', true);
                            $('#aadhaar_no')
                                .attr('required', true)
                                .attr('pattern', '\\d{12}') // ✅ Add Aadhaar pattern: exactly 12 digits
                                .attr('title', 'Aadhaar number must be exactly 12 digits');

                        } else {
                            $('#securityDetails').slideUp();
                            // Remove required attribute
                            $('#security_name').removeAttr('required');
                            $('#aadhaar_no')
                                .removeAttr('required')
                                .removeAttr('pattern')
                                .removeAttr('title');
                            alert("You can't proceed without security check by the guard.");
                        }

                        // Rerun main validation
                        disableMainForm();
                    });


                    
                });

                function check_employee_code(empCode,type_of_submit, callback) {
                    $.ajax({
                        type: "GET", // HTTP method
                        url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php", // URL of the server-side script
                        
                        data: {
                            employee_code: empCode,
                            type:type_of_submit 
                        }, // Data to send (as a key-value object)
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













                function disableMainForm() {
                    $("#documentFeedback").text("").removeClass("text-success text-danger");
                    $("#submitBtn").prop("disabled", true); // Initially disable button

                    const documentNo = $("#documentNo").val();
                    const empCode = $("#empCode").val();

                    let x = 0,
                        y = 0;

                    const securityCheck = $('input[name="security_check"]:checked').val();
                    if (securityCheck ==0) {
                        $("#submitBtn").prop("disabled", true);
                        return;
                    }


                    const docRegex = /^(PWLS|BLRS|GHIS)-\d{2}-\d{2}-\d{6}$|^GT-\d{5}-\d{4}-[A-Z]\d{2}$|^PWLS\d{2}-\d{2}-\d{6}$|^GHOS\d{2}-\d{2}-\d{6}$|^BLRS\d{2}-\d{2}-\d{6}$|^SIC\d{4,5}-\d{4}GHI$|^GR\d{5,6}-\d{4}-[A-Z]\d{2}$/;



                    if (docRegex.test(documentNo)) {
                        $("#documentFeedback").text("Looks Fine!").addClass("text-success");
                        x = 1;
                    } else {
                        $("#documentFeedback").text("Enter Valid Document No.").addClass("text-danger");
                        x = 0;
                    }

                    // Employee code validation
                    const feedbackElement = document.getElementById("empCodeWarning");
                    feedbackElement.textContent = ""; // Reset warning text

                    check_employee_code(empCode,'insert', function (err, data) {
                        if (err) {
                            console.error("Error occurred:", err);
                            y = 0;
                        } else {
                            if (data.trim() === "1") {
                                feedbackElement.textContent = "Employee code exists";
                                feedbackElement.style.color = "green";
                                y = 1;
                            } else {
                                feedbackElement.textContent = "Employee code is not valid";
                                feedbackElement.style.color = "red";
                                y = 0;
                            }
                        }

                        // Re-check button state after async validation
                        if (x + y === 2 && securityCheck == 1) {
                            $("#submitBtn").prop("disabled", false);
                        } else {
                            $("#submitBtn").prop("disabled", true);
                        }
                    });
                }
            </script>













































































































































































            <div class="tab-pane container-fluid fade" id="menu1">
                <br>
                <?php



                $sql = "SELECT * FROM `grc_records` WHERE `store_id`='$current_store_id' AND `status`='1' ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                ?>
                <div class="table-container">
                    <!-- First Table -->
                    <div class="table-wrapper" id="table1">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Physical Receiving Date</th>
                                    <th>Vehicle Number</th>
                                    <th>Seal No.</th>
                                    <th>Transporter Name</th>
                                    <th>LR Number</th>
                                    <th>Sender Detail</th>
                                    <th>Document No</th>
                                    <th>Total Packets</th>
                                    <th>Total Qty</th>

                                    <th>GRC Packet Shortage</th>
                                    <th>GRC Quantity Difference</th>
                                    <!-- <th>GRC TAT</th> -->
                                    <th>Is Doc Checked By Security</th>
                                    <th>Security Name</th>
                                    <th>Security Adhaar NO</th>
                                    <th>S1(Created By)</th>
                                    <th>Created On(S1)</th>
                                    <th>GRC Details</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($result) > 0) {
                                    $c = 0;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $c++;
                                        $grc_record_id = $row['id'];


                                        $document_packets = $row['total_packets'];
                                        $document_qty = $row['total_qty_invoice'];

                                  
                                        $is_doc_checked_by_security = $row['is_doc_checked_by_security'] == 1 ? 'Yes' : 'No';

                                        $security_name = $row['security_name'];
                                        $security_adhar_no = $row['security_adhar_no'];



                                        $sqlx1 = "SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                        $res1 = mysqli_query($conn, $sqlx1);

                                        if (mysqli_num_rows($res1) > 0) {
                                            $rowx1 = mysqli_fetch_assoc($res1);
                                            $tot_packets_already_grc_done = $rowx1['tot_packets_already_grc_done'];
                                        } else {
                                            $tot_packets_already_grc_done = 0;
                                        }




                                        $sqlx2 = "SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done  FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                        $res2 = mysqli_query($conn, $sqlx2);

                                        if (mysqli_num_rows($res2) > 0) {
                                            $rowx2 = mysqli_fetch_assoc($res2);
                                            $tot_quantity_already_grc_done = $rowx2['tot_quantity_already_grc_done'];
                                        } else {
                                            $tot_quantity_already_grc_done = 0;
                                        }











                                        $modal_form_packets_max_val = $document_packets - $tot_packets_already_grc_done;
                                        $modal_form_quantity_max_val = $document_qty - $tot_quantity_already_grc_done;
          $emp_name=fetch_employeename_via_employee_code($conn, $row['s1']);

                                      
                                
                                        echo "<tr>";
                                        echo "<td>" . $c . "</td>";
                                        echo "<td>" . date('d-m-Y', strtotime($row['physical_receiving_date'])) . "</td>";
                                        echo "<td>" . $row['vehicle_no'] . "</td>";
                                        echo "<td>" . $row['seal_no'] . "</td>";
                                        echo "<td>" . $row['transporter_name'] . "</td>";
                                        echo "<td>" . $row['lr_number'] . "</td>";
                                        echo "<td>" . $row['sender_detail'] . "</td>";
                                        echo "<td>" . $row['document_no'] . "</td>";
                                        echo "<td>" . $row['total_packets'] . "</td>";
                                        echo "<td>" . $row['total_qty_invoice'] . "</td>";

                                        echo "<td>" . $row['total_packets'] - $tot_packets_already_grc_done . "</td>";
                                        echo "<td>" . $row['total_qty_invoice'] - $tot_quantity_already_grc_done . "</td>";
                                        // echo "<td>" . $row['total_qty_invoice'] . "</td>";
                                        echo "<td>" . $is_doc_checked_by_security . "</td>";
                                        echo "<td>" . $security_name . "</td>";
                                        echo "<td>" . $security_adhar_no . "</td>";
                                        echo "<td>" . $emp_name . "</td>";

                                        echo "<td>" . dateForm($row['s1_date_time']) . "</td>";
                                        echo "<td><button class='btn open-modal' style='background-color: #CD5D67; color:#fff;'  
                    data-id='" . $row['id'] . "' 
                    data-receiving-date='" . $row['physical_receiving_date'] . "' 
                    data-total-packets='" . $row['total_packets'] . "' 
                    data-total-qty='" . $row['total_qty_invoice'] . "'
                    data-modal-form-packets-max_val='" . $modal_form_packets_max_val . "' 
                    data-modal-form-quantity-max-val='" . $modal_form_quantity_max_val . "'
                    data-mod-doc-no='" . $row['document_no'] . "'
                    >GRC</button></td>";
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
            </div>


            <!-- Modal -->
            <div class="modal fade" id="grcModal" tabindex="-1" role="dialog" aria-labelledby="grcModalLabel"
                aria-hidden="true">
                <div class="modal-dialog  modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="grcModalLabel">Update GRC Details For Document No. <span
                                    id="mod_doc_no"></span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">


                            <form id="grcForm" action="../controllers/grc_record_extension_add.php" method="POST"
                                autocomplete="off">
                                <input type="hidden" id="grc_records_id" name="grc_records_id">
                                <div class="form-group row">


                                    <label for="grc_no" class="col-md-2">GRC Number</label>
                                    <div class="col-md-4"> <input type="text" class="form-control"
                                            placeholder="Example GR00102-1124-B05" id="grc_no" name="grc_no"
                                            pattern="^GR\d{5}-\d{4}-[A-Z]\d{2}$" required>
                                        <small class="text-danger">Format : GR00102-1124-B05</small>
                                    </div>



                                    <label for="grc_date" class="col-md-2">GRC Date</label>
                                    <div class="col-md-4"><input type="date" class="form-control" id="grc_date"
                                            name="grc_date" required>
                                    </div>

                                </div>


                                <div class="form-group row">

                                    <label for="total_packets_grc" class="col-md-2">Total Packets</label>
                                    <div class="col-md-4"> <input type="number" class="form-control"
                                            id="total_packets_grc" name="total_packets_grc" required>
                                    </div>


                                    <label for="total_qty_grc" class="col-md-2">Total Quantity</label>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control" id="total_qty_grc"
                                            name="total_qty_grc" required>
                                    </div>
                                </div>
                                <div class="form-group row">



                                    <label for="rt_no" class="col-md-2">RT Number</label>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="rt_no" name="rt_no"
                                            pattern="^\d{6}$" required>
                                        <small class="text-danger">Format : 123456</small>

                                        <script>
                                            document.getElementById("rt_no").addEventListener("input", function () {
                                                this.value = this.value.replace(/\D/g, '').slice(0, 6);
                                            });
                                        </script>
                                    </div>
                                    <label for="rt_date" class="col-md-2">RT Date</label>
                                    <div class="col-md-4">
                                        <!-- <input type="date" class="form-control" id="rt_date" name="rt_date" required> -->


                                        <div class="input-group time" id="rt_date" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input" name="rt_date"
                                                id="rt_date" data-target="#rt_date" required />
                                            <div class="input-group-append" data-target="#rt_date"
                                                data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>



                                        <script>
                                            $(function () {
                                                $('#rt_date').datetimepicker({
                                                    format: 'YYYY-MM-DD', // Ensures correct date format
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
                                                    minDate: moment().startOf('day') // Prevents selection of past dates
                                                });
                                            });

                                        </script>
                                    </div>

                                </div>


                                <div class="form-group row">
                                    <label for="rt_remark" class="col-md-2">RT Remark</label>
                                    <div class="col-md-4">

                                        <textarea class="form-control" id="rt_remark" name="rt_remark"></textarea>
                                    </div>
                                    <label for="employee_code" class="col-md-2">Employee Code</label>
                                    <div class="col-md-4">

                                        <input type="password" class="form-control" id="empcodes2" name="employee_code"
                                        oninput="disableUpdateModalForm(this.value);" autocomplete="new_password" required>
                                        <span id="update_form_feedback"></span>
                                    </div>
                                </div>



                                <button type="submit" id="grc_modal_button"
                                    style="background-color: #CD5D67; color:#fff;" class="btn btn-block"
                                    disabled>Submit</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>











            <script>


                function disableUpdateModalForm(empCode) {
                    console.log(empCode);
                    const feedbackElement = document.getElementById('update_form_feedback');
                    const submitButton = document.getElementById('grc_modal_button');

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







            <div class="tab-pane container-fluid fade" id="menu2">
                <br>
                <button type="button" class="btn  mb-3" id="toggleCheckboxes"
                    style="background-color: #CD5D67; color:#fff;">Check Data</button>
                <button type="button" class="btn btn-secondary mb-3" id="submitChecked"
                    style="display: none;">Proceed</button>

                <div class="table-container">
                    <!-- First Table -->
                    <div class="table-wrapper" id="table2">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Physical Receiving Date</th>
                                    <th>Vehicle Number</th>
                                    <th>Seal No.</th>
                                    <th>Transporter Name</th>
                                    <th>LR Number</th>
                                    <th>Sender Detail</th>
                                    <th>Document No</th>
                                    <th>Total Packets</th>
                                    <th>Total Qty</th>
                                    <th>GRC Packet Shortage</th>
                                    <th>GRC Quantity Difference</th>
                                    <th>S1</th>
                                    <th>GRC Number</th>
                                    <th>GRC Date</th>
                                    <th>Total Packets</th>
                                    <th>Total Qty</th>
                                    <th>GRC TAT</th>
                                    <th>RT Number</th>
                                    <th>RT Date</th>
                                    <th>RT Remark</th>
                                    <th>Returned By(S2)</th>
                                    <th>Created On (S1)</th>
                                    <th>Created On (S2)</th>
                                    <th>Is Doc Checked By Security</th>
                                    <th>Security Name</th>
                                    <th>Security Adhaar NO</th>
                                    <th class="checkbox-column" style="display: none;">
                                        <input type="checkbox" id="selectAllCheckbox">
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                // $sql = "SELECT * FROM `grc_records` WHERE `store_id`='$current_store_id' AND `status`='2' ORDER BY `id` DESC";
                                $sql = "SELECT t.*,  g.*, t.id AS grc_id, g.id AS grc_extention_id, DATEDIFF(t.physical_receiving_date, g.grc_date) AS days_difference FROM grc_records t LEFT JOIN grc_records_extention g ON t.id = g.grc_records_id WHERE g.status='2' AND t.store_id='$current_store_id' ORDER BY g.grc_records_id DESC";
                                $result = mysqli_query($conn, $sql);

                                // Check if any data was fetched
                                if (mysqli_num_rows($result) > 0) {
                                    // Output data for each row
                                    $c = 0;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $c++;


  $is_doc_checked_by_security = $row['is_doc_checked_by_security'] == 1 ? 'Yes' : 'No';

                                        $security_name = $row['security_name'];
                                        $security_adhar_no = $row['security_adhar_no'];



                                        $grc_record_id = $row['grc_id'];
                                        $grc_extention_id = $row['grc_extention_id'];

                                        $document_packets = $row['total_packets'];
                                        $document_qty = $row['total_qty_invoice'];


                                        $sqlx1 = "SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                        $res1 = mysqli_query($conn, $sqlx1);

                                        if (mysqli_num_rows($res1) > 0) {
                                            $rowx1 = mysqli_fetch_assoc($res1);
                                            $tot_packets_already_grc_done = $rowx1['tot_packets_already_grc_done'];
                                        } else {
                                            $tot_packets_already_grc_done = 0;
                                        }




                                        $sqlx2 = "SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done  FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                        $res2 = mysqli_query($conn, $sqlx2);

                                        if (mysqli_num_rows($res2) > 0) {
                                            $rowx2 = mysqli_fetch_assoc($res2);
                                            $tot_quantity_already_grc_done = $rowx2['tot_quantity_already_grc_done'];
                                        } else {
                                            $tot_quantity_already_grc_done = 0;
                                        }











                                        $modal_form_packets_max_val = $document_packets - $tot_packets_already_grc_done;
                                        $modal_form_quantity_max_val = $document_qty - $tot_quantity_already_grc_done;





                                            $sqlUsedPkt = "SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id' AND status='3'";

                                        $sqlUsedPkt_res1 = mysqli_query($conn, $sqlUsedPkt);

                                        if (mysqli_num_rows($sqlUsedPkt_res1) > 0) {
                                            $sqlUsedPkt_rowx1 = mysqli_fetch_assoc($sqlUsedPkt_res1);
                                            $tot_packets_used = $sqlUsedPkt_rowx1['tot_packets_already_grc_done'];
                                        } else {
                                            $tot_packets_used = 0;
                                        }


                                        if (is_null($tot_packets_used)) {
                                            $tot_packets_used = 0;
                                        }



                                        $sqlUsedQty = "SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id' AND status='3'";

                                        $sqlUsedQty_res1 = mysqli_query($conn, $sqlUsedQty);

                                        if (mysqli_num_rows($sqlUsedQty_res1) > 0) {
                                            $sqlUsedQty_rowx1 = mysqli_fetch_assoc($sqlUsedQty_res1);
                                            $tot_qty_used = $sqlUsedQty_rowx1['tot_quantity_already_grc_done'];
                                        } else {
                                            $tot_qty_used = 0;
                                        }

                                        // or to be more defensive:
                                        if (is_null($tot_qty_used)) {
                                            $tot_qty_used = 0;
                                        }






                                        //    echo $tot_packets_already_grc_done."-----------".$tot_quantity_already_grc_done."<br>";
                                        //    echo $document_packets."-----------".$document_qty."<br>";
                                        //    echo $modal_form_packets_max_val."-----------".$modal_form_quantity_max_val."<br>";
                                        echo "<tr>";
                                        echo "<td>" . $c . "</td>";
                                        echo "<td>" . date('d-m-Y', strtotime($row['physical_receiving_date'])) . "</td>";
                                        echo "<td>" . $row['vehicle_no'] . "</td>";
                                        echo "<td>" . $row['seal_no'] . "</td>";
                                        echo "<td>" . $row['transporter_name'] . "</td>";
                                        echo "<td>" . $row['lr_number'] . "</td>";
                                        echo "<td>" . $row['sender_detail'] . "</td>";
                                        echo "<td>" . $row['document_no'] . "</td>";
                                        echo "<td>" . $row['total_packets'] . "</td>";
                                        echo "<td>" . $row['total_qty_invoice'] . "</td>";

                                        echo "<td>" . $row['total_packets'] - $tot_packets_already_grc_done . "</td>";
                                        echo "<td>" . $row['total_qty_invoice'] - $tot_quantity_already_grc_done . "</td>";
                                        // echo "<td>" . $row['total_qty_invoice'] . "</td>";
                                       $emp_name=fetch_employeename_via_employee_code($conn, $row['s1']);
                                        echo "<td>" . $emp_name. "</td>";
                                        
                                        if ($row['grc_date'] == '0000-00-00') {
                                            $grc_date = "";
                                        } else {
                                            $grc_date = date('d-m-Y', strtotime($row['grc_date']));
                                        }


                                        if ($row['rt_date'] == '0000-00-00') {
                                            $rt_date = "";
                                        } else {
                                            $rt_date = date('d-m-Y', strtotime($row['rt_date']));
                                        }


                                        if (empty($row['days_difference'])) {
                                            $day_diff = $row['days_difference'] . " Days";
                                        } else {
                                            $day_diff = "";
                                        }


                                        $s1_date_time = "";
                                        if ($row['s1_date_time'] == '0000-00-00 00:00:00') {

                                            $s1_date_time = '-';
                                        } else {
                                            $s1_date_time = dateForm($row['s1_date_time']);
                                        }

                                        $s2_created_on = "";
                                        if ($row['s2_created_on'] == '0000-00-00 00:00:00') {
                                            $s2_date_time = '-';
                                        } else {

                                            $s2_date_time = dateForm($row['s2_created_on']);
                                        }


                                        echo "<td>" . $row['grc_no'] . "</td>";
                                        echo "<td>" . $grc_date . "</td>";
                                        echo "<td>" . $row['total_packets_grc'] . "</td>";
                                        echo "<td>" . $row['total_qty_grc'] . "</td>";
                                        echo "<td>" . $day_diff . "</td>";
                                        echo "<td>" . $row['rt_no'] . "</td>";
                                        echo "<td>" . $rt_date . "</td>";
                                        echo "<td>" . $row['rt_remark'] . "</td>";
                                        // echo "<td>" . $row['s2_emp_code'] . "</td>";
                                           $emp_name=fetch_employeename_via_employee_code($conn, $row['s2_emp_code']);
                                        echo "<td>" . $emp_name. "</td>";

                                        echo "<td>" . $s1_date_time . "</td>";
                                        echo "<td>" . $s2_date_time . "</td>";
                                          echo "<td>" . $is_doc_checked_by_security . "</td>";
                                            echo "<td>" . $security_name . "</td>";
                                                echo "<td>" . $security_adhar_no . "</td>";
                                        echo "<td class='checkbox-column' style='display: none;'><input type='checkbox' class='row-checkbox' value='" . $grc_extention_id . "'>
                                        
                                         <span class='btn  edit-btn' 
                            data-id='{$row['grc_id']}'
                            data-grc_extention_id='{$row['grc_extention_id']}'
                            
                            data-vehicle_no='{$row['vehicle_no']}'
                            data-seal_no='{$row['seal_no']}'
                            data-transporter_name='{$row['transporter_name']}'
                            data-lr_number='{$row['lr_number']}'
                            data-sender_detail='{$row['sender_detail']}'
                            data-document_no='{$row['document_no']}'
                            data-total_packets='{$row['total_packets']}'
                            data-total_qty_invoice='{$row['total_qty_invoice']}'
                            data-days_difference='{$row['days_difference']}'
                            data-grc_no='{$row['grc_no']}'
                            data-grc_date='{$row['grc_date']}'
                            data-total_packets_grc='{$row['total_packets_grc']}'
                            data-total_qty_grc='{$row['total_qty_grc']}'
                            data-total_used_packets_grc='{$tot_packets_used}'
                            data-total_used_qty_grc='{$tot_qty_used}'
                            data-rt_no='{$row['rt_no']}'
                            data-rt_date='{$row['rt_date']}'
                            data-rt_remark='{$row['rt_remark']}'
                            data-security_name='{$row['security_name']}'
                            data-security_adhar_no='{$row['security_adhar_no']}'
                            data-toggle='modal' data-target='#editModal'>
                            <img height='15px' src='../img/pen.png'/>
                             </span>   
                             </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    // If no records were found
                                    echo "<tr><td colspan='24' class='text-center'>No records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

 <script>
                    $(document).ready(function () {
                        $(".edit-btn").click(function () {
                            $("#edit_id").val($(this).data("id"));
                            $("#edit_grc_extention_id").val($(this).data("grc_extention_id"));
                            $("#edit_vehicle_no").val($(this).data("vehicle_no"));
                            $("#edit_sealNo").val($(this).data("seal_no"));
                            $("#edit_transporterName").val($(this).data("transporter_name"));
                            $("#edit_documentNo").val($(this).data("document_no"));
                            $("#edit_lrNo").val($(this).data("lr_number"));
                            $("#edit_security_name").val($(this).data("security_name"));
                            $("#edit_totalQty").val($(this).data("total_qty_invoice"));
                            $("#edit_packetsCount").val($(this).data("total_packets"));

                            $("#edit_used_packetsCount").val($(this).data("total_used_packets_grc"));
                            $("#edit_used_totalQty").val($(this).data("total_used_qty_grc"));

                            $("#edit_aadhaar_no").val($(this).data("security_adhar_no"));
                            $("#edit_senderDetail").val($(this).data("sender_detail"));
                            $("#edit_grc_no").val($(this).data("grc_no"));
                            $("#edit_grc_date").val($(this).data("grc_date"));
                            $("#edit_total_packets_grc").val($(this).data("total_packets_grc"));
                            $("#edit_total_qty_grc").val($(this).data("total_qty_grc"));
                            $("#edit_rt_no").val($(this).data("rt_no"));
                            $("#edit_rt_date").val($(this).data("rt_date"));
                            $("#edit_rt_remark").val($(this).data("rt_remark"));
                        });
                    });
                </script>



                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit GRC Register</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">
                                <form id="editForm" action="../controllers/grc_update.php" method="POST"
                                    autocomplete="off">
                                    <input type="hidden" name="id" id="edit_id">
                                    <input type="hidden" name="grc_extention_id" id="edit_grc_extention_id">
                                    <div class="form-group row">
                                     

                                        <!-- LR No. / POD No. -->
                                        <div class="col-md-3">
                                            <label for="vehicle_no">Vehicle NO.</label>
                                            <input type="text" class="form-control" id="edit_vehicle_no"
                                                name="vehicle_no" required>
                                        </div>


                                        <div class="col-md-3">
                                            <label for="documentNo">Seal No.</label>
                                            <input type="text" class="form-control" id="edit_sealNo" name="sealNo"
                                                required>
                                        </div>

                                        <!-- Sender Detail -->
                                        <div class="col-md-3">
                                            <label for="transporterName">Transporter Name</label>
                                            <input type="text" class="form-control" id="edit_transporterName"
                                                name="transporterName" required>
                                        </div>


                                        <div class="col-md-3">
                                            <label for="aadhaar_no">Security Aadhaar No (12 digits)</label>
                                            <input type="text" class="form-control" id="edit_aadhaar_no"
                                                name="aadhaar_no" maxlength="12" pattern="\d{12}"
                                                title="Aadhaar number must be exactly 12 digits"
                                                oninput="this.value = this.value.replace(/\D/g, '')">
                                        </div>

                                    </div>


                                    <!-- Document No. oninput="disableMainForm();" -->
                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label for="documentNo">Document No.</label>
                                            <input type="text" class="form-control" id="edit_documentNo"
                                                pattern="^(PWLS|BLRS|GHIS)-\d{2}-\d{2}-\d{6}$|^GT-\d{5}-\d{4}-[A-Z]\d{2}$|^PWLS\d{2}-\d{2}-\d{6}$|^GHOS\d{2}-\d{2}-\d{6}$|^BLRS\d{2}-\d{2}-\d{6}$|^SIC\d{4,5}-\d{4}GHI$"
                                                name="documentNo" required>
                                            <small class="form-text text-muted">Format: PWLS-99-99-999999</small>
                                            <div id="documentFeedback" class=" mt-2"></div>
                                        </div>
                                        <!-- Sender Detail -->
                                        <div class="col-md-3">
                                            <label for="lrNo">LR No. / POD No.</label>
                                            <input type="text" class="form-control" id="edit_lrNo" name="lrNo" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="security_name">Security Name</label>
                                            <input type="text" class="form-control" id="edit_security_name"
                                                name="security_name" pattern="^[A-Za-z ]+$"
                                                title="Only letters and spaces are allowed"
                                                oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')">
                                        </div>


                                        <div class="col-md-3">
                                            <!-- <div class="form-group"> -->

                                            <label for="senderDetail">Sender Detail (Warehouse Name/Vendor
                                                Name)</label>
                                            <input type="text" class="form-control" id="edit_senderDetail"
                                                name="senderDetail"
                                                oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')" required>


                                            <!-- </div> -->
                                        </div>



                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="packetsCount">Total Packets Count as per Document</label>
                                            <input type="number" class="form-control" id="edit_packetsCount"
                                                name="packetsCount" required>
                                        </div>

                                        <!-- Total Quantity -->


                                        <div class="col-md-6">

                                            <label for="totalQty">Total Quantity as per Document</label>
                                            <input type="number" class="form-control" id="edit_totalQty" name="totalQty"
                                                oninput="this.value = this.value.replace(/\D/g, '')" required>
                                        </div>

                                        <div class="col-md-3">
                                            <!-- <label for="used_packetsCount">Used Total Packets Count as per Document</label> -->
                                            <input type="hidden" class="form-control" id="edit_used_packetsCount"
                                                name="used_packetsCount" required>
                                        </div>

                                        <!-- Total Quantity -->



                                        <div class="col-md-3">

                                            <!-- <label for="used_totalQty">Used Total Quantity as per Document</label> -->
                                            <input type="hidden" class="form-control" id="edit_used_totalQty"
                                                name="used_totalQty" accesskey="" required>
                                        </div>


                                    </div>

                                    <hr>
                                    <!-- grc -->
                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label for="grc_no">GRC Number</label>
                                            <div> <input type="text" class="form-control"
                                                    placeholder="Example GR00102-1124-B05" id="edit_grc_no"
                                                    name="grc_no" pattern="^GR\d{5}-\d{4}-[A-Z]\d{2}$" required>
                                                <small class="text-danger">Format : GR00102-1124-B05</small>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="grc_date">GRC Date</label>
                                            <!-- <div><input type="date" class="form-control" id="edit_grc_date"
                                                    name="grc_date" required>
                                            </div> -->

                                            <div class="input-group date" id="edit_grc_date_no"
                                                data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#physicalReceivingDate" id="edit_grc_date"
                                                    name="grc_date" required />
                                                <div class="input-group-append" data-target="#edit_grc_date"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>

                                            </div>


                                        </div>

                                        <div class="col-md-3">
                                            <label for="total_packets_grc">Total Packets</label>
                                            <div>
                                                <input type="number" class="form-control" id="edit_total_packets_grc"
                                                    name="total_packets_grc" required>
                                            </div>

                                        </div>
                                        <div class="col-md-3">
                                            <label for="total_qty_grc">Total Quantity</label>
                                            <div>
                                                <input type="number" class="form-control" id="edit_total_qty_grc"
                                                    name="total_qty_grc" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-3">
                                            <label for="rt_no">RT Number</label>
                                            <div>
                                                <input type="text" class="form-control" id="edit_rt_no" name="rt_no"
                                                    pattern="^\d{6}$">
                                                <small class="text-danger">Format : 123456</small>

                                                <script>
                                                    document.getElementById("rt_no").addEventListener("input", function () {
                                                        this.value = this.value.replace(/\D/g, '').slice(0, 6);
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="rt_date">RT Date</label>
                                            <div class="input-group time" id="edit_rt_date_no"
                                                data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    name="rt_date" id="edit_rt_date" data-target="#rt_date" required />
                                                <div class="input-group-append" data-target="#edit_rt_date"
                                                    data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="rt_remark">RT Remark</label>
                                            <div>
                                                <textarea class="form-control" id="edit_rt_remark" rows="1"
                                                    name="rt_remark"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="edited_by">Edited By</label>
                                            <!-- <input type="text" class="form-control" id="edited_by" name="edited_by">-->
                                            <input type="password" id="edited_by"
                                                oninput="disableEditBeforeVerificationForm(this.value);"
                                                name="edited_by" class="form-control" placeholder="Enter Employee Code"
                                                autocomplete="off" required>
                                            <span id="edit_form_feedback_verificaton"></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-12 btn-block">
                                    <button type="submit" id="disableEditBeforeVerificationBtn" class="btn btn-block"
                                        style="background-color: #CD5D67; color:#fff;">Proceed</button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>

<script>
    
    $(function () {
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
        const formattedToday = moment(today).format('YYYY-MM-DD');

        const minDate = new Date();
        minDate.setDate(today.getDate() - maxBackDaysForEntryDateAllRegister); // Global Backward Limit


        // Initialize the datetime picker with max date as today
        $('#edit_rt_date ,#edit_grc_date').datetimepicker({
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
    });



     // Run validation when any relevant field changes
        $('#edit_packetsCount, #edit_totalQty, #edit_total_packets_grc, #edit_total_qty_grc').on('input', function () {
            validateEditModalInputs();
        });

        function validateEditModalInputs() {
            // Get current input values
            let packetsMax = parseInt($('#edit_packetsCount').val()) || 0;
            let qtyMax = parseInt($('#edit_totalQty').val()) || 0;
            let totalPacketsGrc = parseInt($('#edit_total_packets_grc').val()) || 0;
            let totalQtyGrc = parseInt($('#edit_total_qty_grc').val()) || 0;



            let packetsUsed = parseInt($('#edit_used_packetsCount').val()) || 0;
            let qtyUsed = parseInt($('#edit_used_totalQty').val()) || 0;


            let eligiblePacketMax = packetsMax - packetsUsed;
            let eligibleQtyMax = qtyMax - qtyUsed;



            // Dynamically update max attributes and placeholders
            $('#edit_total_packets_grc')
                .attr('max', eligiblePacketMax)
                .attr('placeholder', 'Max: ' + eligiblePacketMax);

            $('#edit_total_qty_grc')
                .attr('max', eligibleQtyMax)
                .attr('placeholder', 'Max: ' + eligibleQtyMax);

            // Reset validation
            $('.form-control').removeClass('is-invalid');
            let isValid = true;

            // Validate total_packets_grc
            if (totalPacketsGrc <= 0 || totalPacketsGrc > eligiblePacketMax) {
                $('#edit_total_packets_grc').addClass('is-invalid');
                isValid = false;
            }
            // Validate total_qty_grc
            if (totalQtyGrc <= 0 || totalQtyGrc > eligibleQtyMax) {
                $('#edit_total_qty_grc').addClass('is-invalid');
                isValid = false;
            }
            // Enable/Disable Submit
            $('#disableEditBeforeVerificationBtn').prop('disabled', !isValid);
        }
        // On modal open - first-time init
        $('#editModal').on('show.bs.modal', function () {
            validateEditModalInputs(); // Initial check
        });
   



   function disableEditBeforeVerificationForm(empCode) {
                        console.log(empCode);
                        const feedbackElement = document.getElementById('edit_form_feedback_verificaton');
                        const submitButton = document.getElementById('disableEditBeforeVerificationBtn');

                        // Call the check_employee_code function with a callback
                        check_employee_code(empCode, 'edit', function (err, data) {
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
<!-- ////////////////////////////////////////////////////EDIT MODULE END/////////////////////////////////////////////////////////////////////////////////////////// -->



                <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                    aria-labelledby="confirmationModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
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
                                    <input type="password" id="inputText" class="form-control" placeholder="Employee Code"
                                        oninput="disableCheckerForm(this.value);" autocomplete="off">
                                    <span id="checker_form_feedback"></span>
                                </div>


                                <table class="table table-sm" id="selectedRowsTable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Physical Receiving Date</th>
                                            <th>LR Number</th>
                                            <th>Sender Detail</th>
                                            <th>Document No</th>
                                            <th>Total Packets</th>
                                            <th>Total Qty</th>
                                            <th>GRC Packet Shortage</th>
                                            <th>GRC Quantity Difference</th>
                                            <th>S1</th>
                                            <th>S2</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>


                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn " style="background-color: #CD5D67; color:#fff;"
                                    id="proceedButton" disabled>Proceed</button>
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
                                b: row.cells[5].innerText, // Packet count
                                c: row.cells[6].innerText,
                                d: row.cells[7].innerText,
                                e: row.cells[8].innerText,
                                f: row.cells[9].innerText,
                                g: row.cells[10].innerText,
                                h: row.cells[11].innerText,
                                s1: row.cells[12].innerText,
                                s2: row.cells[21].innerText,
                            };

                            // Convert packet count to number and add to total
                            total_packets += parseInt(rowData.b) || 0;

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
            <td>${row.s2}</td>
        </tr>`;

                            modalTableBody.insertAdjacentHTML("beforeend", newRow);
                        });

                        // Final row to show total packets
                        // const finalRow = `<tr>
                        //     <td colspan="2"><strong>Total Packets</strong></td>
                        //     <td><strong>${total_packets}</strong></td>
                        //     <td colspan="8"></td>
                        // </tr>`;

                        // modalTableBody.insertAdjacentHTML("beforeend", newRow);

                        // Show the modal
                        $("#confirmationModal").modal("show");

                        // Handle real-time matching
                        const inputText = document.getElementById("inputText");
                        inputText.addEventListener("input", function () {
                            const text = inputText.value.trim().toLowerCase();
                            modalTableBody.querySelectorAll("tr").forEach((row) => {
                                const s1 = row.cells[9]?.innerText.toLowerCase();
                                const s2 = row.cells[10]?.innerText.toLowerCase();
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
                        // alert(inputText);
                        document.querySelectorAll("#selectedRowsTable tbody tr").forEach((row) => {
                            const s1 = row.cells[9].innerText.toLowerCase();
                            const s2 = row.cells[10].innerText.toLowerCase();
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
                        form.action = "../controllers/check_verify_data_for_grc.php";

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


                        const buttonform = document.getElementById('key_movement_add');
                        buttonform.disabled = true;


                        const submitDeliveryBtn = document.getElementById('submitDeliveryBtn');
                        submitDeliveryBtn.disabled = true;



                        const proceedButton = document.getElementById('proceedButton');
                        proceedButton.disabled = true;



                    });




                    // Attach an event listener to the form's submit event
                    document.getElementById("grc_add_form").addEventListener("submit", function (event) {
                        // Show a confirmation dialog
                        const userConfirmed = confirm("Are you sure that all the data are correctly entered?");

                        // Prevent form submission if the user clicks "Cancel"
                        if (!userConfirmed) {
                            event.preventDefault(); // Stop form submission
                        }
                    });
                </script>





            </div>
            <div class="tab-pane container-fluid fade" id="menu3">

                <?php

                // $sql = "SELECT * FROM `grc_records` WHERE `store_id`='$current_store_id' AND  `status`='3' ORDER BY id DESC";
                $sql = "SELECT t.*,  g.*, t.id AS grc_id, g.id AS grc_extention_id, DATEDIFF(t.physical_receiving_date, g.grc_date) AS days_difference FROM grc_records t LEFT JOIN grc_records_extention g ON t.id = g.grc_records_id WHERE g.status='3' AND t.store_id='$current_store_id' ORDER BY g.id DESC";
                $result = mysqli_query($conn, $sql);

                ?><br>

                <!-- <div class="table-container"> -->
                <!-- First Table -->
                <!-- <div class="table-wrapper" id="table3"> -->
                <table class="table table-bordered table-striped table-sm" id="example">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Physical Receiving Date</th>
                            <th>Vehicle Number</th>
                            <th>Seal No.</th>
                            <th>Transporter Name</th>
                            <th>LR Number</th>
                            <th>Sender Detail</th>
                            <th>Document No</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC Packet Shortage</th>
                            <th>GRC Quantity Difference</th>
                            <th>Is Doc Checked By Security</th>
                            <th>Security Name</th>
                            <th>Security Adhaar NO</th>
                            <th>S1(Created By)</th>
                            <th>GRC Number</th>
                            <th>GRC Date</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC TAT</th>
                            <th>RT Number</th>
                            <th>RT Date</th>
                            <th>RT Remark</th>
                            <th>Returned By(S2)</th>
                            <th>Varified By(S3)</th>
                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>
                            <th>Created On(S3)</th>
                            <th>GRC Details</th>
                            </th>
                        </tr>
                    </thead>

                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Physical Receiving Date</th>
                            <th>Vehicle Number</th>
                            <th>Seal No.</th>
                            <th>Transporter Name</th>
                            <th>LR Number</th>
                            <th>Sender Detail</th>
                            <th>Document No</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC Packet Shortage</th>
                            <th>GRC Quantity Difference</th>
                            <th>Is Doc Checked By Security</th>
                            <th>Security Name</th>
                            <th>Security Adhaar NO</th>
                            <th>S1(Created By)</th>
                            <th>GRC Number</th>
                            <th>GRC Date</th>
                            <th>Total Packets</th>
                            <th>Total Qty</th>
                            <th>GRC TAT</th>
                            <th>RT Number</th>
                            <th>RT Date</th>
                            <th>RT Remark</th>
                            <th>Returned By(S2)</th>
                            <th>Varified By(S3)</th>
                            <th>Created On(S1)</th>
                            <th>Created On(S2)</th>
                            <th>Created On(S3)</th>
                            <th>GRC Details</th>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Check if any data was fetched
                            if (mysqli_num_rows($result) > 0) {
                                // Output data for each row
                                $c = 0;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $c++;


                                    $grc_record_id = $row['grc_id'];

                                        $is_doc_checked_by_security = $row['is_doc_checked_by_security'] == 1 ? 'Yes' : 'No';
                                        $security_name = $row['security_name'];
                                        $security_adhar_no = $row['security_adhar_no'];


                                    $document_packets = $row['total_packets'];
                                    $document_qty = $row['total_qty_invoice'];


                                    $sqlx1 = "SELECT SUM(total_packets_grc) AS tot_packets_already_grc_done FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                    $res1 = mysqli_query($conn, $sqlx1);

                                    if (mysqli_num_rows($res1) > 0) {
                                        $rowx1 = mysqli_fetch_assoc($res1);
                                        $tot_packets_already_grc_done = $rowx1['tot_packets_already_grc_done'];
                                    } else {
                                        $tot_packets_already_grc_done = 0;
                                    }




                                    $sqlx2 = "SELECT SUM(total_qty_grc) AS tot_quantity_already_grc_done  FROM grc_records_extention WHERE grc_records_id='$grc_record_id'";

                                    $res2 = mysqli_query($conn, $sqlx2);

                                    if (mysqli_num_rows($res2) > 0) {
                                        $rowx2 = mysqli_fetch_assoc($res2);
                                        $tot_quantity_already_grc_done = $rowx2['tot_quantity_already_grc_done'];
                                    } else {
                                        $tot_quantity_already_grc_done = 0;
                                    }











                                    $modal_form_packets_max_val = $document_packets - $tot_packets_already_grc_done;
                                    $modal_form_quantity_max_val = $document_qty - $tot_quantity_already_grc_done;


                                    //    echo $tot_packets_already_grc_done."-----------".$tot_quantity_already_grc_done."<br>";
                                    //    echo $document_packets."-----------".$document_qty."<br>";
                                    //    echo $modal_form_packets_max_val."-----------".$modal_form_quantity_max_val."<br>";
                            
                                    echo "<tr>";
                                    echo "<td>" . $c . "</td>";
                                    echo "<td>" . date('d-m-Y', strtotime($row['physical_receiving_date'])) . "</td>";
                                    echo "<td>" . $row['vehicle_no'] . "</td>";
                                    echo "<td>" . $row['seal_no'] . "</td>";
                                    echo "<td>" . $row['transporter_name'] . "</td>";
                                    echo "<td>" . $row['lr_number'] . "</td>";
                                    echo "<td>" . $row['sender_detail'] . "</td>";
                                    echo "<td>" . $row['document_no'] . "</td>";
                                    echo "<td>" . $row['total_packets'] . "</td>";
                                    echo "<td>" . $row['total_qty_invoice'] . "</td>";
                                    echo "<td>" . $row['total_packets'] - $tot_packets_already_grc_done . "</td>";
                                    echo "<td>" . $row['total_qty_invoice'] - $tot_quantity_already_grc_done . "</td>";
                                      echo "<td>" . $is_doc_checked_by_security . "</td>";
                                            echo "<td>" . $security_name . "</td>";
                                                echo "<td>" . $security_adhar_no . "</td>";

                                    // echo "<td>" . $row['s1'] . "</td>";

                                       $s1_emp_code=fetch_employeename_via_employee_code($conn, $row['s1']);
                                        echo "<td>" . $s1_emp_code. "</td>";


                                    if ($row['grc_date'] == '0000-00-00') {
                                        $grc_date = "";
                                    } else {
                                        $grc_date = date('d-m-Y', strtotime($row['grc_date']));
                                    }


                                    if ($row['rt_date'] == '0000-00-00') {
                                        $rt_date = "";
                                    } else {
                                        $rt_date = date('d-m-Y', strtotime($row['rt_date']));
                                    }


                                    if (empty($row['days_difference'])) {
                                        $day_diff = $row['days_difference'] . " Days";
                                    } else {
                                        $day_diff = "";
                                    }

                                    echo "<td>" . $row['grc_no'] . "</td>";
                                    echo "<td>" . $grc_date . "</td>";
                                    echo "<td>" . $row['total_packets_grc'] . "</td>";
                                    echo "<td>" . $row['total_qty_grc'] . "</td>";
                                    echo "<td>" . $day_diff . "</td>";
                                    echo "<td>" . $row['rt_no'] . "</td>";
                                    echo "<td>" . $rt_date . "</td>";
                                    echo "<td>" . $row['rt_remark'] . "</td>";
                                    $s2_emp_code=fetch_employeename_via_employee_code($conn, $row['s2_emp_code']);
                                    echo "<td>" . $s2_emp_code. "</td>";
                                    $s3_emp_code=fetch_employeename_via_employee_code($conn, $row['s3_emp_code']);
                                    echo "<td>" . $s3_emp_code. "</td>";
                                    echo "<td>" . dateForm($row['s1_date_time']) . "</td>";
                                    echo "<td>" . dateForm($row['s2_created_on']) . "</td>";

                                    $s3_created_on = "";
                                    if ($row['s3_date_time'] == '0000-00-00 00:00:00') {
                                        $s3_created_on = '-';
                                    } else {

                                        $s3_created_on = dateForm($row['s3_date_time']);
                                    }
                                    echo "<td>" . $s3_created_on . "</td>";

                                    echo "<td>";
                                    if ($modal_form_packets_max_val > 0 || $modal_form_quantity_max_val > 0) {
                                        echo "<button class='btn open-modal' style='background-color: #CD5D67; color:#fff;'  
        data-id='" . $grc_record_id . "' 
        data-receiving-date='" . $row['physical_receiving_date'] . "' 
        data-total-packets='" . $row['total_packets'] . "' 
        data-total-qty='" . $row['total_qty_invoice'] . "'
        data-modal-form-packets-max_val='" . $modal_form_packets_max_val . "' 
        data-modal-form-quantity-max-val='" . $modal_form_quantity_max_val . "'
        data-mod-doc-no='" . $row['document_no'] . "'>Partial</button>";
                                    } else {


                                        echo "<span class='text-success'>Complete</span>";
                                    }
                                    echo "</td>";

                                    echo "</tr>";
                                }
                            } else {
                                // If no records were found
                                echo "<tr><td colspan='23' class='text-center'>No records found</td></tr>";
                            }
                            ?>
                        </tbody>
                </table>
                <!-- 
    </div>

</div> -->

            </div>

        </div>


    </main>








    <?php include '../includes/footer.php'; ?>
</body>

<script>

    // PENDING DIV  SCRIPT START


    function check_employee_code(empCode,type_of_submit , callback) {
        $.ajax({
            type: "GET", // HTTP method
            // url: "../controllers/ajax/ajax_validate_emp_code.php", // URL of the server-side script
             url: "../controllers/ajax/ajax_validate_emp_code_category_wise.php",
            data: { employee_code: empCode,type: type_of_submit}, // Data to send (as a key-value object)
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


    // PENDING DIV  SCRIPT END
</script>











<script>
    // Open modal and populate fields
    $(".open-modal").click(function () {
        const id = $(this).data("id");
        const receivingDate = $(this).data("receiving-date");
        const totalPackets = $(this).data("total-packets");
        const totalQty = $(this).data("total-qty");
        const modalformpacketsmaxval = $(this).data("modal-form-packets-max_val");
        const modalformquantitymaxval = $(this).data("modal-form-quantity-max-val");
        const mod_doc_no = $(this).data("mod-doc-no");
        $("#mod_doc_no").html(mod_doc_no);


        console.log("ID:", id);
        console.log("Physical Receiving Date:", receivingDate);
        console.log("Total Packets:", totalPackets);
        console.log("Total Quantity:", totalQty);
        console.log("Total Packets Max:", modalformpacketsmaxval);
        console.log("Total Quantity Max:", modalformquantitymaxval);

        $("#grc_records_id").val(id);
        $("#grc_date").attr("min", receivingDate);
        $("#grc_date").attr("max", new Date().toISOString().split("T")[0]);

        $("#total_packets_grc").attr("min", 1);
        $("#total_packets_grc").attr("max", modalformpacketsmaxval);
        $("#total_packets_grc").attr("placeholder", "Maximum allowed Packets " + modalformpacketsmaxval);


        $("#total_qty_grc").attr("min", 1);
        $("#total_qty_grc").attr("max", modalformquantitymaxval);
        $("#total_qty_grc").attr("placeholder", "Maximum Allowed Quantity " + modalformquantitymaxval);




        function checkValues() {
            const totalPackets = parseInt($("#total_packets_grc").val()) || 0;
            const maxPackets = parseInt($("#total_packets_grc").attr("max")) || 0;
            const totalQty = parseInt($("#total_qty_grc").val()) || 0;
            const maxQty = parseInt($("#total_qty_grc").attr("max")) || 0;

            if (totalPackets === maxPackets && totalQty === maxQty) {
                // Both fields are at max, disable RT fields
                $("#rt_no, #rt_remark, #rt_date").prop("disabled", true).removeAttr("required");
            } else {
                // At least one field is below max, enable RT fields
                $("#rt_no, #rt_remark, #rt_date").prop("disabled", false).attr("required", true);
            }
        }


        // Run the function on input changes
        $("#total_packets_grc, #total_qty_grc").on("input", checkValues);
        // Trigger checkValues when modal opens to ensure correct state
        checkValues();


        $("#grcModal").modal("show");
    });












    $('#example tfoot th').each(function () {
        var title = $(this).text();
        $(this).html('<input type="text" class="" placeholder="Search" />');
    });
    // DataTable
    var table = $('#example').DataTable
        (
            {
                dom: 'Bfrtip',
                lengthMenu: [
                    [25, 50, -1],
                    ['25 rows', '50 rows', 'Show all']
                ],
                //[ -1 ],
                //['Showing all' ]
                //],
                buttons:
                    [
                        'pageLength'
                    ]
            }
        );
    // Apply the search
    table.columns().every(function () {
        var that = this;

        $('input', this.footer()).on('keyup change', function () {
            if (that.search() !== this.value) {
                that
                    .search(this.value)
                    .draw();
            }
        });
    });


</script>











</html>





















































































































































































<!-- main tab wrapper -->
</div>




















</main>


<?php
include '../includes/footer.php';

if (isset($conn)) {
    mysqli_close($conn);
}
?>