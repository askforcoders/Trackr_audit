<?php
ob_start();
include '../includes/check.php';




?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Dashboard</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .chart-container {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0"> ALL Setting Section</h1>
        </div>

        <?php

        $cards = [

          [
                'name' => 'Cash Count',
                'icon' => 'fas fa-clipboard-check',
                'target' => 'cash_count_creation.php'
            ],

            [
                'name' => 'Physical Count',
                'icon' => 'fas fa-clipboard-check',
                'target' => 'physical_count_creation.php'
            ],
            [
                'name' => 'Fascia Count',
                'icon' => 'fas fa-calculator',
                'target' => 'fascia_count_creation.php'
            ],
            [
                'name' => 'Registers',
                'icon' => 'fas fa-cash-register',
                'target' => 'register_audit_creation.php'
            ],
            [
                'name' => 'Power Factor',
                'icon' => 'fas fa-bolt',
                'target' => 'power_factor_ratio_creation.php'
            ],
            [
                'name' => 'Sensormatic Tags',
                'icon' => 'fas fa-tags',
                'target' => 'sensor_tag_affixation_creation.php'
            ],
            [
                'name' => 'Non-barcoded item',
                'icon' => 'fas fa-barcode',
                'target' => 'non_barcoded_item_creation.php'
            ]
        ];

        ?>

        <style>
            .register-box {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 150px;
                background-color: #91171f;
                /* Theme color */
                color: white;
                border-radius: 10px;
                text-align: center;
                margin-bottom: 20px;
                transition: transform 0.2s;
            }

            .register-box:hover {
                transform: scale(1.05);
            }

            .register-box i {
                font-size: 30px;
                margin-bottom: 10px;
            }

            .register-link {
                text-decoration: none !important;
                color: white;
            }

            .register-box h4 {
                margin-top: 10px;
            }
        </style>

        <div class="container-fluid mt-5">
            <div class="row">

                <?php if (!empty($cards)) { ?>

                    <?php foreach ($cards as $card) { ?>

                        <div class="col-md-2 mb-4">
                            <a href="<?php echo htmlspecialchars($card['target']); ?>" class="register-link"
                                style="text-decoration:none; color:inherit;">

                                <div class="register-box">
                                    <div class="text-center">
                                        <i class="<?php echo htmlspecialchars($card['icon']); ?>"></i>

                                        <h6>
                                            <?php echo htmlspecialchars($card['name']); ?>
                                        </h6>
                                    </div>
                                </div>
                            </a>
                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p class="text-center">No cards available.</p>

                <?php } ?>

            </div>
        </div>
    </main>




    <?php


    include '../includes/footer.php';
    if (isset($conn)) {
        $conn->close();
    }


    ?>