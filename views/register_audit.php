<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>

    <title>Register Audit</title>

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

        .badge-inprogress {
            background-color: #17a2b8;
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

        .maintained-yes {
            color: #28a745;
            font-weight: bold;
        }

        .maintained-no {
            color: #dc3545;
            font-weight: bold;
        }

        .compliance-high {
            color: #28a745;
            font-weight: bold;
        }

        .compliance-medium {
            color: #ffc107;
            font-weight: bold;
        }

        .compliance-low {
            color: #dc3545;
            font-weight: bold;
        }
    </style>

</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Register Audit
            </h1>

            <?php
            if ($user_category == 'Audit Admin') { ?>
                <a href="register_audit_setting.php" class="btn btn-primary">
                    <i class="fas fa-cog"></i>Settings
                </a>
                <?php
            }
            ?>
        </div>

        <div class="mt-3">
            <table class="table table-bordered table-sm" id="viewTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Audit Date</th>
                        <th>Store</th>
                        <th>Register / Report</th>
                        <th>Type</th>
                        <th>Information Classification</th>
                        <th>Responsible</th>
                        <th>Reference SOP</th>
                        <th>Remarks</th>
                        <th>Replenishment</th>
                        <th>Maintained</th>
                        <th>Reason for Non Maintenance</th>
                        <th>Compliance Score</th>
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
                        $where = "WHERE ra.auditor_id='$employee_code'";
                    } else {
                        $where = "WHERE 1=1";
                    }

                    if ($filter_audit_master_id > 0) {
                        $where .= " AND ra.audit_master_id = '$filter_audit_master_id'";
                    }

                    $c = 1;
                    $query = mysqli_query($conn, "
                        SELECT
                            ra.id,
                            ra.audit_date,
                            ra.store_id,
                            ra.status as master_status,
                            ra.audit_master_id,
                            ra.audit_category_status_id,
                            s.store_name,
                            rad.register_report,
                            rad.maintained,
                            rad.non_maintenance_reason,
                            ast.category_2 as type,
                            ast.category_3 as information_classification,
                            ast.category_4 as responsible,
                            ast.category_5 as reference_sop,
                            ast.category_6 as remarks,
                            ast.category_7 as replenishment
                        FROM register_audit ra
                        JOIN register_audit_details rad ON ra.id = rad.register_audit_id
                        LEFT JOIN stores s ON s.id = ra.store_id
                        LEFT JOIN audit_settings ast ON ast.id = rad.question_id
                        $where
                        ORDER BY ra.id ASC, rad.id ASC
                    ");

                    while ($data = mysqli_fetch_assoc($query)) {
                        // Status badge
                        if ($data['master_status'] == 1) {
                            $current_status = '<span class="badge-completed">Completed</span>';
                            $status_action = $current_status;
                        } elseif ($data['master_status'] == 3) {
                            $current_status = '<span class="badge-draft">Draft</span>';
                            // Make draft clickable to continue editing
                            $status_action = '<a href="register_audit.php?register_audit_id=' . $data['id'] . '&audit_master_id=' . ($_GET['audit_master_id'] ?? '') . '&audit_category_status_id=' . $data['audit_category_status_id'] . '" style="text-decoration:none;">' . $current_status . '</a>';
                        } else {
                            $current_status = '<span class="badge-inprogress">In Progress</span>';
                            $status_action = $current_status;
                        }

                        // Maintained class and text
                        $maintained_class = ($data['maintained'] == 'Yes') ? 'maintained-yes' : 'maintained-no';
                        $maintained_text = ($data['maintained'] == 'Yes') ? '<span class="' . $maintained_class . '"><i class="fas fa-check-circle"></i> Yes</span>' : '<span class="' . $maintained_class . '"><i class="fas fa-times-circle"></i> No</span>';
                        
                        // Compliance score per row (if maintained = Yes, score = 100%, else 0%)
                        $row_score = ($data['maintained'] == 'Yes') ? 100 : 0;
                        
                        // Score class for coloring
                        $score_class = '';
                        if ($row_score >= 80) {
                            $score_class = 'compliance-high';
                        } elseif ($row_score >= 50) {
                            $score_class = 'compliance-medium';
                        } else {
                            $score_class = 'compliance-low';
                        }
                        ?>
                        <tr>
                            <td><?= $c ?></td>
                            <td><?= date('d-m-Y', strtotime($data['audit_date'])) ?></td>
                            <td><?= html_entity_decode($data['store_name']) ?></td>
                            <td><?= html_entity_decode($data['register_report']) ?></td>
                            <td><?= html_entity_decode($data['type'] ?? '-') ?></td>
                            <td><?= html_entity_decode($data['information_classification'] ?? '-') ?></td>
                            <td><?= html_entity_decode($data['responsible'] ?? '-') ?></td>
                            <td><?= html_entity_decode($data['reference_sop'] ?? '-') ?></td>
                            <td><?= html_entity_decode($data['remarks'] ?? '-') ?></td>
                            <td><?= html_entity_decode($data['replenishment'] ?? '-') ?></td>
                            <td class="text-center <?= $maintained_class ?>"><?= $maintained_text ?></td>
                            <td><?= html_entity_decode($data['non_maintenance_reason'] ?? '-') ?></td>
                            <td class="text-center <?= $score_class ?>">
                                <?= number_format($row_score, 2) ?>%
                            </td>
                            <td class="text-center"><?= $status_action ?></td>
                            <?php if ($user_category != 'Audit Admin') { ?>
                                <td class="text-center">
                                    <div class="action-buttons">
                                        <img src="../img/edit.png" width="25px" class="editBtn" style="cursor:pointer;"
                                            data-id="<?= $data['id']; ?>"
                                            data-detail_id="<?= $data['id']; ?>"
                                            data-audit_date="<?= $data['audit_date']; ?>"
                                            data-store_id="<?= $data['store_id']; ?>"
                                            data-register_report="<?= html_entity_decode($data['register_report']); ?>"
                                            data-maintained="<?= $data['maintained']; ?>"
                                            data-reason="<?= html_entity_decode($data['non_maintenance_reason']); ?>"
                                            data-type="<?= html_entity_decode($data['type'] ?? ''); ?>"
                                            data-info_classification="<?= html_entity_decode($data['information_classification'] ?? ''); ?>"
                                            data-responsible="<?= html_entity_decode($data['responsible'] ?? ''); ?>"
                                            data-reference_sop="<?= html_entity_decode($data['reference_sop'] ?? ''); ?>"
                                            data-remarks="<?= html_entity_decode($data['remarks'] ?? ''); ?>"
                                            data-replenishment="<?= html_entity_decode($data['replenishment'] ?? ''); ?>"
                                            data-status="<?= $data['master_status']; ?>">

                                        <?php if ($data['master_status'] == 3) { ?>
                                            <img src="../img/delete.png" width="25px" class="deleteBtn"
                                                style="cursor:pointer; margin-left:5px;" data-id="<?= $data['id']; ?>"
                                                data-audit_master_id="<?= $data['audit_master_id']; ?>"
                                                data-audit_category_status_id="<?= $data['audit_category_status_id']; ?>">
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
                        <th colspan="12" class="text-right">Total Records: <?= $c - 1 ?></th>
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
                            <i class="fas fa-edit"></i> Edit Register Audit
                        </h5>
                        <button class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>
                    <form id="editForm">
                        <div class="modal-body">
                            <input type="hidden" name="edit_detail_id" id="edit_detail_id">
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
                                                <?= html_entity_decode($store['store_name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Register / Report</label>
                                    <input type="text" name="edit_register_report" id="edit_register_report"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Type</label>
                                    <input type="text" name="edit_type" id="edit_type" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Information Classification</label>
                                    <input type="text" name="edit_info_classification" id="edit_info_classification"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Responsible</label>
                                    <input type="text" name="edit_responsible" id="edit_responsible"
                                        class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Reference SOP</label>
                                    <input type="text" name="edit_reference_sop" id="edit_reference_sop"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Remarks</label>
                                    <input type="text" name="edit_remarks" id="edit_remarks" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Replenishment</label>
                                    <input type="text" name="edit_replenishment" id="edit_replenishment"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>Maintained <span class="text-danger">*</span></label>
                                    <select name="edit_maintained" id="edit_maintained" class="form-control" required>
                                        <option value="">Select</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row mt-3">
                                <div class="col-md-12">
                                    <label>Reason for Non Maintenance</label>
                                    <textarea name="edit_reason" id="edit_reason" class="form-control" rows="3"
                                        placeholder="Please provide reason if maintained is 'No'"></textarea>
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
                width: '100%',
                dropdownParent: $('#editModal')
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

        // Handle maintained change in modal
        $(document).on('change', '#edit_maintained', function () {
            let maintainedVal = $(this).val();
            let reasonField = $('#edit_reason');
            
            if (maintainedVal == 'Yes') {
                reasonField.val('');
                reasonField.prop('readonly', true);
                reasonField.attr('placeholder', 'Reason not required when maintained is Yes');
                reasonField.css('background-color', '#e9ecef');
            } else if (maintainedVal == 'No') {
                reasonField.prop('readonly', false);
                reasonField.attr('placeholder', 'Please provide reason for non-maintenance...');
                reasonField.css('background-color', '#ffffff');
            } else {
                reasonField.val('');
                reasonField.prop('readonly', true);
                reasonField.attr('placeholder', 'Select Yes or No first');
                reasonField.css('background-color', '#e9ecef');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editBtn', function () {
            $('#edit_detail_id').val($(this).data('detail_id'));
            $('#edit_audit_date').val($(this).data('audit_date'));
            $('#edit_store_id').val($(this).data('store_id')).trigger('change');
            $('#edit_register_report').val($(this).data('register_report'));
            $('#edit_type').val($(this).data('type'));
            $('#edit_info_classification').val($(this).data('info_classification'));
            $('#edit_responsible').val($(this).data('responsible'));
            $('#edit_reference_sop').val($(this).data('reference_sop'));
            $('#edit_remarks').val($(this).data('remarks'));
            $('#edit_replenishment').val($(this).data('replenishment'));
            $('#edit_maintained').val($(this).data('maintained')).trigger('change');
            $('#edit_reason').val($(this).data('reason'));
            
            // Trigger change to set readonly state properly
            $('#edit_maintained').trigger('change');
            
            $('#editModal').modal('show');
        });

        // Update form submit
        $('#editForm').submit(function (e) {
            e.preventDefault();
            
            // Validation
            let maintained = $('#edit_maintained').val();
            let reason = $('#edit_reason').val();
            
            if (!maintained) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please select whether the register is maintained or not.',
                    confirmButtonColor: '#91171f'
                });
                return;
            }
            
            if (maintained == 'No' && (!reason || reason.trim() == '')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'Please provide reason for non-maintenance.',
                    confirmButtonColor: '#91171f'
                });
                return;
            }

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
                    formData += '&action=update_data';
                    $.ajax({
                        url: '../controllers/register_audit_controller.php',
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
            let audit_master_id = $(this).data('audit_master_id');
            let audit_category_status_id = $(this).data('audit_category_status_id');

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
                        url: '../controllers/register_audit_controller.php',
                        type: 'POST',
                        data: {
                            mode: 'delete_audit',
                            id: id,
                            audit_master_id: audit_master_id,
                            audit_category_status_id: audit_category_status_id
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