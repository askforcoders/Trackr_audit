<?php
include 'connection.php';
include '../../includes/functions.php';

$audit_id = 0;
if (isset($_POST['audit_id'])) {
    $audit_id = intval($_POST['audit_id']);
}
if (isset($_GET['id'])) {
    $audit_id = intval($_GET['id']);
}
if ($audit_id <= 0) {
    exit("Invalid Audit");
}

$sql_detail = "SELECT a.*, s.store_name, d.name AS dept_name
FROM audit_servey a
LEFT JOIN stores s ON s.id = a.store_id
LEFT JOIN departments d ON d.id = a.dept_id
WHERE a.id = $audit_id";
$result_detail = mysqli_query($conn, $sql_detail);
$detail = mysqli_fetch_assoc($result_detail);
?>

<?php if ($detail) { ?>
    <style>
        .audit-detail-card .card-header {
            background-color: #91171f !important;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
        }

        .question-card {
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
        }

        .question-card .card-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #91171f;
            padding: 1.25rem;
        }

        .question-field {
            margin-bottom: 12px;
        }

        .question-field strong {
            display: inline-block;
            min-width: 200px;
            color: #555;
        }

        .file-preview {
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .file-preview img {
            height: 50px;
            width: 100px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .file-preview a {
            text-decoration: none;
        }

        .no-file-badge {
            color: #dc3545;
            font-weight: 500;
            background: #f8d7da;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        .card-header i.fa-chevron-down {
            transition: 0.3s;
        }

        .card-header.collapsed i.fa-chevron-down {
            transform: rotate(-90deg);
        }


































        /* ===== DETAIL ROW (PERFECT ALIGNMENT) ===== */
        .detail-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 6px;
        }

        /* label */
        .detail-label {
            min-width: 140px;
            /* controls alignment */
            font-weight: 600;
            color: #333;
        }

        /* value */
        .detail-value {
            flex: 1;
            word-break: break-word;
        }









        /* ===== QUESTION BLOCK ===== */
        .question-block {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        /* question title */
        .question-title {
            font-weight: 600;
            margin-bottom: 6px;
        }

        /* field layout */
        .question-field {
            display: flex;
            gap: 6px;
            margin-bottom: 4px;
        }

        .question-field strong {
            min-width: 150px;
            font-weight: 600;
        }
















        /* ===== MOBILE FIX ===== */
        @media (max-width:768px) {

            .detail-row {
                flex-direction: column;
                /* stack */
                margin-bottom: 6px;
            }

            .detail-label {
                min-width: 100%;
                /* font-size: 13px; */
                margin-bottom: 2px;
            }

            .detail-value {
                font-size: 13px;
            }




            .question-field {
                display: block;
            }

            .question-field strong {
                display: block;
                margin-bottom: 2px;
                min-width: 100%;
            }

            /* keep 2 column layout */
            .col-md-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
            }

            .question-block {
                padding: 8px 0;
            }














            .card-sm .card-header {
                padding: 5px 8px !important;
                font-size: 13px;
            }

            .card-sm .card-body {
                padding: 5px 8px !important;
            }

            .card-sm {
                font-size: 13px;
                line-height: 1.2;
            }







            /* ===== GLOBAL FONT SYSTEM ===== */
            body,
            p,
            span,
            div,
            small,
            label {
                font-size: 14px;
                line-height: 1.3;
            }

            h5 {
                font-size: 14px !important;
                font-weight: 600;
            }

            h6 {
                font-size: 13px !important;
            }








        }
    </style>

    <div class="card audit-detail-card card-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Audit Details For <?= htmlspecialchars($detail['audit_id']) ?></h5>
            </div>
            <div>
                <?= getAuditStatusBadge($detail['status']); ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-1">
                    <!-- <span class="detail-label">Store
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        : &nbsp;</span>
                    <?= htmlspecialchars($detail['store_name']) ?> -->

                    <div class="detail-row">
                        <span class="detail-label">Store</span>
                        <span class="detail-value"> <?= htmlspecialchars($detail['store_name']) ?></span>
                    </div>
                </div>
                <div class="col-md-6 mb-1">
                    <!-- <span class="detail-label">Auditor
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
                        &nbsp;</span>
                    <?= htmlspecialchars($detail['auditor_id']) ?> -->


                    <div class="detail-row">
                        <span class="detail-label">Auditor</span>
                        <span class="detail-value"> <?= htmlspecialchars($detail['auditor_id']) ?></span>
                    </div>


                </div>
            </div>

            <div class="row">
                <!-- <div class="col-md-6 mb-3">
                    <span class="detail-label">Department &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
                        &nbsp;</span>
                    <?= htmlspecialchars($detail['dept_id'] == 999 ? 'all' : $detail['dept_name']) ?>
                </div> -->
                <div class="col-md-6 mb-1">
                    <!-- <span class="detail-label">Audit Date
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;</span>
                    <?= date('d M Y', strtotime($detail['audit_date'])) ?> -->


                    <div class="detail-row">
                        <span class="detail-label">Audit Date</span>
                        <span class="detail-value"> <?= date('d M Y', strtotime($detail['audit_date'])) ?></span>
                    </div>


                </div>
                <div class="col-md-6 mb-1">

                    <div class="detail-row">
                        <span class="detail-label">Team Members</span>
                        <span class="detail-value"> <?= htmlspecialchars($detail['team_member_name']) ?></span>
                    </div>
                    <!-- <span class="detail-label">Team Members &nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;</span>
                    <?= htmlspecialchars($detail['team_member_name']) ?> -->
                </div>
            </div>



        </div>
    </div>

    <br>

    <div class="row">
        <?php

        $c = 1;

        $questions_sql = "
SELECT d.*, 
       q.key_activity,
       q.maximum_marks,
       d.rating,
       q.audit_parameter,
       q.dept_id,
       dep.name AS department_name
FROM audit_servey_details d
JOIN questions_audit q ON q.id = d.question_id
LEFT JOIN departments dep ON dep.id = q.dept_id
WHERE d.audit_survey_id = $audit_id
ORDER BY q.dept_id
";

        $questions_res = mysqli_query($conn, $questions_sql);
        $current_dept = '';
        if (mysqli_num_rows($questions_res) > 0) {
            while ($q = mysqli_fetch_assoc($questions_res)) {
                $dept_name = $q['department_name'] ?? 'Unknown Department';
                /* ---------- Department Change ---------- */
                if ($current_dept != $dept_name) {
                    if ($current_dept != '') {
                        echo "</div></div></div></div>";
                    }
                    $current_dept = $dept_name;

                    $rating = $q['rating'];
                    $parts = explode('|', $rating);
                    $label = $parts[0] ?? '';
                    $score = $parts[1] ?? '';


                    ?>

                    <div class="col-md-12">

                        <div class="card mb-3 card-sm">

                            <div class="card-header" style="background:#91171f;color:white;cursor:pointer;" data-toggle="collapse"
                                data-target="#dept_<?php echo md5($dept_name); ?>">
                                <h6 class="mb-0">
                                    <i class="fas fa-building"></i>
                                    Department : <?php echo htmlspecialchars($dept_name) . $rating; ?>
                                    <i class="fas fa-chevron-down float-right"></i>
                                </h6>

                            </div>

                            <div id="dept_<?php echo md5($dept_name); ?>" class="collapse show">

                                <div class="card-body">

                                    <?php
                }

                /* ---------- Question Card ---------- */

                $files = !empty($q['file_name']) ? explode(",", $q['file_name']) : [];
                ?>

                                <div class="question-block">
                                    <!-- Question -->
                                    <div class="question-title">
                                        <strong>Q <?php echo $c; ?>:</strong>
                                        <?php echo htmlspecialchars($q['key_activity']); ?> ?
                                    </div>

                                    <!-- Row 1 -->
                                    <div class="row mt-2">
                                        <div class="col-md-6 question-field">
                                            <strong>Repetitive Observations:</strong>
                                            <span><?php echo htmlspecialchars($q['repetitive_observation']); ?></span>
                                        </div>

                                        <div class="col-md-6 question-field">
                                            <strong>Observation:</strong>
                                            <span><?php echo htmlspecialchars($q['observation']); ?></span>
                                        </div>
                                    </div>

                                    <!-- Row 2 -->
                                    <div class="row mt-2">
                                        <div class="col-md-6 question-field">
                                            <strong>Label:</strong>
                                            <span><?php echo $label; ?></span>
                                        </div>

                                        <div class="col-md-6 question-field">
                                            <strong>Score:</strong>
                                            <span><?php echo $score; ?></span>
                                        </div>
                                    </div>

                                    <!-- Row 3 -->
                                    <div class="row mt-2">
                                        <div class="col-md-6 question-field">
                                            <strong>HO Dependency:</strong>
                                            <span><?php echo htmlspecialchars($q['ho_dependency']); ?></span>
                                        </div>
                                        <div class="col-md-6 question-field">
                                            <strong>Operational Remark:</strong>
                                            <span><?php echo htmlspecialchars($q['remark']); ?></span>
                                        </div>
                                    </div>

                                    <!-- Files -->
                                    <div class="row mt-2">
                                        <div class="col-md-6 question-field">
                                            <strong>Files:</strong>
                                            <div>
                                                <?php
                                                $file = $q['file_name'];
                                                if (!empty($file)) {
                                                    $filePath = "../img/audit_file/" . $file;
                                                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                                                    if (in_array($ext, $imageExtensions)) {
                                                        ?>
                                                        <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank">
                                                            <img src="<?php echo htmlspecialchars($filePath); ?>" width="30" height="30"
                                                                style="object-fit:cover;border-radius:4px;">
                                                        </a>
                                                        <?php
                                                    } else {
                                                        ?>
                                                        <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank">
                                                            View File
                                                        </a>
                                                        <?php
                                                    }

                                                } else {
                                                    echo "-";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php

                                $c++;

            }

            /* Close last department */

            echo "</div></div></div></div>";

        } else {
            ?>

                            <div class="col-md-12">

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    No questions found for this audit.
                                </div>

                            </div>

                        <?php } ?>

                    </div>
                <?php } else { ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Audit details not found.
                    </div>
                <?php } ?>