<?php
include '../includes/check.php';
include '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Audits</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, Helvetica, sans-serif;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
        }

        .page-subtitle {
            color: #6b7280;
            margin-top: -5px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            min-height: 80px;
        }

        .summary-title {
            color: #6b7280;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .summary-value {
            font-size: 35px;
            font-weight: 700;
            color: #111827;
        }

        .audit-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }

        .table thead th {
            border-top: none;
            color: #6b7280;
            font-size: 14px;
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .store-name {
            font-weight: 600;
            color: #1f2937;
        }

        .progress {
            height: 8px;
            border-radius: 20px;
            background: #e5e7eb;
        }

        .progress-bar {
            background: #6b161d;
        }

        .badge-status {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-progress {
            background: #fdf2afff;
            color: #ac6a06ff;
        }

        .status-completed {
            background: #dbeafe;
            color: #5082eeff;
        }

        .status-pending {
            background: #f3f4f6;
            color: #6b7280;
        }

        .status-approved {
            background: #dcfce7;
            color: #16a34a;
        }

        .btn-view {
            border: 1px solid #a0a2a5ff;
            border-radius: 8px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .btn-view:hover {
            background-color: #6b161d;
            color: #fff;
        }
    </style>

</head>

<body>


    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <i class="fas fa-store-alt mr-2 text-muted ml-2 mt-2"></i>
        <hr>
        <div class="mb-4">
            <h1 class="pageHeading h2 ml-0 mt-1"> Store Audits</h1>
            <div class="page-subtitle">
                View and manage all store audits assigned to you.
            </div>

        </div>

        <!-- SUMMARY CARDS -->

        <?php

        $summary = [

            [
                'title' => 'Total Audits',
                'value' => 4
            ],

            [
                'title' => 'Completed',
                'value' => 1
            ],

            [
                'title' => 'In Progress',
                'value' => 1
            ],

            [
                'title' => 'Pending',
                'value' => 1
            ]

        ];

        ?>

        <div class="row">

            <?php foreach ($summary as $row) { ?>

                <div class="col-md-3 mb-3">

                    <div class="summary-card">

                        <div class="summary-title">
                            <?= $row['title']; ?>
                        </div>

                        <div class="summary-value">
                            <?= $row['value']; ?>
                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

        <!-- AUDIT LIST -->

        <?php

        $audits = [

            [
                'store' => 'Downtown Mall - Store 001',
                'date' => '5/15/2026',
                'auditor' => 'John Smith',
                'category' => '3/10',
                'subtext' => '(5 pending, 2 in progress)',
                'progress' => 30,
                'status' => 'In Progress',
                'status_class' => 'status-progress'
            ],

            [
                'store' => 'City Center - Store 002',
                'date' => '5/14/2026',
                'auditor' => 'John Smith',
                'category' => '10/10',
                'subtext' => '(0 pending, 0 in progress)',
                'progress' => 100,
                'status' => 'Completed',
                'status_class' => 'status-completed'
            ],

            [
                'store' => 'Westfield Plaza - Store 003',
                'date' => '5/16/2026',
                'auditor' => 'John Smith',
                'category' => '0/10',
                'subtext' => '(10 pending, 0 in progress)',
                'progress' => 0,
                'status' => 'Pending',
                'status_class' => 'status-pending'
            ],

            [
                'store' => 'Eastgate Mall - Store 004',
                'date' => '5/13/2026',
                'auditor' => 'John Smith',
                'category' => '10/10',
                'subtext' => '(0 pending, 0 in progress)',
                'progress' => 100,
                'status' => 'Approved',
                'status_class' => 'status-approved'
            ]

        ];

        ?>

        <div class="audit-card">

            <div style="font-size:20px;
                    font-weight:700;
                    margin-bottom:20px;
                    color:#1f2937;">

                Audit List

            </div>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Store</th>
                            <th>Audit Date</th>
                            <th>Auditor</th>
                            <th>Categories</th>
                            <th width="180">Progress</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($audits as $audit) { ?>

                            <tr>

                                <!-- STORE -->

                                <td>
                                    <div class="store-name">

                                        <i class="fas fa-store-alt mr-2 text-muted"></i>

                                        <?= $audit['store']; ?>

                                    </div>

                                </td>

                                <!-- DATE -->

                                <td>

                                    <i class="far fa-calendar-alt mr-2 text-muted"></i>

                                    <?= $audit['date']; ?>

                                </td>

                                <!-- AUDITOR -->

                                <td>

                                    <i class="far fa-user mr-2 text-muted"></i>

                                    <?= $audit['auditor']; ?>

                                </td>

                                <!-- CATEGORY -->

                                <td>

                                    <div style="font-weight:600;">

                                        <?= $audit['category']; ?>

                                    </div>

                                    <small class="text-muted">

                                        <?= $audit['subtext']; ?>

                                    </small>

                                </td>

                                <!-- PROGRESS -->

                                <td>

                                    <div class="progress mb-2">

                                        <div class="progress-bar" style="width:<?= $audit['progress']; ?>%">
                                        </div>

                                    </div>

                                    <small class="text-muted">
                                        <?= $audit['progress']; ?>%
                                    </small>

                                </td>

                                <!-- STATUS -->

                                <td>

                                    <span class="badge-status <?= $audit['status_class']; ?>">

                                        <?= $audit['status']; ?>

                                    </span>

                                </td>

                                <!-- ACTION -->

                                <td>

                                    <button class="btn btn-sm btn-view">

                                        <i class="far fa-eye mr-1"></i>

                                        View

                                    </button>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</body>

</html>