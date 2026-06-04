<?php
include '../includes/check.php';
include '../includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport">
    <title>Create Audit</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .page-subtitle {
            color: #6c757d;
            margin-top: -5px;
            margin-bottom: 25px;
        }

        .main-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 20px;
            min-height: 650px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #91171f;
        }

        .section-subtitle {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .auditor-box {
            border: 1px solid #dfe3e8;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            background: #fafafa;
        }

        .auditor-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #91171f;
            font-size: 18px;
        }

        .custom-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
            font-size: 14px;
        }

        /* FIXED PREVIEW BOX */
        .preview-box {
            border: 1px dashed #d1d5db;
            border-radius: 10px;
            min-height: 180px;
            /* padding: 20px; */
            color: #6b7280;
            margin-bottom: 25px;
            background: #fafafa;
        }

        .preview-placeholder {
            text-align: center;
            padding-top: 25px;
        }

        .category-scroll {
            max-height: 420px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .category-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .category-left {
            display: flex;
            align-items: center;
        }

        .category-number {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-right: 15px;
            color: #374151;
        }

        .category-title {
            font-weight: 600;
            font-size: 15px;
            color: #1f2937;
        }

        .category-question {
            font-size: 13px;
            color: #6b7280;
        }

        .total-question {
            text-align: right;
            font-size: 18px;
            font-weight: 700;
            color: #374151;
            margin-top: 15px;
        }

        .total-question span {
            float: left;
            font-size: 15px;
            font-weight: 600;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">

        <i class="fas fa-store-alt mr-2 text-muted ml-2 mt-2"></i>
        <hr>
        <div class="mb-4">
            <h1 class="pageHeading h2 ml-0 mt-1">Create New Audit</h1>

            <div class="page-subtitle">
                Start a fresh audit by selecting a store and date
            </div>
        </div>

        <div class="row">

            <!-- LEFT SECTION -->

            <div class="col-md-6 mb-3">
                <div class="main-card">
                    <div class="section-title">
                        <i class="far fa-clipboard mr-2"></i>
                        Audit Details
                    </div>
                    <div class="section-subtitle">
                        Fill in the audit information to get started
                    </div>
                    <!-- Auditor -->
                    <div class="form-group">
                        <label class="custom-label">
                            Auditor
                        </label>

                        <div class="auditor-box">
                            <div class="auditor-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;">
                                    John Smith
                                </div>

                                <div style="font-size:13px;color:#6b7280;">
                                    ID: auditor-01
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Store -->
                    <form id="auditForm">

                        <div class="form-group">
                            <label class="custom-label">
                                Select Store *
                            </label>

                            <select name="store_id" id="store_id" class="form-control" required>
                                <option value="">Select Store</option>

                                <?php
                                $storeQuery = mysqli_query($conn, "
                                SELECT id, store_name, zone, region 
                                FROM stores 
                                WHERE status = 1 
                                ORDER BY store_name ASC
                            ");

                                while ($store = mysqli_fetch_assoc($storeQuery)) {
                                    ?>
                                    <option value="<?= $store['id']; ?>"
                                        data-store="<?= htmlspecialchars($store['store_name'])  ?>"
                                        data-zone="<?= htmlspecialchars($store['zone']); ?>"
                                        data-region="<?= htmlspecialchars($store['region']); ?>">
                                        <?= htmlspecialchars($store['store_name']).' - Store '.$store['id'];; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- Audit Date -->
                        <div class="form-group">
                            <label class="custom-label">
                                Audit Date *
                            </label>

                            <input type="date" class="form-control" name="audit_date" required>
                        </div>

                        <!-- Button -->
                        <button type="button" id="startAuditBtn" class="btn btn-block"
                            style="background-color:#91171f;color:#fff;">

                            <i class="far fa-clipboard mr-2"></i>
                            Create Audit & Start
                        </button>

                    </form>

                </div>
            </div>

            <!-- RIGHT SECTION -->

            <div class="col-md-6 mb-3">
                <div class="main-card">
                    <div class="section-title">
                        Audit Preview
                    </div>

                    <div class="section-subtitle">
                        Review the audit details before creating
                    </div>

                    <!-- Preview -->
                    <div class="preview-box" id="previewBox">
                        <div class="preview-placeholder">
                            <i class="fas fa-store" style="font-size:35px;margin-bottom:10px;">
                            </i>
                            <div>
                                Select a store to see preview
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" style="font-weight:600;color:#374151;">
                        Categories to Audit (10)
                    </div>

                    <?php

                    $categories = [
                        [
                            'title' => 'Cash Count Verification',
                            'questions' => 5,
                            'icon' => 'far fa-file-alt'
                        ],
                        [
                            'title' => 'Power Factor Calculator',
                            'questions' => 5,
                            'icon' => 'fas fa-calculator'
                        ],

                        [
                            'title' => 'Sensormatic Tags Verification',
                            'questions' => 6,
                            'icon' => 'far fa-check-circle'
                        ],

                        [
                            'title' => 'Manual or Non-barcoded Item',
                            'questions' => 5,
                            'icon' => 'fas fa-barcode'
                        ],

                        [
                            'title' => 'Presence of Wrinkled Clothes',
                            'questions' => 4,
                            'icon' => 'fas fa-tshirt'
                        ],

                        [
                            'title' => 'Trial Room Verification',
                            'questions' => 8,
                            'icon' => 'fas fa-door-open'
                        ]

                    ];

                    ?>

                    <div class="category-scroll">
                        <?php
                        foreach ($categories as $key => $category) {
                            ?>
                            <div class="category-item">
                                <div class="category-left">
                                    <div class="category-number">
                                        <?= $key + 1; ?>
                                    </div>
                                    <div>
                                        <div class="category-title">
                                            <?= $category['title']; ?>
                                        </div>
                                        <div class="category-question">
                                            <?= $category['questions']; ?> questions
                                        </div>
                                    </div>
                                </div>
                                <i class="<?= $category['icon']; ?> text-muted"></i>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="total-question">
                        <span>Total Questions</span>
                        60
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>

        $(document).ready(function () {

            // Select2
            $('#store_id').select2({
                width: '100%'
            });

            // Button Click
            $('#startAuditBtn').click(function () {

                let selectedOption = $('#store_id option:selected');

                let storeName = selectedOption.data('store');
                let zone = selectedOption.data('zone');
                let region = selectedOption.data('region');

                // Validation
                if ($('#store_id').val() == '') {

                    alert('Please select store');
                    return;
                }

                // Preview Update
                $('#previewBox').html(`

    <div style="display:flex; align-items:flex-start; margin-top:5px;">

        <!-- ICON -->
        <div style="
            margin-right:0px;
        ">
            <i class="fas fa-store"
                style="
                    font-size:20px !important;
                    color:#91171f;
                    margin-left:5px;
                ">
            </i>
        </div>

        <!-- STORE DETAILS -->
        <div>

            <h5 style="
                font-weight:600;
                margin-left:15px;
                color:#111827;
            ">
                ${storeName}
            </h5>

            <p style="
                margin-bottom:10px;
                margin-lewft:10px;
                font-size:15px;
            ">
                <strong>Zone :</strong> ${zone}
            </p>

            <p style="
                margin-bottom:0;
                font-size:15px;
            ">
                <strong>Region :</strong> ${region}
            </p>

        </div>

    </div>

`);

            });

        });

    </script>

</body>

</html>