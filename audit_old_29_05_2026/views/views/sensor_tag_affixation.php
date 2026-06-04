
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

       

                <div class="table-responsive">

                    <table class="table table-sm" id="sensorTable" width="100%">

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