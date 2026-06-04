<!-- manual_non_barcoded_item.php -->

<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Manual or Non-Barcoded Item</title>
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
                Manual or Non-Barcoded Item
            </h1>
            <?php
            if ($user_category == 'Audit Admin') {
                ?>
                <a href="non_barcoded_item_setting.php" class="btn btn-primary">
                    <i class="fa fa-cog"></i> Settings
                </a>
                <?php
            }
            ?>
        </div>


        <div class="table-responsive">
            <table class="table table-sm" id="manualTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Audit Date</th>
                        <th>Code</th>
                        <th>Store</th>
                        <th>Division</th>
                        <th>Section</th>
                        <th>Department</th>
                        <th>Sample Checked</th>
                        <th>Gaps Noted</th>
                        <th>Compliance</th>
                        <th>Score</th>
                        <th>Auditor Nmae</th>
                        <th>Row Created ON</th>
                        <th>Status</th>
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
                    d.division,
                    d.section,
                    d.department,
                    d.sample_checked,
                    d.gaps_noted,
                    d.compliance

                    FROM non_barcoded_item_master m

                    LEFT JOIN non_barcoded_item_details d
                    ON m.id=d.master_id

                    LEFT JOIN stores s
                    ON s.id=m.store_id
                    $where
                    ORDER BY m.id DESC
                    ");
                    while ($row = mysqli_fetch_assoc($query)) {

                        $current_status = $row['status'] == 1
                            ? '<span class="badge badge-success">Complete</span>'
                            : '<span class="badge badge-warning">Draft</span>';

                        if ($user_category != 'Audit Admin' && $row['status'] == 2) {

                            $status = '<a href="non_barcoded_item_creation.php?main_id=' . $row['id'] . '">
                    ' . $current_status . '
                        </a>';

                        } else {

                            $status = $current_status;

                        }



                        ?>
                        <tr>
                            <td><?= $c; ?></td>
                            <td>
                                <?= date('d-m-Y', strtotime($row['audit_date'])); ?>
                            </td>
                            <td>
                                <?= $row['manual_code']; ?>
                            </td>
                            <td>
                                <?= $row['store_name']; ?>
                            </td>
                            <td>
                                <?= $row['division']; ?>
                            </td>
                            <td>
                                <?= $row['section']; ?>
                            </td>
                            <td>
                                <?= $row['department']; ?>
                            </td>
                            <td>
                                <?= $row['sample_checked']; ?>
                            </td>
                            <td>
                                <?= $row['gaps_noted']; ?>
                            </td>
                            <td>
                                <?= $row['compliance']; ?>%
                            </td>
                            <td>
                                <?= $row['score']; ?>
                            </td>
                            <td>
                                <?= $status; ?>
                            </td>
                             <td>
                                <?= $row['score']; ?>
                            </td>
                             <td>
                                <?= $row['score']; ?>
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

            $('#manualTable').DataTable({
                // responsive:true
            });
            calculateSummary();
        });
    </script>

</body>

</html>