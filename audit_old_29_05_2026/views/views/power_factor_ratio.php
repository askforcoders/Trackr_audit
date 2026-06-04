<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <title>Power Factor Ratio</title>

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
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">

        <div class="d-flex justify-content-between flex-nowrap align-items-center pt-2 pb-2 mb-3 border-bottom">

            <h1 class="pageHeading h2 mb-0 ml-0">
                Power Factor Ratio
            </h1>

            <?php
            if ($user_category == 'Audit Admin') {
                ?>
                <a href="power_factor_ratio_setting.php" class="btn btn-primary">
                    <i class="fa fa-cog"></i> Settings
                </a>
                <?php
            }
            ?>
        </div>

        <div>
            <!-- <th>Bill Month</th> -->
            <table class="table" id="powerTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Audit Date</th>
                        <th>Code</th>
                        <th>Store</th>
                        <th>Description</th>
                        <th>Unit</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $c = 1;
                    if ($user_category != 'Audit Admin') {
                        $where = "WHERE m.auditor_id='$employee_code'";
                    } else {
                        $where = "WHERE 1=1";
                    }
                    $query = mysqli_query($conn, "
                    SELECT
                    m.*,
                    s.store_name,
                    d.description,
                    d.unit_measurement,
                    d.value
                    FROM power_factor_ratio_master m
                    LEFT JOIN power_factor_ratio_details d
                    ON m.id=d.master_id
                    LEFT JOIN stores s
                    ON s.id=m.store_id
                    $where
                    ORDER BY m.id DESC
                    ");

                    while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td><?= $c; ?></td>
                            <td>
                                <?= date('d-m-Y', strtotime($row['audit_date'])); ?>
                            </td>
                            <td>
                                <?= $row['power_code']; ?>
                            </td>
                            <td>
                                <?= $row['store_name']; ?>
                            </td>

                            <td>
                                <?= $row['description']; ?>
                            </td>
                            <td>
                                <?= $row['unit_measurement']; ?>
                            </td>
                            <td>
                                <?= $row['value']; ?>
                            </td>
                        </tr>
                        <?php
                        $c++;
                    }
                    ?>
                </tbody>
            </table>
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
            $('#powerTable').DataTable({
                responsive: true
            });
        });

        function getValue(description) {
            let value = 0;
            $('.valueField').each(function () {
                if ($(this).data('description') == description) {
                    value = parseFloat($(this).val()) || 0;
                }
            });
            return value;
        }

        function setValue(description, value) {
            $('.valueField').each(function () {
                if ($(this).data('description') == description) {
                    $(this).val(value);
                }
            });
        }

    </script>

</body>

</html>