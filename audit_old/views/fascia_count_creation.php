<?php
ob_start();

include '../includes/check.php';

$main_id = $_GET['main_id'] ?? 0;
$store_id = $_GET['store_id'] ?? 507;
$draft_master = [];
$draft_details = [];

/* LOAD DRAFT DATA */
if ($main_id > 0) {

    $master_query = mysqli_query($conn, "
        SELECT *
        FROM fascia_count_master
        WHERE id='$main_id'
    ");

    $draft_master = mysqli_fetch_assoc($master_query);

    if (!empty($draft_master)) {
        $store_id = $draft_master['store_id'];
        $details_query = mysqli_query($conn, "
            SELECT *
            FROM fascia_count_details
            WHERE master_id='$main_id'
            ORDER BY id ASC
        ");
        while ($row = mysqli_fetch_assoc($details_query)) {
            $draft_details[] = $row;
        }
    }
}

/* STORE NAME */
$res = mysqli_query($conn, "
    SELECT store_name
    FROM stores
    WHERE id='$store_id'
");

$store_name = ($row = mysqli_fetch_assoc($res))
    ? $row['store_name']
    : '';

?>

<!doctype html>
<html class="no-js" lang="en">

<head>

    <title>Fascia Count</title>

    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 38px;
            box-sizing: border-box;
        }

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

        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">

            <h1 class="pageHeading h2 ml-0">
                Fascia Count
            </h1>

            <?php if ($user_category == 'Audit Admin') { ?>

                <a href="fascia_count_setting.php" class="btn btn-primary">
                    Settings
                </a>

            <?php } ?>

        </div>

        <div>

            <form id="auditForm">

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

                        <label>Store Name</label>

                        <select name="store_id" id="store_id" class="form-control" required>

                            <option value="<?= $store_id; ?>">
                                <?= $store_name; ?>
                            </option>

                        </select>

                    </div>

                </div>

                <hr>

                <div class="table-responsive">

                    <table class="table">

                        <thead>

                            <tr>
                                <th width="5%">#</th>
                                <th>Division Group</th>
                                <th>Division</th>
                                <th>Plan Fascia</th>
                                <th>Actual Fascia</th>
                                <th>Variance %</th>
                                <th>Max</th>
                                <th>Marks</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $c = 1;

                            $settings = mysqli_query($conn, "
                        SELECT *
                        FROM audit_settings
                        WHERE status='1'
                        AND category='fascia_count'
                        ORDER BY sequence_no ASC,id ASC
                    ");

                            while ($setting = mysqli_fetch_assoc($settings)) {

                                $detail = $draft_details[$c - 1] ?? [];

                                ?>

                                <tr>

                                    <td><?= $c; ?></td>

                                    <td>
                                        <input type="hidden" name="detail_id[]" value="<?= $detail['id'] ?? 0; ?>">

                                        <input type="text" name="division_group[]" class="form-control"
                                            value="<?= $setting['category_1']; ?>" readonly>

                                    </td>

                                    <td>

                                        <input type="text" name="division[]" class="form-control"
                                            value="<?= $setting['category_2']; ?>" readonly>

                                    </td>

                                    <td>

                                        <input type="number" name="plan_fascia[]" class="form-control plan_fascia"
                                            value="<?= $detail['plan_fascia'] ?? ''; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

                                    </td>

                                    <td>

                                        <input type="number" name="actual_fascia[]" class="form-control actual_fascia"
                                            value="<?= $detail['actual_fascia'] ?? ''; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

                                    </td>

                                    <td>

                                        <input type="number" name="variance_percent[]" class="form-control variance_percent"
                                            value="<?= $detail['variance_percent'] ?? ''; ?>" readonly>

                                    </td>

                                    <td>

                                        <input type="number" name="max_marks[]" class="form-control max_marks"
                                            value="<?= $detail['max_marks'] ?? ''; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

                                    </td>

                                    <td>

                                        <input type="number" name="marks[]" class="form-control marks"
                                            value="<?= $detail['obtained_marks'] ?? ''; ?>"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>

                                    </td>

                                </tr>

                                <?php

                                $c++;

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

                <div class="row mt-3">

                    <div class="col-md-8"></div>

                    <div class="col-md-2">

                        <button type="button" id="draftBtn" class="btn btn-secondary btn-block">

                            Save Draft

                        </button>

                    </div>

                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary btn-block">

                            Save Audit

                        </button>

                    </div>

                </div>

            </form>

        </div>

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

        });


        $(document).on('keyup change',
            '.plan_fascia,.actual_fascia,.max_marks',
            function () {

                let row = $(this).closest('tr');

                let plan = parseInt(row.find('.plan_fascia').val()) || 0;

                let actual = parseInt(row.find('.actual_fascia').val()) || 0;

                let max = parseInt(row.find('.max_marks').val()) || 0;

                let variance = 0;

                if (plan > 0) {

                    variance = ((actual - plan) / plan) * 100;

                }

                row.find('.variance_percent').val(parseInt(variance));

                let marks = 0;

                if (plan > 0) {

                    if (actual >= plan) {

                        marks = max;

                    } else {

                        marks = (actual / plan) * max;

                    }

                }

                row.find('.marks').val(parseInt(marks));

            });


        function saveAudit(status) {

            let confirmText = status == 2
                ? 'Do you want to save this as draft?'
                : 'Do you want to save this audit?';

            Swal.fire({
                title: 'Are you sure?',
                text: confirmText,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    let form = document.getElementById('auditForm');

                    let formData = new FormData(form);

                    formData.append('action', 'save_audit');

                    formData.append('status', status);

                    $.ajax({

                        url: '../controllers/fascia_count_add_edit.php',

                        type: 'POST',

                        data: formData,

                        processData: false,

                        contentType: false,

                        success: function (response) {

                            if (response > 0) {

                                Swal.fire({

                                    icon: 'success',

                                    title: status == 2
                                        ? 'Draft Saved Successfully'
                                        : 'Saved Successfully',

                                    confirmButtonColor: '#91171f',

                                    confirmButtonText: 'OK'

                                }).then(() => {

                                    if (status == 2) {

                                        window.location.href =
                                            'facia_count_creation.php?main_id=' + response;

                                    } else {

                                        window.location.href = 'fascia_count.php';

                                    }

                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Data not saved',
                                    confirmButtonColor: '#91171f',
                                    confirmButtonText: 'OK'
                                });

                            }

                        },

                        error: function () {

                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Please try again later',
                                confirmButtonColor: '#91171f',
                                confirmButtonText: 'OK'
                            });

                        }

                    });

                }

            });

        }


        $('#auditForm').submit(function (e) {

            e.preventDefault();

            saveAudit(1);

        });


        $('#draftBtn').click(function () {

            saveAudit(2);

        });

    </script>

</body>

</html>