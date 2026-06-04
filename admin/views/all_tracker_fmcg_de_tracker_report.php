<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>TrackR -FMCG D&E Tracker Report</title>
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
            color: #d9534f !important;
            /* Bootstrap 'danger' red */
            font-weight: bold;
        }

        .unusual-pf {
            color: #f0ad4e !important;
            /* Bootstrap 'warning' orange */
            font-weight: bold;
        }

        .no-data {
            color: #6c757d !important;
            /* Bootstrap 'secondary' grey */
            font-weight: bold;
        }
    </style>

</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">FMCG D&E Tracker Report </h1>
        </div>

        <div class="card">
            <div class="card-header">

                <!-- Search Form -->
                <form id="filterForm">
                    <div class="row">
                        <div class="col-md-2">

                            <div class="form-group">
                                <label>From Date:</label>
                                <div class="input-group date" id="fromDatePicker" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" id="fromDate"
                                        name="fromDate" data-target="#fromDatePicker" required />
                                    <div class="input-group-append" data-target="#fromDatePicker"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="col-md-2">

                            <div class="form-group">
                                <label>To Date:</label>
                                <div class="input-group date" id="toDatePicker" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" id="toDate"
                                        name="toDate" data-target="#toDatePicker" required />
                                    <div class="input-group-append" data-target="#toDatePicker"
                                        data-toggle="datetimepicker">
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
                            <select id="storeName" name="storeName" placeholder="Enter store name"
                                class="form-control"></select>
                        </div>



                        <div class="col-md-2">
                            <label>Search :</label>
                              <button type="submit" class="btn btn-block"
                                style="background-color: #CD5D67; color:#fff;">Filter</button>
                        </div>
                        
                    </div>




                </form>


            </div>
        </div>
        <br>
        <p id="dateLimitNotice" align="center"></p>

        <iframe id="download_iframe" style="display: none;"></iframe>
        <table id="fmcgTable" class="table table-sm table-bordered display nowrap " style="width:100%">

            <thead>
                <tr>
                </tr>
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




$(document).ready(function () {



 initializeDateRangePicker('#fromDatePicker', '#toDatePicker'); // ✅ Add this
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

            $('#fmcgTable').DataTable({
                destroy: true,
                serverSide: true,
                processing: true,
                scrollX: true,
                scrollY: '400px',
                scrollCollapse: true,
                // pageLength: 50,
                "lengthMenu": [[100, 300, 500], [100, 300, 500]],
                dom: '<"top d-flex justify-content-between align-items-center mb-2"l<"exportBtnArea">>rt<"bottom"ip><"clear">',
                ajax: {
                    url: '../controllers/all_tracker_datatable_fmcg_cont.php',
                    type: 'POST',
                    data: function (d) {
                        d.from = from;
                        d.to = to;
                        d.region = region;
                        d.zone = zone;
                        d.store = store;
                    }
                },

                "columns": [
    { data: "fmcg_date", title: "Date" },
        { data: "Store", title: "Store" },
        { data: "Region", title: "Region" },
        { data: "Zone", title: "Zone" },
        { data: "division", title: "Division" },
        { data: "barcode", title: "Barcode" },
        { data: "reason", title: "Reasons" },
         { data: "damage_qty", title: "Damage Quantity" },
        {data:"month_expiry",title:"Month Expiry"},
        { data: "remarks", title: "Remark" },
        { data: "s1", title: "S1 Name" },
        { data: "s1_created_on", title: "S1 Created On" }
],
                  initComplete: function () {
  $('.exportBtnArea').html(`
    <div style="display: flex; justify-content: flex-end;">
      <button onclick="exportExcel()" class="btn btn-sm" style="background-color: #CD5D67; color:#fff;">Export CSV</button>
    </div>
  `);
}
            });

        }

        function exportExcel() {
            const from = $('#fromDate').val();
            const to = $('#toDate').val();
            const region = $('#region').val();
            const zone = $('#zone').val();
            const store = $('#storeName').val();

            const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;
            const url = `../controllers/all_tracker_fmcg_report_excel.php?${params}`;
            // Trigger download without opening new tab
            let iframe = document.getElementById('download_iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'download_iframe';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }

            iframe.src = url;
        }

        // function exportExcel() {
        //     const from = $('#fromDate').val() || new Date().toISOString().slice(0, 10);
        //     const to = $('#toDate').val() || new Date().toISOString().slice(0, 10);
        //   const region = $('#region').val();
        //   const zone = $('#zone').val();
        //   const store = $('#storeName').val();

        //   const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}`;
        //   const url = `generator_report_excel.php?${params}`;

        //   // Create or reuse hidden iframe
        //   let iframe = document.getElementById('download_iframe');
        //   if (!iframe) {
        //     iframe = document.createElement('iframe');
        //     iframe.id = 'download_iframe';
        //     iframe.style.display = 'none';
        //     document.body.appendChild(iframe);
        //   }
        //   iframe.src = url;
        // }

        // function exportExcel() {
        //     const from = $('#fromDate').val();
        //     const to = $('#toDate').val();
        //     const region = $('#region').val();
        //     const zone = $('#zone').val();
        //     const store = $('#storeName').val();
        //     const status = $('#remarkStatus').val();

        //     const params = `from=${from}&to=${to}&region=${region}&zone=${zone}&store=${store}&status=${status}`;
        //     const url = `generator_report_excel.php?${params}`;

        //     window.open(url); // trigger download
        // }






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