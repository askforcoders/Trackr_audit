<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Physical Count Settings</title>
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

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <div class="d-flex align-items-center flex-wrap p-2">
            <a href="fascia_count.php" class="text-decoration-none font-weight-600"
                style="font-size:20px;color:#6b161d;font-weight:600">
                ← Fascia Count
            </a>
            <span class="mx-2 text-muted" style="font-size:20px;">/ Fascia Count Setting Creation</span>
            <!-- <span class="text-muted pageHeading " style="font-size:20px;">
                Physical Count Creation
            </span> -->
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <form id="settingsForm">

                    <table class="table" id="settingsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Division Group</th>
                                <th>Division</th>
                                <th>Sequence</th>
                                <th width="100">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $c = 1;
                            $query = mysqli_query($conn, "
                           SELECT *
                        FROM audit_settings
                        WHERE status='1' AND category ='fascia_count'
                        ORDER BY sequence_no ASC,id ASC
                        
                        ");
                            while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                <tr>
                                    <td>
                                        <?= $c; ?>
                                        <input type="hidden" name="id[]" value="<?= $row['id']; ?>">
                                    </td>

                                    <td>
                                        <input type="text" name="division_group[]" class="form-control"
                                            value="<?= $row['category_1']; ?>" required>
                                    </td>

                                    <td>
                                        <input type="text" name="division[]" class="form-control"
                                            value="<?= $row['category_2']; ?>" required>
                                    </td>

                                    <td>
                                        <input type="number" name="sequence[]" class="form-control"
                                            value="<?= $row['sequence_no']; ?>">
                                    </td>

                                    <td class="text-center">
                                        <img src="../img/cancel.png" alt="" width="25px" class="removeRow"
                                            data-id="<?= $row['id']; ?>">
                                    </td>

                                </tr>

                                <?php
                                $c++;
                            }
                            ?>
                        </tbody>
                    </table>

                    <div class="row">
                        <div class="col-md-10">
                            <button type="submit" class="btn btn-primary btn-block">
                                Save Settings
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-secondary btn-block" id="addRow">
                                + Add Row
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <script>

        $('#addRow').click(function () {
            let row = `

    <tr>
        <td>

            New

            <input type="hidden"
                name="id[]"
                value="0">

        </td>

        <td>

            <input type="text"
                name="division_group[]"
                class="form-control"
                required>

        </td>

        <td>

            <input type="text"
                name="division[]"
                class="form-control"
                required>

        </td>

        <td>
            <input type="number"
                name="sequence[]"
                class="form-control"
                value="0">

        </td>

        <td class="text-center">
        <img src="../img/cancel.png" alt="" width="25px" class="removeNewRow">
        </td>

    </tr>

    `;
            $('#settingsTable tbody').append(row);
        });
        $(document).on('click', '.removeNewRow', function () {
            $(this).closest('tr').remove();
        });

        $(document).on('click', '.removeRow', function () {
            let id = $(this).data('id');
            let btn = $(this);
            Swal.fire({
                title: 'Delete?',
                text: 'Are you sure?',
                icon: 'warning',
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                showCancelButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../controllers/fascia_count_add_edit.php',
                        type: 'POST',
                        data: {
                            action: 'delete_row',
                            id: id
                        },
                        success: function (response) {
                            if (response == 1) {
                                btn.closest('tr').remove();

                            }
                        }
                    });
                }
            });
        });

        $('#settingsForm').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to save settings?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#91171f',
                cancelButtonColor: '#9FA6B2',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    formData.append('action', 'save_settings');
                    $.ajax({
                        url: '../controllers/fascia_count_add_edit.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            if (response == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Settings Saved',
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
                        },

                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Please try again later',
                                  confirmButtonColor: '#91171f',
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