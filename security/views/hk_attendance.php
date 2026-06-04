<?php
ob_start();
include '../includes/check.php';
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

        @media (max-width: 768px) {
        .select2-container .select2-selection--single {
            height: 40px !important;
        }
    }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">HK & SG Attendance</h1>
        </div>

        <div class="form-group row">

            <!-- Date Picker -->
<label for="datePicker" class="col-md-2 col-form-label font-weight-bold">Select Date</label>
<div class="col-md-4">
    <div class="input-group date" id="datePickerWrapper" data-target-input="nearest">
        <input type="text" id="datePicker" name="datePicker"
            class="form-control datetimepicker-input"
            data-target="#datePickerWrapper" autocomplete="off" required />
        <div class="input-group-append" data-target="#datePickerWrapper" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>


    <!-- Store Dropdown -->
    <label for="store_id" class="col-md-2 col-form-label font-weight-bold">Select Store</label>
    <div class="col-md-4">
        <select name="store_id" id="store_id" class="form-control select2" required>
            <option value="">-- Select Store --</option>
            <?php
            $sql = "SELECT id, store_name FROM stores WHERE status = 1 ORDER BY store_name ASC";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['store_name']) . '</option>';
            }
            ?>
        </select>
    </div>


</div>


<!-- Date Initialization -->
<script>
    $(function () {
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        $('#datePickerWrapper').datetimepicker({
            format: 'DD-MM-YYYY', // Same as your previous footfall page
            maxDate: today,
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


                <br>


                <div class="table-responsive">
                <table class="table table-striped table-sm">
    <thead>
        <tr>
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
        </tr>
    </thead>
    <tbody id="attendance_table_body">
        <tr>
            <td colspan="13" class="text-center">Please select a store and date.</td>
        </tr>
    </tbody>
</table>

        </div>









        <script>
$(document).ready(function() {
    // Initialize Select2
    $('#store_id').select2({
        placeholder: "-- Select Store --",
        allowClear: true,
        width: '100%'
    });

    function fetchAttendanceData(store_id, selected_date) {
        if (store_id === "" || selected_date === "") {
            $('#attendance_table_body').html('<tr><td colspan="13" class="text-center">Please select both store and date.</td></tr>');
            return;
        }

        $.ajax({
            url: 'ajax_fetch_attendance.php',
            type: 'POST',
            data: { store_id: store_id, selected_date: selected_date },
            success: function(response) {
                $('#attendance_table_body').html(response);
            },
            error: function() {
                $('#attendance_table_body').html('<tr><td colspan="13" class="text-center text-danger">Error fetching data.</td></tr>');
            }
        });
    }

    // ? Store change
    $('#store_id').on('change', function() {
        const store_id = $(this).val();
        const selected_date = $('#datePicker').val();
        fetchAttendanceData(store_id, selected_date);
    });

    // ? Date change (Correct event for datetimepicker)
    $('#datePickerWrapper').on('change.datetimepicker', function() {
        const store_id = $('#store_id').val();
        const selected_date = $('#datePicker').val();
        fetchAttendanceData(store_id, selected_date);
    });
});
</script>























































































        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>