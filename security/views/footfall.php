<?php
    // Include database connection and authentication check
    ob_start();
    include '../includes/check.php';
    include '../includes/functions.php';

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






                <br>
<div class="container-fluid">

 


<div class="form-group row">
    <!-- Date Picker -->
    <label for="datePicker" class="col-md-2 col-form-label font-weight-bold">Select Date</label>
    <div class="col-md-4">
        <!-- <input type="date" id="datePicker" class="form-control" value="<?php echo $selected_date; ?>"> -->

 <div class="input-group date" id="datePickerWrapper" data-target-input="nearest">
    <input type="text" id="generatorDate" name="datePicker"
        class="form-control datetimepicker-input"
        data-target="#datePickerWrapper" autocomplete="off" required />
    <div class="input-group-append" data-target="#datePickerWrapper" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
    </div>
</div>


<script>
    $(function () {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        $('#datePickerWrapper').datetimepicker({
            format: 'DD-MM-YYYY',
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

    </div>

    <!-- Store Dropdown -->
    <label for="store_id" class="col-md-2 col-form-label font-weight-bold">Select Store </label>
    <div class="col-md-4">
        <select name="store_id" id="store_id" class="form-control select2" required>
            <option value="">-- Select Store --</option>
            <?php
            $sql = "SELECT id, store_name FROM `stores` WHERE `status` = '1' ORDER BY `store_name` ASC";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['store_name']) . '</option>';
                }
            } else {
                echo '<option value="">No Store Available</option>';
            }
            ?>
        </select>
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
$(document).ready(function () {

    // Initialize Select2
    $('#store_id').select2({
        placeholder: "-- Select Store --",
        allowClear: true,
        width: '100%'
    });

    // Fetch on page load
    const currentDate = $('#generatorDate').val();
    const currentStore = $('#store_id').val();
    fetchTableData(currentDate, currentStore);

    // ? Corrected Date Change Event
    $('#datePickerWrapper').on('change.datetimepicker', function () {
        const selectedDate = $('#generatorDate').val();
        const selectedStore = $('#store_id').val();
        fetchTableData(selectedDate, selectedStore);
    });

    // ? Store Change Event
    $('#store_id').on('change', function () {
        const selectedStore = $(this).val();
        const selectedDate = $('#generatorDate').val();
        fetchTableData(selectedDate, selectedStore);
    });

    // ? Data Fetch Function
    function fetchTableData(date, store_id) {
        if (store_id === "" || date === "") {
            $('#footfall_table_body').html('<tr><td colspan="4" class="text-center">Please select both store and date.</td></tr>');
            return;
        }

        console.log("Date: " + date + " | Store ID: " + store_id);

        $.ajax({
            url: 'footfall_table_view_data.php',
            type: 'POST',
            data: { selected_date: date, store_id: store_id },
            success: function (response) {
                $('#footfall_table_body').html(response);
            },
            error: function () {
                $('#footfall_table_body').html('<tr><td colspan="4" class="text-center text-danger">Error fetching data.</td></tr>');
            }
        });
    }
});
</script>























































<!-- end of tab content -->
            </div>
            </div>
        </main>

        <?php include '../includes/footer.php'; ?>


    </body>

    </html>