<?php
include 'connection.php';

$dept_id   = (int)($_POST['dept_id'] ?? 0);
$survey_id = (int)($_POST['survey_id'] ?? 0);

// ✅ Get already answered questions for this draft (status=3)
$answered = [];
$ansRes = mysqli_query($conn,"SELECT `question_id` FROM `audit_servey_details` WHERE audit_survey_id=$survey_id");
while($a = mysqli_fetch_assoc($ansRes)){
    $answered[] = (int)$a['question_id'];
}
$answeredList = implode(",",$answered);
$answeredSql  = $answered ? "AND id NOT IN ($answeredList)" : "";

// ✅ Total pending
if ($dept_id === 999) {
    $sqlCount = "SELECT COUNT(*) as cnt FROM questions_audit WHERE `status`=1 $answeredSql";
} else {
    $sqlCount = "SELECT COUNT(*) as cnt FROM questions_audit WHERE dept_id=$dept_id AND status=1 $answeredSql";
}
$total = mysqli_fetch_assoc(mysqli_query($conn,$sqlCount))['cnt'] ?? 0;

// ✅ Fetch next unanswered
if ($dept_id === 999) {
    $sql = "SELECT * FROM questions_audit WHERE status=1 $answeredSql ORDER BY id ASC LIMIT 1";
} else {
    $sql = "SELECT * FROM questions_audit WHERE dept_id=$dept_id AND status=1 $answeredSql ORDER BY id ASC LIMIT 1";
}
$res = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($res)) {
    $qId = $row['id'];
    $maxMarks = $row['maximum_marks'];
    ?>
    <div class="card">
      <div class="card-header bg-secondary text-white">
        Next Pending Question (<?php echo $total; ?> remaining)
      </div>
      <div class="card-body">
        <p><strong><?php echo $row['key_activity']; ?></strong><br><?php echo $row['audit_parameter']; ?></p>

        <form id="questionForm_<?php echo $qId; ?>" enctype="multipart/form-data">
          <input type="hidden" name="survey_id" value="<?php echo $survey_id; ?>">
          <input type="hidden" name="question_id" value="<?php echo $qId; ?>">
          <input type="hidden" name="dept_id" value="<?php echo $dept_id; ?>">

          <div class="form-row">
            <div class="form-group col-md-2 col-6 mb-2">
              <label>Observation</label>
              <select class="form-control" name="observation" onchange='dependencyMarks(this.value,<?php echo $qId;?>,<?php echo $maxMarks;?>,0)' required>
                <option value="">-- Select --</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <div class="form-group col-md-2 col-6 mb-2">
              <label>Repetitive</label>
              <select class="form-control" name="repetitive_observation" required>
                <option value="">-- Select --</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
              </select>
            </div>

            <div class="form-group col-md-2 col-6 mb-2">
              <label>Marks (Max: <?php echo $maxMarks; ?>)</label>
              <input type="number" name="marks" id="marks_<?php echo $qId;?>" class="form-control marks-input" max="<?php echo $maxMarks; ?>" min="0" required>
            </div>

            <div class="form-group col-md-3 col-6 mb-2">
              <label>HO Dependency</label>
              <select name="dependency" class="form-control">
                <option value="No">No</option>
                <option value="Yes">Yes</option>
              </select>
            </div>
         
    
            <div class="form-group col-md-3 col-12 mb-2">
              <label>Attach File</label>
              <input type="file" multiple name="attachments[]" class="form-control">
            </div>
          
 </div>

          <div class="form-row">
            <div class="form-group col-md-6 col-12 mb-2">
              <label>Auditor Remark</label>
              <textarea name="optional_remark" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-group col-md-6 col-12 mb-2">
              <label>SM Remark</label>
              <textarea name="sm_remark" class="form-control" rows="2"></textarea>
            </div>
          </div>

          <!-- <button type="submit" class="btn btn-theme col-md-12 col-12">Save & Next</button> -->

          <!-- <button type="button" class="btn btn-theme btn-block"
        onclick="saveAnswer(<?php echo $qId; ?>)">
   Save & Next
</button> -->


<?php if ($total  <= 1) { ?>
            <button type="button" class="btn btn-theme btn-block"
                    onclick="saveAnswer(<?php echo $qId; ?>, true)">
              Save & Finish
            </button>
          <?php } else { ?>
            <button type="button" class="btn btn-theme btn-block"
                    onclick="saveAnswer(<?php echo $qId; ?>)">
              Save & Next
            </button>
          <?php } ?>





        </form>
      </div>
    </div>

    <script>
    // $("#questionForm").on("submit", function(e){
    //   e.preventDefault();
    //   let formData = new FormData(this);
    //   $.ajax({
    //     url: "../controllers/audit_draft_answer_add.php",
    //     type: "POST",
    //     data: formData,
    //     processData: false,
    //     contentType: false,
    //     dataType: "json",
    //     success: function(r){
    //       if(r.ok){
    //         loadNextQuestion(<?php echo $survey_id; ?>, <?php echo $dept_id; ?>);
    //       } else {
    //         alert("Error: " + r.error);
    //       }
    //     },
    //     error: function(x){ alert("Invalid response: "+x.responseText); }
    //   });
    // });

// $("#questionForm").on("submit", function(e){
//   e.preventDefault();
//   let formData = new FormData(this);
//   $.ajax({
//     url: "../controllers/audit_draft_answer_add.php",
//     type: "POST",
//     data: formData,
//     processData: false,
//     contentType: false,
//     dataType: "json",
//     success: function(r){
//       if(r.ok){
//         loadNextQuestion(<?php echo $survey_id; ?>, <?php echo $dept_id; ?>);
//       } else {
//         Swal.fire({icon:"error",title:"Error",text:r.error});
//       }
//     },
//     error: function(x){ 
//       Swal.fire({icon:"error",title:"Invalid Response",text:x.responseText}); 
//     }
//   });
// });




// function saveAnswer(questionId, isLast=false){
//   let fd = new FormData($("#questionForm_"+questionId)[0] || $("#questionForm")[0]);
//   fd.append("survey_id", surveyId);
//   fd.append("mode", isLast ? "finish" : "answer");

//   $.ajax({
//     url: "../controllers/audit_survey_controller.php",   // ✅ now same controller
//     type: "POST",
//     data: fd,
//     contentType: false,
//     processData: false,
//     dataType: "json",
//     success: function(r){
//       if(r.ok){
//         loadNextQuestion(surveyId, deptId);
//       } else {
//         Swal.fire("Error", r.error, "error");
//       }
//     }
//   });
// }

function saveAnswer(questionId, isLast=false){
  let fd = new FormData($("#questionForm_"+questionId)[0] || $("#questionForm")[0]);
  fd.append("survey_id", surveyId);
  fd.append("mode", isLast ? "finish" : "answer");

  $.ajax({
    url: "../controllers/audit_survey_controller.php",
    type: "POST",
    data: fd,
    contentType: false,
    processData: false,
    dataType: "json",
    success: function(r){
      if(r.ok){
        if(isLast){
          Swal.fire("Done","Survey completed","success")
            .then(()=> window.location.href="audit_store_view.php"); // ✅ redirect now
        } else {
          loadNextQuestion(surveyId, deptId);
        }
      } else {
        Swal.fire("Error", r.error, "error");
      }
    }
  });
}


    </script>
    <?php
} else {
    echo "<div class='alert alert-success'>✅ Draft Complete. All questions answered.</div>";
}
