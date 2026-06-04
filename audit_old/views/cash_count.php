<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Cash Count - Existing Data</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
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

        /* Additional style for create new button */
        .btn-create-new {
            background-color: #91171f;
            color: white;
            border-radius: 4px;
            padding: 6px 15px;
            margin-bottom: 15px;
            border: none;
        }

        .btn-create-new:hover {
            background-color: #6b1017;
            color: white;
            text-decoration: none;
        }
    </style>

</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Cash Count - Existing Data
            </h1>
        </div>


        <div class="container-fluid mt-4">
            <div style="overflow-x: auto;">
                <table class="table table-sm table-bordered" width="100%">
                    <thead id="dynamicHeaders">

                    </thead>
                    <tbody id="loadData">

                    </tbody>
                </table>
            </div>
        </div>


        <!-- Edit Modal -->
        <div class="modal fade" id="editCashModal" tabindex="-1" role="dialog" aria-labelledby="editCashModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCashModalLabel">Edit Cash Count</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="edit_id">
                            <!-- TOP SECTION -->
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Audit Date</label>
                                    <div class="input-group date" id="editAuditDatePicker" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            data-target="#editAuditDatePicker" name="audit_date" id="edit_audit_date"
                                            required />
                                        <div class="input-group-append" data-target="#editAuditDatePicker"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>Store Name</label>
                                    <select name="store_name" id="edit_store_name" class="form-control" required>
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
                                <div class="col-md-4">
                                    <label>Opening Cash</label>
                                    <input type="number" class="form-control" name="opening_cash" id="edit_opening_cash"
                                        required>
                                </div>
                            </div>

                            <!-- FILE ATTACHMENT -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Opening Cash Screenshot <small class="text-muted">(Settlement Summary
                                            Report)</small></label>
                                    <input type="file" class="form-control" name="opening_cash_attachment"
                                        id="edit_opening_cash_attachment" accept="image/*,.pdf">
                                    <small class="text-muted">Leave empty to keep existing file</small>
                                </div>
                                <div class="col-md-6">
                                    <label>Deposit Slip Screenshot <small class="text-muted">(Cash Deposit
                                            Slip)</small></label>
                                    <input type="file" class="form-control" name="deposit_slip_attachment"
                                        id="edit_deposit_slip_attachment" accept="image/*,.pdf">
                                    <small class="text-muted">Leave empty to keep existing file</small>
                                </div>
                            </div>

                            <!-- DEPOSIT CASH -->
                            <h5 class="mt-4">Deposit Cash</h5>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Denomination</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="edit_deposit_tbody">
                                    <?php
                                    $deposit = [2000, 500, 200, 100, 50, 20, 10, 5, 2, 1];
                                    foreach ($deposit as $d) {
                                        ?>
                                        <tr>
                                            <td><?= $d ?><input type="hidden" name="deposit_denomination[]"
                                                    value="<?= $d ?>"></td>
                                            <td><input type="number" class="form-control edit_deposit_qty"
                                                    name="deposit_qty[]"></td>
                                            <td><input type="text" class="form-control edit_deposit_amount"
                                                    name="deposit_amount[]" readonly></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <!-- PHYSICAL CASH -->
                            <h5 class="mt-4">Physical Cash</h5>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Denomination</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="edit_physical_tbody">
                                    <?php
                                    $physical = [2000, 1000, 500, 200, 100, 50, 20, 10, 5, 2, 1];
                                    foreach ($physical as $d) {
                                        ?>
                                        <tr>
                                            <td><?= $d ?><input type="hidden" name="physical_denomination[]"
                                                    value="<?= $d ?>"></td>
                                            <td><input type="number" class="form-control edit_physical_qty"
                                                    name="physical_qty[]"></td>
                                            <td><input type="text" class="form-control edit_physical_amount"
                                                    name="physical_amount[]" readonly></td>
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
                                    <input type="text" class="form-control" id="edit_deposit_total" name="deposit_total"
                                        readonly>
                                </div>
                                <div class="col-md-3">
                                    <label>Physical Total</label>
                                    <input type="text" class="form-control" id="edit_physical_total"
                                        name="physical_total" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label>Differential Cash</label>
                                    <input type="text" class="form-control" id="edit_differential_cash"
                                        name="differential_cash" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label>Net Difference</label>
                                    <input type="text" class="form-control" id="edit_net_difference"
                                        name="net_difference" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn" id="updateBtn"
                            style="background-color:#91171f;color:#fff">Update Data</button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        $(document).ready(function () {
            $('#edit_store_name').select2({
                placeholder: "Select Store",
                width: '100%'
            });

            loadData();
        });

        function loadData() {
            let category = "<?php echo $user_category ?>";
            $.ajax({
                url: '../controllers/cash_count_add_edit_delete.php',
                type: 'POST',
                data: {
                    action: 'fetch',
                    user_category: category
                },
                success: function (response) {
                    var data = JSON.parse(response);
                    generateHeaders(data.headers);
                    $('#loadData').html(data.tableData);
                }
            });
        }

        function generateHeaders(headers) {
            let category = "<?php echo $user_category ?>";
            let depositCount = headers.deposit_denominations.length;
            let physicalCount = headers.physical_denominations.length;
            let headerHtml = `

    <tr>
        <th colspan="9"></th>
        <th colspan="${depositCount}" class="text-center">
            Deposit
        </th>
        <th colspan="${physicalCount}" class="text-center">
            Physical
        </th>
    </tr>

    <!-- MAIN HEADER -->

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
    `;
            if (headers.deposit_denominations.length > 0) {
                $.each(headers.deposit_denominations, function (key, denom) {
                    headerHtml += `
                <th>${denom}</th>
            `;
                });
            }

            /* PHYSICAL DENOMINATIONS */

            if (headers.physical_denominations.length > 0) {
                $.each(headers.physical_denominations, function (key, denom) {
                    headerHtml += `
                <th>${denom}</th>
            `;
                });
            }
            if (category != 'Audit Admin') {
                headerHtml += `
                <th>Action</th>`;
                headerHtml += `</tr>`;
            }
            $('#dynamicHeaders').html(headerHtml);
        }
        
        /* DATE PICKER */
        $(function () {
            $('#auditDatePicker').datetimepicker({
                format: 'YYYY-MM-DD',
                defaultDate: moment()
            });
        });


        $(document).on('keyup change', '#edit_opening_cash', function () {
            calculateEditTotal();
        });


        /* DEPOSIT CALCULATION */
        $(document).on('keyup change', '.edit_deposit_qty', function () {
            let row = $(this).closest('tr');
            let denomination = parseFloat(
                row.find('input[name="deposit_denomination[]"]').val()
            ) || 0;
            let qty = parseFloat($(this).val()) || 0;
            let total = denomination * qty;
            row.find('.edit_deposit_amount').val(total);
            calculateEditTotal();
        });

        /* PHYSICAL CALCULATION */
        $(document).on('keyup change', '.edit_physical_qty', function () {
            let row = $(this).closest('tr');
            let denomination = parseFloat(
                row.find('input[name="physical_denomination[]"]').val()
            ) || 0;
            let qty = parseFloat($(this).val()) || 0;
            let total = denomination * qty;
            row.find('.edit_physical_amount').val(total);
            calculateEditTotal();
        });

        /* TOTAL CALCULATION */
        function calculateEditTotal() {

            let deposit_total = 0;
            $('.edit_deposit_amount').each(function () {
                deposit_total += parseFloat($(this).val()) || 0;
            });

            let physical_total = 0;
            $('.edit_physical_amount').each(function () {
                physical_total += parseFloat($(this).val()) || 0;
            });

            $('#edit_deposit_total').val(deposit_total);
            $('#edit_physical_total').val(physical_total);

            let opening_cash = parseFloat($('#edit_opening_cash').val()) || 0;

            let differential = opening_cash - deposit_total;
            $('#edit_differential_cash').val(differential);

            let net = differential - physical_total;

            $('#edit_net_difference').val(net == 0 ? 'No Difference' : net);
        }

        /* SAVE DATA */
        $('#updateBtn').click(function (e) {
            e.preventDefault();
            const form = document.getElementById('editForm');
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
                    let formData = new FormData($('#editForm')[0]);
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
                                    $('#editForm')[0].reset();
                                    loadData();
                                    $('#editCashModal').modal('hide');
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

        /* EDIT FUNCTION */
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
                    $('#edit_id').val(data.main.id);
                    $('#edit_audit_date').val(data.main.audit_date);
                    $('#edit_store_name').val(data.main.store_name).trigger('change');
                    $('#edit_opening_cash').val(data.main.opening_cash);
                    $('#edit_deposit_total').val(data.main.deposit_total);
                    $('#edit_physical_total').val(data.main.physical_total);
                    $('#edit_differential_cash').val(data.main.differential_cash);
                    $('#edit_net_difference').val(data.main.net_difference);

                    $('.edit_deposit_qty').val('');
                    $('.edit_deposit_amount').val('');
                    $.each(data.deposit, function (i, val) {
                        $('.edit_deposit_qty').eq(i).val(val.qty);
                        $('.edit_deposit_amount').eq(i).val(val.amount);
                    });

                    $('.edit_physical_qty').val('');
                    $('.edit_physical_amount').val('');
                    $.each(data.physical, function (i, val) {
                        $('.edit_physical_qty').eq(i).val(val.qty);
                        $('.edit_physical_amount').eq(i).val(val.amount);
                    });

                    calculateEditTotal();
                    $('#editCashModal').modal('show');
                }
            });
        }

        /* DELETE FUNCTION */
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