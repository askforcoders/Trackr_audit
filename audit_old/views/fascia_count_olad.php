<?php
ob_start();
include '../includes/check.php';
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

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>

</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3  border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Fascia Count
            </h1>

            <?php
            if ($user_category == 'Audit Admin') { ?>
                <a href="fascia_count_setting.php" class="btn btn-primary">
                    Settings
                </a>
                <?php
            }
            ?>

        </div>
        <?php if ($user_category != 'Audit Admin') { ?>
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#creation_tab">
                        Creation
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#view_tab">
                        View
                    </a>
                </li>
            </ul>
        <?php } ?>

        <div class="tab-content pt-3">
            <?php if ($user_category != 'Audit Admin') { ?>
                <div class="tab-pane fade show active" id="creation_tab">
                    <form id="auditForm">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Audit Date</label>
                                <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input"
                                        data-target="#auditDatePicker" name="audit_date" id="audit_date" required />

                                    <div class="input-group-append" data-target="#auditDatePicker"
                                        data-toggle="datetimepicker">

                                        <div class="input-group-text">

                                            <i class="fa fa-calendar"></i>

                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label>Store Name</label>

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
                                    <?php } ?>
                                </select>

                            </div>

                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table ">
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
                         WHERE status='1' AND category='fascia_count'
                        ORDER BY sequence_no ASC,id ASC
                        
                        ");

                                    while ($setting = mysqli_fetch_assoc($settings)) {

                                        ?>

                                        <tr>

                                            <td>

                                                <?= $c; ?>

                                            </td>

                                            <td>
                                                <input type="text" name="division_group[]" class="form-control"
                                                    value="<?= $setting['category_1']; ?>" readonly>
                                            </td>

                                            <td>
                                                <input type="text" name="division[]" class="form-control"
                                                    value="<?= $setting['category_2']; ?>" readonly>
                                            </td>

                                            <td>
                                                <input type="number" name="plan_fascia[]" class="form-control plan_fascia"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                            </td>

                                            <td>
                                                <input type="number" name="actual_fascia[]" class="form-control actual_fascia"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                            </td>

                                            <td>
                                                <input type="number" name="variance_percent[]"
                                                    class="form-control variance_percent"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" readonly>
                                            </td>

                                            <td>
                                                <input type="number" name="max_marks[]" class="form-control max_marks"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                            </td>

                                            <td>
                                                <input type="number" name="marks[]" class="form-control marks"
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
                        <button type="submit" class="btn btn-primary btn-block">
                            Save Audit
                        </button>
                    </form>
                </div>
            <?php } ?>




            <!-- <div class="tab-pane fade" id="view_tab"> -->
            <div class="tab-pane fade <?php echo ($user_category == 'Audit Admin') ? 'show active' : ''; ?>"
                id="view_tab">
                <div class="mt-3">
                    <table class="table table-sm" id="viewTable" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Audit Date</th>
                                <th>Store</th>
                                <th>Division Group</th>
                                <th>Division</th>
                                <th>Plan</th>
                                <th>Actual</th>
                                <th>Variance</th>
                                <th>Max Marks</th>
                                <th>Marks</th>
                                <?php
                                if ($user_category != 'Audit Admin') {
                                    echo '<th>Action</th>';
                                } ?>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            if ($user_category != 'Audit Admin') {
                                $where = "WHERE m.auditor_id='$employee_code'";
                            } else {
                                $where = "WHERE 1=1";
                            }

                            $c = 1;
                            $query = mysqli_query($conn, "
                    SELECT
                        m.id,
                        m.audit_date,
                        m.store_id, 
                        s.store_name,
                        m.status,
                        d.division_group,
                        d.division_name,
                        d.plan_fascia,
                        d.actual_fascia,
                        d.variance_percent,
                        d.max_marks,
                        d.obtained_marks
                    FROM fascia_count_master m
                    JOIN fascia_count_details d
                    ON m.id = d.master_id
                    LEFT JOIN stores s
                    ON s.id = m.store_id
                    $where
                    ORDER BY m.id DESC
                    ");

                            while ($data = mysqli_fetch_assoc($query)) {
                                ?>

                                <tr>

                                    <td><?= $c ?></td>
                                    <td><?= $data['audit_date'] ?></td>
                                    <td><?= $data['store_name'] ?></td>
                                    <td><?= $data['division_group'] ?></td>
                                    <td><?= $data['division_name'] ?></td>
                                    <td><?= $data['plan_fascia'] ?></td>
                                    <td><?= $data['actual_fascia'] ?></td>
                                    <td><?= $data['variance_percent'] ?>%</td>
                                    <td><?= $data['max_marks'] ?></td>
                                    <td><?= $data['obtained_marks'] ?></td>

                                    <?php if ($user_category != 'Audit Admin') { ?>
                                        <td>
                                            <img src="../img/edit.png" width="25px" class="editBtn" style="cursor:pointer;"
                                                data-id="<?= $data['id']; ?>" data-audit_date="<?= $data['audit_date']; ?>"
                                                data-store_id="<?= $data['store_id']; ?>"
                                                data-division_group="<?= $data['division_group']; ?>"
                                                data-division="<?= $data['division_name']; ?>"
                                                data-plan="<?= $data['plan_fascia']; ?>"
                                                data-actual="<?= $data['actual_fascia']; ?>"
                                                data-variance="<?= $data['variance_percent']; ?>"
                                                data-max="<?= $data['max_marks']; ?>"
                                                data-marks="<?= $data['obtained_marks']; ?>">

                                        </td>
                                    <?php } ?>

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


        <div class="modal fade" id="editModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Edit Fascia Count
                        </h5>
                        <button class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>
                    <form id="editForm">
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Audit Date</label>

                                    <input type="date" name="edit_audit_date" id="edit_audit_date" class="form-control"
                                        readonly>

                                </div>

                                <div class="col-md-6">

                                    <label>Store</label>

                                    <select name="edit_store_id" id="edit_store_id" class="form-control">

                                        <?php

                                        $storeQuery = mysqli_query($conn, "
                                SELECT *
                                FROM stores wHERE status = 1
                                ORDER BY store_name ASC
                                ");

                                        while ($store = mysqli_fetch_assoc($storeQuery)) {
                                            ?>
                                            <option value="<?= $store['id']; ?>">
                                                <?= $store['store_name']; ?>
                                            </option>
                                        <?php } ?>

                                    </select>

                                </div>

                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <label>
                                        Division Group
                                    </label>
                                    <input type="text" name="edit_division_group" id="edit_division_group"
                                        class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Division
                                    </label>
                                    <input type="text" name="edit_division" id="edit_division" class="form-control"
                                        readonly>
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-md-6">
                                    <label>
                                        Plan Fascia
                                    </label>
                                    <input type="number" name="edit_plan" id="edit_plan" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Actual Fascia
                                    </label>
                                    <input type="number" name="edit_actual" id="edit_actual" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>

                            </div>

                            <br>

                            <div class="row">

                                <div class="col-md-6">
                                    <label>
                                        Variance %
                                    </label>
                                    <input type="number" name="edit_variance" id="edit_variance" class="form-control"
                                        readonly>
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Max Marks
                                    </label>

                                    <input type="number" name="edit_max_marks" id="edit_max" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label>
                                        Marks
                                    </label>
                                    <input type="number" name="edit_marks" id="edit_marks" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {
            $('#viewTable').DataTable();
            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD'
            });
            $('#auditDatePicker').datetimepicker('date', moment());
            $('#store_id').select2({
                width: '100%'
            });
        });

        $(document).on('keyup change', '.plan_fascia,.actual_fascia', function () {
            let row = $(this).closest('tr');
            let plan = parseInt(row.find('.plan_fascia').val()) || 0;
            let actual = parseInt(row.find('.actual_fascia').val()) || 0;
            let max = parseInt(row.find('.max_marks').val()) || 0;
            let variance = 0;
            if (plan > 0) {
                variance = ((actual - plan) / plan) * 100;
            }
            // integer value
            row.find('.variance_percent').val(parseInt(variance));
            let marks = 0;
            if (plan > 0) {
                if (actual >= plan) {
                    marks = max;
                } else {
                    marks = (actual / plan) * max;
                }
            }
            // integer value
            row.find('.marks').val(parseInt(marks));
        });


        $('#auditForm').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to save this audit?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    formData.append('action', 'save_audit');
                    $.ajax({
                        url: '../controllers/fascia_count_add_edit.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Saved Successfully',
                                    confirmButtonColor: '#91171f',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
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
        });

        $(document).on('click', '.editBtn', function () {
            $('#edit_id').val($(this).data('id'));
            $('#edit_audit_date').val($(this).data('audit_date'));
            $('#edit_store_id').val($(this).data('store_id')).trigger('change');
            $('#edit_division_group').val($(this).data('division_group'));
            $('#edit_division').val(
                $(this).data('division')
            );
            $('#edit_plan').val(
                $(this).data('plan')
            );
            $('#edit_actual').val(
                $(this).data('actual')
            );
            $('#edit_variance').val(
                $(this).data('variance')
            );

            $('#edit_max').val(
                $(this).data('max')
            );

            $('#edit_marks').val(
                $(this).data('marks')
            );
            $('#editModal').modal('show');
            $('#edit_plan, #edit_actual').trigger('change');

        });

        $(document).on(
            'keyup change',
            '#edit_plan,#edit_actual',
            function () {
                let plan = parseFloat($('#edit_plan').val()) || 0;
                let actual =
                    parseFloat($('#edit_actual').val()) || 0;
                let max =
                    parseFloat($('#edit_max').val()) || 0;
                let variance = 0;
                if (plan > 0) {
                    variance =
                        ((actual - plan) / plan) * 100;
                }

                $('#edit_variance').val(
                    variance.toFixed(2)
                );
                let marks = 0;
                if (actual >= plan) {
                    marks = max;
                } else {
                    marks = (actual / plan) * max;
                }
                $('#edit_marks').val(
                    marks.toFixed(2)
                );

            });

        $('#editForm').submit(function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to update this record?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Update it!'
            }).then((result) => {

                if (result.isConfirmed) {
                    let formData = $(this).serialize();
                    formData += '&action=update_audit';
                    $.ajax({
                        url: '../controllers/fascia_count_add_edit.php',
                        type: 'POST',
                        data: formData,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated Successfully',
                                    confirmButtonColor: '#91171f',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Update Failed',
                                    text: 'Something went wrong!'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Please try again later'
                            });
                        }
                    });
                }
            });
        });
    </script>

</body>

</html>