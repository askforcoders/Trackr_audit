<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html lang="en">

<head>
  <title>TrackR - Electricity Report</title>
  <?php include '../includes/functions.php'; ?>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>
 <style>

    #alterationTable_wrapper .btn-success {
      float: right;
  
    }


    #alterationTable_filter input {
    display: none !important;
  }
  .low-pf {
    color: #d9534f !important; /* Bootstrap 'danger' red */
    font-weight: bold;
}

.unusual-pf {
    color: #f0ad4e !important; /* Bootstrap 'warning' orange */
    font-weight: bold;
}

.no-data {
    color: #6c757d !important; /* Bootstrap 'secondary' grey */
    font-weight: bold;
}


  </style>

</head>

<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Electricity Report </h1>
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
        <label>Remark :</label>
        <select id="remarkStatus" name="remarkStatus" class="form-control">
            <option value="">All</option>
            <option value="Low PF">Low PF (PF less than 95%)</option>
            <option value="Unusual">Unusual</option>
            <option value="No Data">No Data</option>
        </select>
        </div>
        <div class="col-md-10"> </div>
        <div class="col-md-2">
         <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Filter</button>  </div>
        </div>


        
       
    </form>


</div></div>

<br>
<p id="dateLimitNotice" align="center"></p>
    <table id="electricityTable" class="table table-sm table-bordered display nowrap " style="width:100%">
      <thead>
        <!-- <tr>
        <th>Date</th>
          <th>Store Name</th>
          <th>Region</th>
          <th>Zone</th>
          <th>Opening KWH</th>
          <th>Closing KWH</th>
          <th>Total KWH Consumtion</th>
          <th>Opening KVAH</th>
          <th>Closing KVAH</th>
          <th>Total KVAH Consumption</th>
          <th>Power Factor %</th>
          <th>S1</th>
          <th>S2</th>
          <th>S3</th>
          <th>Remark</th>
        </tr> -->
      </thead>
      <tbody>

      </tbody>
    </table>
  </main>

  <script>
function initializeDateRangePicker(fromSelector, toSelector) {
  const today = moment();

  // Initialize FROM Date Picker
  $(fromSelector).datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false,
    maxDate: today
  });

  // Initialize TO Date Picker
  $(toSelector).datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false,
    maxDate: today
  });

  $(fromSelector).on("change.datetimepicker", function (e) {
    const fromDate = e.date.clone();
    const maxToDate = moment.min(fromDate.clone().add(30, 'days'), today);

    // ✅ Always set maxDate first
    $(toSelector).datetimepicker('maxDate', false); // remove old max
    $(toSelector).datetimepicker('minDate', false); // remove old min

    $(toSelector).datetimepicker('maxDate', maxToDate);

    if (fromDate.isSameOrBefore(maxToDate)) {
      $(toSelector).datetimepicker('minDate', fromDate);
    }

    // ✅ Always reset TO = FROM visually
    const formatted = fromDate.format('YYYY-MM-DD');
    const toInput = $(toSelector.replace('Picker', ''));
    toInput.val(formatted);
    $(toSelector).datetimepicker('date', fromDate);
  });

  // Set both to today on page load
  const todayFormatted = today.format('YYYY-MM-DD');
  $(fromSelector.replace('Picker', '')).val(todayFormatted);
  $(toSelector.replace('Picker', '')).val(todayFormatted);
}



    $(document).ready(function() {
//    // Get today's date
//    let today = moment().format("YYYY-MM-DD");

   
// // Initialize Tempus Dominus for From Date
// $('#fromDatePicker').datetimepicker({
//     format: 'YYYY-MM-DD',
//     useCurrent: false, // Prevents auto-selecting today's date
//     maxDate: today // Restricts to past and current dates
// });

// // Initialize Tempus Dominus for To Date
// $('#toDatePicker').datetimepicker({
//     format: 'YYYY-MM-DD',
//     useCurrent: false,
//     maxDate: today // Restricts to past and current dates
// });

// // Ensure "From Date" cannot be greater than "To Date"
// // $('#fromDatePicker').on("change.datetimepicker", function (e) {
// //     $('#toDatePicker').datetimepicker('minDate', e.date);
// // });



// // ✅ When FROM DATE is selected:
// $('#fromDatePicker').on("change.datetimepicker", function (e) {
//   const fromDate = e.date.clone();
//   const maxToDate = moment.min(fromDate.clone().add(30, 'days'), moment());

//   // Set TO DATE limits
//   $('#toDatePicker').datetimepicker('minDate', fromDate);
//   $('#toDatePicker').datetimepicker('maxDate', maxToDate);

//   // Automatically set TO DATE = FROM DATE
//   $('#toDate').val(fromDate.format('YYYY-MM-DD'));
//   $('#toDatePicker').datetimepicker('date', fromDate);
// });


// // Ensure "To Date" cannot be less than "From Date"
// $('#toDatePicker').on("change.datetimepicker", function (e) {
//     $('#fromDatePicker').datetimepicker('maxDate', e.date);
// });

// // Set default values to today's date
// $('#fromDate').val(today);
// $('#toDate').val(today);













 initializeDateRangePicker('#fromDatePicker', '#toDatePicker'); // ✅ Add this



   // Load all regions initially
   loadRegions();
   loadTable();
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



function loadTable() {

    let from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
    let to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
//   let from = $('#fromDate').val();
//   let to = $('#toDate').val();
  let region = $('#region').val();
  let zone = $('#zone').val();
  let store = $('#storeName').val();
  let status = $('#remarkStatus').val();


const diffDays = (new Date(to) - new Date(from)) / (1000 * 60 * 60 * 24);
if (diffDays > 7) {
  to = new Date(new Date(from).getTime() + 6 * 86400000).toISOString().slice(0, 10);
  $('#dateLimitNotice').show().html(
    ` You can export full range data. Only 7 days of data is visible in the table.`
  );
} else {
  $('#dateLimitNotice').hide();
}



  $('#electricityTable').DataTable({
    destroy: true,
    serverSide: true,
    processing: true,
    scrollX: true,
    scrollY: '400px',
    scrollCollapse: true,
    // pageLength: 50,
    "lengthMenu": [[50, 100,-1], [50,100, "All"]],
    ajax: {
      url: 'get_report_data_electricity_server.php',
      type: 'POST',
      data: function (d) {
        d.from = from;
        d.to = to;
        d.region = region;
        d.zone = zone;
        d.store = store;
        d.status = status;
      }
    },
    createdRow: function (row, data) {
      let remarkCell = $('td', row).eq(14);
      if (data[14] === 'PF Less than 95%') remarkCell.addClass('low-pf');
      else if (data[14] === 'PF above 100%') remarkCell.addClass('unusual-pf');
      else if (data[14] === 'No Data') remarkCell.addClass('no-data');
    },
    columns: [
      { title: "Report Date" },
      { title: "Store Name" },
      { title: "Region" },
      { title: "Zone" },
      { title: "Opening KWH" },
      { title: "Closing KWH" },
      { title: "Total KWH Consumption" },
      { title: "Opening KVAH" },
      { title: "Closing KVAH" },
      { title: "Total KVAH Consumption" },
      { title: "Power Factor %" },
      { title: "S1" },
      { title: "S1 Created On" },
      { title: "S2" },
      { title: "S2 Created On" },
      { title: "S3" },
      { title: "S3 Created On" },
      { title: "Remark" }
    ],
    initComplete: function () {
      setTimeout(() => {
        const exportBtn = `
          <div style="display:flex; justify-content:flex-end; gap: 10px;">
            <button onclick="exportExcel()" class="btn" style="background-color: #CD5D67; color:#fff;">
              Export CSV
            </button>
          </div>`;
        $('#electricityTable_wrapper .dataTables_filter').html(exportBtn);
      }, 100);
    }
  });
}

function exportExcel() {
    const from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
    const to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
  const region = $('#region').val();
  const zone = $('#zone').val();
  const store = $('#storeName').val();

  const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;
  const url = `electricity_report_excel.php?${params}`;

  // Create or reuse hidden iframe
  let iframe = document.getElementById('download_iframe');
  if (!iframe) {
    iframe = document.createElement('iframe');
    iframe.id = 'download_iframe';
    iframe.style.display = 'none';
    document.body.appendChild(iframe);
  }
  iframe.src = url;
}





//     function exportExcel() {
//   const from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
//   const to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
//   const region = $('#region').val();
//   const zone = $('#zone').val();
//   const store = $('#storeName').val();

//   const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;

//   fetch(`aa.php?${params}`)
//     .then(res => {
//       if (!res.ok) throw new Error("Export failed.");
//       return res.blob();
//     })
//     .then(blob => {
//       const url = window.URL.createObjectURL(blob);
//       const a = document.createElement('a');

//       const fromFormatted = from.replaceAll('-', '');
//       const toFormatted = to.replaceAll('-', '');
//       a.download = `alteration_from${from}_to${to}.csv`;

//       a.href = url;
//       document.body.appendChild(a);
//       a.click();
//       a.remove();
//       window.URL.revokeObjectURL(url);
//     })
//     .catch(err => {
//       console.error(err);
//     });
// }



    $('#filterForm').on('submit', function (e) {
  e.preventDefault();
  loadTable();
});


  </script>

  <?php include '../includes/footer.php'; ?>
</body>

</html>
