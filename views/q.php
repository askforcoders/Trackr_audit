<?php
// ob_start();
// include '../includes/check.php';
// include '../includes/functions.php';
// include '../includes/header.php';

// $today = date('Y-m-d');
// $audit_category_status_id = $_GET['audit_category_status_id'];

// $audit_master = mysqli_fetch_assoc(mysqli_query($conn, "SELECT
//         am.*,
//         s.store_name,
//         s.region,
//         s.zone

//     FROM audit_master am

//     LEFT JOIN stores s
//     ON s.id = am.store_id

//     WHERE am.id = '$audit_master_id'

// "));

?>











<?php
ob_start();

include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';

$today = date('Y-m-d');

$audit_category_status_id = $_GET['audit_category_status_id'];

//////////////////////////////////////////////////////
// AUDIT MASTER
//////////////////////////////////////////////////////

$audit_master = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT
        am.*,
        s.store_name,
        s.region,
        s.zone

    FROM audit_master am

    LEFT JOIN stores s
    ON s.id = am.store_id

    WHERE am.id = '$audit_category_status_id'

"));

//////////////////////////////////////////////////////
// CATEGORY STATUS     // ac.color_code
//////////////////////////////////////////////////////

$categoryQuery = mysqli_query($conn, "

    SELECT
        acs.*,
        ac.category_name,
        ac.icon,
    ac.id

    FROM audit_category_status acs

    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    WHERE acs.audit_id = '$audit_category_status_id'

    ORDER BY ac.id ASC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>TrackR - Detailed ScoreCard Creation</title>

    <?php include '../includes/navbar.php'; ?>

    <style>

        .audit-header-card{
            background:#fff;
            border-radius:12px;
            padding:20px;
            border:1px solid #e5e7eb;
            margin-top:20px;
            margin-bottom:20px;
        }

        .store-title{
            font-size:24px;
            font-weight:700;
            color:#111827;
            margin-bottom:5px;
        }

        .store-sub{
            color:#6b7280;
            font-size:14px;
        }

        .category-card{
            background:#fff;
            border-radius:12px;
            border:1px solid #e5e7eb;
            margin-bottom:15px;
            overflow:hidden;
            transition:0.2s;
        }

        .category-card:hover{
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
        }

        .category-body{
            padding:18px;
        }

        .category-title{
            font-size:18px;
            font-weight:600;
            margin-bottom:8px;
        }

        .progress{
            height:8px;
            border-radius:10px;
            background:#edf2f7;
        }

        .progress-bar{
            background:#91171f;
        }

        .badge-status{
            padding:6px 12px;
            border-radius:30px;
            font-size:12px;
            font-weight:600;
        }

        .status-pending{
            background:#fff7ed;
            color:#c2410c;
        }

        .status-progress{
            background:#eff6ff;
            color:#1d4ed8;
        }

        .status-completed{
            background:#ecfdf5;
            color:#047857;
        }

        .start-btn{
            background:#91171f;
            color:#fff;
            border:none;
            padding:10px 18px;
            border-radius:6px;
            font-size:14px;
            font-weight:600;
        }

        .start-btn:hover{
            background:#7f1018;
            color:#fff;
            text-decoration:none;
        }

        .info-label{
            color:#6b7280;
            font-size:13px;
        }

        .info-value{
            font-weight:600;
            color:#111827;
            font-size:14px;
        }

    </style>

</head>

<body>

<main role="main"
      class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4"
      style="margin-bottom:100px;">


    <div class="audit-header-card">

        <div class="row">

            <div class="col-md-8">

                <div class="store-title">

                    <?php echo $audit_master['store_name']; ?>

                </div>

                <div class="store-sub">

                    Detailed ScoreCard Audit

                </div>

            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">

                <div class="info-label">Audit Date</div>

                <div class="info-value">
                    <?php echo date('d M Y', strtotime($audit_master['audit_date'])); ?>
                </div>

                <div class="info-label mt-2">Region / Zone</div>

                <div class="info-value">
                    <?php echo $audit_master['region']; ?>
                    /
                    <?php echo $audit_master['zone']; ?>
                </div>

            </div>

        </div>

    </div>

  
    <?php

    if(mysqli_num_rows($categoryQuery) > 0)
    {

        while($cat = mysqli_fetch_assoc($categoryQuery))
        {

            //////////////////////////////////////////////////////
            // STATUS BADGE
            //////////////////////////////////////////////////////

            $statusClass = 'status-pending';
            $statusText  = 'Pending';

            if($cat['status'] == 1)
            {
                $statusClass = 'status-progress';
                $statusText  = 'In Progress';
            }

            if($cat['status'] == 2)
            {
                $statusClass = 'status-completed';
                $statusText  = 'Completed';
            }

            ?>

            <div class="category-card">

                <div class="category-body">

                    <div class="row align-items-center">

                        <div class="col-md-5">

                            <div class="category-title">

                                <?php echo $cat['category_name']; ?>

                            </div>

                            <span class="badge-status <?php echo $statusClass; ?>">

                                <?php echo $statusText; ?>

                            </span>

                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">

                            <div class="d-flex justify-content-between mb-1">

                                <small>
                                    Progress
                                </small>

                                <small>
                                    <?php echo $cat['progress_percentage']; ?>%
                                </small>

                            </div>

                            <div class="progress">

                                <div class="progress-bar"
                                     role="progressbar"
                                     style="width:<?php echo $cat['progress_percentage']; ?>%">

                                </div>

                            </div>

                            <div class="mt-2">

                                <small class="text-muted">

                                    <?php echo $cat['completed_questions']; ?>

                                    /
                                    <?php echo $cat['total_questions']; ?>

                                    Questions Completed

                                </small>

                            </div>

                        </div>

                        <div class="col-md-3 text-md-right mt-3 mt-md-0">

                            <div class="mb-2">

                                <small class="text-muted">

                                    Score :

                                    <b>

                                        <?php echo $cat['category_score']; ?>

                                    </b>

                                </small>

                            </div>

                            <a href="detailed_scorecard_questions.php?audit_category_status_id=<?php echo $audit_category_status_id; ?>&category_id=<?php echo $cat['category_id']; ?>"
                               class="start-btn">

                                Start

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <?php
        }

    }
    else
    {
        ?>

        <div class="alert alert-warning">

            No Categories Found.

        </div>

        <?php
    }
    ?>

</main>

</body>
</html>




<!-- 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TrackR - Detailed ScoreCard Creation</title>
    <?php include '../includes/navbar.php'; ?>
     </head>
    <body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">




    </main>
    </body>
   
    </html>
     -->