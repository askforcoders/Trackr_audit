<?php
include 'connection.php';

$survey_id = (int) ($_POST['survey_id'] ?? 0);

/* Get answered questions */
$answeredQuestions = [];
$ansRes = mysqli_query($conn, "SELECT question_id FROM audit_servey_details WHERE audit_survey_id=$survey_id");
while ($ansRow = mysqli_fetch_assoc($ansRes)) {
    $answeredQuestions[] = $ansRow['question_id'];
}

/* Get departments having questions */
$sqlDept = "
SELECT DISTINCT qa.dept_id, dp.name 
FROM questions_audit qa
JOIN departments dp ON dp.id = qa.dept_id
WHERE qa.status = 1 AND dp.status = 1
ORDER BY dp.name
";

$resDept = mysqli_query($conn, $sqlDept);
?>

<style>
    .dept-header-btn {
        background-color: #6b161d !important;
        color: white !important;
        border: none !important;
        width: 100%;
        text-align: left;
        padding: 8px;
        font-size: 12px;
        font-weight: 500;
        border-radius: 5px;
        margin-bottom: 10px;

    }

    .dept-header-btn:hover {
        background-color: #8f1e28 !important;
    }

    .dept-header-btn .badge {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .status-badge-saved {
        background: #28a745;
        color: #fff;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .status-badge-pending {
        border: 2px solid #91171f;
        color: #91171f;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        background-color: white;
    }

    /*  .question-header {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    } */



    /* spacing fix */
    .form-group.row {
        margin-left: 0;
        margin-right: 0;
    }

    /* equal spacing */
    .form-group.row>div {
        padding-left: 6px;
        padding-right: 6px;
    }

    /* textarea same height */
    textarea {
        height: 38px;
        resize: none;
    }

    /* file input fix */
    input[type="file"] {
        height: 38px;
        padding: 3px;
    }


    /* remove inner spacing mismatch */
    #deptAccordion .card-body {
        padding: 0 !important;
    }

    /* inner question card spacing */
    #deptAccordion .card {
        margin: 0 0 10px 0;
    }

    /* question body spacing */
    #deptAccordion .card-body .card-body {
        padding: 10px !important;
    }
</style>

<div class="accordion" id="deptAccordion">

    <?php
    while ($dept = mysqli_fetch_assoc($resDept)) {

        $deptId = $dept['dept_id'];
        $deptName = $dept['name'];

        /* total questions */
        $totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT COUNT(*) cnt
            FROM questions_audit
            WHERE dept_id=$deptId AND status=1
            "))['cnt'];

        /* answered questions */
        $deptAnswered = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT COUNT(*) cnt
            FROM audit_servey_details ads
            JOIN questions_audit qa ON qa.id=ads.question_id
            WHERE ads.audit_survey_id=$survey_id
            AND qa.dept_id=$deptId
            "))['cnt'];
        ?>

        <div class="card mb-2 border-0">
            <div class="card-header bg-transparent border-0 p-0" id="heading_<?php echo $deptId; ?>">
                <button class="btn dept-header-btn d-flex justify-content-between align-items-center" type="button"
                    data-toggle="collapse" data-target="#dept_<?php echo $deptId; ?>">
                    <span>
                        <i class="fa fa-chevron-down mr-2"></i>
                        <?php echo $deptName; ?>
                    </span>
                    <span>
                        <span class="badge mr-2"><?php echo $deptAnswered; ?> / <?php echo $totalQ; ?> Answered</span>
                    </span>
                </button>
            </div>


            <div id="dept_<?php echo $deptId; ?>" class="collapse show">
                <div class="card-body">
                    <?php
                    $sqlQ = "
                    SELECT *
                    FROM questions_audit
                    WHERE dept_id=$deptId
                    AND status=1
                    ORDER BY id
                    ";
                    $resQ = mysqli_query($conn, $sqlQ);
                    $q = 1;
                    while ($row = mysqli_fetch_assoc($resQ)) {
                        $qId = $row['id'];
                        $maxMarks = $row['maximum_marks'];

                        $rating = $row['rating'];
                        $rating_data = json_decode($rating, true);
                        // echo 'rating not found'.$rating;
                
                        $rating_html = '';

                        if (is_array($rating_data) && !empty($rating_data)) {
                            foreach ($rating_data as $rt) {
                                $label_text = $rt['label_text'] ?? '';
                                $score = $rt['score'] ?? '';
                                $value = $label_text . '|' . $score;
                                $rating_html .= '
                        <option value="' . htmlspecialchars($value) . '">
                            ' . htmlspecialchars($label_text) . ' (' . htmlspecialchars($score) . ')
                        </option>
                    ';
                            }
                        }

                        $isAnswered = in_array($qId, $answeredQuestions);
                        /* get saved data */
                        $savedData = [];
                        if ($isAnswered) {
                            $savedData = mysqli_fetch_assoc(mysqli_query($conn, "
                            SELECT *
                            FROM audit_servey_details
                            WHERE audit_survey_id=$survey_id
                            AND question_id=$qId
                            LIMIT 1
                            "));
                        }
                        ?>

                        <!-- <div class="card mb-3 w-100" id="accordian_card"> -->
                        <div class="card mb-2 border-0" id="accordian_card">
                            <div class="card-header question-header d-flex justify-content-between">
                                <strong>Question <?php echo $q++; ?></strong>
                                <?php if ($isAnswered) { ?>
                                    <span class="status-badge-saved">
                                        <i class="fa fa-check-circle"></i> Saved
                                    </span>
                                <?php } else { ?>

                                    <span class="status-badge-pending">
                                        <i class="fa fa-hourglass-half"></i> Pending
                                    </span>

                                <?php } ?>

                            </div>


                            <div class="card-body p-0">

                                <!-- <p>
                                    <strong><?php echo $row['key_activity']; ?></strong><br>
                                    <?php echo $row['audit_parameter']; ?>
                                </p> -->


                                <p class="mb-1">
                                    <strong><?php echo $row['key_activity']; ?></strong>
                                </p>
                                <p class="mb-2 text-muted" style="font-size:11px;">
                                    <?php echo $row['audit_parameter']; ?>
                                </p>

                                <form id="questionForm_<?php echo $qId; ?>" enctype="multipart/form-data">

                                    <input type="hidden" name="survey_id" value="<?php echo $survey_id; ?>">
                                    <input type="hidden" name="question_id" value="<?php echo $qId; ?>">
                                    <input type="hidden" name="dept_id" value="<?php echo $deptId; ?>">

                                    <!-- compact-row -->
                                    <div class="form-group row ">

                                        <div class="col-md-2 col-6 mb-2">

                                            <label>Observation</label>

                                            <select class="form-control" name="observation"
                                                onchange="dependencyMarks(this.value,<?php echo $qId; ?>,<?php echo $maxMarks; ?>)"
                                                required>

                                                <option value="">-- Select --</option>

                                                <option value="Yes" <?php if (($savedData['observation'] ?? '') == 'Yes')
                                                    echo 'selected'; ?>>
                                                    Yes
                                                </option>

                                                <option value="No" <?php if (($savedData['observation'] ?? '') == 'No')
                                                    echo 'selected'; ?>>
                                                    No
                                                </option>

                                            </select>

                                        </div>


                                        <div class="col-md-2 col-6 mb-2">

                                            <label>Repetitive</label>

                                            <select class="form-control" name="repetitive_observation" required>

                                                <option value="">-- Select --</option>

                                                <option value="Yes" <?php if (($savedData['repetitive_observation'] ?? '') == 'Yes')
                                                    echo 'selected'; ?>>
                                                    Yes
                                                </option>

                                                <option value="No" <?php if (($savedData['repetitive_observation'] ?? '') == 'No')
                                                    echo 'selected'; ?>>
                                                    No
                                                </option>

                                            </select>

                                        </div>


                                        <div class="col-md-2 col-6 mb-2">

                                            <!-- <label>Marks (Max: <?php echo $maxMarks; ?>)</label>

                                            <input type="number" name="marks" id="marks_<?php echo $qId; ?>" class="form-control marks-input"
                                                max="<?php echo $maxMarks; ?>" min="0"
                                                value="<?php echo $savedData['marks'] ?? ''; ?>" required> -->

                                            <label>Rating</label>
                                            <select class="form-control" name="rating_section" id="rating_section" required>
                                               <option value="">-- Select --</option>
                                                <?php echo $rating_html; ?>
                                            </select>

                                        </div>


                                        <div class="col-md-3 col-6 mb-2">

                                            <label>HO Dependency</label>

                                            <select name="ho_dependency" class="form-control">

                                                <option value="No" <?php if (($savedData['ho_dependency'] ?? '') == 'No')
                                                    echo 'selected'; ?>>
                                                    No
                                                </option>

                                                <option value="Yes" <?php if (($savedData['ho_dependency'] ?? '') == 'Yes')
                                                    echo 'selected'; ?>>
                                                    Yes
                                                </option>

                                            </select>

                                        </div>


                                        <div class="col-md-3 col-6 mb-2">

                                            <label>Attach File</label>

                                            <input type="file" multiple name="attachments[]" class="form-control">

                                        </div>

                                        <div class="col-md-12 col-6 mb-2">
                                            <label>Auditor Remark</label>

                                            <textarea name="optional_remark" class="form-control"
                                                rows="2"><?php echo $savedData['optional_remark'] ?? ''; ?></textarea>
                                        </div>

                                    </div>





                                    <div class="text-right">

                                        <?php if (!$isAnswered) { ?>

                                            <button type="button" class="btn btn-theme"
                                                onclick="saveSingleAnswer(<?php echo $qId; ?>)">

                                                <i class="fa fa-save"></i> Save Answer

                                            </button>

                                        <?php } else { ?>

                                            <button type="button" class="btn btn-sm btn-update-answer"
                                                onclick="updateSingleAnswer(<?php echo $qId; ?>)">

                                                Update Answer

                                            </button>

                                        <?php } ?>

                                    </div>

                                </form>

                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>

    <?php } ?>

</div>


<div class="form-group row mt-2">

    <div class="col-md-12">

        <button type="button" class="btn btn-block" onclick="finalSubmitAll()" style="background:#CD5D67;color:#fff;">

            FINAL SUBMIT AUDIT

        </button>

    </div>

</div>