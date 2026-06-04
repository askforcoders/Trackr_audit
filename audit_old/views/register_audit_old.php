<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>Register Audit | Register Maintenance</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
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
                Register Audit
            </h1>
            <?php
            if($user_category=='Audit Admin'){
            echo' <a href="register_setting.php" class="btn btn-primary">
                            <i class="fas fa-cog"></i> Settings
                        </a>';
            }
        
            ?>
        </div>

           <?php
            if($user_category !='Audit Admin'){?>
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
                    </ul>';
        <?php
            }
            ?>

        <div class="tab-content pt-3">
            <!-- Creation Tab -->
            <?php if($user_category != 'Audit Admin'){ ?>
            <div class="tab-pane fade show active" id="creation_tab">
                <form id="registerAuditForm">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Audit Date <span class="text-danger">*</span></label>
                            <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input"
                                    data-target="#auditDatePicker" name="audit_date" id="audit_date" required
                                    autocomplete="off" />
                                <div class="input-group-append" data-target="#auditDatePicker"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Store Name <span class="text-danger">*</span></label>
                            <select name="store_id" id="store_id" class="form-control" required>
                                <option value="">Select Store</option>
                                <?php
                                $storeQuery = mysqli_query($conn, "SELECT id, store_name FROM stores WHERE status = 1 ORDER BY store_name ASC");
                                while ($store = mysqli_fetch_assoc($storeQuery)) {
                                    echo '<option value="' . $store['id'] . '">' . htmlspecialchars($store['store_name']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Register / Report</th>
                                    <th>Type</th>
                                    <th>Information Classification</th>
                                    <th>Responsible</th>
                                    <th>Reference SOP</th>
                                    <th>Remarks</th>
                                    <th>Replenishment</th>
                                    <th>Maintained <br>(Y/N)</th>
                                    <th>Reason for Non Maintenance</th>
                                </tr>
                            </thead>
                            <tbody id="settingRows">
                                <?php
                                $query = mysqli_query($conn, "
                                SELECT *
                                FROM audit_settings
                                WHERE status =1 AND category ='audit_register'
                                ORDER BY sequence_no ASC
                                ");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    ?>
                                    <tr>
                                        <td>
                                            <?= $row['category_1']; ?>
                                            <input type="hidden" name="register_report[]"
                                                value="<?= $row['category_1']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_2']; ?>
                                            <input type="hidden" name="type[]" value="<?= $row['category_2']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_3']; ?>
                                            <input type="hidden" name="information_classification[]"
                                                value="<?= $row['category_3']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_4']; ?>
                                            <input type="hidden" name="responsible[]" value="<?= $row['category_4']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_5']; ?>
                                            <input type="hidden" name="reference_sop[]" value="<?= $row['category_5']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_6']; ?>
                                            <input type="hidden" name="remarks[]" value="<?= $row['category_6']; ?>">
                                        </td>

                                        <td>
                                            <?= $row['category_7']; ?>
                                            <input type="hidden" name="replenishment[]" value="<?= $row['category_7']; ?>">
                                        </td>

                                        <td>
                                            <select name="maintained[]" class="form-control" >
                                                <option value="">Select</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </td>

                                        <td>
                                            <textarea name="reason[]" class="form-control" rows="1" ></textarea>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary btn-block">
                                Save Audit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <?php } ?>

            <!-- View Tab -->
            <div class="tab-pane fade <?php echo ($user_category == 'Audit Admin') ? 'show active' : ''; ?>" id="view_tab">
                <div class="mt-3">
                    <table class="table table-sm" id="viewTable" width="100%">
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

                                <?php 
                                if($user_category != 'Audit Admin'){
                                    echo ' <th width="100">Action</th>';
                                }
                                ?>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($user_category != 'Audit Admin'){
                                $where ="WHERE m.auditor_id='$employee_code'";
                            }else{
                                 $where ="WHERE 1=1";
                            }
                            $c = 1;
                            $query = mysqli_query($conn, "
                                SELECT m.*, s.store_name 
                                FROM register_audit_main m
                                JOIN stores s ON m.store_id = s.id
                               $where
                                ORDER BY m.id DESC
                            ");

                            while ($row = mysqli_fetch_assoc($query)) {
                                $detailQuery = mysqli_query($conn, "
                                    SELECT 
                                        rd.*,
                                        ads.category_2,
                                        ads.category_3,
                                        ads.category_4,
                                        ads.category_5,
                                        ads.category_6,
                                        ads.category_7
                                    FROM register_audit_details rd
                                    JOIN audit_settings ads 
                                        ON rd.register_report = ads.category_1
                                    WHERE rd.main_id = '".$row['id']."'
                                ");

                                while ($detail = mysqli_fetch_assoc($detailQuery)) {
                            ?>
                                <tr>
                                    <td><?= $c ?></td>
                                    <td><?= $row['audit_date'] ?></td>
                                    <td><?= $row['store_name']; ?></td>
                                    <td><?= $detail['register_report']; ?></td>
                                    <td><?= $detail['category_2']; ?></td>
                                    <td><?= $detail['category_3']; ?></td>
                                    <td><?= $detail['category_4']; ?></td>
                                    <td><?= $detail['category_5']; ?></td>
                                    <td><?= $detail['category_6']; ?></td>
                                    <td><?= $detail['category_7']; ?></td>
                                    <td><?= $detail['maintained']; ?></td>
                                    <td><?= $detail['non_maintenance_reason']; ?></td>
                                      <?php 
                                if($user_category != 'Audit Admin'){?>
                                    <td>
                                        <img src="../img/edit.png" width="25px" style="cursor:pointer;" class="editAudit" data-id="<?= $detail['id']; ?>"
                                            data-audit_date="<?= $row['audit_date']; ?>"
                                            data-store_id="<?= $row['store_id']; ?>"
                                            data-register_report="<?= $detail['register_report'] ?? ''; ?>"
                                            data-type="<?= $detail['category_2'] ?? ''; ?>"
                                            data-information="<?= $detail['category_3'] ?? ''; ?>"
                                            data-responsible="<?= $detail['category_4'] ?? ''; ?>"
                                            data-reference="<?= $detail['category_5'] ?? ''; ?>"
                                            data-remarks="<?= $detail['category_6'] ?? ''; ?>"
                                            data-replenishment="<?= $detail['category_7'] ?? ''; ?>"
                                            data-maintained="<?= $detail['maintained'] ?? ''; ?>"
                                            data-reason="<?= $detail['non_maintenance_reason'] ?? ''; ?>">
                                    </td>
                                    <?php
                                }?>
                                </tr>
                                <?php
                                    $c++;
                                }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editAuditModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            Edit Register Audit
                        </h5>
                        <button class="close" data-dismiss="modal">
                            &times;
                        </button>
                    </div>

                    <form id="editAuditForm">
                        <div class="modal-body">
                            <input type="hidden" name="edit_detail_id" id="edit_detail_id">
                            <div class="row">
                                <div class="col-md-6">
                                    <label>
                                        Audit Date
                                    </label>
                                    <input type="date" name="edit_audit_date" id="edit_audit_date" class="form-control"
                                        readonly>
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Store
                                    </label>
                                    <select name="edit_store_id" id="edit_store_id" class="form-control">
                                        <option value="">
                                            Select Store
                                        </option>
                                        <?php
                                        $storeQuery = mysqli_query($conn, "
                                            SELECT *
                                            FROM stores
                                            WHERE status = 1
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

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label>
                                        Register / Report
                                    </label>
                                    <input type="text" name="edit_register_report" id="edit_register_report"
                                        class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Type
                                    </label>
                                    <input type="text" name="edit_type" id="edit_type" class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label>
                                        Information Classification
                                    </label>
                                    <input type="text" name="edit_information" id="edit_information"
                                        class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label>
                                        Responsible
                                    </label>
                                    <input type="text" name="edit_responsible" id="edit_responsible"
                                        class="form-control" rows="1" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label>
                                        Reference SOP
                                    </label>
                                    <input type="text" name="edit_reference" id="edit_reference" class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>
                                        Remarks
                                    </label>
                                    <input type="text" name="edit_remarks" id="edit_remarks" class="form-control" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label>
                                        Replenishment
                                    </label>
                                    <input type="text" name="edit_replenishment" id="edit_replenishment"
                                        class="form-control" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label>
                                        Maintained
                                    </label>
                                    <select name="edit_maintained" id="edit_maintained" class="form-control">
                                        <option value="">
                                            Select
                                        </option>
                                        <option value="Yes">
                                            YES
                                        </option>
                                        <option value="No">
                                            NO
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label>
                                        Reason For Non Maintenance
                                    </label>
                                    <textarea name="edit_reason" id="edit_reason" class="form-control" rows="1"></textarea>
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
            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD'
            });
            $('#auditDatePicker').datetimepicker('date', moment());
            $('#store_id').select2({
                width: '100%'
            });

            $('#edit_store_id').select2({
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

        // Save / Update audit
        $('#registerAuditForm').submit(function (e) {
            e.preventDefault();
            let actionType = 'save_data';
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to save this audit?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    formData.append('action', actionType);

                    $.ajax({
                        url: '../controllers/register_audit_controller.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'Register audit saved successfully.',
                                    confirmButtonColor: '#91171f'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Please try again.',
                                    confirmButtonColor: '#91171f'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Unable to process request.',
                                confirmButtonColor: '#91171f'
                            });
                        }
                    });
                }
            });
        });

        // Submit edit form
        $('#editAuditForm').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Update Audit?',
                text: 'Do you want to save changes?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Update',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    formData.append('action', 'update_data');
                    $.ajax({
                        url: '../controllers/register_audit_controller.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: 'Audit record updated successfully.',
                                    confirmButtonColor: '#91171f'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Update Failed',
                                    text: 'Something went wrong!',
                                    confirmButtonColor: '#91171f'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Please try again later',
                                confirmButtonColor: '#91171f'
                            });
                        }
                    });
                }
            });
        });

        $(document).on('click', '.editAudit', function () {
            $('#edit_detail_id').val($(this).data('id'));
            $('#edit_audit_date').val($(this).data('audit_date'));
            $('#edit_store_id').val($(this).data('store_id')).trigger('change');
            $('#edit_register_report').val($(this).data('register_report'));
            $('#edit_type').val($(this).data('type'));
            $('#edit_information').val($(this).data('information'));
            $('#edit_responsible').val($(this).data('responsible'));
            $('#edit_reference').val($(this).data('reference'));
            $('#edit_remarks').val($(this).data('remarks'));
            $('#edit_replenishment').val($(this).data('replenishment'));
            $('#edit_maintained').val($(this).data('maintained')).trigger('change');
            $('#edit_reason').val($(this).data('reason'));
            $('#editAuditModal').modal('show');
        });
    </script>
</body>

</html>