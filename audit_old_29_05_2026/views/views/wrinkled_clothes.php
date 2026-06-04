<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title>Wrinkled Clothes Audit</title>

    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4">

        <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">

            <h3>
                Wrinkled Clothes Audit
            </h3>

            <div>

                <a href="wrinkled_clothes_setting.php" class="btn btn-primary">
                    Settings
                </a>

                <a href="wrinkled_clothes_create.php" class="btn btn-success">
                    Create Audit
                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered" id="auditTable">

                <thead>

                    <tr>

                        <th>#</th>
                        <th>Audit Code</th>
                        <th>Audit Date</th>
                        <th>Total Sample</th>
                        <th>Total Gap</th>
                        <th>Compliance</th>
                        <th>Score</th>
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
                    FROM wrinkled_clothes_master m
                    LEFT JOIN wrinkled_clothes_details d
                    ON m.id=d.master_id

                    LEFT JOIN stores s
                    ON s.id=m.store_id

                    $where

                    ORDER BY m.id DESC
                    ");
                    while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>

                            <td>
                                <?= $c; ?>
                            </td>

                            <td>
                                <?= $row['audit_code']; ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($row['audit_date'])); ?>
                            </td>

                            <td>
                                <?= $row['total_sample']; ?>
                            </td>

                            <td>
                                <?= $row['total_gap']; ?>
                            </td>

                            <td>
                                <?= $row['compliance']; ?>
                            </td>

                            <td>
                                <?= $row['final_score']; ?>
                            </td>

                            <td>

                                <?php
                                if ($row['audit_status'] == 'Draft') {
                                    ?>
                                    <span class="badge badge-warning">
                                        Draft
                                    </span>
                                    <?php
                                } else {
                                    ?>
                                    <span class="badge badge-success">
                                        Submitted
                                    </span>
                                    <?php
                                }
                                ?>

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

        $('#auditTable').DataTable({
            responsive: true
        });

    </script>

</body>

</html>