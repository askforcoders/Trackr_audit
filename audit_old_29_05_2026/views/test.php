<?php
include '../includes/check.php';

$survey_id = $_GET['id'] ?? 1;

/* ===========================
   GET SURVEY HEADER
=========================== */

$survey = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM audit_survey
WHERE id='$survey_id'
"));

/* ===========================
   GET QUESTIONS
=========================== */

$qry = mysqli_query($conn,"
SELECT *
FROM questions_audit
WHERE status='1'
ORDER BY id ASC
");

$total_questions = mysqli_num_rows($qry);

/* ===========================
   ANSWERED COUNT
=========================== */

$answered = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total
FROM audit_servey_details
WHERE audit_survey_id='$survey_id'
AND answer IS NOT NULL
"));

$answered_count = $answered['total'];

$progress = 0;

if($total_questions > 0){

    $progress = round(($answered_count/$total_questions)*100);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Detailed Scorecard</title>
<?php  include '../includes/functions.php';?>
<?php  include '../includes/header.php';?>
<?php include '../includes/navbar.php'; ?>

<style>

body{
    background:#f5f5f5;
    padding-bottom:90px;
}

/* HEADER */

.category-header{
    position:sticky;
    top:0;
    z-index:999;
    background:#fff;
    padding:15px 20px;
    border-bottom:1px solid #ddd;
}

.category-title{
    font-size:24px;
    font-weight:600;
    margin-bottom:2px;
}

.category-subtitle{
    font-size:13px;
    color:#6c757d;
}

.btn-theme{
    background:#91171f;
    color:#fff;
}

.btn-theme:hover{
    background:#6f1017;
    color:#fff;
}

/* QUESTION CARD */

.question-card{
    background:#fff;
    border-radius:12px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.question-title{
    font-size:18px;
    font-weight:600;
}

.question-number{
    width:30px;
    height:30px;
    background:#91171f;
    color:#fff;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    font-size:14px;
    margin-right:10px;
}

.custom-radio-group label{
    margin-right:20px;
    cursor:pointer;
}

/* FOOTER */

.fixed-footer{
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    background:#fff;
    border-top:1px solid #ddd;
    padding:10px;
    z-index:999;
}

/* PROGRESS */

.progress{
    height:8px;
    border-radius:30px;
    background:#ead4d6;
}

.progress-bar{
    background:#91171f;
}

/* MOBILE */

@media(max-width:768px){

    .category-header{
        padding:10px;
    }

    .category-title{
        font-size:18px;
    }

    .question-card{
        padding:15px;
    }

    .question-title{
        font-size:15px;
    }

    .btn{
        font-size:12px;
    }

    textarea.form-control{
        height:70px;
    }

}

</style>

</head>

<body>
<main role="main"
      class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4">

<div class="category-header">

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div class="d-flex align-items-center">

        <a href="audit_management.php"
           class="mr-3 text-dark">

            <i class="fa fa-arrow-left"></i>

        </a>

        <div>

            <div class="category-title">

                Power Factor Calculator

            </div>

            <div class="category-subtitle">

                Downtown Mall - Store 001

                &nbsp;&nbsp;

                <i class="fa fa-calendar-alt"></i>

                <?= date('d-m-Y'); ?>

            </div>

        </div>

    </div>

    <div class="d-flex align-items-center mt-2 mt-md-0">

        <div class="mr-3"
             style="width:120px;">

            <div class="progress">

                <div class="progress-bar"
                     style="width:<?= $progress; ?>%">

                </div>

            </div>

        </div>

        <div class="mr-3">

            <?= $answered_count; ?>/<?= $total_questions; ?>

        </div>

        <button class="btn btn-outline-dark mr-2"
                onclick="saveDraft()">

            <i class="fa fa-save"></i>

            Save Draft

        </button>

        <button class="btn btn-theme"
                onclick="submitCategory()">

            <i class="fa fa-paper-plane"></i>

            Submit Category

        </button>

    </div>

</div>

</div>

<!-- QUESTIONS -->

<div class="container-fluid mt-4">

<form id="auditForm"
      enctype="multipart/form-data">

<input type="hidden"
       name="survey_id"
       value="<?= $survey_id; ?>">

<?php

$i=1;

mysqli_data_seek($qry,0);

while($row=mysqli_fetch_assoc($qry)){

$question_id = $row['id'];

$old = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM audit_servey_details
WHERE audit_survey_id='$survey_id'
AND question_id='$question_id'
"));

?>

<div class="question-card">

    <div class="question-title mb-4">

        <span class="question-number">

            <?= $i++; ?>

        </span>

        <?= $row['audit_parameter']; ?>

    </div>

    <!-- ANSWER -->

    <div class="mb-4">

        <label class="font-weight-bold">

            Answer

        </label>

        <div class="custom-radio-group mt-2">

            <?php

            $rating = json_decode($row['rating'],true);

            if(is_array($rating)){

                foreach($rating as $rt){

            ?>

            <label>

                <input type="radio"
                       name="answer[<?= $question_id; ?>]"
                       value="<?= $rt['label_text']; ?>"
                       required

                       <?php
                       if(($old['answer'] ?? '') == $rt['label_text']){
                           echo 'checked';
                       }
                       ?>>

                <?= $rt['label_text']; ?>

            </label>

            <?php }} ?>

        </div>

    </div>

    <!-- REMARK -->

    <div class="mb-4">

        <label class="font-weight-bold">

            Remarks (Optional)

        </label>

        <textarea class="form-control"
                  rows="3"
                  name="remark[<?= $question_id; ?>]"
                  placeholder="Add any additional notes or observations..."><?= $old['remark'] ?? ''; ?></textarea>

    </div>

    <!-- EVIDENCE -->

    <div>

        <label class="font-weight-bold">

            Evidence (Optional)

        </label>

        <br>

        <input type="file"
               name="evidence_<?= $question_id; ?>[]"
               multiple>

    </div>

</div>

<?php } ?>

</form>

</div>

<!-- FOOTER -->

<div class="fixed-footer">

<div class="container-fluid">

    <div class="row">

        <div class="col-6 pr-1">

            <button class="btn btn-outline-dark btn-block"
                    onclick="saveDraft()">

                <i class="fa fa-save"></i>

                Save Draft

            </button>

        </div>

        <div class="col-6 pl-1">

            <button class="btn btn-theme btn-block"
                    onclick="submitCategory()">

                <i class="fa fa-paper-plane"></i>

                Submit Category

            </button>

        </div>

    </div>

</div>

</div>

<script>

/* ===========================
   SAVE DRAFT
=========================== */

function saveDraft(){

    let fd = new FormData(
        document.getElementById("auditForm")
    );

    fd.append("mode","save_draft");

    $.ajax({

        url:"audit_survey_controller.php",

        type:"POST",

        data:fd,

        processData:false,

        contentType:false,

        dataType:"json",

        success:function(r){

            if(r.ok){

                Swal.fire({

                    icon:'success',

                    title:'Draft Saved',

                    timer:1500,

                    showConfirmButton:false

                });

            }

        }

    });

}

/* ===========================
   SUBMIT CATEGORY
=========================== */

function submitCategory(){

    let valid = true;

    $("input[required]").each(function(){

        let name = $(this).attr("name");

        if($("input[name='"+name+"']:checked").length == 0){

            valid = false;

        }

    });

    if(!valid){

        Swal.fire({

            icon:'error',

            title:'Validation Failed',

            text:'Please answer all required questions'

        });

        return;

    }

    Swal.fire({

        title:'Submit Category?',

        text:'Once submitted you cannot edit.',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#91171f'

    }).then((result)=>{

        if(result.isConfirmed){

            let fd = new FormData(
                document.getElementById("auditForm")
            );

            fd.append("mode","submit_category");

            $.ajax({

                url:"audit_survey_controller.php",

                type:"POST",

                data:fd,

                processData:false,

                contentType:false,

                dataType:"json",

                success:function(r){

                    if(r.ok){

                        Swal.fire({

                            icon:'success',

                            title:'Category Submitted'

                        }).then(()=>{

                            location.reload();

                        });

                    }

                }

            });

        }

    });

}

</script>
</main>
<!-- HEADER -->
</body>

</html>