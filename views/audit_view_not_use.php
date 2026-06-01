<?php
include '../includes/check.php';
include '../includes/functions.php';

$audit_id = $_GET['id'];

$master = mysqli_fetch_assoc(mysqli_query($conn,"

    SELECT 
        am.*,
        s.store_name,
        s.region,
        s.zone

    FROM audit_master am

    LEFT JOIN stores s
    ON s.id = am.store_id

    WHERE am.id = '$audit_id'

"));

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport">

    <title>Audit View</title>

    <?php include '../includes/header.php'; ?>

    <?php include '../includes/navbar.php'; ?>

    <style>

        .main-card{
            background:#fff;
            border-radius:12px;
            border:1px solid #e5e7eb;
            padding:20px;
            margin-bottom:20px;
        }

        .audit-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
        }

        .audit-title{
            font-size:24px;
            font-weight:700;
            color:#111827;
        }

        .audit-subtitle{
            color:#6b7280;
            font-size:14px;
            margin-top:5px;
        }

        .status-badge{
            padding:8px 15px;
            border-radius:30px;
            font-size:13px;
            font-weight:600;
        }

        .status-pending{
            background:#fef3c7;
            color:#92400e;
        }

        .info-box{
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:15px;
            height:100%;
        }

        .info-label{
            font-size:13px;
            color:#6b7280;
            margin-bottom:5px;
        }

        .info-value{
            font-size:15px;
            font-weight:600;
            color:#111827;
        }

        .category-card{
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:18px;
            margin-bottom:15px;
            transition:0.2s;
        }

        .category-card:hover{
            border-color:#91171f;
            box-shadow:0 2px 8px rgba(0,0,0,0.08);
        }

        .category-icon{
            width:55px;
            height:55px;
            border-radius:12px;
            background:#f3f4f6;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
            color:#91171f;
            margin-right:15px;
        }

        .category-title{
            font-size:17px;
            font-weight:600;
            color:#111827;
        }

        .category-question{
            font-size:13px;
            color:#6b7280;
            margin-top:3px;
        }

        .progress{
            height:8px;
            border-radius:10px;
        }

        .progress-bar{
            background:#91171f;
        }

    </style>

</head>

<body>

<main role="main"
      class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 mt-2"
      style="margin-bottom:100px;">

    <!-- HEADER -->

    <div class="main-card">

        <div class="audit-header">

            <div>

                <div class="audit-title">

                    <?= $master['store_name']; ?>

                </div>

                <div class="audit-subtitle">

                    Audit Code :
                    <?= $master['audit_code']; ?>

                </div>

            </div>

            <div>

                <span class="status-badge status-pending">

                    <?= $master['status']; ?>

                </span>

            </div>

        </div>

        <hr>

        <div class="row">

            <div class="col-md-3 mb-3">

                <div class="info-box">

                    <div class="info-label">
                        Audit Date
                    </div>

                    <div class="info-value">
                        <?= date(
                            'd M Y',
                            strtotime($master['audit_date'])
                        ); ?>
                    </div>

                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="info-box">

                    <div class="info-label">
                        Region
                    </div>

                    <div class="info-value">
                        <?= $master['region']; ?>
                    </div>

                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="info-box">

                    <div class="info-label">
                        Zone
                    </div>

                    <div class="info-value">
                        <?= $master['zone']; ?>
                    </div>

                </div>

            </div>

            <div class="col-md-3 mb-3">

                <div class="info-box">

                    <div class="info-label">
                        Progress
                    </div>

                    <div class="info-value">

                        <?= $master['completed_categories']; ?>

                        /

                        <?= $master['total_categories']; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CATEGORY SECTION -->

    <div class="main-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h5 style="font-weight:700;">
                Audit Categories
            </h5>

            <div style="font-size:14px;color:#6b7280;">

                Total :
                <?= $master['total_categories']; ?>

            </div>

        </div>

<?php

$categoryQuery = mysqli_query($conn,"

    SELECT
        acs.*,
        ac.category_name,
        ac.icon,
        ac.total_questions

    FROM audit_category_status acs

    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    WHERE acs.audit_id = '$audit_id'

    ORDER BY ac.id ASC

");

while($row = mysqli_fetch_assoc($categoryQuery))
{

?>

        <div class="category-card">

            <div class="row align-items-center">

                <!-- LEFT -->

                <div class="col-md-6">

                    <div class="d-flex align-items-center">

                        <div class="category-icon">

                            <i class="<?= $row['icon']; ?>"></i>

                        </div>

                        <div>

                            <div class="category-title">

                                <?= $row['category_name']; ?>

                            </div>

                            <div class="category-question">

                                <?= $row['total_questions']; ?>

                                Questions

                            </div>

                        </div>

                    </div>

                </div>

                <!-- STATUS -->

                <div class="col-md-3">

<?php
if($row['status'] == 'Pending')
{
?>

<span class="badge badge-secondary">
    Pending
</span>

<?php
}

if($row['status'] == 'In Progress')
{
?>

<span class="badge badge-warning">
    In Progress
</span>

<?php
}

if($row['status'] == 'Completed')
{
?>

<span class="badge badge-success">
    Completed
</span>

<?php
}
?>

                </div>

                <!-- BUTTON -->

                <div class="col-md-3 text-right">

                    <a href="audit_questions.php?id=<?= $row['id']; ?>"
                       class="btn btn-sm btn-danger">

                        Open Audit

                    </a>

                </div>

            </div>

        </div>

<?php
}
?>

    </div>

</main>

</body>

</html>