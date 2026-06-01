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
    </style>

    <div class="card audit-detail-card">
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
                <div class="col-md-6 mb-3">
                    <span class="detail-label">Store
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        : &nbsp;</span>
                    <?= htmlspecialchars($detail['store_name']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="detail-label">Auditor
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
                        &nbsp;</span>
                    <?= htmlspecialchars($detail['auditor_id']) ?>
                </div>
            </div>

            <div class="row">
                <!-- <div class="col-md-6 mb-3">
                    <span class="detail-label">Department &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :
                        &nbsp;</span>
                    <?= htmlspecialchars($detail['dept_id'] == 999 ? 'all' : $detail['dept_name']) ?>
                </div> -->
                <div class="col-md-6 mb-3">
                    <span class="detail-label">Audit Date
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;</span>
                    <?= date('d M Y', strtotime($detail['audit_date'])) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <span class="detail-label">Team Members &nbsp;&nbsp;&nbsp;&nbsp; : &nbsp;</span>
                    <?= htmlspecialchars($detail['team_member_name']) ?>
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

                    ?>

                    <div class="col-md-12">

                        <div class="card mb-3">

                            <div class="card-header" style="background:#91171f;color:white;cursor:pointer;" data-toggle="collapse"
                                data-target="#dept_<?php echo md5($dept_name); ?>">
                                <h6 class="mb-0">
                                    <i class="fas fa-building"></i>
                                    Department : <?php echo htmlspecialchars($dept_name); ?>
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

                                <div class="card question-card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-12 question-field">
                                                <strong>Question <?php echo $c; ?> :</strong>

                                                <?php echo htmlspecialchars($q['key_activity']); ?> ?

                                            </div>
                                        </div>


                                        <div class="row mt-3">

                                            <div class="col-md-6 question-field">

                                                <strong>Repetitive Observations :</strong>

                                                <?php echo htmlspecialchars($q['repetitive_observation']); ?>

                                            </div>

                                            <div class="col-md-6 question-field">

                                                <strong>Observation :</strong>

                                                <?php echo htmlspecialchars($q['observation']); ?>

                                            </div>

                                        </div>


                                        <div class="row mt-2">

                                            <div class="col-md-6 question-field">

                                                <strong>Max Marks :</strong>

                                                <?php echo htmlspecialchars($q['maximum_marks']); ?>

                                            </div>

                                            <div class="col-md-6 question-field">

                                                <strong>Marks :</strong>

                                                <?php echo htmlspecialchars($q['marks']); ?>

                                            </div>

                                        </div>


                                        <div class="row mt-2">

                                            <div class="col-md-6 question-field">

                                                <strong>HO Dependency :</strong>

                                                <?php echo htmlspecialchars($q['ho_dependency']); ?>

                                            </div>

                                            <div class="col-md-6 question-field">

                                                <strong>Operational Remark :</strong>

                                                <?php echo htmlspecialchars($q['remark']); ?>

                                            </div>

                                        </div>


                                        <div class="row mt-2">

                                            <div class="col-md-6 question-field">

                                                <strong>Files :</strong>

                                                <div class="d-inline-block">

                                                    <?php

                                                    if (!empty($files)) {

                                                        foreach ($files as $file) {

                                                            $filePath = "../uploads/" . $file;

                                                            $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                                                            if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {

                                                                echo "<a href='$filePath' target='_blank' class='file-preview'>
<img src='$filePath' class='img-thumbnail'>
</a>";

                                                            } else {

                                                                echo "<a href='$filePath' target='_blank' class='file-preview'>
<i class='fas fa-file-alt fa-3x text-muted'></i>
</a>";

                                                            }

                                                        }

                                                    } else {

                                                        echo "<span class='no-file-badge'>
<i class='fas fa-times-circle'></i> No File
</span>";

                                                    }

                                                    ?>

                                                </div>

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