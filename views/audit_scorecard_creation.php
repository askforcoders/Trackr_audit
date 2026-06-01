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
    LEFT JOIN audit_categories ac ON ac.id = acs.category_id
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
    LEFT JOIN stores s ON s.id = am.store_id
    WHERE am.id = '".$categoryStatus['audit_id']."'
"));

//////////////////////////////////////////////////////
// CHECK / CREATE AUDIT SURVEY (DRAFT OR NEW)
//////////////////////////////////////////////////////
$surveyQuery = mysqli_query($conn, "
    SELECT *
    FROM audit_scorecard
    WHERE audit_master_id = '".$audit_master_id."'
    AND dept_id = '".$categoryStatus['category_id']."'
    AND audit_category_status_id = '".$audit_category_status_id."'
");

if(mysqli_num_rows($surveyQuery) > 0) {
    // Existing draft found - load it
    $survey = mysqli_fetch_assoc($surveyQuery);
    $audit_survey_id = $survey['id'];
    $existing_status = $survey['status'];
} else {
    // Create new survey record for new audit
    mysqli_query($conn, "
        INSERT INTO audit_scorecard
        (
            audit_date,
            auditor_id,
            store_id,
            dept_id,
            audit_id,
            team_member_name,
            row_created_on,
            status,
            audit_master_id,
            audit_category_status_id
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
            3,
            '".$audit_master_id."',
            '".$audit_category_status_id."'
        )
    ");
    $audit_survey_id = mysqli_insert_id($conn);
}

//////////////////////////////////////////////////////
// GET ALL DEPARTMENTS WITH QUESTIONS
//////////////////////////////////////////////////////
$sqlDept = "
    SELECT DISTINCT qa.dept_id, dp.name 
    FROM questions_audit qa
    JOIN departments dp ON dp.id = qa.dept_id
    WHERE qa.status = 1 AND dp.status = 1
    ORDER BY dp.name
";
$resDept = mysqli_query($conn, $sqlDept);

//////////////////////////////////////////////////////
// GET SAVED ANSWERS FOR THIS SURVEY
//////////////////////////////////////////////////////
$answerArray = [];
$answerQuery = mysqli_query($conn, "
    SELECT *
    FROM audit_scorecard_details
    WHERE audit_scorecard_id = '$audit_survey_id'
");
while($ans = mysqli_fetch_assoc($answerQuery)) {
    $answerArray[$ans['question_id']] = $ans;
}








// Add this instead:
$totalQ = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as cnt
    FROM questions_audit
    WHERE dept_id = '".$categoryStatus['category_id']."'
    AND status = 1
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
        body {
            background: #f7f7f7;
            font-family: 'Segoe UI', sans-serif;
        }

        .top-header {
            position: fixed;
            top: 0px;
            right: 0;
            z-index: 999;
            width: calc(100% - 250px);
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-wrapper {
            padding-top: 90px;
            padding-bottom: 120px;
        }

        main {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .module-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #f2dede;
            color: #7f0d1d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 700;
            color: #111;
            margin-bottom: 2px;
        }

        .sub-details {
            color: #666;
            font-size: 15px;
        }

        .progress-section {
            min-width: 260px;
        }

        .progress {
            height: 8px;
            border-radius: 20px;
            background: #ead9dd;
        }

        .progress-bar {
            background: #7f0d1d;
        }

        .btn-draft {
            background: #fff;
            border: 1px solid #dcdcdc;
            color: #111;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-submit {
            background: #7f0d1d;
            border: 1px solid #7f0d1d;
            color: #fff;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #680915;
            color: #fff;
        }

        .question-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 22px;
        }

        .question-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .question-number {
            font-weight: 700;
            color: #7f0d1d;
        }

        .status-badge-saved {
            background: #d4edda;
            color: #155724;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        textarea.form-control {
            border-radius: 10px;
            min-height: 95px;
            resize: none;
            padding: 14px;
        }

        .fixed-bottom-bar {
            position: fixed;
            bottom: 0;
            right: 0;
            z-index: 999;
            width: calc(100% - 250px);
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 12px 25px;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
        }

        .fixed-bottom-inner {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
        }

        @media(max-width:768px) {
            .top-header {
                width: 100%;
                left: 0;
                padding: 12px;
            }
            .page-wrapper {
                padding-top: 180px;
            }
            .fixed-bottom-bar {
                width: 100%;
                left: 0;
            }
        }
/* Disable body scrollbar */
body {
    overflow: hidden;
}

/* Enable scroll only for accordion */
.accordion {
    max-height: calc(100vh - 200px);
    overflow-y: auto;
    padding-right: 10px;
    padding-bottom:50px;
}

/* Custom scrollbar styling for accordion */
.accordion::-webkit-scrollbar {
    width: 8px;
}

.accordion::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.accordion::-webkit-scrollbar-thumb {
    background: #7f0d1d;
    border-radius: 10px;
}

.accordion::-webkit-scrollbar-thumb:hover {
    background: #680915;
}
    </style>
</head>
<body>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4 pt-0" style="margin-bottom: 120px;">
<div class="container-fluid page-wrapper">

    <!-- HEADER -->
    <div class="top-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center header-left">
            <div class="module-icon mr-3">
                <i class="fas fa-calculator"></i>
            </div>
            <div>
                <div class="page-title">
                    <?= htmlspecialchars($categoryStatus['category_name']); ?>
                </div>
                <div class="sub-details">
                    <i class="fas fa-store-alt"></i>
                    <?php echo htmlspecialchars($audit_master['store_name']); ?>
                    <span class="ml-3">
                        <i class="far fa-calendar-alt"></i>
                        <?php echo date('m/d/Y', strtotime($audit_master['audit_date'])); ?>
                    </span>
                </div>
            </div>
        </div>

          <div class="d-flex align-items-center">

            <div class="progress-section mr-4">

                <div class="d-flex justify-content-between mb-2">
                    
                
                  <small class="progress-count">0/<?php echo $totalQ; ?></small>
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
        <input type="hidden" name="survey_id" value="<?php echo $audit_survey_id; ?>">
        <input type="hidden" name="auditor_id" value="<?php echo $employee_code; ?>">
        <input type="hidden" name="store_id" value="<?php echo $audit_master['store_id']; ?>">
        <input type="hidden" name="dept_id" value="<?php echo $categoryStatus['category_id']; ?>">
        <input type="hidden" name="audit_master_id" value="<?php echo $audit_master_id; ?>">
        <input type="hidden" name="audit_category_status_id" value="<?php echo $audit_category_status_id; ?>">

        <div class="form-group row">
            <div class="col-md-4 col-6 mb-2">
                <div class="input-group date" id="audit_date_picker" data-target-input="nearest">
                    <input type="text" class="form-control datetimepicker-input" data-target="#audit_date_picker"
                        id="audit_date" name="audit_date" required 
                        value="<?php echo date('d-m-Y', strtotime($survey['audit_date'] ?? $audit_master['audit_date'])); ?>"/>
                    <div class="input-group-append" data-target="#audit_date_picker" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-6 mb-2">
                <input type="text" class="form-control" name="team_member_name" 
                    placeholder="Enter Team Member Name"
                    value="<?php echo htmlspecialchars($survey['team_member_name'] ?? ''); ?>">
            </div>

            <div class="col-md-4 col-6 mb-2">
                <select class="form-control" id="deptBookmark">
                    <option value="">Select Department</option>
                    <?php
                    $dsql = "SELECT id,name FROM `departments` WHERE `status`='1'";
                    $dres = mysqli_query($conn, $dsql);
                    while ($d = mysqli_fetch_assoc($dres)) {
                        echo "<option value='{$d['id']}'>{$d['name']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="accordion" id="deptAccordion">
        <?php
        while ($dept = mysqli_fetch_assoc($resDept)) {
            $deptId = $dept['dept_id'];
            $deptName = $dept['name'];
            ?>
            <div class="card mb-2" style="border:1px solid #6e0b0b;border-radius:18px;">
                <div class="card-header bg-transparent border-0 p-1" id="heading_<?php echo $deptId; ?>">
                    <button class="btn dept-header-btn d-flex justify-content-between align-items-center" type="button"
                        data-toggle="collapse" data-target="#dept_<?php echo $deptId; ?>">
                        <h6 style="color:#7f0d1d;font-weight:600">
                            <i class="fa fa-chevron-down mr-2"></i>
                            <?php echo htmlspecialchars($deptName); ?>
                        </h6>
                    </button>
                </div>

                <div id="dept_<?php echo $deptId; ?>" class="collapse show dept-block">
                    <div class="card-body p-2">
                        <?php
                        $sqlQ = "
                            SELECT *
                            FROM questions_audit
                            WHERE dept_id = $deptId
                            AND status = 1
                            ORDER BY id ASC
                        ";
                        $resQ = mysqli_query($conn, $sqlQ);
                        $q_counter = 1;
                        while ($row = mysqli_fetch_assoc($resQ)) {
                            $qId = $row['id'];
                            $maxMarks = $row['maximum_marks'];
                            $savedData = $answerArray[$qId] ?? [];

                            // Parse rating options
                            $rating_data = json_decode($row['rating'], true);
                            $rating_html = '';
                            if (is_array($rating_data) && !empty($rating_data)) {
                                foreach ($rating_data as $rt) {
                                    $label_text = $rt['label_text'] ?? '';
                                    $score = $rt['score'] ?? '';
                                    $value = $label_text . '|' . $score;
                                    $selected = ($savedData['marks_reason'] ?? '') == $label_text ? 'selected' : '';
                                    $rating_html .= '<option value="' . htmlspecialchars($value) . '" ' . $selected . '>
                                        ' . htmlspecialchars($label_text) . ' (' . htmlspecialchars($score) . ')
                                    </option>';
                                }
                            }
                            ?>
                            <div class="question-card p-2" data-question-id="<?php echo $qId; ?>">
                                <div class="question-header">
                                

<?php 
   // Only show "Saved" badge if this question actually has data filled
$hasData = !empty($savedData['observation']) || !empty($savedData['repetitive_observation']) || !empty($savedData['remark']);
?>
<?php if($hasData): ?>
    <!-- <span class="status-badge-saved">✓ Saved</span> -->
<?php endif; ?>
                                </div>

                                <div class="card-body p-1">
                                    
                                  
                                  <p class="mb-1" style="display:flex; justify-content:space-between; align-items:center;"><strong><span class="question-number">Q <?php echo $q_counter++; ?>. </span><?php echo htmlspecialchars($row['key_activity']); ?></strong> <?php if(!empty($savedData['observation']) || !empty($savedData['repetitive_observation']) || !empty($savedData['remark'])): ?><span class="status-badge-saved">✓ Saved</span><?php endif; ?></p>
                                    <p class="mb-2 text-muted" style="font-size:11px;"><?php echo htmlspecialchars($row['audit_parameter']); ?></p>

                                    <input type="hidden" name="question_id[]" value="<?php echo $qId; ?>">
                                    <input type="hidden" name="dept_id[]" value="<?php echo $deptId; ?>">

                                    <div class="form-group row">
                                        <div class="col-md-2 col-6 mb-2">
                                            <label>Observation</label>
                                            <select class="form-control observation-select" name="observation[]" required>
                                                <option value="">-- Select --</option>
                                                <option value="Yes" <?php echo (($savedData['observation'] ?? '') == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                <option value="No" <?php echo (($savedData['observation'] ?? '') == 'No') ? 'selected' : ''; ?>>No</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2 col-6 mb-2">
                                            <label>Repetitive</label>
                                            <select class="form-control repetitive-select" name="repetitive_observation[]" required>
                                                <option value="">-- Select --</option>
                                                <option value="Yes" <?php echo (($savedData['repetitive_observation'] ?? '') == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                <option value="No" <?php echo (($savedData['repetitive_observation'] ?? '') == 'No') ? 'selected' : ''; ?>>No</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2 col-6 mb-2">
                                            <label>Rating</label>
                                            <select class="form-control rating-select" name="rating_section[]" required>
                                                <option value="">-- Select --</option>
                                                <?php echo $rating_html; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-3 col-6 mb-2">
                                            <label>HO Dependency</label>
                                            <select name="ho_dependency[]" class="form-control">
                                                <option value="No" <?php echo (($savedData['ho_dependency'] ?? '') == 'No') ? 'selected' : ''; ?>>No</option>
                                                <option value="Yes" <?php echo (($savedData['ho_dependency'] ?? '') == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 col-6 mb-2">
                                            <label>Attach File</label>
                                            <input type="file" name="attachments_<?php echo $qId; ?>[]" class="form-control" multiple>
                                            <?php if(!empty($savedData['file_name'])): ?>
                                                <small class="text-muted">Previously uploaded: <?php echo htmlspecialchars($savedData['file_name']); ?></small>
                                            <?php endif; ?>
                                        </div>

                                        <div class="col-md-12 mb-1">
                                            <label>Auditor Remark</label>
                                            <textarea name="optional_remark[]" class="form-control remark-textarea" rows="2"><?php echo htmlspecialchars($savedData['remark'] ?? ''); ?></textarea>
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
    </form>

    <!-- FIXED BOTTOM ACTION BAR -->
    <div class="fixed-bottom-bar">
        <div class="fixed-bottom-inner">
            <button type="button" class="btn btn-draft" onclick="saveDraft()">
                <i class="far fa-save mr-2"></i> Save Draft
            </button>
            <button type="button" class="btn btn-submit" onclick="submitCategory()">
                <i class="far fa-paper-plane mr-2"></i> Final Submit
            </button>
        </div>
    </div>
</div>
</main>

<script>
$(function() {
    $('#audit_date_picker').datetimepicker({
        format: 'DD-MM-YYYY',
        maxDate: new Date()
    });

    updateProgress();
    $(document).on('change keyup', '.question-card select, .question-card textarea', updateProgress);
    $('#deptBookmark').on('change', function() {
        var dept = $(this).val();
        $('.dept-block').hide();
        if (dept === '') {
            $('.dept-block').show();
        } else {
            $('#dept_' + dept).show();
        }
    });
});

function updateProgress() {
    var total = $('.question-card').length;
    var answered = 0;
    
    $('.question-card').each(function() {
        var observation = $(this).find('.observation-select').val();
        var repetitive = $(this).find('.repetitive-select').val();
        var rating = $(this).find('.rating-select').val();
        var remark = $(this).find('.remark-textarea').val();
        
        if (observation && repetitive && rating && remark && remark.trim() !== '') {
            answered++;
        }
    });
    
    var percent = total ? Math.round((answered / total) * 100) : 0;
    $('.progress-bar').css('width', percent + '%');
    $('.progress-count').text(answered + '/' + total);
}

function saveDraft() {
    $('#mode').val('save_draft');
    $('#auditForm')[0].submit();
}

function submitCategory() {
    var isValid = true;
    $('.question-card').each(function() {
        var observation = $(this).find('.observation-select').val();
        var repetitive = $(this).find('.repetitive-select').val();
        var rating = $(this).find('.rating-select').val();
        var remark = $(this).find('.remark-textarea').val();
        
        if (!observation || !repetitive || !rating || !remark || remark.trim() === '') {
            isValid = false;
            $(this).css('border', '2px solid red');
        } else {
            $(this).css('border', '');
        }
    });
    
    if (!isValid) {
        alert('Please fill all required fields (Observation, Repetitive, Rating, and Remark) before submitting.');
        return;
    }
    
    if (!confirm('Submit Category? Once submitted you cannot edit.')) {
        return;
    }
    
    $('#mode').val('submit_category');
    $('#auditForm')[0].submit();
}
</script>
</body>
</html>