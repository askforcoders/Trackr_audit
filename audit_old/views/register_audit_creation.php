<?php
ob_start();
include '../includes/check.php';
$store_id = $_GET['store_id'] ?? 507;
$res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
$store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';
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
        </div>



        <div id="creation_tab">
            <form id="registerAuditForm">
                <div class="row">
                    <div class="col-md-6">
                        <label>Audit Date <span class="text-danger">*</span></label>
                        <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#auditDatePicker"
                                name="audit_date" id="audit_date" required autocomplete="off" />
                            <div class="input-group-append" data-target="#auditDatePicker" data-toggle="datetimepicker">
                                <div class="input-group-text">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label>Store Name <span class="text-danger">*</span></label>
                        <select name="store_id" id="store_id" class="form-control" required>
                            <option value="<?php echo $store_id; ?>"><?php echo $store_name; ?>
                            </option>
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
                                        <input type="hidden" name="register_report[]" value="<?= $row['category_1']; ?>">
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
                                        <select name="maintained[]" class="form-control">
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </td>

                                    <td>
                                        <textarea name="reason[]" class="form-control" rows="1"></textarea>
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
                                    window.location.href='register_audit.php';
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

    </script>
</body>

</html>