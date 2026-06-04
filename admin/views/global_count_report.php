<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html lang="en">

<head>
  <title>TrackR - Global Count Report</title>
  <?php include '../includes/functions.php'; ?>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>

  <style>
    #globalCountTable_wrapper .btn-success {
      float: right;
    }

    #globalCountTable_filter input {
      display: none !important;
    }
  </style>
</head>

<body>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="pageHeading h2">Global Count Report Register</h1>
  </div>

  <div class="card">
    <div class="card-header">
      <form id="filterForm">
        <div class="row">
          <div class="col-md-2">
            <label>From Date:</label>
            <div class="input-group date" id="fromDatePicker" data-target-input="nearest">
              <input type="text" class="form-control datetimepicker-input" id="fromDate" name="fromDate" data-target="#fromDatePicker" required />
              <div class="input-group-append" data-target="#fromDatePicker" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
          </div>

          <div class="col-md-2">
            <label>To Date:</label>
            <div class="input-group date" id="toDatePicker" data-target-input="nearest">
              <input type="text" class="form-control datetimepicker-input" id="toDate" name="toDate" data-target="#toDatePicker" required />
              <div class="input-group-append" data-target="#toDatePicker" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
              </div>
            </div>
          </div>

          <div class="col-md-2">
            <label>Region:</label>
            <select id="region" name="region" class="form-control">
              <option value="">All</option>
            </select>
          </div>

          <div class="col-md-2">
            <label>Zone:</label>
            <select id="zone" name="zone" class="form-control">
              <option value="">All</option>
            </select>
          </div>

          <div class="col-md-2">
            <label>Store Name:</label>
            <select id="storeName" name="store" class="form-control">
              <option value="">All</option>
            </select>
          </div>

          <div class="col-md-2 ">
          <label>Filter</label>
            <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Filter</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <br>
  <p id="dateLimitNotice" class="text-danger text-center font-weight-bold"></p>
  <table id="globalCountTable" class="table table-sm table-bordered display nowrap" style="width:100%">
    <thead>
    <tr>
      <th>Date</th>
      <th>Store</th>
      <th>Region</th>
      <th>Zone</th>
      <th>Total Damage</th>
      <th>Total Tester</th>
      <th>Total Good</th>
      <th>Physical Count</th>
      <th>System Qty</th>
      <th>Difference</th>
      <th>S1 Name</th>
      <th>Created On</th>
      <th>S2 Name</th>
      <th>Created On</th>
    </tr>
    </thead>
    <tbody></tbody>
  </table>
</main>

<script>
$(document).ready(function () {
  let today = moment().format("YYYY-MM-DD");

  $('#fromDatePicker').datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false,
    maxDate: today
  });

  $('#toDatePicker').datetimepicker({
    format: 'YYYY-MM-DD',
    useCurrent: false,
    maxDate: today
  });


  $('#fromDatePicker').on("change.datetimepicker", function (e) {
  const fromDate = e.date;
  const maxToDate = fromDate.clone().add(30, 'days'); // max 31 days including from

  $('#toDatePicker').datetimepicker('minDate', fromDate);
  $('#toDatePicker').datetimepicker('maxDate', maxToDate);

  $('#toDate').val($('#fromDate').val()); // Sync To Date by default
});

$('#toDatePicker').on("change.datetimepicker", function (e) {
  const toDate = e.date;
  const minFromDate = toDate.clone().subtract(30, 'days'); // max 31 days
  $('#fromDatePicker').datetimepicker('maxDate', toDate);
  $('#fromDatePicker').datetimepicker('minDate', minFromDate);
});



  $('#fromDate').val(today);
  $('#toDate').val(today);

  loadRegions();
  loadTable();
//   loadStores();
  loadZonesAndStores();
  $('#region').change(function () {
    let region = $(this).val();
    $('#zone').empty().append('<option value="">All</option>');
    $('#storeName').empty().append('<option value="">All</option>');
    loadZonesAndStores(region, '');
  });

  $('#zone').change(function () {
    let region = $('#region').val();
    let zone = $(this).val();
    $('#storeName').empty().append('<option value="">All</option>');
    loadStores(region, zone);
  });

  $('#filterForm').on('submit', function (e) {
    e.preventDefault();
    loadTable();
  });



  $('#region').select2({
  selectOnClose: true
});

$('#zone').select2({
  selectOnClose: true
});

$('#storeName').select2({
  selectOnClose: true
});




});



$('#fromDatePicker').on("change.datetimepicker", function (e) {
  $('#toDatePicker').datetimepicker('minDate', e.date);
  $('#toDate').val($('#fromDate').val()); // 👈 Automatically sync "To Date"
});




function loadTable() {
  const from = $('#fromDate').val();
  const to = $('#toDate').val();

  const fromDate = moment(from, "YYYY-MM-DD");
  const toDate = moment(to, "YYYY-MM-DD");
  const diffDays = toDate.diff(fromDate, 'days') + 1;

  let ajaxTo = to;

  if (diffDays > 31) {
    alert("❌ You cannot select more than 31 days.");
    return;
  }

  if (diffDays > 7) {
    ajaxTo = fromDate.clone().add(6, 'days').format("YYYY-MM-DD");
    $('#dateLimitNotice').html("You can export full range data. Only 7 days of data is visible in the table.").show();
  } else {
    $('#dateLimitNotice').hide();
  }

  const table = $('#globalCountTable').DataTable({
    destroy: true,
    processing: true,
    serverSide: true,
    scrollX: true,
    scrollY: '400px',
    scrollCollapse: true,
    pagingType: 'simple_numbers',
    ajax: {
      url: '../controllers/get_report_data_of_gobal_count.php',
      type: 'POST',
      data: function (d) {
        d.from = from;
        d.to = ajaxTo;
        d.region = $('#region').val();
        d.zone = $('#zone').val();
        d.store = $('#storeName').val();
      }
    },
    columns: [
      { data: "Date" },
      { data: "Store" },
      { data: "Region" },
      { data: "Zone" },
      { data: "Total Damage" },
      { data: "Total Tester" },
      { data: "Total Good" },
      { data: "Physical Count" },
      { data: "System Qty" },
      { data: "Difference" },
      { data: "S1 Name" },
      { data: "S1 Created On" },
      { data: "S2 Name" },
      { data: "S2 Created On" }
    ],
    order: [[0, 'asc']],
    lengthMenu: [[100, 200, 500, -1], [100, 200, 500, 'All']],
    initComplete: function () {
  $('#globalCountTable_filter').html(`
    <div style="display: flex; justify-content: flex-end;">
      <button onclick="exportExcel()" class="btn btn-sm" style="background-color: #CD5D67; color:#fff;">Export CSV</button>
    </div>
  `);
}
  });
}





// function loadTable() {
//   const from = $('#fromDate').val();
//   const to = $('#toDate').val();

//   const fromDate = moment(from, "YYYY-MM-DD");
//   const toDate = moment(to, "YYYY-MM-DD");
//   const diffDays = toDate.diff(fromDate, 'days') + 1;

//   let ajaxTo = to;

//   if (diffDays > 31) {
//     alert("❌ You cannot select more than 31 days.");
//     return;
//   }

//   if (diffDays > 7) {
//     // Limit table to only 7 days
//     ajaxTo = fromDate.clone().add(6, 'days').format("YYYY-MM-DD");
//     $('#dateLimitNotice').html("⚠️ Only 7 days of data is shown in the table. Use export for full 1-month data.").show();
//     $('#exportBtnContainer').show();
//   } else {
//     $('#dateLimitNotice').hide();
//     $('#exportBtnContainer').hide();
//   }

//   $('#globalCountTable').DataTable({
//     destroy: true,
//     processing: true,
//     serverSide: true,
//     scrollX: true,
//     scrollY: '400px',
//     scrollCollapse: true,
//     pagingType: 'simple_numbers',
//     ajax: {
//       url: '../controllers/get_report_data_of_gobal_count.php',
//       type: 'POST',
//       data: function (d) {
//         d.from = from;
//         d.to = ajaxTo;
//         d.region = $('#region').val();
//         d.zone = $('#zone').val();
//         d.store = $('#storeName').val();
//       }
//     },
//     columns: [
//       { data: "Date" },
//       { data: "Store" },
//       { data: "Region" },
//       { data: "Zone" },
//       { data: "Total Damage" },
//       { data: "Total Tester" },
//       { data: "Total Good" },
//       { data: "Physical Count" },
//       { data: "System Qty" },
//       { data: "Difference" },
//       { data: "S1 Name" },
//       { data: "S1 Created On" },
//       { data: "S2 Name" },
//       { data: "S2 Created On" }
//     ],
//     order: [[0, 'asc']],
//     lengthMenu: [[50, 100, 200, -1], [50, 100, 200, "All"]],
//   });
// }













// function loadTable() {
//   $('#globalCountTable').DataTable({
//     destroy: true,
//     processing: true,
//     serverSide: true,
//     scrollX: true,
//     scrollY: '400px',
//     scrollCollapse: true,
//     pagingType: 'simple_numbers',
//     ajax: {
//       url: '../controllers/get_report_data_of_gobal_count.php',
//       type: 'POST',
//       data: function (d) {
//         d.from = $('#fromDate').val();
//         d.to = $('#toDate').val();
//         d.region = $('#region').val();
//         d.zone = $('#zone').val();
//         d.store = $('#storeName').val();
//       }
//     },
//     columns: [
//       { data: "Date" },
//       { data: "Store" },
//       { data: "Region" },
//       { data: "Zone" },
//       { data: "Total Damage" },
//       { data: "Total Tester" },
//       { data: "Total Good" },
//       { data: "Physical Count" },
//       { data: "System Qty" },
//       { data: "Difference" },
//       { data: "S1 Name" },
//       { data: "S1 Created On" },
//       { data: "S2 Name" },
//       { data: "S2 Created On" }
//     ],
//     order: [[0, 'asc']],
//     lengthMenu: [[50, 100, 200, -1], [50, 100, 200, "All"]],
//   });
// }

function loadRegions() {
  $.ajax({
    url: 'fetch_regions_zones.php',
    type: 'GET',
    dataType: 'json',
    success: function (data) {
      const regionDropdown = $('#region');
      regionDropdown.empty().append('<option value="">All</option>');
      $.each(data.regions, function (index, value) {
        regionDropdown.append('<option value="' + value + '">' + value + '</option>');
      });
    }
  });
}

function loadZonesAndStores(region, zone) {
  $.ajax({
    url: 'fetch_regions_zones.php',
    type: 'GET',
    data: { region: region, zone: zone },
    dataType: 'json',
    success: function (data) {
      const zoneDropdown = $('#zone');
      zoneDropdown.empty().append('<option value="">All</option>');
      $.each(data.zones, function (index, value) {
        zoneDropdown.append('<option value="' + value + '">' + value + '</option>');
      });

      const storeDropdown = $('#storeName');
      storeDropdown.empty().append('<option value="">All</option>');
      $.each(data.stores, function (index, store) {
        storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
      });
    }
  });
}

function loadStores(region, zone) {
  $.ajax({
    url: 'fetch_regions_zones.php',
    type: 'GET',
    data: { region: region, zone: zone },
    dataType: 'json',
    success: function (data) {
      const storeDropdown = $('#storeName');
      storeDropdown.empty().append('<option value="">All</option>');
      $.each(data.stores, function (index, store) {
        storeDropdown.append('<option value="' + store.id + '">' + store.name + '</option>');
      });
    }
  });
}










// function exportExcel() {
//   const from = $('#fromDate').val();
//   const to = $('#toDate').val();
//   const region = $('#region').val();
//   const zone = $('#zone').val();
//   const store = $('#storeName').val();

//   const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;
//   const url = `../controllers/export_global_count_report_excel.php?${params}`;

//   // Use iframe download method
//   let iframe = document.getElementById('download_iframe');
//   if (!iframe) {
//     iframe = document.createElement('iframe');
//     iframe.id = 'download_iframe';
//     iframe.style.display = 'none';
//     document.body.appendChild(iframe);
//   }
//   iframe.src = url;
// }





function exportExcel() {
  const from = $('#fromDate').val();
  const to = $('#toDate').val();
  const region = $('#region').val();
  const zone = $('#zone').val();
  const store = $('#storeName').val();

  const fromDate = moment(from, "YYYY-MM-DD");
  const toDate = moment(to, "YYYY-MM-DD");
  const diffDays = toDate.diff(fromDate, 'days') + 1;

  if (diffDays > 31) {
    alert("❌ You cannot export more than 31 days.");
    return;
  }

  const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;
  const url = `../controllers/export_global_count_report_excel.php?${params}`;

  // Trigger file download via hidden iframe
  let iframe = document.getElementById('download_iframe');
  if (!iframe) {
    iframe = document.createElement('iframe');
    iframe.id = 'download_iframe';
    iframe.style.display = 'none';
    document.body.appendChild(iframe);
  }
  iframe.src = url;
}

</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>
