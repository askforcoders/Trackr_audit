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
        .table-responsive {
    overflow-x: auto;
    overflow-y: auto;
    max-height: 500px; /* Adjust height as needed */
    display: block;
}

#footfallTable {
    width: 100%;
    white-space: nowrap; /* Prevents column wrapping */
    padding-bottom:4px;
}

    </style>
</head>
<body>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Footfall Summary Report</h1>
        </div>

        
<div class="card"><div class="card-header">

<!-- Search Form -->
<form id="filterForm">
        <div class="row">
            <div class="col-md-2">

        <div class="form-group">
    <label>From Date:</label>
    <div class="input-group date" id="fromDatePicker" data-target-input="nearest">
        <input type="text" class="form-control datetimepicker-input" id="fromDate" name="fromDate" data-target="#fromDatePicker" required/>
        <div class="input-group-append" data-target="#fromDatePicker" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>


        </div>
            <div class="col-md-2">
     
<div class="form-group">
    <label>To Date:</label>
    <div class="input-group date" id="toDatePicker" data-target-input="nearest">
        <input type="text" class="form-control datetimepicker-input" id="toDate" name="toDate" data-target="#toDatePicker" required/>
        <div class="input-group-append" data-target="#toDatePicker" data-toggle="datetimepicker">
            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
        </div>
    </div>
</div>


        </div>

        <div class="col-md-2">
        <!-- Dynamic Region Dropdown -->
        <label>Region:</label>
        <select id="region" name="region" class="form-control" class="form-control">
            <option value="">All</option>
        </select>
        </div>

        
        <div class="col-md-2">
        <!-- Dynamic Zone Dropdown -->
        <label>Zone:</label>
        <select id="zone" name="zone" class="form-control" class="form-control">
            <option value="">All</option>
        </select>
        </div>


            <div class="col-md-2">
        <label>Store Name:</label>
        <select id="storeName" name="storeName" placeholder="Enter store name" class="form-control"></select>
        </div>
      
            <div class="col-md-2">
        <label>Alert Type:</label>
        <select id="alertType" name="alertType" class="form-control">
            <option value="">All</option>
            <option value="High Footfall">High Footfall</option>
            <option value="Low Footfall">Low Footfall</option>
        </select>
        </div>

        <div class="col-md-2">
        <label>Remark :</label>
        <select id="remarkStatus" name="remarkStatus" class="form-control">
            <option value="">All</option>
            <option value="Complete">Complete</option>
            <option value="Partial">Partial</option>
        </select>
        </div>
        <div class="col-md-8"> </div>
        <div class="col-md-2">  <label></label><br>
         <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Filter</button>  </div>
        </div>


        
       
    </form>


</div></div>
    
<div class="table-responsive" style="overflow-x: auto; max-height: 500px;margin-top:10px">
    <table id="footfallTable" class="table table-bordered table-striped table-sm">
    <thead>
        <tr>
            <th>Date</th>
            <th>Store</th>
            <th>Region</th>
            <th>Zone</th>
            <th>9AM-11AM</th>
            <th>11AM-12PM</th>
            <th>12PM-1PM</th>
            <th>1PM-2PM</th>
            <th>2PM-3PM</th>
            <th>3PM-4PM</th>
            <th>4PM-5PM</th>
            <th>5PM-6PM</th>
            <th>6PM-7PM</th>
            <th>7PM-8PM</th>
            <th>8PM-9PM</th>
            <th>9PM-10PM</th>
            <th>10PM-Closing</th>
            <th>Total Footfall</th>
            <th>Remark</th>
            <th>Verified By</th>
            <th>Alert Status</th>
        </tr>
    </thead>
    <tbody></tbody></table>
</div>
 <script>
  $(document).ready(function() {
   // Get today's date
   let today = moment().format("YYYY-MM-DD");

   
// Initialize Tempus Dominus for From Date
$('#fromDatePicker').datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false, // Prevents auto-selecting today's date
    maxDate: today // Restricts to past and current dates
});

// Initialize Tempus Dominus for To Date
$('#toDatePicker').datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false,
    maxDate: today // Restricts to past and current dates
});

// Ensure "From Date" cannot be greater than "To Date"
$('#fromDatePicker').on("change.datetimepicker", function (e) {
    $('#toDatePicker').datetimepicker('minDate', e.date);
});

// Ensure "To Date" cannot be less than "From Date"
$('#toDatePicker').on("change.datetimepicker", function (e) {
    $('#fromDatePicker').datetimepicker('maxDate', e.date);
});

// Set default values to today's date
$('#fromDate').val(today);
$('#toDate').val(today);
   // Load all regions initially
   loadRegions();
   loadZonesAndStores();
// When region is selected, load zones and stores dynamically
$('#region').change(function () {
    let selectedRegion = $(this).val();
    $('#zone').empty().append('<option value="">All</option>'); // Reset zone dropdown
    $('#storeName').empty().append('<option value="">All</option>'); // Reset store dropdown
    loadZonesAndStores(selectedRegion, '');
});

// When zone is selected, load stores dynamically
$('#zone').change(function () {
    let selectedRegion = $('#region').val(); // Get selected region
    let selectedZone = $(this).val();
    $('#storeName').empty().append('<option value="">All</option>'); // Reset store dropdown
    loadStores(selectedRegion, selectedZone);
});

function loadRegions() {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            let regionDropdown = $('#region');
            regionDropdown.empty().append('<option value="">All</option>');
            $.each(data.regions, function (index, value) {
                regionDropdown.append('<option value="' + value + '">' + value + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching regions:", error);
        }
    });
}

function loadZonesAndStores(region, zone) {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        data: { region: region, zone: zone }, // Pass selected region & zone
        dataType: 'json',
        success: function (data) {
            let zoneDropdown = $('#zone');
            zoneDropdown.empty().append('<option value="">All</option>');
            $.each(data.zones, function (index, value) {
                zoneDropdown.append('<option value="' + value + '">' + value + '</option>');
            });

            let storeDropdown = $('#storeName');
            storeDropdown.empty().append('<option value="">All</option>');
            $.each(data.stores, function (index, store) {
                storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching zones and stores:", error);
        }
    });
}

function loadStores(region, zone) {
    $.ajax({
        url: 'fetch_regions_zones.php',
        type: 'GET',
        data: { region: region, zone: zone }, // Pass selected region & zone
        dataType: 'json',
        success: function (data) {
            let storeDropdown = $('#storeName');
            storeDropdown.empty().append('<option value="">All</option>');
            $.each(data.stores, function (index, store) {
                storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching stores:", error);
        }
    });
}

var table = $('#footfallTable').DataTable({
        "processing": true,
        "serverSide": true,
        "scrollX": true,
        "scrollY": "400px",
        "scrollCollapse": true,
        "paging": true,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "fixedHeader": true,
        "autoWidth": false,

        // ? Export buttons
        "dom": '<"top d-flex justify-content-between"lB>rtip', 
        "buttons": [
            {
                extend: 'excelHtml5',
                text: 'Export to Excel',
                className: 'btn btn-success',
                filename: 'Footfall_Report',
                title: 'Footfall Report',
                exportOptions: {
                    columns: ':visible',
                    modifier: {
                        search: 'applied',
                        order: 'applied',
                        page: 'all'  // ? Ensures ALL filtered data is exported
                    }
                }
            }
        ],

        "ajax": {
            "url": "fetch_footfall_report_ajax.php",
            "type": "POST",
            "data": function (d) {
                d.fromDate = $('#fromDate').val();
                d.toDate = $('#toDate').val();
                d.storeName = $('#storeName').val();
                d.region = $('#region').val();
                d.zone = $('#zone').val();
                d.alertType = $('#alertType').val();
                d.remarkStatus = $('#remarkStatus').val();
            }
        },

        "columns": [
            { "data": "report_date" },
            { "data": "store_name" },
            { "data": "region" },
            { "data": "zone" },
            { "data": "slot_1" },
            { "data": "slot_2" },
            { "data": "slot_3" },
            { "data": "slot_4" },
            { "data": "slot_5" },
            { "data": "slot_6" },
            { "data": "slot_7" },
            { "data": "slot_8" },
            { "data": "slot_9" },
            { "data": "slot_10" },
            { "data": "slot_11" },
            { "data": "slot_12" },
            { "data": "slot_13" },
            { "data": "total_footfall" },
            { "data": "remark" },
            { "data": "verified_by" },
            { "data": "alert_status" }
        ]
    });

    // ? Reload DataTable when the form is submitted
    $('#filterForm').submit(function (e) {
        e.preventDefault();
        table.ajax.reload();
    });
});

function exportAllData() {
    $.ajax({
        url: "fetch_footfall_report_ajax.php",
        type: "POST",
        data: {
            fromDate: $('#fromDate').val(),
            toDate: $('#toDate').val(),
            storeName: $('#storeName').val(),
            region: $('#region').val(),
            zone: $('#zone').val(),
            alertType: $('#alertType').val(),
            remarkStatus: $('#remarkStatus').val(),
            length: -1 // ? Fetch all records
        },
        success: function (response) {
            var newTable = $('#footfallTable').DataTable();
            newTable.clear();
            newTable.rows.add(response.data);
            newTable.draw();

            setTimeout(function () {
                $('.buttons-excel').click(); // ? Trigger export button
            }, 500);

            newTable.ajax.reload(); // ? Reload original table after export
        },
        error: function (xhr, status, error) {
            console.error("Error fetching all data:", error);
        }
    });
}


</script>

    </main>

    <?php include '../includes/footer.php'; ?>


</body>
</html>
