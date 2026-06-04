<!-- power_factor_ratio_setting.php -->

<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Power Factor Ratio Settings</title>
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

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4">

        <div class="d-flex align-items-center flex-wrap p-2">
            <a href="power_factor_ratio.php" class="text-decoration-none font-weight-600"
                style="font-size:20px;color:#6b161d;font-weight:600">
                ← Power Factor Ratio
            </a>
            <span class="mx-2 text-muted" style="font-size:20px;">
                / Settings
            </span>

        </div>

        <div class="card">

            <div class="card-body">
                <form id="settingsForm" autocomplete="off">
                    <div class="table-responsive">
                        <table class="table" id="settingsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <!-- <th>Bill Month</th> -->
                                    <th>Description</th>
                                    <th>Unit</th>
                                    <th>Sort Order</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $c = 1;

                                $query = mysqli_query($conn, "
                        SELECT *
                        FROM audit_settings
                        WHERE status='1'
                        AND category='power_factor_ratio'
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

                                            <input type="text" name="description[]" class="form-control"
                                                value="<?= $row['category_1']; ?>" required>

                                        </td>

                                        <td>

                                            <input type="text" name="unit[]" class="form-control"
                                                value="<?= $row['category_2']; ?>" required>

                                        </td>

                                        <td>

                                            <input type="number" name="sort_order[]" class="form-control"
                                                value="<?= $row['sequence_no']; ?>">

                                        </td>

                                        <td class="text-center">

                                            <img src="../img/cancel.png" width="25px" class="removeRow"
                                                data-id="<?= $row['id']; ?>">

                                        </td>

                                    </tr>

                                    <?php

                                    $c++;

                                }

                                ?>

                            </tbody>

                        </table>

                    </div>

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

            <input type="hidden" name="id[]" value="0">

        </td>


        <td>
            <input type="text" name="description[]" class="form-control" required>
        </td>

        <td>
            <input type="text" name="unit[]" class="form-control" required>
        </td>

        <td>
            <input type="number" name="sort_order[]" class="form-control" value="0">
        </td>

        <td class="text-center">

            <img src="../img/cancel.png"
                 width="25px"
                 class="removeNewRow">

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
                showCancelButton: true

            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({

                        url: '../controllers/power_factor_ratio_controller.php',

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
            let formData = new FormData(this);
            formData.append('action', 'save_settings');
            $.ajax({

                url: '../controllers/power_factor_ratio_controller.php',

                type: 'POST',

                data: formData,

                processData: false,
                contentType: false,

                success: function (response) {

                    if (response == 1) {

                        Swal.fire({

                            icon: 'success',
                            title: 'Success',
                            text: 'Settings Saved'

                        }).then(() => {

                            location.reload();

                        });

                    }

                }

            });

        });

    </script>

</body>

</html>