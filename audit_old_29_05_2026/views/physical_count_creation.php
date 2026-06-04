<?php
include '../includes/check.php';
include '../includes/functions.php';

$store_id = $_GET['store_id'] ?? 507;
$res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
$store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Physical Count</title>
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

    <!-- <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;"> -->
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-nowrap align-items-center  pt-2 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 mb-0 ml-0">
                Physical Count
            </h1>

        </div>


        <div>
            <form id="physicalForm">
                <div class="row">
                    <div class="col-md-6">
                        <label>Audit Date</label>
                        <div class="input-group date" id="auditDatePicker" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#auditDatePicker"
                                name="audit_date" id="audit_date" required />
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
                           <option value="<?php echo $store_id; ?>"><?php echo $store_name; ?>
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
                                <th>Division</th>
                                <th>Section</th>
                                <th>Book Qty</th>
                                <th>Physical Qty</th>
                                <th>Variance Qty</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $c = 1;
                            $settings = mysqli_query($conn, "
                                    SELECT *
                                    FROM audit_settings
                                    WHERE status='1' AND category='Physical_count'
                                    ORDER BY category_3 ASC,id ASC
                                    ");
                            while ($setting = mysqli_fetch_assoc($settings)) {
                                ?>
                                <tr>
                                    <td>
                                        <?= $c; ?>
                                    </td>
                                    <td>
                                        <input type="text" name="division[]" class="form-control"
                                            value="<?= $setting['category_1']; ?>" readonly>
                                    </td>

                                    <td>
                                        <input type="text" name="section_name[]" class="form-control"
                                            value="<?= $setting['category_2']; ?>" readonly>
                                    </td>

                                    <td>
                                        <input type="number" name="book_qty[]" class="form-control book_qty" required>
                                    </td>

                                    <td>
                                        <input type="number" name="physical_qty[]" class="form-control physical_qty"
                                            required>
                                    </td>

                                    <td>
                                        <input type="number" name="variance_qty[]" class="form-control variance_qty"
                                            readonly>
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
                    Save
                </button>
            </form>
        </div>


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


            $(document).on('keyup change', '.book_qty,.physical_qty', function () {
                let row = $(this).closest('tr');
                let bookQty = parseInt(row.find('.book_qty').val()) || 0;
                let physicalQty = parseInt(row.find('.physical_qty').val()) || 0;
                let varianceQty = physicalQty - bookQty;
                row.find('.variance_qty').val(varianceQty);
            });

            /*=========================================================
            SAVE DATA
            =========================================================*/
            $('#physicalForm').submit(function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to submit this form?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    confirmButtonText: 'Yes, Submit',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let formData = new FormData(this);
                        formData.append('action', 'save_data');
                        $.ajax({
                            url: '../controllers/physical_count_add_edit.php',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function (response) {
                                if (response == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: 'Saved Successfully',
                                        confirmButtonColor: '#91171f',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        window.location.href = 'physical_Count.php';
                                    });

                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something Went Wrong',
                                        confirmButtonText: 'OK'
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