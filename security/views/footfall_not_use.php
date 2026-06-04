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
                url: '../../store/controllers/footfall_table_view_data.php',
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





















































<!-- end of tab content -->
            </div>
            </div>
        </main>

        <?php include '../includes/footer.php'; ?>


    </body>

    </html>