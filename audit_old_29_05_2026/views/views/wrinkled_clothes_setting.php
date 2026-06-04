<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Wrinkled Clothes Settings</title>

    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4">

        <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">

            <h3>
                Wrinkled Clothes Settings
            </h3>

            <a href="wrinkled_clothes.php" class="btn btn-secondary">
                Back
            </a>

        </div>

        <div class="card">

            <div class="card-body">

                <form id="settingsForm">

                    <div class="table-responsive">

                        <table class="table table-bordered" id="settingsTable">

                            <thead>

                                <tr>

                                    <th>S.No.</th>
                                    <th>Division</th>
                                    <th>Section</th>
                                    <th>Department</th>
                                    <th>Sample Checked</th>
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
                            WHERE category='wrinkled_clothes'
                            AND status='1'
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
                                            <input type="text" class="form-control" name="division[]"
                                                value="<?= $row['category_1']; ?>" required>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" name="section[]"
                                                value="<?= $row['category_2']; ?>" required>
                                        </td>

                                        <td>
                                            <input type="text" class="form-control" name="department[]"
                                                value="<?= $row['category_3']; ?>" required>
                                        </td>

                                        <td>
                                            <input type="number" class="form-control" name="sample_checked[]"
                                                value="<?= $row['category_4']; ?>" required>
                                        </td>

                                        <td>
                                            <input type="number" class="form-control" name="sort_order[]"
                                                value="<?= $row['sequence_no']; ?>">
                                        </td>

                                        <td>
                                            <img src="../img/cancel.png" width="25px" alt="" class="removeRow"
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
                            <button type="button" id="addRow" class="btn btn-secondary btn-block">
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
            <input type="text" class="form-control" name="division[]" required>
        </td>

        <td>
            <input type="text" class="form-control" name="section[]" required>
        </td>

        <td>
            <input type="text" class="form-control" name="department[]" required>
        </td>

        <td>
            <input type="number" class="form-control" name="sample_checked[]" required>
        </td>

        <td>
            <input type="number" class="form-control" name="sort_order[]" value="0">
        </td>

        <td>
         <img src="../img/cancel.png" width="25px" alt="" class="removeNewRow">
        </td>

    </tr>`;

            $('#settingsTable tbody').append(row);

        });

        $(document).on('click', '.removeNewRow', function () {
            $(this).closest('tr').remove();
        });

        $('#settingsForm').submit(function (e) {

            e.preventDefault();

            let formData = new FormData(this);

            formData.append('action', 'save_settings');

            $.ajax({

                url: '../controllers/wrinkled_clothes_controller.php',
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