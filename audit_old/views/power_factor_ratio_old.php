
<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <title>Power Factor Ratio</title>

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
                Power Factor Ratio
            </h1>

            <?php
            if ($user_category == 'Audit Admin') {
                ?>
                <a href="power_factor_ratio_setting.php" class="btn btn-primary">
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
                    <form id="powerForm" autocomplete="off">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Audit Date</label>
                                <div class="input-group date" id="auditDatePicker" data-target-input="nearest">

                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#auditDatePicker" name="audit_date" required>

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
                            <table class="table">

                                <thead>

                                    <tr>

                                        <th width="20%">Bill Month</th>
                                        <th>Description</th>
                                        <th width="18%">Unit of measurement</th>
                                        <th width="20%">Value</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    $query = mysqli_query($conn, "
                                        SELECT *
                                        FROM audit_settings
                                        WHERE status='1'
                                        AND category='power_factor_ratio'
                                        ORDER BY sequence_no ASC,id ASC
                                        ");
                                    while ($row = mysqli_fetch_assoc($query)) {

                                        ?>

                                        <tr>

                                            <!-- <td>
                                                <input type="text" name="bill_month[]" class="form-control">

                                            </td> -->

                                            <td>
                                        <?php $picker_id = "billDatePicker_" . $row['id']; ?>
                                        <div class="input-group date"
                                            id="<?= $picker_id; ?>"
                                            data-target-input="nearest">

                                            <input type="text"
                                                name="bill_month[]"
                                                class="form-control datetimepicker-input"
                                                data-target="#<?= $picker_id; ?>">

                                            <div class="input-group-append"
                                                data-target="#<?= $picker_id; ?>"
                                                data-toggle="datetimepicker">

                                                <div class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                                </div>

                                            </div>

                                        </div>

                                        </td>
                                            <td>
                                                <input type="text" name="description[]" class="form-control"
                                                    value="<?= $row['category_1']; ?>" readonly>
                                            </td>

                                            <td>
                                                <input type="text" name="unit_measurement[]" class="form-control"
                                                    value="<?= $row['category_2']; ?>" readonly>
                                            </td>

                                            <td>

                                                <?php
                                                $desc = $row['category_2'];

                                                $readonly = '';

                                                if (
                                                    $desc == 'Power Factor ratio (A/B)' ||
                                                    $desc == 'Energy Lost (B-A)' ||
                                                    $desc == 'PF Loss - Amount (in Rs.)'
                                                ) {
                                                    $readonly = 'readonly';
                                                }
                                                ?>

                                                <input type="number" step="0.01" name="value[]"
                                                    class="form-control valueField " data-description="<?= $desc; ?>"
                                                    <?= $readonly; ?> required>
                                            </td>
                                        </tr>

                                        <?php

                                    }

                                    ?>

                                    <!-- <tr>

                                        <td colspan="3" class="redBox">
                                            Estimated Annual Loss (in Rs.)
                                        </td>

                                        <td>
                                            <input type="text" id="annual_loss" class="form-control" readonly>

                                        </td>

                                    </tr> -->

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
                    <table class="table" id="powerTable" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Audit Date</th>
                                <th>Code</th>
                                <th>Store</th>
                                <th>Bill Month</th>
                                <th>Description</th>
                                <th>Unit</th>
                                <th>Value</th>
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
                    d.bill_month,
                    d.description,
                    d.unit_measurement,
                    d.value
                    FROM power_factor_ratio_master m
                    LEFT JOIN power_factor_ratio_details d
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
                                        <?= $row['power_code']; ?>
                                    </td>
                                    <td>
                                        <?= $row['store_name']; ?>
                                    </td>
                                    <td>
                                        <?= $row['bill_month']; ?>
                                    </td>
                                    <td>
                                        <?= $row['description']; ?>
                                    </td>
                                    <td>
                                        <?= $row['unit_measurement']; ?>
                                    </td>
                                    <td>
                                        <?= $row['value']; ?>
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
            $('#powerTable').DataTable({
                responsive: true
            });

$('[id^="billDatePicker_"]').datetimepicker({
    format: 'YYYY-MM-DD',
    allowInputToggle: true
});
        });

   
        /* =========================================================
        CALCULATION
        ========================================================= */

        // $(document).on('keyup change', '.valueField', function () {
        //     calculatePowerFactor();

        // });

        function getValue(description) {
            let value = 0;
            $('.valueField').each(function () {
                if ($(this).data('description') == description) {
                    value = parseFloat($(this).val()) || 0;
                }
            });
            return value;
        }

        function setValue(description, value) {
            $('.valueField').each(function () {
                if ($(this).data('description') == description) {
                    $(this).val(value);
                }
            });
        }

        // function calculatePowerFactor() {
        //     let powerConsumed = getValue('Power Consumed (A)');
        //     let powerSupplied = getValue('Power Supplied (B)');
        //     let billRate = getValue('Highest Unit Rate');
        //     let ratio = 0;
        //     if (powerSupplied > 0) {
        //         ratio = powerConsumed / powerSupplied;
        //     }

        //     setValue('Power Factor ratio (A/B)', ratio.toFixed(2));
        //     let energyLost = powerSupplied - powerConsumed;
        //     setValue('Energy Lost (B-A)', energyLost.toFixed(2));
        //     let pfLoss = energyLost * billRate;
        //     setValue('PF Loss - Amount (in Rs.)', pfLoss.toFixed(2));
        //     let annualLoss = pfLoss * 12;
        //     $('#annual_loss').val(annualLoss.toFixed(2));
        // }

        /* =========================================================
        SAVE
        ========================================================= */

        $('#powerForm').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to submit this form?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes Submit'

            }).then((result) => {

                if (result.isConfirmed) {

                    let formData = new FormData($('#powerForm')[0]);

                    formData.append('annual_loss', $('#annual_loss').val());

                    formData.append('action', 'save_data');

                    $.ajax({

                        url: '../controllers/power_factor_ratio_controller.php',

                        type: 'POST',

                        data: formData,

                        processData: false,
                        contentType: false,

                        success: function (response) {

                            if (response == 1) {

                                Swal.fire({

                                    icon: 'success',
                                    title: 'Success',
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