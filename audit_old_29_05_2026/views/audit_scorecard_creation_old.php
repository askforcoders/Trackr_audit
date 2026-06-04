<?php
include '../includes/check.php';
include '../includes/functions.php';

$category_status_id = $_GET['id'];

/*
=========================================
FETCH CATEGORY + AUDIT DETAILS
=========================================
*/

$master = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT
        acs.*,
        ac.category_name,
        ac.icon,
        am.audit_code,
        am.audit_date,
        s.store_name

    FROM audit_category_status acs

    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    LEFT JOIN audit_master am
    ON am.id = acs.audit_id

    LEFT JOIN stores s
    ON s.id = am.store_id

    WHERE acs.id = '$category_status_id'

"));

/*
=========================================
FETCH QUESTIONS
=========================================
*/

$questionQuery = mysqli_query($conn, "

    SELECT *
    FROM audit_questions

    WHERE category_id = '".$master['category_id']."'

    AND status = 1

    ORDER BY sort_order ASC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport">

<title>

<?= $master['category_name']; ?>

</title>

<?php include '../includes/header.php'; ?>

<?php include '../includes/navbar.php'; ?>

<style>

.main-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:20px;
    margin-bottom:20px;
}

.question-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:20px;
    margin-bottom:20px;
}

.question-number{
    width:40px;
    height:40px;
    border-radius:10px;
    background:#f3f4f6;
    color:#91171f;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    margin-right:15px;
}

.question-title{
    font-size:16px;
    font-weight:600;
    color:#111827;
}

.question-subtitle{
    font-size:13px;
    color:#6b7280;
}

.progress{
    height:10px;
    border-radius:20px;
    background:#ead9dc;
}

.progress-bar{
    background:#91171f;
}

.save-btn{
    background:#91171f;
    color:#fff;
    border-radius:10px;
    padding:10px 18px;
    border:none;
}

.save-btn:hover{
    background:#721019;
    color:#fff;
}

.status-badge{
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.status-pending{
    background:#e5e7eb;
    color:#374151;
}

.status-saved{
    background:#d1fae5;
    color:#065f46;
}

@media(max-width:768px){

    .question-card{
        padding:15px;
    }

    .question-title{
        font-size:14px;
    }

    .form-control{
        height:38px;
        font-size:13px;
    }

    textarea.form-control{
        min-height:80px;
    }

}

</style>

</head>

<body>

<main role="main"
      class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 mt-2"
      style="margin-bottom:100px;">

    <!-- HEADER -->

    <div class="main-card">

        <div class="d-flex justify-content-between flex-wrap">

            <div>

                <div class="d-flex align-items-center">

                    <div style="
                        width:55px;
                        height:55px;
                        border-radius:12px;
                        background:#f3f4f6;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        color:#91171f;
                        font-size:22px;
                        margin-right:15px;
                    ">

                        <i class="<?= $master['icon']; ?>"></i>

                    </div>

                    <div>

                        <h4 class="mb-1 font-weight-bold">

                            <?= $master['category_name']; ?>

                        </h4>

                        <div style="color:#6b7280;">

                            <?= $master['store_name']; ?>

                            •

                            <?= date(
                                'd M Y',
                                strtotime($master['audit_date'])
                            ); ?>

                        </div>

                    </div>

                </div>

            </div>

            <div class="mt-3 mt-md-0">

                <span class="status-badge status-pending">

                    <?= $master['status']; ?>

                </span>

            </div>

        </div>

        <hr>

        <!-- PROGRESS -->

        <div>

            <div class="d-flex justify-content-between mb-2">

                <small>

                    Progress

                </small>

                <small class="font-weight-bold">

                    <?= $master['completed_questions']; ?>

                    /

                    <?= $master['total_questions']; ?>

                </small>

            </div>

            <div class="progress">

                <div class="progress-bar"
                     style="width:<?= $master['progress_percentage']; ?>%">
                </div>

            </div>

        </div>

    </div>

    <!-- QUESTIONS -->

<?php

$count = 1;

while($question = mysqli_fetch_assoc($questionQuery))
{

?>

<form id="questionForm_<?= $question['id']; ?>">

<div class="question-card">

    <!-- QUESTION HEADER -->

    <div class="d-flex align-items-start mb-4">

        <div class="question-number">

            <?= $count++; ?>

        </div>

        <div>

            <div class="question-title">

                <?= $question['question']; ?>

            </div>

            <div class="question-subtitle">

                Detailed Scorecard Verification

            </div>

        </div>

    </div>

    <!-- OBSERVATION -->

    <div class="form-group">

        <label>

            Observation

        </label>

        <textarea class="form-control"
                  name="observation"
                  required></textarea>

    </div>

    <!-- ROW -->

    <div class="row">

        <!-- RATING -->

        <div class="col-md-4 mb-3">

            <label>

                Rating

            </label>

            <select class="form-control"
                    name="rating"
                    required>

                <option value="">
                    Select
                </option>

                <option value="Excellent">
                    Excellent
                </option>

                <option value="Good">
                    Good
                </option>

                <option value="Average">
                    Average
                </option>

                <option value="Poor">
                    Poor
                </option>

            </select>

        </div>

        <!-- SCORE -->

        <div class="col-md-4 mb-3">

            <label>

                Score

            </label>

            <input type="number"
                   class="form-control"
                   name="score"
                   min="0"
                   max="10"
                   required>

        </div>

        <!-- FILE -->

        <div class="col-md-4 mb-3">

            <label>

                Attachment

            </label>

            <input type="file"
                   class="form-control"
                   name="attachment">

        </div>

    </div>

    <!-- REMARK -->

    <div class="form-group">

        <label>

            Remark

        </label>

        <textarea class="form-control"
                  name="remark"></textarea>

    </div>

    <!-- FOOTER -->

    <div class="d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <span class="status-badge status-pending">

                Pending

            </span>

        </div>

        <div class="mt-2 mt-md-0">

            <button type="button"
                    class="save-btn"
                    onclick="saveAnswer(<?= $question['id']; ?>)">

                <i class="far fa-save mr-1"></i>

                Save Answer

            </button>

        </div>

    </div>

</div>

</form>

<?php
}
?>

<!-- FINAL SUBMIT -->

<div class="text-right mb-5">

    <button class="save-btn"
            onclick="finalSubmit()">

        <i class="fas fa-check-circle mr-1"></i>

        Final Submit

    </button>

</div>

</main>

<script>

function saveAnswer(question_id)
{

    let form = $('#questionForm_'+question_id)[0];

    let fd = new FormData(form);

    fd.append(
        'question_id',
        question_id
    );

    fd.append(
        'category_status_id',
        '<?= $category_status_id; ?>'
    );

    $.ajax({

        url:'../controllers/audit_question_controller.php',

        type:'POST',

        data:fd,

        contentType:false,

        processData:false,

        success:function(response)
        {

            Swal.fire({

                icon:'success',

                title:'Saved',

                text:'Answer saved successfully'

            });

        }

    });

}

function finalSubmit()
{

    Swal.fire({

        title:'Submit Audit?',

        text:'Are you sure you want to final submit this category?',

        icon:'warning',

        showCancelButton:true,
        confirmButtonColor:'#91171f'

    }).then((result)=>{

        if(result.isConfirmed)
        {

            window.location =
            'audit_view.php?id=<?= $master['audit_id']; ?>';

        }

    });

}

</script>

</body>

</html>