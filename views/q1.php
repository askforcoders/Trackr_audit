<?php
ob_start();

include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';

$today = date('Y-m-d');

//////////////////////////////////////////////////////
// GET STATUS ID
//////////////////////////////////////////////////////

$audit_category_status_id = $_GET['audit_category_status_id'];

//////////////////////////////////////////////////////
// CATEGORY STATUS
//////////////////////////////////////////////////////

$categoryStatus = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT
        acs.*,
        ac.category_name

    FROM audit_category_status acs

    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    WHERE acs.id = '$audit_category_status_id'

"));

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

    WHERE am.id = '".$categoryStatus['audit_id']."'

"));

//////////////////////////////////////////////////////
// CHECK / CREATE AUDIT SERVEY
//////////////////////////////////////////////////////

$surveyQuery = mysqli_query($conn, "

    SELECT *

    FROM audit_servey

    WHERE audit_id = '".$categoryStatus['audit_id']."'

    AND dept_id = '".$categoryStatus['category_id']."'

");

if(mysqli_num_rows($surveyQuery) > 0)
{

    $survey = mysqli_fetch_assoc($surveyQuery);

    $audit_survey_id = $survey['id'];

}
else
{

    //////////////////////////////////////////////////////
    // CREATE SURVEY MASTER
    //////////////////////////////////////////////////////

    mysqli_query($conn, "

        INSERT INTO audit_servey
        (

            audit_date,
            auditor_id,
            store_id,
            dept_id,
            audit_id,
            team_member_name,
            row_created_on,
            status

        )

        VALUES
        (

            '".$audit_master['audit_date']."',
            '".$audit_master['auditor_id']."',
            '".$audit_master['store_id']."',
            '".$categoryStatus['category_id']."',
            '".$categoryStatus['audit_id']."',
            '',
            NOW(),
            0

        )

    ");

    $audit_survey_id = mysqli_insert_id($conn);

}

//////////////////////////////////////////////////////
// QUESTIONS
//////////////////////////////////////////////////////

$questionQuery = mysqli_query($conn, "

    SELECT *

    FROM questions_audit

    WHERE dept_id = '".$categoryStatus['category_id']."'

    AND status = 1

    ORDER BY id ASC

");

//////////////////////////////////////////////////////
// SAVED ANSWERS
//////////////////////////////////////////////////////

$answerArray = [];

$answerQuery = mysqli_query($conn, "

    SELECT *

    FROM audit_servey_details

    WHERE audit_survey_id = '$audit_survey_id'

");

while($ans = mysqli_fetch_assoc($answerQuery))
{
    $answerArray[$ans['question_id']] = $ans;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>

        Detailed ScoreCard Questions

    </title>

    <?php include '../includes/navbar.php'; ?>

    <style>
    body {
        background: #f8fafc;
    }

    .audit-header-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        margin-top: 20px;
        margin-bottom: 20px;
    }

    /* .store-title {
        font-size: 20px;
        font-weight: 600;
        color: #111827;
    } */

    .store-sub {
        color: #6b7280;
        font-size: 14px;
    }

    .question-set-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .question-set-header {
        background: #fff;
        padding: 20px;
        border-bottom: 1px solid #edf2f7;
    }

    .question-set-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0;
    }

    .question-card {
        border: 1px solid #edf2f7;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 15px;
        background: #fff;
    }

    .question-title {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 12px;
        line-height: 1.7;
    }

    .question-subtitle {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .fixed-footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #fff;
        padding: 15px 20px;
        border-top: 1px solid #e5e7eb;
        z-index: 999;
    }

    .btn-main {
        background: #91171f;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 6px;
        font-weight: 600;
    }

    .btn-main:hover {
        background: #7a1018;
        color: #fff;
    }

    .top-action {
        position: sticky;
        top: 0;
        z-index: 999;
        background: #f8fafc;
        padding: 10px 0;
    }

    .progress {
        height: 8px;
        border-radius: 10px;
        background: #edf2f7;
    }

    .progress-bar {
        background: #91171f;
    }

    textarea {
        resize: none;
    }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:120px;">




        <form method="POST" action="detailed_scorecard_questions_action.php">

            <input type="hidden" name="audit_category_status_id" value="<?php echo $audit_category_status_id; ?>">

            <input type="hidden" name="audit_survey_id" value="<?php echo $audit_survey_id; ?>">






      <!-- HEADER -->

            <div class="audit-header-card">

                <div class="row">

                    <div class="col-md-8">
 <div class="d-flex">

                            <div class="category-icon mr-3">

                                <!-- <i class="<?php $categoryStatus['icon']; ?>"></i> -->

                            </div>

                            <div>

                                <div class="category-title">

                                    <?= $categoryStatus['category_name']; ?>

                                </div>

                            

                            </div>

                        </div>
               

                       <h5><?php echo $categoryStatus["category_name"]?></h5> 
                            <?php echo $audit_master['store_name']; ?>


                        <div class="store-sub">

                            Detailed ScoreCard Audit

                        </div>

                    </div>

                    <div class="col-md-4 text-md-right mt-3 mt-md-0">

                        <div>

                            <small class="text-muted">

                                Audit Date

                            </small>

                            <div>

                                <b>

                                    <?php echo date('d M Y', strtotime($audit_master['audit_date'])); ?>

                                </b>

                            </div>

                        </div>

                        <div class="mt-2">

                            <small class="text-muted">

                                Region / Zone

                            </small>

                            <div>

                                <b>

                                    <?php echo $audit_master['region']; ?>

                                    /

                                    <?php echo $audit_master['zone']; ?>

                                </b>

                            </div>

                        </div>

                    </div>

                </div>

            </div>










            <!-- TOP BUTTONS -->

            <div class="top-action text-right">

                <button type="submit" name="save_draft" class="btn btn-outline-secondary">

                    Save Draft

                </button>

                <button type="submit" name="submit_final" class="btn btn-main">

                    Submit

                </button>

            </div>

      

            <!-- QUESTION SET -->

            <div class="question-set-card">

                <div class="question-set-header">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <h4 class="question-set-title">

                                <?php echo $categoryStatus['category_name']; ?>

                            </h4>

                        </div>

                        <div>

                            <span class="badge badge-info">

                                <?php echo $categoryStatus['completed_questions']; ?>

                                /
                                <?php echo $categoryStatus['total_questions']; ?>

                            </span>

                        </div>

                    </div>

                    <div class="mt-3">

                        <div class="d-flex justify-content-between mb-1">

                            <small>

                                Progress

                            </small>

                            <small>

                                <?php echo $categoryStatus['progress_percentage']; ?>%

                            </small>

                        </div>

                        <div class="progress">

                            <div class="progress-bar"
                                style="width:<?php echo $categoryStatus['progress_percentage']; ?>%">

                            </div>

                        </div>

                    </div>

                </div>

                <div class="p-3">

                    <?php

        $qno = 1;

        while($question = mysqli_fetch_assoc($questionQuery))
        {

            //////////////////////////////////////////////////////
            // SAVED VALUES
            //////////////////////////////////////////////////////

            $savedMarks  = '';
            $savedRemark = '';

            if(isset($answerArray[$question['id']]))
            {
                $savedMarks  = $answerArray[$question['id']]['marks'];

                $savedRemark = $answerArray[$question['id']]['remark'];
            }

        ?>

                    <div class="question-card">

                        <!-- TITLE -->

                        <div class="question-title">

                            Q<?php echo $qno; ?>.

                            <?php echo $question['key_activity']; ?>

                        </div>

                        <!-- PARAMETER -->

                        <div class="question-subtitle">

                            <?php echo nl2br($question['audit_parameter']); ?>

                        </div>

                        <div class="row">

                            <!-- SCORE -->

                            <div class="col-md-3">

                                <div class="form-group">

                                    <label>

                                        Score
                                        (Max :
                                        <?php echo $question['maximum_marks']; ?>)

                                    </label>

                                    <select class="form-control" name="score[<?php echo $question['id']; ?>]">

                                        <option value="">

                                            Select Score

                                        </option>

                                        <?php

                            for($i=0; $i<=$question['maximum_marks']; $i++)
                            {

                            ?>

                                        <option value="<?php echo $i; ?>"
                                            <?php if($savedMarks == $i){ echo 'selected'; } ?>>

                                            <?php echo $i; ?>

                                        </option>

                                        <?php

                            }

                            ?>

                                    </select>

                                </div>

                            </div>

                            <!-- REMARK -->

                            <div class="col-md-9">

                                <div class="form-group">

                                    <label>

                                        Remarks

                                    </label>

                                    <textarea class="form-control" rows="2"
                                        name="remarks[<?php echo $question['id']; ?>]"><?php echo $savedRemark; ?></textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                    <?php

            $qno++;

        }

        ?>

                </div>

            </div>

            <!-- FOOTER -->

            <div class="fixed-footer">

                <div class="text-right">

                    <button type="submit" name="save_draft" class="btn btn-outline-secondary">

                        Save Draft

                    </button>

                    <button type="submit" name="submit_final" class="btn btn-main">

                        Submit

                    </button>

                </div>

            </div>

        </form>

    </main>

</body>

</html>