<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
// $festive_category_id=sanitize_input($conn,$_GET['festive_category']);
$festive_category_id = isset($_GET['festive_category'])
    ? sanitize_input($conn, $_GET['festive_category'])
    : '';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Festive Checklist</title>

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
        .card-header {
            background-color: #007bff;
            color: white;
        }

        .question-block {
            margin-bottom: 20px;
        }

        .nav-tabs .nav-item {
            flex: 1 1 50%;
            text-align: center;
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
            <h1 class="pageHeading h2">Festive Checklist</h1>
        </div>

        <ul class="nav nav-tabs mb-3" id="auditTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="create-tab" data-toggle="tab" href="#create" role="tab"
                    aria-controls="create" aria-selected="true">
                    Festive Checklist Creation
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="view-tab" data-toggle="tab" href="#view" role="tab" aria-controls="view"
                    aria-selected="false">
                    Festive Checklist View Details
                </a>
            </li>
        </ul>

        <div class="tab-content" id="auditTabsContent">
            <!-- Tab 1 -->
            <div class="tab-pane fade show active" id="create" role="tabpanel" aria-labelledby="create-tab">

                <form id="surveyForm" method="post" action="../controllers/festive_checklist_for_store_add.php"
                    autocomplete="off" enctype="multipart/form-data">
                    <div class="form-group row">

                        <div class="col-md-4">
                            <label for="audit_survey_date">Festive Date</label>
                            <div class="input-group date" id="festive_date" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#festive_date"
                                    id="festive_date" name="festive_date" required />
                                <div class="input-group-append" data-target="#festive_date"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(function () {
                                const today = new Date();
                                today.setSeconds(0, 0);

                                const minDate = new Date();
                                minDate.setDate(today.getDate() - 30);

                                $('#festive_date').datetimepicker({
                                    format: 'YYYY-MM-DD ',
                                    sideBySide: true,
                                    maxDate: today,
                                    minDate: minDate,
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
                            });
                        </script>

                      

                        <div class="col-md-4">
                            <input type="hidden" class="form-control" id="category_id" name="category_id"
                                value="<?= $festive_category_id ?>">
                            <label for="sub_category_id"><strong>Select Checklist Subcategory</strong></label>
                            <select class="form-control" id="sub_category_id" name="sub_category_id">
                                <option value="">-- Select Subcategory Area --</option>
                                <!-- <option value="999">All</option> -->
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="empcode"><strong>Created By (Emp code)</strong></label>
                            <input type="password" class="form-control" name="empcode" id="empcode"
                                oninput="disableCheckerForm(this.value);" autocomplete="off" required>
                            <span id="checker_form_feedback"></span>
                        </div>
                    </div>


                    <div id="questions_block"></div>
                    <button type="submit" class="btn btn-secondary mt-3 btn-block"
                        style="display: none;background-color:#dc3545; color:white;" id="submitBtn">
                        Submit
                    </button>
                </form>
            </div>

            <!-- Tab 2 -->
            <div class="tab-pane fade" id="view" role="tabpanel" aria-labelledby="view-tab">


                <div class="form-group row">
                    <div class="col-md-1"></div>
                    <label for="datePicker" class="col-md-2 col-form-label">Select Date </label>
                    <div class="col-md-5">
                        <!-- <input type="date" id="datePicker" class="form-control" value="<?php echo $selected_date; ?>"> -->

                        <div class="input-group date" id="festive_store_date" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input"
                                data-target="#festive_store_date" id="festive_store_date" name="festive_store_date"
                                required />
                            <div class="input-group-append" data-target="#festive_store_date"
                                data-toggle="datetimepicker">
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

                                $('#festive_store_date').datetimepicker({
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


                <div class="table-responsive">
                    <table id="festiveTable" class="table table-bordered table-striped table-sm" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Entry Date</th>
                                <th>Festive Category</th>
                                <th>Festive Subcategory</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Name</th>
                                <th>Created On</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <script>
        $(document).ready(function () {

            var festive_category_id = "<?php echo $festive_category_id; ?>";
            // festive_category_id
            // $('#category_id').on('change', function () {
            //     var categoryId = $(this).val();
            if (festive_category_id != '') {
                $.ajax({
                    url: '../controllers/ajax/ajax_fetch_subcategories.php',
                    method: 'POST',
                    data: { category_id: festive_category_id },
                    success: function (data) {
                        $('#sub_category_id').html('<option value="">-- Select Subcategory Area --</option>' + data);
                    }
                });
            } else {
                $('#sub_category_id').html('<option value="">-- Select Subcategory Area --</option>');
            }
            // });

            $(' #sub_category_id, #edit_category_id').select2({
                allowClear: true,
                width: '100%'
            });



        });

        $('#sub_category_id').on('change', function () {
            const sub_category_id = $(this).val();
            if (sub_category_id) {
                $.ajax({
                    url: '../controllers/ajax/ajax_fetch_checklist_questions.php',
                    type: 'POST',
                    data: { sub_category_id },
                    success: function (data) {
                        $('#questions_block').html(data);
                        $('#submitBtn').show();
                    }
                });
            } else {
                $('#questions_block').html('');
                $('#submitBtn').hide();
            }
        });


        $('#festive_store_date').on("change.datetimepicker", function (e) {
            const selectedDate = e.date ? e.date.format('DD-MM-YYYY') : '';
            if (selectedDate) {
                load_festive_store_table(selectedDate);
            }
        })

        function load_festive_store_table(date) {
            if ($.fn.DataTable.isDataTable('#festiveTable')) {
                $('#festiveTable').DataTable().destroy();
            }

            $('#festiveTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                ajax: {
                    url: '../controllers/ajax/ajax_fetch_festive_view_table.php',
                    type: 'POST',
                    data: {
                        selected_date: date,
                        store_id: <?php echo $current_store_id; ?>
                    }
                },
                columns: [
                    { title: "#" },
                    { title: "Entry Date" },
                    { title: "Category" },
                    { title: "SubCategory" },
                    { title: "Question" },
                    { title: "Answer" },
                    { title: "Name" },
                    { title: "Created On" }
                ],
                pageLength: 8,
                order: [[0, 'desc']]

            });
        }

        function disableCheckerForm(empCode) {
            console.log(empCode);
            const feedbackElement = document.getElementById('checker_form_feedback');
            const submitButton = document.getElementById('submitBtn');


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


        function check_employee_code(empCode, callback) {
            $.ajax({
                type: "GET",
                url: "../controllers/ajax/ajax_validate_emp_code.php",
                data: { employee_code: empCode },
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

        $(document).on('click', '#submitBtn', function (e) {
            const confirmed = confirm("Are you sure you want to submit the form");
            if (!confirmed) {
                e.preventDefault(); // cancel navigation
            }
        });
    </script>
</body>

<?php
include '../includes/footer.php';
?>

</html>