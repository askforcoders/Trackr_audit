<?php
include '../includes/check.php';
include '../includes/functions.php';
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
            <?php
            if ($user_category == 'Audit Admin') { ?>
                <a href="physical_count_setting.php" class="btn btn-primary">
                    <i class="fa fa-cog"></i> Settings
                </a>
            <?php } ?>
        </div>

        <!-- NAV TAB -->
        <?php
        if ($user_category != 'Audit Admin') { ?>
            <ul class="nav nav-tabs nav-justified">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#creation_tab">
                        Physical Count Creation
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#view_tab">
                        Existing Data
                    </a>
                </li>
            </ul>
        <?php } ?>

        <div class="tab-content pt-3">
            <?php if ($user_category != 'Audit Admin') { ?>
                <div class="tab-pane fade show active" id="creation_tab">
                    <form id="physicalForm">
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
                                    <?php } ?>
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
            <?php } ?>

            <!-- =====================================================
                VIEW TAB
                ====================================================== -->

            <!-- <div class="tab-pane fade" id="view_tab"> -->
            <div class="tab-pane fade <?php echo ($user_category == 'Audit Admin') ? 'show active' : ''; ?>"
                id="view_tab">
                <div class="table-responsive">
                    <table class="table" id="physicalCountTable" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Audit Date</th>
                                <th>PC Code</th>
                                <th>Store</th>
                                <th>Division</th>
                                <th>Section</th>
                                <th>Book Qty</th>
                                <th>Physical Qty</th>
                                <th>Variance Qty</th>

                                <?php
                                if ($user_category != 'Audit Admin') {
                                    echo '<th>Action</th>';
                                }
                                ?>

                            </tr>
                        </thead>

                        <tbody>
                            <?php

                            if ($user_category != 'Audit Admin') {
                                $where = "WHERE p.auditor_id='$employee_code'";
                            } else {
                                $where = "WHERE 1=1";
                            }


                            $c = 1;
                            $query = mysqli_query($conn, "
                            SELECT p.*,
                            s.store_name,
                            pc.division,
                            pc.section_name,
                            pc.book_qty,
                            pc.physical_qty,
                            pc.variance_qty,
                            pc.id As p_count_id
                            FROM physical_count_master p
                            LEFT JOIN physical_count_details pc
                            ON p.id = pc.master_id
                            LEFT JOIN stores s
                            ON s.id = p.store_id
                            $where
                            ORDER BY p.id DESC
                            ");
                            while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                <tr>
                                    <td><?= $c; ?></td>
                                    <td>
                                        <?= date('d-m-Y', strtotime($row['audit_date'])); ?>

                                    </td>

                                    <td><?= $row['pc_code']; ?></td>
                                    <td><?= $row['store_name']; ?></td>
                                    <td><?= $row['division']; ?></td>
                                    <td><?= $row['section_name']; ?></td>
                                    <td><?= $row['book_qty']; ?></td>
                                    <td><?= $row['physical_qty']; ?></td>
                                    <td><?= $row['variance_qty']; ?></td>
                                    <?php
                                    if ($user_category != 'Audit Admin') { ?>
                                        <td>
                                            <img src="../img/edit.png" width="25px" alt="" class="editBtn"
                                                style="cursor:pointer;" data-p_count_id="<?= $row['p_count_id']; ?>"
                                                data-audit_date="<?= $row['audit_date']; ?>"
                                                data-store_name="<?= $row['store_name']; ?>"
                                                data-division="<?= $row['division']; ?>"
                                                data-section="<?= $row['section_name']; ?>"
                                                data-book_qty="<?= $row['book_qty']; ?>"
                                                data-physical_qty="<?= $row['physical_qty']; ?>"
                                                data-variance_qty="<?= $row['variance_qty']; ?>">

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
    </main>

    <!-- =====================================================
EDIT MODAL
====================================================== -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="editForm" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="p_count_id" id="p_count_id">


                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Audit Date</label>
                                <input type="date" name="edit_audit_date" id="edit_audit_date" class="form-control"
                                    readonly>

                            </div>

                            <!-- Store Dropdown -->
                            <div class="col-md-6">
                                <label>Store Name</label>
                                <select name="edit_store_id" id="edit_store_id" class="form-control" required>
                                    <option value="">Select Store</option>
                                    <?php
                                    $storeQuery = mysqli_query($conn, "
                                    SELECT id, store_name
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

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Division</label>
                                <input type="text" name="edit_division" id="edit_division" class="form-control"
                                    readonly>
                            </div>

                            <div class="col-md-6">
                                <label>Section</label>
                                <input type="text" name="edit_section" id="edit_section" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Book Qty</label>
                                <input type="number" name="edit_book_qty" id="edit_book_qty" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label>Physical Qty</label>
                                <input type="number" name="edit_physical_qty" id="edit_physical_qty"
                                    class="form-control">
                            </div>
                        </div>

                        <!-- Variance Qty -->
                        <div class="form-group">
                            <label>Variance Qty</label>
                            <input type="number" name="edit_variance_qty" id="edit_variance_qty" class="form-control"
                                readonly>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="updateBtn">Update</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </form>

            </div>
        </div>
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
            $('#edit_store_id').select2({
                width: '100%'
            });

            $('#physicalCountTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "searching": true,
                "paging": true,
                "info": true,
                "responsive": true
            });

        });



        /*=========================================================
        VARIANCE CALCULATION
        =========================================================*/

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
                                    location.reload();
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

        $(document).on('click', '.editBtn', function () {

            let p_count_id = $(this).data('p_count_id');
            let audit_date = $(this).data('audit_date');
            let store_name = $(this).data('store_name');
            let division = $(this).data('division');
            let section = $(this).data('section');
            let book_qty = $(this).data('book_qty');
            let physical_qty = $(this).data('physical_qty');
            let variance_qty = $(this).data('variance_qty');
            // alert(audit_date);

            $('#p_count_id').val(p_count_id);
            $('#edit_audit_date').val(audit_date);

            $('#edit_store_id option').each(function () {
                if ($(this).text().trim() === store_name) {
                    $(this).prop('selected', true);
                }
            });

            $('#edit_store_id').trigger('change.select2');

            $('#edit_division').val(division);
            $('#edit_section').val(section);
            $('#edit_book_qty').val(book_qty);
            $('#edit_physical_qty').val(physical_qty);
            $('#edit_variance_qty').val(variance_qty);

            $('#editModal').modal('show');
        });


        /*=========================================================
EDIT MODAL VARIANCE CALCULATION
=========================================================*/

        $(document).on('keyup change', '#book_qty, #physical_qty', function () {
            let book_qty = parseFloat($('#book_qty').val()) || 0;
            let physical_qty = parseFloat($('#physical_qty').val()) || 0;
            let variance_qty = physical_qty - book_qty;
            $('#variance_qty').val(variance_qty.toFixed(2));
        });
        /*=========================================================
   UPDATE DATA
   =========================================================*/

        $('#updateBtn').click(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to update this record?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Update it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = $('#editForm')[0];
                    let formData = new FormData(form);

                    formData.append('action', 'update_data');
                    $.ajax({
                        url: '../controllers/physical_count_add_edit.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            console.log(response);
                            if ($.trim(response) == '1') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated',
                                    text: 'Record updated successfully'
                                }).then(() => {
                                    location.reload();
                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: response
                                });

                            }

                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong'
                            });

                        }

                    });

                }

            });

        });

    </script>



</body>

</html>