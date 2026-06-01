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

        .badge-draft {
            background-color: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .badge-completed {
            background-color: #28a745;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .delete-btn {
            cursor: pointer;
            transition: transform 0.2s;
        }

        .delete-btn:hover {
            transform: scale(1.1);
        }

        .variance-positive {
            color: #28a745;
            font-weight: bold;
        }

        .variance-negative {
            color: #dc3545;
            font-weight: bold;
        }
    </style>

</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Fascia Count
            </h1>

            <?php
            if ($user_category == 'Audit Admin') { ?>
                <a href="fascia_count_setting.php" class="btn btn-primary">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <?php
            }
            ?>
        </div>

        <div class="mt-3">
            <table class="table table-bordered table-sm" id="viewTable" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Audit Date</th>
                        <th>Store</th>
                        <th>Division Group</th>
                        <th>Division</th>
                        <th>Plan</th>
                        <th>Actual</th>
                        <th>Variance %</th>
                        <th>Max Marks</th>
                        <th>Marks Obtained</th>
                        <th>Score %</th>
                        <th>Status</th>
                        <?php
                        if ($user_category != 'Audit Admin') {
                            echo '<th>Action</th>';
                        } ?>
                    </tr>
                </thead>

                <tbody>
                    <?php

                    $filter_audit_master_id = isset($_GET['audit_master_id']) ? sanitize_input($conn, $_GET['audit_master_id']) : 0;
                    $filter_audit_category_status_id = isset($_GET['audit_category_status_id']) ? sanitize_input($conn, $_GET['audit_category_status_id']) : 0;
                    if ($user_category != 'Audit Admin') {
                        $where = "WHERE fc.auditor_id='$employee_code'";
                    } else {
                        $where = "WHERE 1=1";
                    }

                    if ($filter_audit_master_id > 0) {
                        $where .= " AND fc.audit_master_id = '$filter_audit_master_id'";
                    }

                    // if ($filter_audit_category_status_id > 0) {
                    //     $where .= " AND fc.audit_category_status_id = '$filter_audit_category_status_id'";
                    // }

                    $c = 1;
                    $query = mysqli_query($conn, "
                        SELECT
                            fc.id,
                            fc.audit_date,
                            fc.store_id,
                            fc.status as master_status,
                            fc.audit_master_id,
                            fc.audit_category_status_id,
                            s.store_name,
                            fcd.division_group,
                            fcd.division_name,
                            fcd.plan_fascia,
                            fcd.actual_fascia,
                            fcd.variance_percent,
                            fcd.max_marks,
                            fcd.obtained_marks
                        FROM fascia_count fc
                        JOIN fascia_count_details fcd ON fc.id = fcd.fascia_count_id
                        LEFT JOIN stores s ON s.id = fc.store_id
                        $where
                        ORDER BY fc.id asc
                    ");


                    while ($data = mysqli_fetch_assoc($query)) {
                        // Status badge
                        if ($data['master_status'] == 1) {
                            $current_status = '<span class="badge-completed">Completed</span>';
                            $status_action = $current_status;
                        } elseif ($data['master_status'] == 3) {
                            $current_status = '<span class="badge-draft">Draft</span>';
                            // Make draft clickable to continue editing
                            $status_action = '<a href="fascia_count_creation.php?fascia_count_id=' . $data['id'] . '&audit_master_id=' . ($_GET['audit_master_id'] ?? '') . '" style="text-decoration:none;">' . $current_status . '</a>';
                        } else {
                            $current_status = '<span class="badge-draft">In Progress</span>';
                            $status_action = $current_status;
                        }

                        // Calculate percentage score for this row
                        $row_score = ($data['max_marks'] > 0) ? ($data['obtained_marks'] / $data['max_marks']) * 100 : 0;

                        // Variance class
                        $variance_class = ($data['variance_percent'] >= 0) ? 'variance-positive' : 'variance-negative';
                        $variance_symbol = ($data['variance_percent'] >= 0) ? '+' : '';
                        ?>
                        <tr>
                            <td><?= $c ?></td>
                            <td><?= date('d-m-Y', strtotime($data['audit_date'])) ?></td>
                            <td><?= $data['store_name'] ?></td>
                            <td><?= $data['division_group'] ?></td>
                            <td><?= $data['division_name'] ?></td>
                            <td class="text-center"><?= number_format($data['plan_fascia']) ?></td>
                            <td class="text-center"><?= number_format($data['actual_fascia']) ?></td>
                            <td class="text-center <?= $variance_class ?>">
                                <?= $variance_symbol . number_format($data['variance_percent'], 2) ?>%
                            </td>
                            <td class="text-center"><?= $data['max_marks'] ?></td>
                            <td class="text-center"><strong><?= number_format($data['obtained_marks'], 2) ?></strong></td>
                            <td class="text-center">
                                <?= number_format($row_score, 2) ?>%
                            </td>
                            <td class="text-center"><?= $status_action ?></td>
                            <?php if ($user_category != 'Audit Admin') { ?>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <img src="../img/edit.png" width="25px" class="editBtn" style="cursor:pointer;"
                                            data-id="<?= $data['id']; ?>" data-audit_date="<?= $data['audit_date']; ?>"
                                            data-store_id="<?= $data['store_id']; ?>"
                                            data-division_group="<?= $data['division_group']; ?>"
                                            data-division="<?= $data['division_name']; ?>"
                                            data-plan="<?= $data['plan_fascia']; ?>"
                                            data-actual="<?= $data['actual_fascia']; ?>"
                                            data-variance="<?= $data['variance_percent']; ?>"
                                            data-max="<?= $data['max_marks']; ?>" data-marks="<?= $data['obtained_marks']; ?>"
                                            data-status="<?= $data['master_status']; ?>">

                                        <?php if ($data['master_status'] == 3) { ?>
                                            <img src="../img/delete.png" width="25px" class="deleteBtn"
                                                style="cursor:pointer; margin-left:5px;" data-id="<?= $data['id']; ?>">
                                        <?php } ?>
                                    </div>
                                </td>
                            <?php } ?>
                        </tr>
                        <?php
                        $c++;
                    }
                    ?>
                </tbody>
                <tfoot class="thead-light">
                    <tr>
                        <th colspan="10" class="text-right">Total Records: <?= $c - 1 ?></th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i> Edit Fascia Count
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
                                    <label>Audit Date <span class="text-danger">*</span></label>
                                    <input type="date" name="edit_audit_date" id="edit_audit_date" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label>Store <span class="text-danger">*</span></label>
                                    <select name="edit_store_id" id="edit_store_id" class="form-control" required>
                                        <?php
                                        $storeQuery = mysqli_query($conn, "
                                            SELECT *
                                            FROM stores WHERE status = 1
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
                                    <label>Division Group</label>
                                    <input type="text" name="edit_division_group" id="edit_division_group"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Division</label>
                                    <input type="text" name="edit_division" id="edit_division" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Plan Fascia</label>
                                    <input type="number" name="edit_plan" id="edit_plan" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                                <div class="col-md-6">
                                    <label>Actual Fascia</label>
                                    <input type="number" name="edit_actual" id="edit_actual" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Variance %</label>
                                    <input type="text" name="edit_variance" id="edit_variance" class="form-control"
                                        readonly style="background-color:#e9ecef">
                                </div>
                                <div class="col-md-6">
                                    <label>Max Marks</label>
                                    <input type="number" name="edit_max_marks" id="edit_max" class="form-control"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                            </div>
                            <div class="form-group row mt-3">
                                <div class="col-md-12">
                                    <label>Marks Obtained</label>
                                    <input type="text" name="edit_marks" id="edit_marks" class="form-control" readonly
                                        style="background-color:#e9ecef">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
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
                "info": true,
                "order": [[0, 'desc']]
            });
        });

        // Edit button click handler
        $(document).on('click', '.editBtn', function () {
            $('#edit_id').val($(this).data('id'));
            $('#edit_audit_date').val($(this).data('audit_date'));
            $('#edit_store_id').val($(this).data('store_id')).trigger('change');
            $('#edit_division_group').val($(this).data('division_group'));
            $('#edit_division').val($(this).data('division'));
            $('#edit_plan').val($(this).data('plan'));
            $('#edit_actual').val($(this).data('actual'));
            $('#edit_variance').val($(this).data('variance'));
            $('#edit_max').val($(this).data('max'));
            $('#edit_marks').val($(this).data('marks'));
            $('#editModal').modal('show');
            $('#edit_plan, #edit_actual').trigger('change');
        });

        // Calculate variance and marks on change
        $(document).on('keyup change', '#edit_plan, #edit_actual, #edit_max', function () {
            let plan = parseFloat($('#edit_plan').val()) || 0;
            let actual = parseFloat($('#edit_actual').val()) || 0;
            let max = parseFloat($('#edit_max').val()) || 0;
            let variance = 0;

            if (plan > 0) {
                variance = ((actual - plan) / plan) * 100;
            } else if (actual > 0 && plan == 0) {
                variance = 100;
            }

            $('#edit_variance').val(variance.toFixed(2));

            let marks = 0;
            if (plan > 0) {
                if (actual >= plan) {
                    marks = max;
                } else {
                    marks = (actual / plan) * max;
                }
            } else if (actual > 0 && plan == 0) {
                marks = max;
            }
            $('#edit_marks').val(marks.toFixed(2));
        });

        // Update form submit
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

        // Delete button handler
        $(document).on('click', '.deleteBtn', function () {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this draft? This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../controllers/fascia_count_add_edit.php',
                        type: 'POST',
                        data: {
                            action: 'delete_audit',
                            id: id
                        },
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted Successfully',
                                    confirmButtonColor: '#91171f',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Delete Failed',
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