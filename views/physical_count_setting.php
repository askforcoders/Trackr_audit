<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>Physical Count Settings - Store Data Upload</title>

    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .custom-btn-red {
            background-color: #91171F;
            border-color: #91171F;
            color: #fff;
        }

        .custom-btn-red:hover {
            background-color: #7c121a;
            border-color: #7c121a;
            color: #fff;
        }

        .table th {
            background-color: #f8f9fc;
        }

        .main-card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">

        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">Physical Count Audit Settings</h1>
        </div>

        <div class="container-fluid">
            <ul class="nav nav-tabs nav-justified" id="settingsTabs" role="tablist">

                <li class="nav-item">
                    <a class="nav-link active" id="upload-tab" data-toggle="tab" href="#uploadPanel" role="tab">
                        Upload Excel
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="store-tab" data-toggle="tab" href="#storePanel" role="tab">
                        Store Data
                    </a>
                </li>

            </ul>

            <div class="tab-content mt-4" id="settingsTabsContent">

                <!-- ================= UPLOAD TAB ================= -->
                <div class="tab-pane fade show active" id="uploadPanel" role="tabpanel">

                    <div class="card main-card">

                        <div class="card-header bg-white font-weight-bold d-flex justify-content-between"
                            style="border-bottom:2px solid #91171F;">
                            <div>
                                <i class="fas fa-cloud-upload-alt mr-2" style="color:#91171F;"></i>
                                Upload Physical Count CSV
                            </div>
                            <a href="#" id="downloadSampleBtn" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-file-csv"></i> Sample CSV
                            </a>
                        </div>

                        <div class="card-body">

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Excel Format Required:</strong>
                                Columns must include:
                                <code>site_code, store_name, division, section_name, physical_count_value</code>
                            </div>

                            <form id="excelUploadForm" enctype="multipart/form-data">

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>
                                                <i class="far fa-calendar-alt"></i>
                                                Select Month
                                                <span class="text-danger">*</span>
                                            </label>
                                            <select name="month" id="uploadMonth" class="form-control" required>
                                                <option value="">--Choose Month--</option>
                                                <option value="January">January</option>
                                                <option value="February">February</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="June">June</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>
                                                <i class="fas fa-file-excel"></i>
                                                CSV File
                                            </label>
                                            <div class="custom-file">
                                                <input type="file" name="physical_count_file" id="auditFile"
                                                    class="custom-file-input" accept=".csv" required>
                                                <label class="custom-file-label" for="auditFile">
                                                    Choose file...
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <br>
                                        <button type="submit" class="btn custom-btn-red btn-block">
                                            <i class="fas fa-upload"></i>
                                            Upload & Process
                                        </button>
                                    </div>

                                </div>

                            </form>

                            <div id="uploadResultMsg" class="mt-3"></div>

                        </div>

                    </div>

                </div>

                <!-- ================= STORE DATA TAB ================= -->
                <div class="tab-pane fade" id="storePanel" role="tabpanel">

                    <div class="form-row mb-3">
                        <div class="col-md-4"></div>
                        <div class="col-md-2">
                            <label>Month</label>
                        </div>
                        <div class="col-md-2">
                            <select id="filterMonth" class="form-control">
                                <option value="">--Choose Month--</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                            </select>
                        </div>
                        <div class="col-md-2 align-self-end">
                            <button id="refreshStoreData" class="btn custom-btn-red">
                                <i class="fas fa-sync-alt"></i> Filter
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="storeGroupTable" class="table table-sm w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Month</th>
                                    <th>Site Code</th>
                                    <th>Store Name</th>
                                    <th>Division</th>
                                    <th>Section</th>
                                    <th>Physical Count Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="text-center">Loading data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>

    </main>

    <script>

        $(document).ready(function () {

            $('#uploadMonth, #filterMonth').select2({
                placeholder: "Select Month",
                width: '100%'
            });

            $('.custom-file-input').on('change', function () {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName);
            });

            loadStoreData();

        });

        // ================= SAMPLE CSV =================

        $('#downloadSampleBtn').on('click', function (e) {
            e.preventDefault();
            const sampleData = 
                "site_code,store_name,division,section_name,physical_count_value\n" +
                "S001,Central Mall,North,Electronics,120\n" +
                "S002,Mega Store,South,Groceries,130\n" +
                "S003,City Plaza,East,Clothing,125";
            const blob = new Blob([sampleData], { type: "text/csv" });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = "physical_count_sample.csv";
            link.click();
            URL.revokeObjectURL(link.href);
        });

        // ================= UPLOAD EXCEL/CSV =================

        $('#excelUploadForm').on('submit', function (e) {
            e.preventDefault();
            let month = $('#uploadMonth').val();
            let fileInput = $('#auditFile')[0].files[0];

            if (!month) {
                Swal.fire('Error', 'Please select month', 'error');
                return;
            }
            if (!fileInput) {
                Swal.fire('Error', 'Please select file', 'error');
                return;
            }

            let formData = new FormData();
            formData.append('month', month);
            formData.append('physical_count_file', fileInput);
            formData.append('action', 'upload_excel');

            Swal.fire({
                title: 'Uploading...',
                text: 'Processing CSV file',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '../controllers/physical_count_setting_controller.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (resp) {
                    Swal.close();
                    let json;
                    if (typeof resp === 'object') {
                        json = resp;
                    } else if (typeof resp === 'string') {
                        try {
                            json = JSON.parse(resp);
                        } catch (e) {
                            console.error('Parse error:', e);
                            Swal.fire('Error', 'Invalid response format', 'error');
                            return;
                        }
                    } else {
                        Swal.fire('Error', 'Unexpected response type', 'error');
                        return;
                    }

                    if (json.status === 'success') {
                        Swal.fire('Success!', json.message, 'success');
                        $('#excelUploadForm')[0].reset();
                        $('.custom-file-label').html('Choose file...');
                        $('#uploadResultMsg').html(
                            '<div class="alert alert-success">' + json.message + '</div>'
                        );
                        loadStoreData($('#filterMonth').val());
                        // Switch to store data tab
                        $('#store-tab').tab('show');
                    } else {
                        Swal.fire('Error', json.message, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close();
                    console.log('AJAX Error:', xhr.responseText);
                    Swal.fire('Error', 'Server error: ' + (xhr.responseText || error), 'error');
                }
            });
        });

        // ================= LOAD STORE DATA TABLE =================

        function loadStoreData(monthFilter = '') {
            let url = '../controllers/physical_count_setting_controller.php?action=get_store_data';
            if (monthFilter) {
                url += '&month=' + encodeURIComponent(monthFilter);
            }

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    $('#storeGroupTable tbody').html('<tr><td colspan="7" class="text-center">Loading data...</td></tr>');
                },
                success: function (response) {
                    if ($.fn.DataTable.isDataTable('#storeGroupTable')) {
                        $('#storeGroupTable').DataTable().destroy();
                    }

                    $('#storeGroupTable tbody').empty();

                    if (response.status == 'success') {
                        let data = response.data;
                        if (data.length == 0) {
                            $('#storeGroupTable tbody').html('<tr><td colspan="7" class="text-center">No data found</td></tr>');
                        } else {
                            let c = 1;
                            data.forEach(row => {
                                $('#storeGroupTable tbody').append(`
                                    <tr>
                                        <td>${c}</td>
                                        <td>${escapeHtml(row.month)}</td>
                                        <td>${escapeHtml(row.site_code)}</td>
                                        <td>${escapeHtml(row.store_name)}</td>
                                        <td>${escapeHtml(row.division)}</td>
                                        <td>${escapeHtml(row.section_name)}</td>
                                        <td>${escapeHtml(row.physical_count_value)}</td>
                                    </tr>
                                `);
                                c++;
                            });
                        }
                        $('#storeGroupTable').DataTable({
                            paging: true,
                            searching: true,
                            ordering: true,
                            pageLength: 25
                        });
                    } else {
                        $('#storeGroupTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Error loading data</td></tr>');
                    }
                },
                error: function () {
                    $('#storeGroupTable tbody').html('<tr><td colspan="7" class="text-center text-danger">Failed to load data</td></tr>');
                }
            });
        }

        // ================= FILTER BUTTON =================

        $('#refreshStoreData').on('click', function () {
            loadStoreData($('#filterMonth').val());
        });

        // ================= ESCAPE HTML =================

        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, function (m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

    </script>

</body>

</html>