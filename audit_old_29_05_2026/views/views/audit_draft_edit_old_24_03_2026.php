<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
include '../includes/connection.php';

$id = intval($_GET['id'] ?? 0);

// Fetch draft header
$draft = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM audit_servey WHERE id=$id LIMIT 1"));
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
  <title>TrackR - Audit Draft</title>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>
  <style>
    .chart-container {
      padding:20px;
      background:#fff;
      border-radius:8px;
      box-shadow:0 2px 4px rgba(0,0,0,0.1);
      margin-bottom:20px;
    }
    .btn-theme {background-color:#91171f;color:#fff;}
    .btn-theme:hover {background-color:#721019;color:#fff;}


    
/* Chrome, Safari, Edge, Opera */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}


  </style>
</head>

<body>
  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Edit Audit Draft</h1>
      <a href="audit_store_view.php"><button class="btn btn-theme"><-- Back to Drafts</button></a>
    </div>

    <!-- Draft Header -->

        <form id="draftEditForm">
          <input type="hidden" name="action" value="update_draft">
          <input type="hidden" name="id" value="<?php echo $draft['id']; ?>">

          <div class="form-row">
            <div class="form-group col-md-3 col-6 mb-2">
              <label>Audit Date</label>
              <input type="date" class="form-control" name="audit_date" value="<?php echo $draft['audit_date']; ?>" readonly required>
            </div>
            <div class="form-group col-md-3 col-6 mb-2">
              <label>Team Member</label>
              <input type="text" class="form-control" name="team_member_name" value="<?php echo htmlspecialchars($draft['team_member_name']); ?>" readonly required>
            </div>
            <div class="form-group col-md-3 col-6 mb-2">
              <label>Store</label>
              <select name="store_id" class="form-control" readonly required>
                <option value="">-- Select Store --</option>
                <?php
                $stores = mysqli_query($conn, "SELECT id,store_name FROM stores WHERE status=1");
                while ($s = mysqli_fetch_assoc($stores)) {
                  $sel = ($s['id'] == $draft['store_id']) ? "selected" : "";
                  echo "<option value='{$s['id']}' $sel>{$s['store_name']}</option>";
                }
                ?>
              </select>
            </div>
            <div class="form-group col-md-3 col-6 mb-2">
              <label>Department</label>
              <select name="dept_id" class="form-control" readonly required>
                <option value="">-- Select Department --</option>
                <?php
                $dept = mysqli_query($conn, "SELECT id,name FROM departments WHERE status=1");
                while ($d = mysqli_fetch_assoc($dept)) {
                  $sel = ($d['id'] == $draft['dept_id']) ? "selected" : "";
                  echo "<option value='{$d['id']}' $sel>{$d['name']}</option>";
                }
                ?>
              </select>
            </div>
          </div>
        </form>
  

      <div id="question_block" class="mt-4"></div>
   
  </main>



  <script>
    const surveyId = "<?php echo $draft['id']; ?>";
    const deptId   = "<?php echo $draft['dept_id']; ?>";

    // Load first pending question
    $(document).ready(function(){
      loadNextQuestion(surveyId, deptId);
    });

    // function loadNextQuestion(survey_id, dept_id) {
    //   $.post("../controllers/ajax/ajax_fetch_audit_draft_question.php", 
    //          { survey_id: survey_id, dept_id: dept_id }, 
    //          function(res) {
    //             $("#question_block").html(res);
    //          });
    // }


//     function loadNextQuestion(survey_id, dept_id) {
//   $.post("../controllers/ajax/ajax_fetch_audit_draft_question.php", 
//          { survey_id: survey_id, dept_id: dept_id }, 
//          function(res) {
//             $("#question_block").html(res);
//          });
// }


    function loadNextQuestion(survey_id, dept_id) {
  $.post("../controllers/ajax/ajax_fetch_audit_draft_question.php", 
         { survey_id: survey_id, dept_id: dept_id }, 
         function(res) {
            $("#question_block").html(res);
         });
}

// Save answer (reuse same function from audit_store page)
function saveAnswer(questionId, isLast=false){
  let fd = new FormData($("#questionForm_"+questionId)[0]);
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
            .then(()=> window.location.href="audit_store_view.php");
        } else {
          loadNextQuestion(surveyId, deptId); 
        }
      } else {
        Swal.fire("Error", r.error, "error");
      }
    }
  });
}

    // Update header
    $(document).on("submit","#draftEditForm",function(e){
      e.preventDefault();
      $.post("../controllers/audit_draft_controller.php", $(this).serialize(), function(res){
        if(res.trim() === "success"){
          Swal.fire({icon:"success",title:"Updated!",text:"Draft header updated."});
        } else {
          Swal.fire({icon:"error",title:"Error",text:res});
        }
      });
    });



    
   


    $(document).ready(function() {
  $('.store_id').select2({
    width: '100%',
    placeholder: '-- Select Store --'
  });

    $('.dept_id').select2({
    width: '100%',
    placeholder: '-- Select Department --'
  });

   // Watch all header fields
      $("#team_member_name, #store_id, #dept_id").on("change keyup", function() {
        checkHeaderAndStart();
      });

});





    function dependencyMarks(value, questionId, maxMarks) {
    console.log(value+"-"+questionId+"_"+maxMarks);
  const marksInput = document.getElementById('marks_' + questionId);
  if (!marksInput) return;

  if (value === 'No') {
    marksInput.value = maxMarks;
    marksInput.readOnly = true;
  } else {
    marksInput.value = '';
    marksInput.readOnly = false;
  }
}

    
// Auto-correct values outside min/max
$(document).on('input', '.marks-input', function () {
  let max = parseInt($(this).attr('max'));
  let min = parseInt($(this).attr('min'));
  let val = parseInt($(this).val());

  if (val > max) {
    $(this).val(max);
  }
  if (val < min) {
    $(this).val(min);
  }
});


  </script>
</body>
  <?php include '../includes/footer.php'; ?>
