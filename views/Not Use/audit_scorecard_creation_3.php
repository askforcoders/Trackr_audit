<?php
ob_start();

include '../includes/check.php';
include '../includes/functions.php';
include '../includes/header.php';

$today = date('Y-m-d');



$audit_category_status_id = $_GET['audit_category_status_id'];
$audit_master_id          = $_GET['audit_master_id'];



$categoryStatus = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT
        acs.*,
        ac.category_name

    FROM audit_category_status acs

    LEFT JOIN audit_categories ac
    ON ac.id = acs.category_id

    WHERE acs.id = '$audit_category_status_id'

"));



$audit_master = mysqli_fetch_assoc(mysqli_query($conn, "

    SELECT
        am.*,
        s.store_name,
        s.region,
        s.zone,
        s.id AS store_id

    FROM audit_master am

    LEFT JOIN stores s
    ON s.id = am.store_id

    WHERE am.id = '".$categoryStatus['audit_id']."'

"));



$surveyQuery = mysqli_query($conn, "

    SELECT *

    FROM audit_scorecard

    WHERE audit_category_status_id = '".$categoryStatus['audit_id']."'
");


if(mysqli_num_rows($surveyQuery) > 0)
{

    $survey = mysqli_fetch_assoc($surveyQuery);

    $audit_survey_id = $survey['id'];

}
else
{



    mysqli_query($conn, "

        INSERT INTO audit_scorecard
        (

            audit_date,
            auditor_id,
            store_id,
            audit_category_status_id,
            audit_master_id,
            team_member_name,
            row_created_on,
            status

        )

        VALUES
        (

            '".$audit_master['audit_date']."',
            '".$audit_master['auditor_id']."',
            '".$audit_master['store_id']."',
            '".$audit_category_status_id."',
            '".$categoryStatus['audit_id']."',
            '',
            NOW(),
            0

        )

    ");

    $audit_survey_id = mysqli_insert_id($conn);



    mysqli_query($conn, "

        UPDATE audit_category_status

        SET status='In Progress'

        WHERE id='$audit_category_status_id'

    ");

}



$answerArray = [];

$answerQuery = mysqli_query($conn, "

    SELECT *

    FROM audit_scorecard_details

    WHERE audit_scorecard_id = '$audit_survey_id'

");

while($ans = mysqli_fetch_assoc($answerQuery))
{

    $answerArray[$ans['question_id']] = $ans;

}



$sqlDept = "
SELECT DISTINCT qa.dept_id, dp.name 
FROM questions_audit qa
JOIN departments dp ON dp.id = qa.dept_id
WHERE qa.status = 1 
AND dp.status = 1
AND qa.dept_id = '".$categoryStatus['category_id']."'
ORDER BY dp.name
";

$resDept = mysqli_query($conn, $sqlDept);

$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) cnt
FROM questions_audit
WHERE status=1
AND dept_id='".$categoryStatus['category_id']."'
"))['cnt'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Audit Question Page</title>

<?php include '../includes/navbar.php'; ?>

<style>

body{
    background:#f7f7f7;
    font-family:'Segoe UI',sans-serif;
}

.top-header{
    position:fixed;
    top:0;
    right:0;
    z-index:999;
    width:calc(100% - 250px);
    background:#fff;
    border-bottom:1px solid #ddd;
    padding:15px 25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.page-wrapper{
    padding-top:90px;
    padding-bottom:120px;
}

.question-card{
    background:#fff;
    border:1px solid #ddd;
    border-radius:18px;
    padding:20px;
    margin-bottom:22px;
}

.progress{
    height:8px;
    border-radius:20px;
    background:#ead9dd;
}

.progress-bar{
    background:#7f0d1d;
}

.btn-draft{
    background:#fff;
    border:1px solid #dcdcdc;
    color:#111;
    font-weight:600;
    padding:10px 22px;
    border-radius:8px;
}

.btn-submit{
    background:#7f0d1d;
    border:1px solid #7f0d1d;
    color:#fff;
    font-weight:600;
    padding:10px 22px;
    border-radius:8px;
}

.fixed-bottom-bar{
    position:fixed;
    bottom:0;
    right:0;
    z-index:999;
    width:calc(100% - 250px);
    background:#fff;
    border-top:1px solid #ddd;
    padding:12px 25px;
    box-shadow:0 -2px 10px rgba(0,0,0,0.05);
}

.fixed-bottom-inner{
    display:flex;
    justify-content:flex-end;
    gap:10px;
}

@media(max-width:768px){

    .top-header{
        width:100%;
        left:0;
    }

    .fixed-bottom-bar{
        width:100%;
        left:0;
    }

    .page-wrapper{
        padding-top:170px;
    }

}

</style>

</head>

<body>

<main role="main"
class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 pt-0"
style="margin-bottom:120px;">

<div class="container-fluid page-wrapper">



<div class="top-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-1">
            <?php echo $categoryStatus['category_name']; ?>
        </h4>

        <div style="color:#666;">

            <i class="fas fa-store-alt"></i>

            <?php echo $audit_master['store_name']; ?>

        </div>

    </div>

    <div style="min-width:250px;">

        <div class="d-flex justify-content-between mb-2">

            <small>Progress</small>

            <small class="progress-count">
                0/<?php echo $totalQ; ?>
            </small>

        </div>

        <div class="progress">

            <div class="progress-bar"
                 style="width:0%"></div>

        </div>

    </div>

</div>





<form id="auditForm"
      action="../controllers/audit_scorecard_controller.php"
      method="post"
      enctype="multipart/form-data">

<input type="hidden"
       name="mode"
       id="mode">

<input type="hidden"
       name="audit_survey_id"
       value="<?php echo $audit_survey_id; ?>">

<input type="hidden"
       name="audit_master_id"
       value="<?php echo $audit_master_id; ?>">

<input type="hidden"
       name="audit_category_status_id"
       value="<?php echo $audit_category_status_id; ?>">

<?php

$q = 1;

while($dept = mysqli_fetch_assoc($resDept))
{

    $deptId = $dept['dept_id'];

?>

<div class="card mb-3"
style="border-radius:18px;">

<div class="card-header bg-white">

<h5 class="mb-0">

<?php echo $dept['name']; ?>

</h5>

</div>

<div class="card-body">

<?php

$sqlQ = "
SELECT *
FROM questions_audit
WHERE dept_id='$deptId'
AND status=1
ORDER BY id ASC
";

$resQ = mysqli_query($conn, $sqlQ);

while($row = mysqli_fetch_assoc($resQ))
{

    $qId = $row['id'];

    $savedData = $answerArray[$qId] ?? [];

    $rating_data = json_decode($row['rating'], true);

?>

<div class="question-card">

<p class="mb-1">

<strong>

Question <?php echo $q; ?> :

<?php echo $row['key_activity']; ?>

</strong>

</p>

<p class="text-muted mb-4">

<?php echo $row['audit_parameter']; ?>

</p>

<input type="hidden"
       name="question_id[]"
       value="<?php echo $qId; ?>">

<div class="row">


 OBSERVATION


<div class="col-md-3 mb-3">

<label>Observation</label>

<select class="form-control"
        name="observation[]">

<option value="">Select</option>

<option value="Yes"
<?php
if(($savedData['observation'] ?? '') == 'Yes')
{
    echo 'selected';
}
?>>
Yes
</option>

<option value="No"
<?php
if(($savedData['observation'] ?? '') == 'No')
{
    echo 'selected';
}
?>>
No
</option>

</select>

</div>


 REPETITIVE


<div class="col-md-3 mb-3">

<label>Repetitive</label>

<select class="form-control"
        name="repetitive_observation[]">

<option value="">Select</option>

<option value="Yes"
<?php
if(($savedData['repetitive_observation'] ?? '') == 'Yes')
{
    echo 'selected';
}
?>>
Yes
</option>

<option value="No"
<?php
if(($savedData['repetitive_observation'] ?? '') == 'No')
{
    echo 'selected';
}
?>>
No
</option>

</select>

</div>


 RATING


<div class="col-md-3 mb-3">

<label>Rating</label>

<select class="form-control"
        name="rating_section[]">

<option value="">Select</option>

<?php

if(is_array($rating_data))
{

    foreach($rating_data as $rt)
    {

        $label_text = $rt['label_text'];
        $score      = $rt['score'];

        $value = $label_text.'|'.$score;

        $selected = '';

        if(($savedData['rating_section'] ?? '') == $value)
        {
            $selected = 'selected';
        }

        ?>

        <option value="<?php echo $value; ?>"
        <?php echo $selected; ?>>

        <?php echo $label_text; ?>
        (<?php echo $score; ?>)

        </option>

        <?php
    }
}

?>

</select>

</div>


 HO DEPENDENCY


<div class="col-md-3 mb-3">

<label>HO Dependency</label>

<select class="form-control"
        name="ho_dependency[]">

<option value="No"
<?php
if(($savedData['ho_dependency'] ?? '') == 'No')
{
    echo 'selected';
}
?>>
No
</option>

<option value="Yes"
<?php
if(($savedData['ho_dependency'] ?? '') == 'Yes')
{
    echo 'selected';
}
?>>
Yes
</option>

</select>

</div>


 REMARK


<div class="col-md-12 mb-3">

<label>Remark</label>

<textarea class="form-control"
          name="optional_remark[]"
          rows="3"><?php echo $savedData['optional_remark'] ?? ''; ?></textarea>

</div>


 FILE


<div class="col-md-12 mb-3">

<label>Attachment</label>

<input type="file"
       class="form-control"
       name="attachments_<?php echo $qId; ?>[]"
       multiple>

</div>

</div>

</div>

<?php

$q++;

}

?>

</div>

</div>

<?php
}
?>

</form>


 FIXED BOTTOM BAR


<div class="fixed-bottom-bar">

<div class="fixed-bottom-inner">

<button type="button"
        class="btn btn-draft"
        onclick="saveDraft()">

Save Draft

</button>

<button type="button"
        class="btn btn-submit"
        onclick="finalSubmit()">

Final Submit

</button>

</div>

</div>

</div>

</main>

<script>


 SAVE DRAFT


function saveDraft()
{

    $('#mode').val('save_draft');

    $('#auditForm').submit();

}


 FINAL SUBMIT


function finalSubmit()
{

    if(confirm('Submit Final Audit?'))
    {

        $('#mode').val('final_submit');

        $('#auditForm').submit();

    }

}


 PROGRESS BAR


$(function(){

    function updateProgress()
    {

        var total = $('.question-card').length;

        var answered = 0;

        $('.question-card').each(function(){

            var observation = $(this)
            .find('select[name="observation[]"]')
            .val();

            var repetitive = $(this)
            .find('select[name="repetitive_observation[]"]')
            .val();

            var remark = $(this)
            .find('textarea[name="optional_remark[]"]')
            .val();

            if(observation &&
               repetitive &&
               remark.trim() != '')
            {
                answered++;
            }

        });

        var percent = total
        ? Math.round((answered / total) * 100)
        : 0;

        $('.progress-bar').css('width', percent + '%');

        $('.progress-count').text(answered + '/' + total);

    }

    $(document).on(
        'change keyup',
        '.question-card select, .question-card textarea',
        updateProgress
    );

    updateProgress();

});

</script>

</body>

</html>