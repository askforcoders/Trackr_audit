<?php ob_start();

include '../includes/check.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>TrackR - Filtered Report Download</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .report-box {
            background-color: #91171F;
            padding: 20px;
            border-radius: 10px;
            color: white;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .download-icon {
            font-size: 22px;
            margin-top: 10px;
            color: white;
        }
    </style>
</head>
<body>
<main class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
       <h1 class="pageHeading h2">Track-R Reports</h1>
    </div>

    <div class="row">
        <?php
        $reportList = [
            "alteration_report" => "Alteration Report",
            "footfall_report" => "Footfall Report",
             "exchange_report" => "Exchange Report",
             "generator_report" => "Generator Report",
            "grc_report" => "GRC Report",
            "local_procurement" => "Local Procurement Report",
            "key_report" => "Key Movement Report ",
               "lost_found_report" => "Lost & Found Report",
               "scrap_records_report" => "Scrap Report",
                "hk_sg_report" => "Hk & SG Report",
                "visitor_report"=>"Visitor Report",
                  "electricity_report" => "Electricity Report",
                 "grt_report" => "GRT Report",
                    "pi_report" => "PI Report",
                   "dsd_inward_report" => "DSD Inward Report",
                   "global_count_report" => "Global Count Report"             
        ];

        foreach ($reportList as $key => $label) {
            echo "<div class='col-md-3'>
                    <div class='report-box'>
                        <h5>$label</h5>
                        <a href='javascript:void(0)' onclick=\"openDateModal('$key')\">
                            <i class='fas fa-download download-icon'></i>
                        </a>
                    </div>
                  </div>";
        }
        ?>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="dateRangeModal" tabindex="-1" role="dialog" aria-labelledby="dateRangeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="dateRangeForm" method="POST" action="download_report.php">
      <input type="hidden" name="report_name" id="report_name">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Select Date Range (Max 31 Days)</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">

    <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="zone">Zone</label>
                                <select id="zone" name="zone" class="form-control">
                                    <option value="">All</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="region">Region</label>
                                <select id="region" name="region" class="form-control">
                                    <option value="">All</option>
                                </select>
                            </div>

                        </div>


       <!-- From Date -->
<div class="input-group date" id="from_date_picker" data-target-input="nearest">
    <input type="text" class="form-control datetimepicker-input"
        data-target="#from_date_picker" id="from_date" name="from_date" required />
    <div class="input-group-append" data-target="#from_date_picker" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
    </div>
</div>

<!-- To Date -->
<div class="input-group date" id="to_date_picker" data-target-input="nearest" style="margin-top:10px;">
    <input type="text" class="form-control datetimepicker-input"
        data-target="#to_date_picker" id="to_date" name="to_date" required />
    <div class="input-group-append" data-target="#to_date_picker" data-toggle="datetimepicker">
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
    </div>
</div>


  </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Download</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
$(function () {
    const today = moment().endOf('day');

    // FROM DATE Picker
    $('#from_date_picker').datetimepicker({
        format: 'YYYY-MM-DD',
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

    // TO DATE Picker
    $('#to_date_picker').datetimepicker({
        format: 'YYYY-MM-DD',
        useCurrent: false, // Prevent default to today's date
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



$('#from_date_picker').on("change.datetimepicker", function (e) {
    const fromDate = e.date;

    if (!fromDate) return;

    const today = moment().endOf('day');
    const maxToDate = moment(fromDate).clone().add(30, 'days');
    const toMax = maxToDate.isAfter(today) ? today : maxToDate;

    // Reset constraints before applying new ones
    const $toPicker = $('#to_date_picker');
    if ($toPicker.data('datetimepicker')) {
        // 🧹 Clear both before setting to prevent conflict
        $toPicker.datetimepicker('minDate', false);
        $toPicker.datetimepicker('maxDate', false);

        // ✅ Only apply if fromDate <= toMax
        if (fromDate.isSameOrBefore(toMax)) {
            $toPicker.datetimepicker('minDate', fromDate);
            $toPicker.datetimepicker('maxDate', toMax);
            $toPicker.datetimepicker('date', fromDate); // Optional: auto fill
        } else {
            console.warn('Skipped setting invalid date range');
        }
    }
});


});


    $(document).ready(function () {
    $('#dateRangeForm').on('submit', function (e) {
        e.preventDefault();

        const fromVal = $('#from_date').val();
        const toVal = $('#to_date').val();

        // const from = new Date(fromVal);
        // const to = new Date(toVal);
        // const today = new Date();
        // today.setHours(0, 0, 0, 0);
        // const diff = (to - from) / (1000 * 60 * 60 * 24);

        // if (!fromVal || !toVal || isNaN(diff) || diff < 0 || diff > 31 || to > today || from > today) {
        //     alert("Invalid date range. To date must be within 31 days from From date and not in the future.");
        //     return;
        // }



const from = new Date(fromVal);
const to = new Date(toVal);

// Normalize all dates to midnight
from.setHours(0, 0, 0, 0);
to.setHours(0, 0, 0, 0);

const today = new Date();
today.setHours(0, 0, 0, 0); // Normalize today

const diff = (to - from) / (1000 * 60 * 60 * 24)+ 1; // no +1 if you want exact difference

if (!fromVal || !toVal || isNaN(diff) || diff < 0 || diff > 31 || to > today || from > today) {
    alert("Invalid date range. To date must be within 31 days from From date and not in the future.");
    return;
}


        const formData = $(this).serialize();

        $.ajax({
            url: '../controllers/download_report.php',
            type: 'POST',
            data: formData,
            xhrFields: {
                responseType: 'blob' // to handle file download
            },
            success: function (blob, status, xhr) {
                const disposition = xhr.getResponseHeader('Content-Disposition');
                let filename = "report.csv";

                if (disposition && disposition.indexOf('filename=') !== -1) {
                    filename = disposition.split('filename=')[1].replace(/["']/g, '');
                }

                const link = document.createElement('a');
                const url = window.URL.createObjectURL(blob);
                link.href = url;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);

                $('#dateRangeModal').modal('hide');
            },
            error: function () {
                alert('Error generating report. Please try again.');
            }
        });
    });


//////////////////////////////03-07-2025 STRAT////////////////////////////////////////
       // Initialize Select2
            $('#zone').select2({
                placeholder: 'Select Zone',
                allowClear: true,
                width: '100%'
            });

            $('#region').select2({
                placeholder: 'Select Region',
                allowClear: true,
                width: '100%'
            });

            // Load all Zones on page load
            loadZones();

            // When Zone changes, load Regions
            $('#zone').on('change', function () {
                const selectedZone = $(this).val();
                if (selectedZone) {
                    loadRegions(selectedZone);
                } else {
                    clearRegionDropdown();
                }
            });





//////////////////////////03-07-2025 END///////////////////////////////////////////
});  // DOCUMENT. READY END




   function loadZones() {
            $.ajax({
                url: 'fetch_zones_regions.php',
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    let zoneDropdown = $('#zone');
                    zoneDropdown.empty().append('<option value="">All</option>');

                    $.each(data.zones, function (index, zone) {
                        zoneDropdown.append('<option value="' + zone + '">' + zone + '</option>');
                    });

                    zoneDropdown.trigger('change.select2');
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching zones:", error);
                }
            });
        }

        function loadRegions(zone) {
            $.ajax({
                url: 'fetch_zones_regions.php',
                type: 'GET',
                data: { zone: zone },
                dataType: 'json',
                success: function (data) {
                    let regionDropdown = $('#region');
                    regionDropdown.empty().append('<option value="">All</option>');

                    $.each(data.regions, function (index, region) {
                        regionDropdown.append('<option value="' + region + '">' + region + '</option>');
                    });

                    regionDropdown.trigger('change.select2');
                },
                error: function (xhr, status, error) {
                    console.error("Error fetching regions:", error);
                }
            });
        }

        function clearRegionDropdown() {
            let regionDropdown = $('#region');
            regionDropdown.empty().append('<option value="">All</option>');
            regionDropdown.trigger('change.select2');
        }


/////////////////////////////////////////////////////////////////









function openDateModal(reportName) {
    const today = moment();

    $('#report_name').val(reportName.toLowerCase());
    $('#from_date').val('');
    $('#to_date').val('');

    // Clean both date pickers
    // $('#from_date_picker').datetimepicker('minDate', false).datetimepicker('maxDate', false).datetimepicker('date', today);
    // $('#to_date_picker').datetimepicker('minDate', false).datetimepicker('maxDate', false).datetimepicker('date', today);


        const selectedRegion = $('#region').val();
            const selectedZone = $('#zone').val();

            $('#dateRangeModal').data('region', selectedRegion);
            $('#dateRangeModal').data('zone', selectedZone);



$('#from_date_picker').datetimepicker('minDate', false);
$('#from_date_picker').datetimepicker('maxDate', false);
$('#from_date_picker').datetimepicker('date', today);



    $('#dateRangeModal').modal('show');
}


</script>
</body>
</html>
