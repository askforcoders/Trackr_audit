<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Register Setting | Audit Management</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        /* Consistent styling as per the fascia count pattern */
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 38px;
            box-sizing: border-box;
            width: 100%;
        }

        textarea {
            height: 60px;
            resize: vertical;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <!-- Breadcrumb / navigation same as fascia count pattern -->
        <div class="d-flex align-items-center flex-wrap p-2">
            <a href="register_audit.php" class="text-decoration-none font-weight-600"
                style="font-size:20px;color:#6b161d;font-weight:600">
                ← Register Audit
            </a>
            <span class="mx-2 text-muted" style="font-size:20px;">/ Register Setting</span>
       
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <form id="registerSettingForm" autocomplete="off">
                    <div class="table-responsive">
                        <table class="table table-sm" id="registerSettingsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <!-- <th>Register No</th> -->
                                    <th>Register / Report</th>
                                    <th>Type</th>
                                    <th>Information Classification</th>
                                    <th>Responsible</th>
                                    <th>Reference SOP</th>
                                    <th>Remarks</th>
                                    <th>Replenishment</th>
                                    <th>Sequence</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $query_register = mysqli_query($conn, "
                                    SELECT * 
                                    FROM audit_settings 
                                    WHERE status = '1' AND category ='audit_register'
                                    ORDER BY sequence_no ASC, id ASC
                                ");
                                $counter = 1;
                                while ($row = mysqli_fetch_assoc($query_register)) {
                                    ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $counter++; ?>
                                            <input type="hidden" name="id[]" value="<?= htmlspecialchars($row['id']); ?>">
                                        </td>

                                        <td>
                                            <input type="text" name="register_report[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_1']); ?>"
                                                placeholder="Register/Report Name">
                                        </td>
                                        <td>
                                            <input type="text" name="type[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_2']); ?>" placeholder="Type">
                                        </td>
                                        <td>
                                            <input type="text" name="information_classification[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_3']); ?>"
                                                placeholder="Confidential / Public">
                                        </td>
                                        <td>
                                            <input type="text" name="responsible[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_4']); ?>"
                                                placeholder="Responsible Person">
                                        </td>
                                        <td>
                                            <input type="text" name="reference_sop[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_5']); ?>"
                                                placeholder="SOP Number">
                                        </td>
                                        <td>
                                            <textarea name="remarks[]" class="form-control" placeholder="Optional remarks"
                                                rows="1"><?= htmlspecialchars($row['category_6']); ?></textarea>
                                        </td>
                                        <td>
                                            <input type="text" name="replenishment[]" class="form-control"
                                                value="<?= htmlspecialchars($row['category_7']); ?>"
                                                placeholder="Replenishment">
                                        </td>
                                        <td>
                                            <input type="number" name="sequence_no[]" class="form-control"
                                                value="<?= htmlspecialchars($row['sequence_no']); ?>" step="1">
                                        </td>
                                        <td class="text-center">
                                            <img src="../img/cancel.png" alt="Delete" width="22px" class="removeRow"
                                                data-id="<?= $row['id']; ?>" style="cursor:pointer;">
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <!-- If no rows exist, the add row button will allow insertion, but we also keep dynamic adding -->
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-10">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-save"></i> Save Settings
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-secondary btn-block" id="addRowBtn">
                                <i class="fas fa-plus-circle"></i> Add Row
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function () {

            // Function to generate a new empty row (same structure as original but with value 0 for id)
            function generateNewRow() {
                let newRow = `
                    <tr>
                        <td class="text-center">
                            New
                            <input type="hidden" name="id[]" value="0">
                        </td>
                   
                        <td>
                            <input type="text" name="register_report[]" class="form-control" placeholder="Register / Report">
                        </td>
                        <td>
                            <input type="text" name="type[]" class="form-control" placeholder="Type">
                        </td>
                        <td>
                            <input type="text" name="information_classification[]" class="form-control" placeholder="Info Classification">
                        </td>
                        <td>
                            <input type="text" name="responsible[]" class="form-control" placeholder="Responsible">
                        </td>
                        <td>
                            <input type="text" name="reference_sop[]" class="form-control" placeholder="Reference SOP">
                        </td>
                        <td>
                            <textarea name="remarks[]" class="form-control" placeholder="Remarks" rows="1"></textarea>
                        </td>
                        <td>
                            <input type="text" name="replenishment[]" class="form-control" placeholder="Replenishment">
                        </td>
                        <td>
                            <input type="number" name="sequence_no[]" class="form-control" value="0" step="1">
                        </td>
                        <td class="text-center">
                            <img src="../img/cancel.png" alt="Remove" width="22px" class="removeNewRow" style="cursor:pointer;">
                        </td>
                    </tr>
                `;
                return newRow;
            }

            // Add new row (dynamic)
            $('#addRowBtn').click(function () {
                let newRowHtml = generateNewRow();
                $('#registerSettingsTable tbody').append(newRowHtml);
                // re-order numbering can be optional (auto numbering but not necessary for functionality)
                updateSerialNumbers();
            });

            // Remove newly added row (not saved in DB)
            $(document).on('click', '.removeNewRow', function () {
                $(this).closest('tr').remove();
                updateSerialNumbers();
            });

            // Remove existing row from database with confirmation (sweet alert)
            $(document).on('click', '.removeRow', function () {
                let id = $(this).data('id');
                let $row = $(this).closest('tr');
                Swal.fire({
                    title: 'Delete Record?',
                    text: 'This register setting will be permanently removed.',
                    icon: 'warning',
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '../controllers/register_setting_controller.php',
                            type: 'POST',
                            data: {
                                action: 'delete_register_row',
                                id: id
                            },
                            success: function (response) {
                                // response should be 1 for success
                                if (response == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'Row has been removed.',
                                        confirmButtonColor: '#91171f',
                                        timer: 1500,
                                        showConfirmButton: true
                                    });
                                    $row.remove();
                                    updateSerialNumbers();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Could not delete row. Please try again.',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            },
                            error: function () {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error',
                                    text: 'Unable to connect to server.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

            // Helper function to update serial numbers in first column (optional)
            function updateSerialNumbers() {
                $('#registerSettingsTable tbody tr').each(function (index) {
                    let $firstTd = $(this).find('td:first');
                    // if first td contains hidden input or just text, replace numbering
                    let hiddenInput = $firstTd.find('input[type="hidden"]');
                    if (hiddenInput.length) {
                        // Keep hidden input but update displayed number
                        let displaySpan = $firstTd.contents().filter(function () {
                            return this.nodeType === 3; // text node
                        }).first();
                        if (displaySpan.length) {
                            displaySpan.replaceWith(index + 1 + ' ');
                        } else {
                            $firstTd.prepend(index + 1 + ' ');
                        }
                    } else {
                        $firstTd.html((index + 1) + ' <input type="hidden" name="id[]" value="0">');
                    }
                });
            }

            // Form submit: Save all rows (both existing and new) via AJAX
            $('#registerSettingForm').submit(function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Save Settings?',
                    text: 'Do you want to save all register settings?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let formData = new FormData(this);
                        formData.append('action', 'save_register_settings');

                        $.ajax({
                            url: '../controllers/register_setting_controller.php',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function (response) {
                                // response: 1 = success, else error message
                                if (response == 1) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Saved!',
                                        text: 'Register settings have been updated successfully.',
                                        confirmButtonColor: '#91171f',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Save Failed',
                                        text: 'Something went wrong. ' + (response || 'Please contact admin.'),
                                        confirmButtonText: 'OK'
                                    });
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error',
                                    text: 'AJAX error: ' + error,
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

            // Initialize serial numbers on page load (optional)
            updateSerialNumbers();
        });
    </script>

</body>

</html>