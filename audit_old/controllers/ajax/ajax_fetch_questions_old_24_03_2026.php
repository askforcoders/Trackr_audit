<?php

include 'connection.php';

$dept_id   = (int)($_POST['dept_id'] ?? 0);
$index     = (int)($_POST['index'] ?? 0);   // which question to load
$survey_id = (int)($_POST['survey_id'] ?? 0);

// ✅ Get total count for progress
if ($dept_id === 999) {
    $sqlCount = "SELECT COUNT(*) as cnt FROM questions_audit WHERE status=1";
} else {
    $sqlCount = "SELECT COUNT(*) as cnt FROM questions_audit WHERE dept_id=$dept_id AND status=1";
}
$totalRes = mysqli_query($conn, $sqlCount);
$total = ($row = mysqli_fetch_assoc($totalRes)) ? $row['cnt'] : 0;

// ✅ Get one question by index
if ($dept_id === 999) {
    $sql = "SELECT * FROM questions_audit WHERE status=1 LIMIT 1 OFFSET $index";
} else {
    $sql = "SELECT * FROM questions_audit WHERE dept_id=$dept_id AND status=1 LIMIT 1 OFFSET $index";
}
$res = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($res)) {
    $qId= $row['id'];
    $maxMarks = $row['maximum_marks'];
    ?>

    <div class="card">
      <div class="card-header bg-secondary text-white">
        Question <?php echo ($index+1)." of ".$total; ?>
      </div>
      <div class="card-body">
        <p><strong><?php echo $row['key_activity']; ?></strong><br><?php echo $row['audit_parameter']; ?></p>

        <form id="questionForm_<?php echo $qId; ?>" data-index="<?php echo $index; ?>" enctype="multipart/form-data">
          <input type="hidden" name="survey_id" value="<?php echo $survey_id; ?>">
          <input type="hidden" name="question_id" value="<?php echo $qId; ?>">
          <input type="hidden" name="index" value="<?php echo $index; ?>">
          <input type="hidden" name="dept_id" value="<?php echo $dept_id; ?>">

<div class="form-group row">
  <div class="col-md-2 col-6 mb-2">
    <label>Observation</label>
    <select class="form-control marks-input" name="observation"  onchange='dependencyMarks(this.value,<?php echo $qId;?>,<?php echo $maxMarks;?>,<?php echo $index;?>)'  required>
      <option value="">-- Select --</option>
      <option value="Yes">Yes</option>
      <option value="No">No</option>
    </select>
  </div>

  <div class="col-md-2 col-6 mb-2">
    <label>Repetitive Observa...</label>
    <select class="form-control" name="repetitive_observation" required>
      <option value="">-- Select --</option>
      <option value="Yes">Yes</option>
      <option value="No">No</option>
    </select>
  </div>

  <div class="col-md-2 col-6 mb-2">
    <label>Marks (Max: <?php echo $maxMarks; ?>)</label>
    <input type="number" name="marks" id="marks_<?php echo $qId;?>" class="form-control marks-input" max="<?php echo $maxMarks; ?>" min="0" required>
  </div>

  <div class="col-md-3 col-6 mb-2">
    <label>HO Dependency</label>
    <select name="ho_dependency" class="form-control">
      <option value="No">No</option>
      <option value="Yes">Yes</option>
    </select>
  </div>

  <div class="col-md-3 col-12 mb-2">
    <label>Attach File</label>
    <input type="file" multiple name="attachments[]" class="form-control" multiple>
  </div>
</div>

<div class="form-group row">
  <div class="col-md-6 col-12 mb-2">
    <label>Auditor Remark</label>
    <textarea name="optional_remark" class="form-control" rows="2"></textarea>
  </div>
  <div class="col-md-6 col-12 mb-2">
    <label>SM Remark</label>
    <textarea name="sm_remark" class="form-control" rows="2"></textarea>
  </div>
</div>


<!-- <button type="button" class="btn btn-theme btn-block" 
            onclick="saveAnswer(<?php echo $qId; ?>, <?php echo ($index+1 >= $total ? 'true':'false'); ?>)">
       <?php echo ($index+1 >= $total ? 'Save & Finish' : 'Save & Next'); ?>
    </button> -->

 <button type="button" class="btn btn-block btn-theme"
        onclick="saveAnswer(<?php echo $qId; ?>, <?php echo ($index+1 >= $total ? 'true':'false'); ?>)">
  Save & Next
</button>


        </form>
      </div>
    </div>
<?php
} else {
    echo "<div class='alert alert-success'>Survey Complete. All $total questions answered.</div>";
}




















//////////////////////////////////////////////////////////////////////////////////////////////////////////



