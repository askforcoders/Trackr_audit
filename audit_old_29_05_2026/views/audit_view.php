<?php
include '../includes/check.php';
include '../includes/functions.php';

$audit_id = $_GET['id'];

$master = mysqli_fetch_assoc(mysqli_query($conn, "SELECT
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

    <title>Audit Details</title>

    <?php include '../includes/header.php'; ?>

    <?php include '../includes/navbar.php'; ?>

    <style>
        .main-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .summary-label {
            font-size: 14px;
            color: #6b7280;
        }

        .summary-value {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }

        .summary-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #91171f;
            margin-right: 12px;
            font-size: 18px;
        }

        .progress {
            height: 12px;
            border-radius: 20px;
            background: #ead9dc;
        }

        .progress-bar {
            background: #7f0f1d;
        }

        .category-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 20px;
            height: 100%;
            transition: 0.2s;
        }

        .category-card:hover {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .category-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #91171f;
            font-size: 18px;
        }

        .category-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .question-count {
            font-size: 13px;
            color: #6b7280;
        }

        .category-description {
            font-size: 14px;
            color: #4b5563;
            min-height: 42px;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-completed {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-progress {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-pending {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-audit {
            border-radius: 8px;
            font-weight: 600;
            /* padding: 8px 18px; */
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 mt-2" style="margin-bottom:100px;">

        <!-- SUMMARY CARD -->

        <div class="main-card">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h4 class="font-weight-bold mb-0">
                    <a href="audit_list.php" style="font-size:22px;color:#91171f;text-decoration:none;">

                        <i class="fas fa-arrow-left"></i>

                    </a> Audit Summary
                </h4>

                <?php
                if ($master['status'] == 'Pending') {
                    echo '<span class="badge-status badge-pending">
    Pending
    </span>';
                }

                if ($master['status'] == 'In Progress') {
                    echo '<span class="badge-status badge-progress">
    In Progress
    </span>';
                }

                if ($master['status'] == 'Completed') {
                    echo '<span class="badge-status badge-completed">
    Completed
    </span>';
                }
                ?>

            </div>

            <div class="row">

                <!-- STORE -->

                <div class="col-md-3 mb-3">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon">
                            <i class="fas fa-store"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Store
                            </div>

                            <div class="summary-value">
                                <?= $master['store_name']; ?>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- DATE -->

                <div class="col-md-3 mb-3">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon">
                            <i class="far fa-calendar"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Audit Date
                            </div>

                            <div class="summary-value">
                                <?= date(
                                    'm/d/Y',
                                    strtotime($master['audit_date'])
                                ); ?>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- AUDITOR -->

                <div class="col-md-3 mb-3">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon">
                            <i class="far fa-user"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Auditor
                            </div>

                            <div class="summary-value">
                                <?= $rm_name; ?>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- UPDATED -->

                <div class="col-md-3 mb-3">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon">
                            <i class="far fa-clock"></i>
                        </div>

                        <div>

                            <div class="summary-label">
                                Last Updated
                            </div>

                            <div class="summary-value">
                                <?= date(
                                    'm/d/Y, h:i:s A',
                                    strtotime($master['updated_on'])
                                ); ?>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- OVERALL PROGRESS -->

            <div class="mt-3">

                <div class="d-flex justify-content-between mb-2">

                    <div class="summary-label">
                        Overall Progress
                    </div>

                    <div class="summary-value">

                        <?= $master['progress_percentage']; ?>%

                    </div>

                </div>

                <div class="progress">

                    <div class="progress-bar" style="width:<?= $master['progress_percentage']; ?>%">
                    </div>

                </div>



                <div class="mt-2">

                    <span class="text-success font-weight-bold">
                        <?= $master['completed_categories']; ?>
                        completed
                    </span>

                    <span class="ml-3 text-warning font-weight-bold">
                        <?= $master['in_progress_categories']; ?>
                        in progress
                    </span>

                    <span class="ml-3 text-secondary font-weight-bold">
                        <?= $master['pending_categories']; ?>
                        pending
                    </span>

                </div>

            </div>

        </div>

        <!-- CATEGORY SECTION -->

        <!-- <h5 class="font-weight-bold mb-4">
            Audit Categories
        </h5> -->

        <div class="row">

            <?php

            $categoryQuery = mysqli_query($conn, "

    SELECT
        acs.*,
        ac.category_name,
        ac.icon,
        ac.description,
ac.file_name,
ac.creation_file,
ac.total_questions

    FROM audit_category_status acs
    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    WHERE acs.audit_master_id = '$audit_id'

    ORDER BY ac.id ASC

");

            while ($row = mysqli_fetch_assoc($categoryQuery)) {

                ?>

                <div class="col-md-4 mb-4">

                    <div class="category-card">

                        <!-- TOP -->

                        <div class="d-flex justify-content-between">

                            <div class="d-flex">

                                <div class="category-icon mr-3">

                                    <i class="<?= $row['icon']; ?>"></i>

                                </div>

                                <div>

                                    <div class="category-title">

                                        <?= $row['category_name']; ?>

                                    </div>

                                    <div class="question-count">

                                        <?= $row['completed_questions']; ?>
                                        /

                                        <?= $row['total_questions']; ?>

                                        questions

                                    </div>

                                </div>

                            </div>

                            <div>

                                <?php
                                if ($row['status'] == 'Pending') {
                                    echo '<span class="badge-status badge-pending">
    Pending
    </span>';
                                }

                                if ($row['status'] == 'In Progress') {
                                    echo '<span class="badge-status badge-progress">
    In Progress
    </span>';
                                }

                                if ($row['status'] == 'Completed') {
                                    echo '<span class="badge-status badge-completed">
    Completed
    </span>';
                                }
                                ?>

                            </div>

                        </div>

                        <!-- DESCRIPTION -->

                        <div class="category-description mt-4">

                            <?= $row['description']; ?>


                            <!-- SUBMITTED -->

                            <div class="mt-3">

                                <?php
                                if ($row['submitted_on'] != '') {
                                    ?>

                                    <small style="color:#6b7280;">

                                        Submitted:

                                        <?= dateForm($row['submitted_on']); ?>
                                    </small>

                                    <?php
                                }
                                ?>

                            </div>


                        </div>

                        <!-- PROGRESS -->






                        <div class="mt-4">

                            <div class="d-flex justify-content-between mb-1">

                                <small>
                                    Progress
                                </small>

                                <!-- <small class="font-weight-bold">

                                <?= $row['progress_percentage']; ?>%

                            </small> -->
                                <small class="font-weight-bold">
                                    <?= formatPercentage($row['progress_percentage']); ?>%
                                </small>
                            </div>

                            <div class="progress">

                                <div class="progress-bar" style="width:<?= $row['progress_percentage']; ?>%">
                                </div>

                            </div>

                        </div>






                        <!-- SCORE & BUTTON IN ONE LINE -->
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <div class="font-weight-bold">
                                Score: <?= formatPercentage($row['category_score']); ?>%
                            </div>

                            <div>
                                <?php
                                if ($row['status'] == 'Pending') {
                                    ?>

                                    <a href="<?= $row['creation_file']; ?>?audit_category_status_id=<?= $row['id']; ?>&audit_master_id=<?= $audit_id; ?>&store_id=<?= $master['store_id']; ?>"
                                        class="btn btn-sm btn-audit" style="background-color:#380a13;color:white">
                                        <i class="fas fa-play"></i> Start
                                    </a>
                                    <?php
                                }
                                if ($row['status'] == 'In Progress') {
                                    ?>
                                    <a href="<?= $row['creation_file']; ?>?audit_category_status_id=<?= $row['id']; ?>&audit_master_id=<?= $audit_id; ?>"
                                        class="btn btn-outline-dark btn-audit">
                                        <i class="fas fa-chevron-right mr-1"></i> Continue
                                    </a>
                                    <?php
                                }
                                if ($row['status'] == 'Completed') {
                                    ?>
                                    <a href="<?= $row['file_name']; ?>?id=<?= $row['id']; ?>&audit_category_status_id=<?= $row['category_id']; ?>&audit_master_id=<?= $row['audit_master_id'] ?>"
                                        class="btn btn-light btn-audit">
                                        <i class="far fa-eye mr-1"></i> View
                                    </a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>





                        <!-- <div class="mt-2 font-weight-bold">

                       

Score: <?= formatPercentage($row['category_score']); ?>%

                    </div>

                    

                    <div class="text-right mt-3">

                        <?php
                        if ($row['status'] == 'Pending') {
                            ?>

                        <a  href="<?= $row['creation_file']; ?>?audit_category_status_id=<?= $row['id']; ?>&audit_master_id=<?= $audit_id; ?>" class="btn btn-sm btn-audit"
                            style="background-color:#91171f;color:white">

                            <i class="fas fa-play"></i>

                            Start

                        </a>

                        <?php
                        }

                        if ($row['status'] == 'In Progress') {
                            ?>

                        <a href="<?= $row['creation_file']; ?>?audit_category_status_id=<?= $row['id']; ?>&audit_master_id=<?= $audit_id; ?>" class="btn btn-outline-dark btn-audit">

                            <i class="fas fa-chevron-right mr-1"></i>

                            Continue

                        </a>

                        <?php
                        }

                        if ($row['status'] == 'Completed') {
                            ?>

                        <a  href="<?= $row['file_name']; ?>?id=<?= $row['id']; ?>" class="btn btn-light btn-audit">

                            <i class="far fa-eye mr-1"></i>

                            View

                        </a>

                        <?php
                        }
                        ?>

                    </div> -->

                    </div>

                </div>

                <?php
            }
            ?>

        </div>

    </main>

</body>

</html>