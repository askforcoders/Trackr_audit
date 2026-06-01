<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>

    <title>Cash Count</title>
<?php
ob_start();
include '../includes/check.php';
?>

    <style>
        .chart-container {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">
                Cash Count
            </h1>
        </div>
        <!-- TABS -->
        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#create_tab">
                    Cash Count Creation
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#view_tab">
                    Existing Data
                </a>
            </li>
        </ul>

        <div class="container-fluid mt-4">
            <div class="tab-content mt-3">
                <!-- CREATE TAB -->
                <div class="tab-pane fade show active" id="create_tab">
                    <form id="cashForm" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="id">
                        <!-- TOP SECTION -->
                        <div class="row">
                            <div class="col-md-3">
                                <label>
                                    Audit Date
                                </label>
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

                            <div class="col-md-3">
                                <label>
                                    Store Name
                                </label>
                                <select name="store_name" id="store_name" class="form-control" required>
                                    <option value="">Select Store</option>
                                    <?php
                                    $result = mysqli_query(
                                        $conn,
                                        "SELECT id,store_name
                                         FROM stores
                                         WHERE status<>'0'"
                                    );
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <option value="<?= $row['id'] ?>">
                                            <?= $row['store_name'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>




                            <div class="col-md-2">
                                <label>
                                    HH
                                </label>
                                <input type="number" class="form-control" name="verify_hour" id="verify_hour" required>
                            </div>
                            <div class="col-md-2">

                                <label>
                                    MM
                                </label>

                                <input type="number" class="form-control" name="verify_minute" id="verify_minute"
                                    required>

                            </div>

                            <div class="col-md-2">

                                <label>
                                    Opening Cash
                                </label>

                                <input type="number" class="form-control" name="opening_cash" id="opening_cash"
                                    required>

                            </div>
                        </div>



                        <!-- FILE ATTACHMENT -->

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label>
                                    Opening Cash Screenshot
                                    <small class="text-muted">
                                        (Settlement Summary Report)
                                    </small>
                                </label>

                                <input type="file" class="form-control" name="opening_cash_attachment"
                                    id="opening_cash_attachment" accept="image/*,.pdf">
                            </div>







                            <div class="col-md-6">
                                <label>
                                    Deposit Slip Screenshot
                                    <small class="text-muted">
                                        (Cash Deposit Slip)
                                    </small>
                                </label>
                                <input type="file" class="form-control" name="deposit_slip_attachment"
                                    id="deposit_slip_attachment" accept="image/*,.pdf">
                            </div>
                        </div>

                        <!-- DEPOSIT CASH -->
                        <h5 class="mt-4">
                            Deposit Cash
                        </h5>
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Denomination</th>
                                    <th>Qty</th>
                                    <th>Amount</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $deposit = [
                                    2000,
                                    500,
                                    200,
                                    100,
                                    50,
                                    20,
                                    10,
                                    5,
                                    2,
                                    1
                                ];

                                foreach ($deposit as $d) {
                                    ?>
                                    <tr>
                                        <td>
                                            <?= $d ?>
                                            <input type="hidden" name="deposit_denomination[]" value="<?= $d ?>">

                                        </td>

                                        <td>
                                            <input type="number" class="form-control deposit_qty" name="deposit_qty[]">

                                        </td>

                                        <td>
                                            <input type="text" class="form-control deposit_amount" name="deposit_amount[]"
                                                readonly>

                                        </td>

                                    </tr>

                                    <?php
                                }
                                ?>

                            </tbody>

                        </table>

                        <!-- PHYSICAL CASH -->

                        <h5 class="mt-4">
                            Physical Cash
                        </h5>
                        <table class="table table-bordered">

                            <thead class="thead-light">
                                <tr>
                                    <th>Denomination</th>
                                    <th>Qty</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php

                                $physical = [
                                    2000,
                                    1000,
                                    500,
                                    200,
                                    100,
                                    50,
                                    20,
                                    10,
                                    5,
                                    2,
                                    1
                                ];

                                foreach ($physical as $d) {
                                    ?>
                                    <tr>
                                        <td>
                                            <?= $d ?>
                                            <input type="hidden" name="physical_denomination[]" value="<?= $d ?>">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control physical_qty" name="physical_qty[]">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control physical_amount" name="physical_amount[]"
                                                readonly>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>




                        <!-- TOTAL SECTION -->

                        <div class="row">
                            <div class="col-md-3">
                                <label>Deposit Total</label>
                                <input type="text" class="form-control" id="deposit_total" name="deposit_total"
                                    readonly>
                            </div>

                            <div class="col-md-3">
                                <label>
                                    Physical Total
                                </label>
                                <input type="text" class="form-control" id="physical_total" name="physical_total"
                                    readonly>
                            </div>

                            <div class="col-md-3">
                                <label>
                                    Differential Cash
                                </label>
                                <input type="text" class="form-control" id="differential_cash" name="differential_cash"
                                    readonly>
                            </div>
                            <div class="col-md-3">
                                <label>
                                    Net Difference
                                </label>
                                <input type="text" class="form-control" id="net_difference" name="net_difference"
                                    readonly>
                            </div>
                        </div>
                        <!-- SAVE BUTTON -->
                        <button type="button" class="btn mt-4 btn-block" id="saveBtn" style="background-color:#91171f;color:#fff">
                            Save Data
                        </button>
                    </form>
                </div>

                <!-- VIEW TAB -->

                <div class="tab-pane fade" id="view_tab">
                    <div>
                        <table class="table">
                            <thead>

                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Store</th>
                                    <th>Opening</th>
                                    <th>Deposit</th>
                                    <th>Physical</th>
                                    <th>Difference</th>
                                    <th>Opening Attachment</th>
                                    <th>Deposit Slip</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="loadData">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {
            $('#store_name').select2({
                placeholder: "Select Store",
                width: '100%'

            });

        });

        loadData();
        function loadData() {
            $.ajax({
                url: '../controllers/cash_count_add_edit_delete.php',
                type: 'POST',
                data: {
                    action: 'fetch'
                },
                success: function (data) {
                    $('#loadData').html(data);

                }

            });

        }

        /* DATE PICKER */

        $(function () {
            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD',
                defaultDate: moment()

            });

        });

        /* DEPOSIT CALCULATION */
        $(document).on('keyup change', '.deposit_qty', function () {
            let row = $(this).closest('tr');
            let denomination = parseFloat(
                row.find('input[name="deposit_denomination[]"]').val()

            ) || 0;
            let qty = parseFloat($(this).val()) || 0;
            let total = denomination * qty;
            row.find('.deposit_amount').val(total);
            calculateTotal();
        });

        /* PHYSICAL CALCULATION */

        $(document).on('keyup change', '.physical_qty', function () {
            let row = $(this).closest('tr');
            let denomination = parseFloat(
                row.find('input[name="physical_denomination[]"]').val()
            ) || 0;

            let qty = parseFloat($(this).val()) || 0;
            let total = denomination * qty;
            row.find('.physical_amount').val(total);
            calculateTotal();

        });

        /* TOTAL */

        function calculateTotal() {
            let deposit_total = 0;
            $('.deposit_amount').each(function () {
                deposit_total += parseFloat($(this).val()) || 0;

            });
            let physical_total = 0;
            $('.physical_amount').each(function () {
                physical_total += parseFloat($(this).val()) || 0;

            });
            $('#deposit_total').val(deposit_total);
            $('#physical_total').val(physical_total);
            let opening_cash = parseFloat(
                $('#opening_cash').val()
            ) || 0;
            let differential =
                opening_cash - deposit_total;
            $('#differential_cash').val(differential);
            let net =
                differential - physical_total;

            if (net == 0) {

                $('#net_difference').val('No Difference');

            } else {

                $('#net_difference').val(net);

            }

        }

        /* SAVE */

        $('#saveBtn').click(function (e) {
            e.preventDefault();
            const form = document.getElementById('cashForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return false;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to save this data?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData =
                        new FormData($('#cashForm')[0]);
                    formData.append('action', 'save');
                    $.ajax({
                        url: '../controllers/cash_count_add_edit_delete.php',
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
                                    $('#cashForm')[0].reset();
                                    loadData();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Something Went Wrong',
                                    confirmButtonText: 'OK'
                                });
                            }
                        }
                    });
                }
            });
        });

        /* EDIT */

        function editData(id) {
            $.ajax({
                url: '../controllers/cash_count_add_edit_delete.php',
                type: 'POST',
                data: {
                    action: 'edit',
                    id: id
                },
                dataType: 'json',
                success: function (data) {
                    $('#id').val(data.main.id);
                    $('#audit_date').val(data.main.audit_date);
                    $('#store_name').val(data.main.store_name).trigger('change');
                    $('#verify_hour').val(data.main.verify_hour);
                    $('#verify_minute').val(data.main.verify_minute);
                    $('#opening_cash').val(data.main.opening_cash);
                    $('#deposit_total').val(data.main.deposit_total);
                    $('#physical_total').val(data.main.physical_total);
                    $('#differential_cash').val(data.main.differential_cash);
                    $('#net_difference').val(data.main.net_difference);
                    $('.deposit_qty').val('');
                    $('.deposit_amount').val('');
                    $.each(data.deposit, function (i, val) {
                        $('.deposit_qty').eq(i).val(val.qty);
                        $('.deposit_amount').eq(i).val(val.amount);
                    });
                    $('.physical_qty').val('');
                    $('.physical_amount').val('');
                    $.each(data.physical, function (i, val) {
                        $('.physical_qty').eq(i).val(val.qty);
                        $('.physical_amount').eq(i).val(val.amount);

                    });

                    $('.nav-link[href="#create_tab"]').tab('show');
                }
            });
        }

        /* DELETE */
        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This data will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: '../controllers/cash_count_add_edit_delete.php',
                        type: 'POST',
                        data: {
                            action: 'delete',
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
                                    // runs ONLY after clicking OK
                                    loadData();
                                });

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Delete failed'
                                });
                            }
                        }
                    });

                }
            });
        }

        
    </script>

</body>

</html>




                            <?php

                            $c = 1;

                            $query = mysqli_query($conn, "
                        SELECT p.*,
                        s.store_name,
                        pc.division,
                        pc.section_name,
                        pc.book_qty,
                        pc.physical_qty,
                        pc.variance_qty
                        FROM physical_count_master p
                         LEFT JOIN physical_count_details pc
                         ON p.id = pc.master_id
                        LEFT JOIN stores s
                        ON s.id = p.store_id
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
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm editBtn"
                                            data-id="<?= $row['id']; ?>">
                                            Edit
                                        </button>
                                    </td>

                                </tr>

                                <?php

                                $c++;

                            } ?>

                        </tbody>
                    </table>
                </div>
            </div>