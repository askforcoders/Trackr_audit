<?php
ob_start();
include '../includes/check.php';

$store_id = $_GET['store_id'] ?? 507;
$res = mysqli_query($conn, "SELECT store_name FROM stores WHERE id='$store_id'");
$store_name = ($row = mysqli_fetch_assoc($res)) ? $row['store_name'] : '';
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>Cash Count Creation</title>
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

        /* Additional styling for standalone page */
        .creation-header {
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            color: #91171f;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: none;
            color: #6b1017;
        }
    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">
                Cash Count Creation
            </h1>
        </div>


        <div class="container-fluid mt-4">
            <!-- CREATE FORM - Same as original, no tabs -->
            <form id="cashForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="id">
                <!-- TOP SECTION -->
                <div class="row">
                    <div class="col-md-4">
                        <label>
                            Audit Date
                        </label>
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

                    <div class="col-md-4">
                        <label>
                            Store Name
                        </label>
                        <select name="store_name" id="store_name" class="form-control" required>
                            <option value="<?php echo $store_id; ?>"><?php echo $store_name; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>
                            Opening Cash
                        </label>
                        <input type="number" class="form-control" name="opening_cash" id="opening_cash" required>
                    </div>
                </div>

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
                                    <input type="text" class="form-control deposit_amount" name="deposit_amount[]" readonly>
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
                        <input type="text" class="form-control" id="deposit_total" name="deposit_total" readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Physical Total</label>
                        <input type="text" class="form-control" id="physical_total" name="physical_total" readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Differential Cash</label>
                        <input type="text" class="form-control" id="differential_cash" name="differential_cash"
                            readonly>
                    </div>
                    <div class="col-md-3">
                        <label>Net Difference</label>
                        <input type="text" class="form-control" id="net_difference" name="net_difference" readonly>
                    </div>
                </div>

                <!-- SAVE BUTTON -->
                <button type="button" class="btn mt-4 btn-block" id="saveBtn"
                    style="background-color:#91171f;color:#fff">
                    Save Data
                </button>
            </form>
        </div>

        <!-- Bootstrap 4 Modal (kept for any potential detail views, though not heavily used in creation) -->
        <div class="modal fade" id="cashRecordModal" tabindex="-1" role="dialog" aria-labelledby="cashRecordModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cashRecordModalLabel">
                            Cash Physical Details
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Denomination</th>
                                    <th>Qty</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody id="cashRecordBody">
                                <!-- AJAX Data Here -->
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

        /* TOTAL CALCULATION */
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
            let differential = opening_cash - deposit_total;
            $('#differential_cash').val(differential);
            let net = differential - physical_total;
            if (net == 0) {
                $('#net_difference').val('No Difference');
            } else {
                $('#net_difference').val(net);
            }
        }

        /* SAVE DATA - uses same controller */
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
                    let formData = new FormData($('#cashForm')[0]);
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
                                    window.location.href='cash_count.php'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Something Went Wrong',
                                    text: response,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Request failed: ' + error,
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });
        });


    </script>
</body>

</html>