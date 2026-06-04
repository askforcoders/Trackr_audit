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
                        <th>Status</th>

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


                        $current_status = $data['status'] == 1
                            ? '<span class="badge badge-success">Complete</span>'
                            : '<span class="badge badge-warning">Draft</span>';

                        if ($user_category != 'Audit Admin' && $data['status'] == 2) {

                            $status = '<a href="fascia_count_creation.php?main_id=' . $data['id'] . '">
                    ' . $current_status . '
               </a>';

                        } else {

                            $status = $current_status;

                        }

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
                            <td><?= $status ?></td>


                            <?php if ($user_category != 'Audit Admin') { ?>
                                <td>
                                    <img src="../img/edit.png" width="25px" class="editBtn" style="cursor:pointer;"
                                        data-id="<?= $data['id']; ?>" data-audit_date="<?= $data['audit_date']; ?>"
                                        data-store_id="<?= $data['store_id']; ?>"
                                        data-division_group="<?= $data['division_group']; ?>"
                                        data-division="<?= $data['division_name']; ?>" data-plan="<?= $data['plan_fascia']; ?>"
                                        data-actual="<?= $data['actual_fascia']; ?>"
                                        data-variance="<?= $data['variance_percent']; ?>" data-max="<?= $data['max_marks']; ?>"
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
            $('#edit_store_id').select2({
                placeholder: "Select Store",
                width: '100%'
            });

            $('#viewTable').DataTable({
                "pageLength": 100,
                "lengthMenu": [100, 200, 300, 500],
                "ordering": true,
                "searching": true,
                "paging": true,
                "info": true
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