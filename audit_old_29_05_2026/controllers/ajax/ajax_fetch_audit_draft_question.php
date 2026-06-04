<?php
include 'connection.php';

$dept_id = (int) ($_POST['dept_id'] ?? 0);
$survey_id = (int) ($_POST['survey_id'] ?? 0);

$answered = [];

$ansRes = mysqli_query($conn, "
    SELECT question_id 
    FROM audit_servey_details 
    WHERE audit_survey_id = $survey_id
");

while ($a = mysqli_fetch_assoc($ansRes)) {
    $answered[] = (int) $a['question_id'];
}

/* ---------- Fetch ALL Questions (No Filtering) ---------- */
$sql = "SELECT qa.*, dp.name AS dept_name, dp.id AS dept_id_val
        FROM questions_audit qa
        LEFT JOIN departments dp ON dp.id = qa.dept_id
        WHERE qa.status = 1 
        AND dp.status = 1
        ORDER BY qa.dept_id, qa.id";

$res = mysqli_query($conn, $sql);

if (!$res) {
    echo "<div class='alert alert-danger'>Query Error: " . mysqli_error($conn) . "</div>";
    exit;
}

// Group questions by department
$questions_by_dept = [];
while ($row = mysqli_fetch_assoc($res)) {
    $dept = $row['dept_name'];
    $dept_id_val = $row['dept_id_val'];
    if (!isset($questions_by_dept[$dept])) {
        $questions_by_dept[$dept] = [
            'id' => $dept_id_val,
            'questions' => []
        ];
    }

    $questions_by_dept[$dept]['questions'][] = $row;
}

$totalQuestions = 0;
foreach ($questions_by_dept as $dept_data) {
    $totalQuestions += count($dept_data['questions']);
}
$answeredCount = count($answered);
$pendingCount = $totalQuestions - $answeredCount;

?>
<!-- Header with counts -->
<div class="alert alert-info" id="progress_bar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <strong>Audit Progress</strong>
        </div>
        <div>
            <span class="badge badge-primary mr-2">Total: <?php echo $totalQuestions; ?></span>
            <span class="badge badge-success mr-2">Answered: <?php echo $answeredCount; ?></span>
            <span class="badge badge-warning">Pending: <?php echo $pendingCount; ?></span>
        </div>
    </div>
</div>

<style>
    /* Department section styles */
    .dept-section {
        margin-bottom: 30px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;
    }

    .dept-header {
        background-color: #91171f;
        color: white;

    }

    /* #progress_bar{
          width: 100%;
            position: sticky;
            top: 20;
            z-index: 100;
            background: #fff;
          
    } */



    .dept-header h4 {
        margin: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dept-header .toggle-icon {
        font-size: 15px;
        transition: transform 0.3s;
    }

    .dept-header .toggle-icon.collapsed {
        transform: rotate(-90deg);
    }

    .dept-content {
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .dept-content.collapsed {
        display: none;
    }

    /* Smooth scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Department navigation active state */
    .dept-nav-active {
        background-color: #007bff !important;
        color: white !important;
        border-color: #007bff !important;
    }
</style>

<div id="departments-container">
    <?php
    if (count($questions_by_dept) > 0) {
        $deptCounter = 1;
        $globalCounter = 1;

        foreach ($questions_by_dept as $dept_name => $dept_data) {
            $deptId = $dept_data['id'];
            $questions = $dept_data['questions'];
            $deptAnsweredCount = 0;

            // Calculate answered count for this department
            foreach ($questions as $q) {
                if (in_array($q['id'], $answered)) {
                    $deptAnsweredCount++;
                }
            }
            $deptPendingCount = count($questions) - $deptAnsweredCount;
            ?>
            <div id="dept_<?php echo $deptId; ?>" class="dept-section mb-4">
                <div class="dept-header p-1" onclick="toggleDepartment(this)">
                    <h4>
                        <span>
                            <?php echo htmlspecialchars($dept_name); ?>
                        </span>
                        <span class="toggle-icon">▼</span>
                    </h4>
                </div>
                <div class="dept-content">
                    <?php
                    foreach ($questions as $row) {

                        $qId = $row['id'];
                        $maxMarks = $row['maximum_marks'];
                        $isAnswered = in_array($qId, $answered);

                        // default
                        $saved_selected_rating = '';
                        $rating_html = '';

                        // fetch saved answer
                        $savedData = [];

                        if ($isAnswered) {

                            $savedRes = mysqli_query(
                                $conn,
                                "SELECT * FROM audit_servey_details 
                            WHERE audit_survey_id = '$survey_id' 
                            AND question_id = '$qId' 
                            LIMIT 1"
                            );

                            if ($savedRes && mysqli_num_rows($savedRes) > 0) {
                                $savedData = mysqli_fetch_assoc($savedRes);

                                // saved selected value from DB
                                $saved_selected_rating = $savedData['rating'] ?? '';
                            }
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Question master rating options
                        | Example JSON:
                        | [
                        |   {"label_text":"test1","score":"5"},
                        |   {"label_text":"test2","score":"10"}
                        | ]
                        |--------------------------------------------------------------------------
                        */

                        $rating_options = json_decode($row['rating'], true);

                        if (is_array($rating_options) && !empty($rating_options)) {

                            foreach ($rating_options as $rt) {

                                $label_text = $rt['label_text'] ?? '';
                                $score = $rt['score'] ?? '';

                                // option value
                                $value = $label_text . '|' . $score;

                                // preselected value
                                $selected = ($saved_selected_rating == $value) ? 'selected' : '';

                                $rating_html .= '
                                    <option value="' . htmlspecialchars($value) . '" ' . $selected . '>
                                     ' . htmlspecialchars($label_text) . ' (' . htmlspecialchars($score) . ')
                                        </option>
                                    ';
                            }
                        }

                        ?>
                        <div id="questionCard_<?php echo $qId; ?>" class="card mb-3" data-question-id="<?php echo $qId; ?>"
                            data-dept-id="<?php echo $deptId; ?>">
                            <div class="card-header d-flex justify-content-between align-items-center py-2"
                                style="background-color:#e9ecef; color:black;">
                                <div>
                                    Question <?php echo $globalCounter++; ?> of <?php echo $totalQuestions; ?>
                                    <?php if ($isAnswered): ?>
                                        <span class="badge status-badge-saved badge-success ml-2">
                                            <i class="fa fa-check"></i> Answered
                                        </span>
                                    <?php else: ?>
                                        <span class="badge status-badge-pending badge-warning ml-2">
                                            Pending
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <!-- <span class="badge badge-light">Max Marks: <?php echo $maxMarks; ?></span> -->
                            </div>
                            <div class="card-body">
                                <p>
                                    <strong><?php echo htmlspecialchars($row['key_activity'] ?? ''); ?></strong>
                                    <br><?php echo htmlspecialchars($row['audit_parameter'] ?? ''); ?>
                                </p>

                                <form id="questionForm_<?php echo $qId; ?>" enctype="multipart/form-data">
                                    <input type="hidden" name="survey_id" value="<?php echo $survey_id; ?>">
                                    <input type="hidden" name="question_id" value="<?php echo $qId; ?>">
                                    <input type="hidden" name="dept_id" value="<?php echo $deptId; ?>">

                                    <div class="form-row">
                                        <div class="form-group col-md-2 col-6 mb-2">
                                            <label>Observation</label>
                                            <select class="form-control" name="observation"
                                                onchange='dependencyMarks(this.value,<?php echo $qId; ?>,<?php echo $maxMarks; ?>)'
                                                required>
                                                <option value="">-- Select --</option>
                                                <option value="Yes" <?php echo (isset($savedData['observation']) && $savedData['observation'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                <option value="No" <?php echo (isset($savedData['observation']) && $savedData['observation'] == 'No') ? 'selected' : ''; ?>>No</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2 col-6 mb-2">
                                            <label>Repetitive</label>
                                            <select class="form-control" name="repetitive_observation" required>
                                                <option value="">-- Select --</option>
                                                <option value="Yes" <?php echo (isset($savedData['repetitive_observation']) && $savedData['repetitive_observation'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                <option value="No" <?php echo (isset($savedData['repetitive_observation']) && $savedData['repetitive_observation'] == 'No') ? 'selected' : ''; ?>>No</option>
                                            </select>
                                        </div>

                                        <!-- <div class="form-group col-md-2 col-6 mb-2">
                                        <label>Marks (Max: <?php echo $maxMarks; ?>)</label>
                                        <input type="number" name="marks" id="marks_<?php echo $qId; ?>" 
                                               class="form-control marks-input" max="<?php echo $maxMarks; ?>" min="0" 
                                               value="<?php echo $savedData['marks'] ?? ''; ?>"
                                               <?php echo (isset($savedData['observation']) && $savedData['observation'] == 'No') ? 'readonly' : ''; ?> required>
                                    </div> -->

                                        <div class="form-group col-md-2 col-6 mb-2">
                                            <label>Rating</label>
                                            <select class="form-control" name="rating_section" id="rating_section">
                                                <option value="">-- Select --</option>
                                                <?php echo $rating_html; ?>
                                            </select>
                                        </div>


                                        <div class="form-group col-md-3 col-6 mb-2">
                                            <label>HO Dependency</label>
                                            <select name="ho_dependency" class="form-control">
                                                <option value="No" <?php echo (isset($savedData['ho_dependency']) && $savedData['ho_dependency'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                <option value="Yes" <?php echo (isset($savedData['ho_dependency']) && $savedData['ho_dependency'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3 col-12 mb-2">
                                            <label>Attach File</label>
                                            <input type="file" multiple name="attachments[]" class="form-control">
                                            <?php if ($isAnswered && !empty($savedData['file_name'])): ?>
                                                <small class="text-muted d-block mt-1">Existing file:
                                                    <?php echo $savedData['file_name']; ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-12 col-12 mb-2">
                                            <label>Auditor Remark</label>
                                            <textarea name="optional_remark" class="form-control"
                                                rows="2"><?php echo htmlspecialchars($savedData['remark'] ?? ''); ?></textarea>
                                        </div>
                                    </div>

                                    <div class="text-right mb-0">
                                        <?php if (!$isAnswered): ?>
                                            <button type="button" class="btn btn-sm btn-theme"
                                                onclick="saveSingleAnswer(<?php echo $qId; ?>)">
                                                <i class="fa fa-save"></i> Save Answer
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-update-answer"
                                                onclick="updateSingleAnswer(<?php echo $qId; ?>)">
                                                Update Answer
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='alert alert-info'>No questions found for the selected department(s).</div>";
    }
    ?>
</div>

<!-- Final Submit Button -->
<div class="form-group row">
    <div class="col-md-12">
        <button type="button" class="btn btn-block" onclick="finalSubmitAll()"
            style="background-color: #CD5D67; color:#fff;">
            FINAL SUBMIT SURVEY
        </button>
    </div>
</div>