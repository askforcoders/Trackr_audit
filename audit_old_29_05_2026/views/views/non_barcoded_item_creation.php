<?php
include '../includes/check.php';
include '../includes/functions.php';

$main_id = $_GET['main_id'] ?? 0;
$store_id = $_GET['store_id'] ?? 507;

$draft_master = [];
$draft_details = [];

/* LOAD EXISTING DATA */
if ($main_id > 0) {

    $res = mysqli_query($conn, "
        SELECT *
        FROM non_barcoded_item_master
        WHERE id='$main_id'
    ");

    $draft_master = mysqli_fetch_assoc($res);

    if (!empty($draft_master)) {

        $store_id = $draft_master['store_id'];

        $res2 = mysqli_query($conn, "
            SELECT *
            FROM non_barcoded_item_details
            WHERE master_id='$main_id'
            ORDER BY id ASC
        ");

        while ($row = mysqli_fetch_assoc($res2)) {
            $draft_details[] = $row;
        }
    }
}

/* STORE NAME */
$res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
$store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Manual or Non-Barcoded Item</title>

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

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-nowrap align-items-center  pt-2 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Manual / Non-Barcoded Item
            </h1>
        </div>

        <form id="non_barcode">
            <input type="hidden" name="main_id" value="<?= $main_id; ?>">

            <div class="row">

                <div class="col-md-6">
                    <label>Audit Date</label>
                    <div class="input-group date" id="auditDatePicker" data-target-input="nearest">

                        <input type="text" class="form-control datetimepicker-input" data-target="#auditDatePicker"
                            name="audit_date" id="audit_date" value="<?= $draft_master['audit_date'] ?? ''; ?>"
                            required />

                        <div class="input-group-append" data-target="#auditDatePicker" data-toggle="datetimepicker">

                            <div class="input-group-text">
                                <i class="fa fa-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label>Store</label>
                    <select name="store_id" id="store_id" class="form-control" required>
                        <option value="<?= $store_id; ?>"><?= $store_name; ?></option>
                    </select>
                </div>

            </div>

            <hr>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Division</th>
                            <th>Section</th>
                            <th>Department</th>
                            <th>Sample Checked</th>
                            <th>Gaps Noted</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $c = 0;

                        $settings = mysqli_query($conn, "
                    SELECT *
                    FROM audit_settings
                    WHERE status='1'
                    AND category='non_barcoded_item'
                    ORDER BY sequence_no ASC,id ASC
                ");

                        while ($row = mysqli_fetch_assoc($settings)) {

                            $detail = $draft_details[$c] ?? [];
                            ?>

                            <tr>
                                <input type="hidden" name="detail_id[]" value="<?= $detail['id'] ?? 0; ?>">
                                <td><?= $c + 1; ?></td>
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
                                    <input type="number" name="gaps_noted[]" class="form-control gaps_noted"
                                        value="<?= $detail['gaps_noted'] ?? 0; ?>">
                                </td>

                            </tr>

                            <?php $c++;
                        } ?>

                        <!-- SUMMARY -->

                        <tr>
                            <td colspan="4" class="text-right">Total</td>
                            <td><input type="text" id="total_sample" class="form-control" readonly></td>
                            <td><input type="text" id="total_gap" class="form-control" readonly></td>
                        </tr>

                        <tr>
                            <td colspan="5" class="text-right">% Net Variance</td>
                            <td><input type="text" id="net_variance" class="form-control" readonly></td>
                        </tr>

                        <tr>
                            <td colspan="5" class="text-right">% Compliance</td>
                            <td><input type="text" id="compliance" class="form-control" readonly></td>
                        </tr>

                        <tr>
                            <td colspan="5" class="text-right">Score (out of 4)</td>
                            <td><input type="text" id="score" class="form-control" readonly></td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- <button type="submit" class="btn btn-primary btn-block">
            Save
        </button> -->

            <div class="row mt-3">
                <div class="col-md-8"></div>
                <div class="col-md-2">
                    <button type="button" id="draftBtn" class="btn btn-secondary btn-block">
                        Save Draft
                    </button>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        Save Final
                    </button>
                </div>

            </div>

        </form>

    </main>

    <script>

        $(document).ready(function () {

            $('#viewTable').DataTable();
            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            <?php if (!empty($draft_master['audit_date'])) { ?>

                $('#auditDatePicker').datetimepicker(
                    'date',
                    moment('<?= $draft_master['audit_date']; ?>')
                );

            <?php } else { ?>
                $('#auditDatePicker').datetimepicker('date', moment());
            <?php } ?>

            $('#store_id').select2({
                width: '100%'
            });
            calculateSummary();
        });

        /* CALCULATION */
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

            $('#net_variance').val(variance.toFixed(1) + '%');
            $('#compliance').val(compliance.toFixed(1) + '%');

            let score = 0;

            if (compliance >= 95) score = 4;
            else if (compliance >= 90) score = 3;
            else if (compliance >= 85) score = 2;
            else score = 1;

            $('#score').val(score);

        }


        $('#non_barcode').submit(function (e) {
            e.preventDefault();
            saveData(1); // FINAL
        });

        $('#draftBtn').click(function () {
            saveData(2); // DRAFT
        });

        function saveData(status) {
            let msg = status == 2 ? 'Save as Draft?' : 'Save Final?';
            Swal.fire({
                title: 'Confirm',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes'
            }).then((result) => {

                if (result.isConfirmed) {

                    let formData = new FormData($('#non_barcode')[0]);

                    formData.append('action', 'save_data');
                    formData.append('status', status);

                    formData.append('total_sample', $('#total_sample').val());
                    formData.append('total_gap', $('#total_gap').val());
                    formData.append('net_variance', $('#net_variance').val());
                    formData.append('compliance', $('#compliance').val());
                    formData.append('score', $('#score').val());

                    $.ajax({
                        url: '../controllers/non_barcoded_item_controller.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (res) {

                            if (res > 0) {

                                Swal.fire('Success',
                                    status == 2 ? 'Draft Saved' : 'Saved Successfully',
                                    'success'
                                ).then(() => {
                                    window.location.href = 'non_barcoded_item.php';
                                });

                            } else {
                                Swal.fire('Error', res, 'error');
                            }

                        }
                    });

                }

            });

        }

    </script>

</body>

</html>