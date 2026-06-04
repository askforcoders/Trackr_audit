<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html lang="en">

<head>
  <title>TrackR - Alteration Report</title>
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

  </style>

</head>

<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Alteration Report Register</h1>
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
            <option value="Used">Used</option>
            <option value="Not Used">Not Used</option>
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
    <table id="alterationTable" class="table table-sm table-bordered display nowrap " style="width:100%">
       <!--  <thead>
       <tr>
       <th>Alteration Date</th>
          <th>Store Name</th>
          <th>Region</th>
          <th>Zone</th>
          <th>Status</th>
          <th>No. of Alterations Received</th>
          <th>Qty of Alterations Received</th>
          <th>No. of Alterations Delivered</th>
          <th>Qty of Alterations Delivered</th>
          <th>No. of Alterations Pending</th>
          <th>Qty of Alterations Pending</th>
          <th>Pending S3 Verification</th>
        </tr>
      </thead> -->


      <thead>
  <tr>
    <th>Alteration Date</th>
    <th>Store Name</th>
    <th>Region</th>
    <th>Zone</th>
    <th>Status</th>
    <th>No. of Alterations Received</th>
    <th>Qty of Alterations Received</th>
    <th>No. of Alterations Delivered</th>
    <th>Qty of Alterations Delivered</th>
    <th>No. of Alterations Pending</th>
    <th>Qty of Alterations Pending</th>
    <th>Pending S3 Verification</th>
  </tr>
</thead>

      <tbody>

      </tbody>
    </table>
  </main>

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

      const region = $('#region').val();
      const zone = $('#zone').val();
      const store = $('#storeName').val();
      const status = $('#remarkStatus').val();

      const realFrom = from;
      const realTo = to;

    //   const diffDays = (new Date(to) - new Date(from)) / (1000 * 60 * 60 * 24);
    //   if (diffDays > 7) {
    //     to = new Date(new Date(from).getTime() + 6 * 86400000).toISOString().slice(0, 10);
    //   }


      const diffDays = (new Date(to) - new Date(from)) / (1000 * 60 * 60 * 24);
if (diffDays > 7) {
  to = new Date(new Date(from).getTime() + 6 * 86400000).toISOString().slice(0, 10);
  $('#dateLimitNotice').show().html(
    `?? You can export full range data. Only 7 days of data is visible in the table.`
  );
} else {
  $('#dateLimitNotice').hide();
}



      $('#alterationTable').DataTable({
 destroy: true,
  processing: true,
  paging: true,
  // pageLength: 50,

  scrollX: true,
  scrollY: '400px',
  scrollCollapse: true,
  ordering: true,
  fixedHeader: true,
  searching: true,
  pagingType: 'simple_numbers', // compact pagination style
  
        ajax: {
          url: 'get_report_data_alteration.php',
          data: {
            from: from,
            to: to,
            real_from: realFrom,
            real_to: realTo,
            region: region,
            zone: zone,
            store: store,
            status: status
          },
          dataSrc: 'data'
        },
        "columns": [
  { "data": "Date" },
  { "data": "Store" },
  { "data": "Region" },
  { "data": "Zone" },
  { "data": "UsedStatus" },
  { "data": "TotalReceived" },
  { "data": "TotalQtyReceived" },
  { "data": "DeliveredCount" },
  { "data": "DeliveredQty" },
  { "data": "PendingCount" },
  { "data": "PendingQty" },
  { "data": "S3Pending" }
],
        createdRow: function (row, data) {

          if (data.UsedStatus === 'Not Used') {
    $(row).addClass('not-used');
}


          // if (data[5] === 'Not Used') {
          //   $(row).addClass('not-used');
          // }
        },
        order: [[0, 'asc'],[5, 'desc'],[1, 'asc']],
        // pageLength: 50
        "lengthMenu":[[100, 200, 500, -1], [100, 200, 500, "All"]],
      }),setTimeout(() => {
  const exportButton = `
    <div style="display:flex; justify-content:flex-end; gap: 10px;">
      <button onclick="exportExcel()" class="btn" style="background-color: #CD5D67; color:#fff;">Export CSV</button>
    </div>
  `;
  $('#alterationTable_wrapper .dataTables_filter').html(exportButton);
}, 100);

  
    }

    function exportExcel() {
    const from = $('#fromDate').val();
    const to = $('#toDate').val();
    const region = $('#region').val();
    const zone = $('#zone').val();
    const store = $('#storeName').val();
    const status = $('#remarkStatus').val();

    const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}&status=${status}`;
    const url = `alteration_report_excel.php?${params}`;

    // Use hidden iframe to avoid tab change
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






    // function exportExcel() {
    //   const from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
    //   const to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
    //   const region = $('#region').val();
    //   const zone = $('#zone').val();
    //   const store = $('#storeName').val();
    //   const status = $('#remarkStatus').val();

    //   const url = `export_report_excel.php?from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}&status=${status}`;
    //   window.open(url, '_blank');
    // }




//     function exportExcel() {
//   const from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
//   const to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
//   const region = $('#region').val();
//   const zone = $('#zone').val();
//   const store = $('#storeName').val();
//   const status = $('#remarkStatus').val();

//   // Build URL params
//   const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}&status=${status}`;

//   // Create temporary download link via blob 
//   fetch(`export_report_excel.php?${params}`)
//     .then(res => {

    //   if (!res.ok) throw new Error("Export failed.");
    //   return res.blob();
    // })
    // .then(blob => {
    //   const url = window.URL.createObjectURL(blob);
    //   const a = document.createElement('a');
    //   a.href = url;
    //   a.download = `alteration_report_${Date.now()}.csv`;
    //   document.body.appendChild(a);
    //   a.click();
    //   a.remove();
    //   window.URL.revokeObjectURL(url);
    // //   alert('Export completed!');
    // })
    // .catch(err => {
    //   console.error(err);
    // //   alert("Export failed.");
    // });
// }



    $('#filterForm').on('submit', function (e) {
  e.preventDefault();
  loadTable();
});


  </script>

  <?php include '../includes/footer.php'; ?>
</body>

</html>
