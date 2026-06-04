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
$audit_master_id = $_GET['audit_master_id'];
//////////////////////////////////////////////////////
// CATEGORY STATUS
//////////////////////////////////////////////////////

$categoryStatus = mysqli_fetch_assoc(mysqli_query($conn, "SELECT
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
        s.zone,
        s.id AS store_id

    FROM audit_master am

    LEFT JOIN stores s
    ON s.id = am.store_id

    WHERE am.id = '".$categoryStatus['audit_id']."'

"));

//////////////////////////////////////////////////////
// CHECK / CREATE AUDIT SERVEY
//////////////////////////////////////////////////////

// $surveyQuery = mysqli_query($conn, "

//     SELECT *

//     FROM audit_scorecard

//     WHERE audit_id = '".$categoryStatus['audit_id']."'

//     AND dept_id = '".$categoryStatus['category_id']."'

// ");

// if(mysqli_num_rows($surveyQuery) > 0)
// {

//     $survey = mysqli_fetch_assoc($surveyQuery);

//     $audit_survey_id = $survey['id'];

// }
// else
// {

    //////////////////////////////////////////////////////
    // CREATE SURVEY MASTER
    //////////////////////////////////////////////////////

//     mysqli_query($conn, "

//         INSERT INTO audit_scorecard
//         (

//             audit_date,
//             auditor_id,
//             store_id,
//             dept_id,
//             audit_id,
//             team_member_name,
//             row_created_on,
//             status

//         )

//         VALUES
//         (

//             '".$audit_master['audit_date']."',
//             '".$audit_master['auditor_id']."',
//             '".$audit_master['store_id']."',
//             '".$categoryStatus['category_id']."',
//             '".$categoryStatus['audit_id']."',
//             '',
//             NOW(),
//             0

//         )

//     ");

//     $audit_survey_id = mysqli_insert_id($conn);

// }

//////////////////////////////////////////////////////
// QUESTIONS
//////////////////////////////////////////////////////

// $questionQuery = mysqli_query($conn, "

//     SELECT *

//     FROM questions_audit

//     WHERE dept_id = '".$categoryStatus['category_id']."'

//     AND status = 1

//     ORDER BY id ASC

// ");

// //////////////////////////////////////////////////////
// // SAVED ANSWERS
// //////////////////////////////////////////////////////

// $answerArray = [];

// $answerQuery = mysqli_query($conn, "

//     SELECT *

//     FROM audit_scorecard_details

//     WHERE audit_survey_id = '$audit_survey_id'

// ");

// while($ans = mysqli_fetch_assoc($answerQuery))
// {
//     $answerArray[$ans['question_id']] = $ans;
// }


/* Get departments having questions */
$sqlDept = "
SELECT DISTINCT qa.dept_id, dp.name 
FROM questions_audit qa
JOIN departments dp ON dp.id = qa.dept_id
WHERE qa.status = 1 AND dp.status = 1
ORDER BY dp.name
";
$resDept = mysqli_query($conn, $sqlDept);



     $totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT COUNT(*) cnt
            FROM questions_audit
            WHERE status=1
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
            font-family: 'Segoe UI', sans-serif;
        }

        /* .page-wrapper{
            padding:20px;
        } */

        /* .top-header{
            background:#f7f7f7;
            border-bottom:1px solid #ddd;
            padding-bottom:18px;
            margin-bottom:25px;
        } */


.top-header{
    position:fixed;
    top:0px;
    right:0;
    z-index:999;
    width:calc(100% - 250px);

    background:#fff;

    border-bottom:1px solid #ddd;

    padding:15px 25px;

    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* page spacing after fixed header */

.page-wrapper{
    padding-top:90px;
    padding-bottom:10px;
}

main{
    margin-top:0 !important;
    padding-top:0 !important;
}

        .back-btn{
            width:42px;
            height:42px;
            border-radius:50%;
            background:#fff;
            border:1px solid #ddd;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
        }

        .module-icon{
            width:45px;
            height:45px;
            border-radius:12px;
            background:#f2dede;
            color:#7f0d1d;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
        }

        .page-title{
            font-size:20px;
            font-weight:700;
            color:#111;
            margin-bottom:2px;
        }

        .sub-details{
            color:#666;
            font-size:15px;
        }

        .progress-section{
            min-width:260px;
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

        .btn-submit:hover{
            background:#680915;
            color:#fff;
        }

        .question-card{
            background:#fff;
            border:1px solid #ddd;
            border-radius:18px;
            padding:20px;
            margin-bottom:22px;
        }

        .question-header{
            display:flex;
            align-items:flex-start;
        }

        .question-number{
            width:20px;
            height:20px;
            border-radius:50%;
            background:#7f0d1d;
            color:#fff;
            font-weight:700;
            display:flex;
            align-items:center;
            justify-content:center;
            margin-right:14px;
            margin-top:2px;
            font-size:15px;
        }

        .question-title{
            font-size:18px;
            font-weight:600;
            color:#111;
        }

        .section-label{
            font-size:15px;
            color:#555;
            margin-bottom:10px;
            font-weight:600;
        }

        .option-group label{
            margin-right:25px;
            font-size:16px;
            font-weight:500;
            cursor:pointer;
        }

        textarea.form-control{
            border-radius:10px;
            min-height:95px;
            resize:none;
            padding:14px;
        }

        .upload-box{
            border:1px dashed #cfcfcf;
            display:inline-flex;
            align-items:center;
            padding:12px 18px;
            border-radius:10px;
            cursor:pointer;
            background:#fff;
            color:#666;
            font-weight:500;
        }

        .upload-box i{
            margin-right:10px;
        }

        .bottom-action{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:25px;
        }

        .cancel-btn{
            border:1px solid #ddd;
            background:#fff;
            padding:10px 18px;
            border-radius:8px;
            font-weight:600;
        }



.page-wrapper{
    padding-top:90px;
    padding-bottom:120px;
} */



        @media(max-width:768px){

            /* .top-header{
                flex-direction:column;
            } */

            .header-left{
                margin-bottom:20px;
            }

            .progress-section{
                width:100%;
            }

            .question-title{
                font-size:18px;
            }

            .bottom-action{
                flex-direction:column;
                align-items:stretch;
            }

            .bottom-right{
                margin-top:15px;
                display:flex;
                gap:10px;
            }

            .btn-submit,
            .btn-draft{
                width:100%;
            }


   .fixed-action-bar-top,
    .fixed-action-bar-bottom{
        width:100%;
        left:0;
        padding:10px;
    }

    .fixed-action-inner{
        width:100%;
    }

    .fixed-action-inner .btn{
        flex:1;
    }




    .top-header{
        width:100%;
        left:0;
        top:0;
        padding:12px;
    }

    .page-wrapper{
        padding-top:180px;
    }
            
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

    align-items:center;

    gap:10px;
}

    </style>
</head>
<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4  pt-0" style="margin-bottom:120px;">
<div class="container-fluid page-wrapper">

    <!-- HEADER -->
    <div class="top-header d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center header-left">

            <!-- <div class="back-btn mr-3">
                <i class="fas fa-arrow-left"></i>
            </div> -->

            <div class="module-icon mr-3">
                <i class="fas fa-calculator"></i>
            </div>

            <div>
                <div class="page-title">
                    <?= $categoryStatus['category_name']; ?>
                </div>

                <div class="sub-details">
                    <i class="fas fa-store-alt"></i>
                    <?php echo $audit_master['store_name']; ?>

                    <span class="ml-3">
                        <i class="far fa-calendar-alt"></i>
                        5/15/2026
                    </span>
                </div>
            </div>

        </div>

        <div class="d-flex align-items-center">

            <div class="progress-section mr-4">

                <div class="d-flex justify-content-between mb-2">
                    
                
                    <small class="progress-count">0/0</small>
                </div>

                <div class="progress">
                    <div class="progress-bar">
                    </div>
                </div>
            </div>
        </div>

    </div>

  <form id="auditForm" action="../controllers/audit_scorecard_controller.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="mode" id="mode" value="">
                <input type="hidden" name="survey_id" id="survey_id" value="<?php echo $survey_id; ?>">
                <input type="hidden" name="auditor_id" value="<?php echo $employee_code; ?>">
                <input type="hidden" name="store_id" class="form-control store_id" id="store_id" value="<?php echo $audit_master["store_id"]?>" required>
                <input type="hidden" name="dept_id" id="dept_id" value="<?php echo $categoryStatus['category_id']; ?>">
                <input type="text" name="audit_master_id" id="audit_master_id" value="<?php echo $audit_master_id; ?>">
                <input type="text" name="audit_category_status_id" id="audit_category_status_id" value="<?php echo $audit_category_status_id; ?>">

<br>
                <div class="form-group row">
                    <div class="col-md-4 col-6 mb-2">
                        <div class="input-group date" id="audit_date" data-target-input="nearest">
                            <input type="text" class="form-control datetimepicker-input" data-target="#audit_date"
                                id="audit_date" name="audit_date" required />
                            <div class="input-group-append" data-target="#audit_date" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>

                        <script>
                            $(function () {
                                const today = new Date();
                                today.setHours(0, 0, 0, 0); // Normalize current date to ignore time
                                const formattedToday = moment(today).format('YYYY-MM-DD');
                                const minDate = new Date();

                                $('#audit_date').datetimepicker({
                                    format: 'DD-MM-YYYY',
                                    icons: {
                                        time: 'fa fa-clock',
                                        date: 'fa fa-calendar',
                                        up: 'fa fa-arrow-up',
                                        down: 'fa fa-arrow-down',
                                        previous: 'fa fa-chevron-left',
                                        next: 'fa fa-chevron-right',
                                        today: 'fa fa-sun',
                                        clear: 'fa fa-trash',
                                        close: 'fa fa-times'
                                    },
                                    maxDate: today
                                });
                            });
                        </script>
                    </div>

                    <div class="col-md-4 col-6 mb-2">
                        <input type="text" class="form-control" name="team_member_name" id="team_member_name"
                            placeholder="Enter Team Member Name" required>
                    </div>
                    <!-- <div class="col-md-3 col-6 mb-2">
                        <select name="store_id" class="form-control store_id" id="store_id" required>
                            <option value="">Select Store</option>
                            <?php
                            $stores = mysqli_query($conn, "SELECT * FROM `stores` WHERE `status`='1'");
                            while ($s = mysqli_fetch_assoc($stores)) {
                                echo "<option value='{$s['id']}'>{$s['store_name']}</option>";
                            }
                            ?>
                        </select>
                    </div> -->

                    <div class="col-md-4 col-6 mb-2">
                        <select class="form-control" id="deptBookmark">
                            <option value="">Select Department</option>
                            <?php
                            $dsql = "SELECT id,name FROM `departments` WHERE `status`='1'";
                            $dres = mysqli_query($conn, $dsql);
                            while ($d = mysqli_fetch_assoc($dres)) {
                                ?>
                                <option value="<?php echo $d['id']; ?>">
                                    <?php echo $d['name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            





    <div class="accordion" id="deptAccordion">

    <?php
    while ($dept = mysqli_fetch_assoc($resDept)) {

        $deptId = $dept['dept_id'];
        $deptName = $dept['name'];

        /* total questions */
   

        /* answered questions */
        // $deptAnswered = mysqli_fetch_assoc(mysqli_query($conn, "
        //     SELECT COUNT(*) cnt
        //     FROM audit_scorecard_details ads
        //     JOIN questions_audit qa ON qa.id=ads.question_id
        //     WHERE ads.audit_survey_id=$survey_id
        //     AND qa.dept_id=$deptId
        //     "))['cnt'];
        ?>

        <div class="card mb-2" style="border:1px solid #6e0b0b;border-radius:18px;">
            <div class="card-header bg-transparent border-0 p-1" id="heading_<?php echo $deptId; ?>">
                <button class="btn dept-header-btn d-flex justify-content-between align-items-center" type="button"
                    data-toggle="collapse" data-target="#dept_<?php echo $deptId; ?>">
                    <h6 style="color:#7f0d1d;font-weight:600">
                        <i class="fa fa-chevron-down mr-2"></i>
                        <?php echo $deptName; ?>
                    </h6>
                    <span>
                        <!-- <span class="badge mr-2"><?php echo $deptAnswered; ?> / <?php echo $totalQ; ?> Answered</span> -->
                    </span>
                </button>
            </div>


            <div id="dept_<?php echo $deptId; ?>" class="collapse show dept-block">
                <div class="card-body p-0">
                    <?php
                    $sqlQ = "
                    SELECT *
                    FROM questions_audit
                    WHERE dept_id=$deptId
                    AND status=1
                    ORDER BY id ASC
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

                   
                        ?>

                        <!-- <div class="card mb-3 w-100" id="accordian_card"> -->
                        <div class="card border-1 question-card accordian_card" id="accordian_card">
                            <div class="card-header question-header d-flex justify-content-between">
                                <strong>Question <?php echo $q++; ?></strong>
                          
                                    <!-- <span class="status-badge-saved">
                                        <i class="fa fa-check-circle"></i> Saved
                                    </span> -->
                                

                            </div>


                            <div class="card-body p-1">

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

                              

                                    <input type="hidden" name="question_id[]" value="<?php echo $qId; ?>">
                                    <input type="hidden" name="dept_id[]" value="<?php echo $deptId; ?>">

                                    <!-- compact-row -->
                                    <div class="form-group row ">

                                        <div class="col-md-2 col-6 mb-2">

                                            <label>Observation</label>

                                            <select class="form-control" name="observation[]"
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

                                            <select class="form-control" name="repetitive_observation[]" required>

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
                                            <select class="form-control rating_section" name="rating_section[]" id="rating_section_<?php echo $qId; ?>" required>
                                               <option value="">-- Select --</option>
                                                <?php echo $rating_html; ?>
                                            </select>

                                        </div>


                                        <div class="col-md-3 col-6 mb-2">

                                            <label>HO Dependency</label>

                                            <select name="ho_dependency[]" class="form-control">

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

                                            <input type="file" multiple name="attachments_<?php echo $qId; ?>[]" class="form-control">

                                        </div>

                                        <div class="col-md-12 col-6 mb-2">
                                            <label>Auditor Remark</label>

                                            <textarea name="optional_remark[]" class="form-control"
                                                rows="2"><?php echo $savedData['optional_remark'] ?? ''; ?></textarea>
                                        </div>

                                    </div>





                            </div>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>

    <?php } ?>

</div>
</div>
</form>



<!-- FIXED BOTTOM ACTION BAR -->

<div class="fixed-bottom-bar">

    <div class="fixed-bottom-inner">

        <button type="button"
                class="btn btn-draft"
                onclick="saveDraft()">

            <i class="far fa-save mr-2"></i>

            Save Draft

        </button>

        <button type="button"
                class="btn btn-submit"
                onclick="submitCategory()">

            <i class="far fa-paper-plane mr-2"></i>

            Final Submit

        </button>

    </div>

</div>
</div>
</main>
</body>
<script>
$(function () {
 function updateProgress() {
  var total = $('.question-card').length;
  var answered = 0;

  $('.question-card').each(function () {
    var observation = $(this).find('select[name="observation[]"]').val();
    var repetitive  = $(this).find('select[name="repetitive_observation[]"]').val();
    // var rating      = $(this).find('select[name="rating_section[]"]').val();
    var remark      = $(this).find('textarea[name="optional_remark[]"]').val();
// && rating
    if (observation && repetitive  && remark.trim() !== '') {
      answered++;
    }
  });

  var percent = total ? Math.round((answered / total) * 100) : 0;
  $('.progress-bar').css('width', percent + '%');
  $('.progress-count').text(answered + '/' + total);
}

  function filterDepartment() {
    var dept = $('#deptBookmark').val();
    $('.dept-block').hide();
    if (dept === '') {
      $('.dept-block').show();
    } else {
      $('#dept_' + dept).show();
    }
    updateProgress();
  }

  $(document).on('change keyup', '.question-card select, .question-card textarea, .question-card input', updateProgress);
  $('#deptBookmark').on('change', filterDepartment);

  updateProgress();
});

function saveDraft() {
    $('#mode').val('save_draft');
    $('#auditForm')[0].submit();
}

function submitCategory() {
    if (!confirm('Submit Category? Once submitted you cannot edit.')) {
        return;
    }
    $('#mode').val('submit_category');
    $('#auditForm')[0].submit();
}

</script>
</html>