<!-- sensor_tag_affixation.php -->

<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <title>Sample Sensormatic Tags Affixation</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">

        <div class="d-flex justify-content-between flex-nowrap align-items-center pt-2 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 mb-0 ml-0">
                Sample Sensormatic Tags Affixation
            </h1>

            <?php
            if ($user_category == 'Audit Admin') {
                ?>
                <a href="sensor_tag_affixation_setting.php" class="btn btn-primary">
                    <i class="fa fa-cog"></i> Settings
                </a>
                <?php
            }
            ?>

        </div>

        <?php
        if ($user_category != 'Audit Admin') {
            ?>
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#creation_tab">
                        Creation
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#view_tab">
                        Existing Data
                    </a>
                </li>
            </ul>

            <?php
        }
        ?>

        <div class="tab-content pt-3">

            <!-- =========================================================
        CREATION TAB
        ========================================================== -->

            <?php
            if ($user_category != 'Audit Admin') {
                ?>
                <div class="tab-pane fade show active" id="creation_tab">
                    <form id="sensorForm" autocomplete="off">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Audit Date</label>
                                <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#auditDatePicker" name="audit_date" id="audit_date" required>
                                    <div class="input-group-append" data-target="#auditDatePicker"
                                        data-toggle="datetimepicker">
                                        <div class="input-group-text">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Store</label>
                                <select name="store_id" id="store_id" class="form-control" required>
                                    <option value="">
                                        Select Store
                                    </option>
                                    <?php
                                    $storeQuery = mysqli_query($conn, "
                                SELECT id,store_name
                                FROM stores
                                ORDER BY store_name ASC
                                ");
                                    while ($store = mysqli_fetch_assoc($storeQuery)) {
                                        ?>
                                        <option value="<?= $store['id']; ?>">
                                            <?= $store['store_name']; ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th width="5%">S.No.</th>
                                        <th>Division</th>
                                        <th>Section</th>
                                        <th>Department</th>
                                        <th>Sample Checked</th>
                                        <th>Gaps Noted</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $c = 1;
                                    $settings = mysqli_query($conn, "
                            SELECT *
                            FROM audit_settings
                            WHERE status='1'
                            AND category='sensor_tag_affixation'
                            ORDER BY sequence_no ASC,id ASC
                            ");

                                    while ($row = mysqli_fetch_assoc($settings)) {
                                        ?>
                                        <tr>
                                            <td>
                                                <?= $c; ?>
                                            </td>
                                            <td>
                                                <input type="text" name="division[]" class="form-control"
                                                    value="<?= $row['category_1']; ?>" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="section[]" class="form-control"
                                                    value="<?= $row['category_2']; ?>" readonly>

                                            </td>

                                            <td>

                                                <input type="text" name="department[]" class="form-control"
                                                    value="<?= $row['category_3']; ?>" readonly>

                                            </td>

                                            <td>

                                                <input type="number" name="sample_checked[]" class="form-control sample_checked"
                                                    value="<?= $row['category_4']; ?>" readonly>

                                            </td>

                                            <td>

                                                <input type="number" name="gaps_noted[]"
                                                    class="form-control gaps_noted yellowBox" value="0" min="0" required>

                                            </td>

                                        </tr>

                                        <?php

                                        $c++;

                                    }

                                    ?>

                                    <!-- TOTAL -->

                                    <tr class="summaryBox">

                                        <td colspan="4" class="text-right">
                                            Total
                                        </td>

                                        <td>
                                            <input type="text" id="total_sample" class="form-control" readonly>
                                        </td>

                                        <td>
                                            <input type="text" id="total_gap" class="form-control" readonly>
                                        </td>

                                    </tr>

                                    <!-- NET VARIANCE -->

                                    <tr class="summaryBox">

                                        <td colspan="5" class="text-right">
                                            % Net Variance
                                        </td>

                                        <td>

                                            <input type="text" id="net_variance" class="form-control" readonly>

                                        </td>

                                    </tr>

                                    <!-- COMPLIANCE -->

                                    <tr class="summaryBox">

                                        <td colspan="5" class="text-right">
                                            % Compliance
                                        </td>

                                        <td>

                                            <input type="text" id="compliance" class="form-control" readonly>

                                        </td>

                                    </tr>

                                    <!-- SCORE -->

                                    <tr class="summaryBox">

                                        <td colspan="5" class="text-right">
                                            Score
                                        </td>

                                        <td>

                                            <input type="text" id="score" class="form-control" readonly>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Save
                        </button>

                    </form>

                </div>

                <?php
            }
            ?>

            <!-- =========================================================
        VIEW TAB
        ========================================================== -->

            <div class="tab-pane fade <?php echo ($user_category == 'Audit Admin') ? 'show active' : ''; ?>"
                id="view_tab">

                <div class="table-responsive">

                    <table class="table" id="sensorTable" width="100%">

                        <thead>

                            <tr>

                                <th>#</th>
                                <th>Audit Date</th>
                                <th>Code</th>
                                <th>Store</th>
                                <th>Division</th>
                                <th>Section</th>
                                <th>Department</th>
                                <th>Sample Checked</th>
                                <th>Gap</th>
                                <th>Compliance</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $c = 1;

                            if ($user_category != 'Audit Admin') {
                                $where = "WHERE m.auditor_id='$employee_code'";
                            } else {
                                $where = "WHERE 1=1";
                            }

                            $query = mysqli_query($conn, "
                    SELECT
                    m.*,
                    s.store_name,
                    d.division,
                    d.section,
                    d.department,
                    d.sample_checked,
                    d.gaps_noted,
                    d.compliance

                    FROM sensor_tag_affixation_master m

                    LEFT JOIN sensor_tag_affixation_details d
                    ON m.id=d.master_id

                    LEFT JOIN stores s
                    ON s.id=m.store_id

                    $where

                    ORDER BY m.id DESC
                    ");

                            while ($row = mysqli_fetch_assoc($query)) {

                                ?>

                                <tr>

                                    <td><?= $c; ?></td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($row['audit_date'])); ?>
                                    </td>

                                    <td>
                                        <?= $row['sensor_code']; ?>
                                    </td>

                                    <td>
                                        <?= $row['store_name']; ?>
                                    </td>

                                    <td>
                                        <?= $row['division']; ?>
                                    </td>

                                    <td>
                                        <?= $row['section']; ?>
                                    </td>

                                    <td>
                                        <?= $row['department']; ?>
                                    </td>

                                    <td>
                                        <?= $row['sample_checked']; ?>
                                    </td>

                                    <td>
                                        <?= $row['gaps_noted']; ?>
                                    </td>

                                    <td>
                                        <?= $row['compliance']; ?>%
                                    </td>

                                </tr>

                                <?php

                                $c++;

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

    <script>

        $(document).ready(function () {

            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            $('#auditDatePicker').datetimepicker('date', moment());

            $('#store_id').select2({
                width: '100%'
            });

            $('#sensorTable').DataTable({
                responsive: true
            });

            calculateSummary();

        });

        /* =========================================================
        CALCULATION
        ========================================================= */

        $(document).on('keyup change', '.gaps_noted', function () {
            calculateSummary();
        });

        function calculateSummary() {
            let totalSample = 0;
            let totalGap = 0;
            $('.sample_checked').each(function () {
                totalSample += parseFloat($(this).val()) || 0;
            });

            $('.gaps_noted').each(function () {
                totalGap += parseFloat($(this).val()) || 0;
            });

            $('#total_sample').val(totalSample);
            $('#total_gap').val(totalGap);

            let variance = 0;
            let compliance = 0;
            if (totalSample > 0) {
                variance = (totalGap / totalSample) * 100;
                compliance = 100 - variance;
            }

            $('#net_variance').val(variance.toFixed(2) + '%');
            $('#compliance').val(compliance.toFixed(2) + '%');
            let score = 0;
            if (compliance >= 95) {
                score = 3;
            }
            else if (compliance >= 90) {
                score = 2;
            }
            else {
                score = 1;
            }
            $('#score').val(score);

        }

        /* =========================================================
        SAVE DATA
        ========================================================= */

        $('#sensorForm').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to submit this form?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Submit'

            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    formData.append('total_sample', $('#total_sample').val());
                    formData.append('total_gap', $('#total_gap').val());
                    formData.append('net_variance', $('#net_variance').val());
                    formData.append('compliance', $('#compliance').val());
                    formData.append('score', $('#score').val());
                    formData.append('action', 'save_data');
                    $.ajax({
                        url: '../controllers/sensor_tag_affixation_controller.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    confirmButtonColor: '#91171f',
                                    text: 'Saved Successfully'
                                }).then(() => {
                                    location.reload();

                                });
                            }
                            else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response

                                });
                            }
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>