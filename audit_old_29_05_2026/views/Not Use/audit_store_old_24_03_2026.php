<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
 include '../includes/header.php';
// error_reporting( E_ALL );

$today = date('Y-m-d');

// Check schedule
$sql = "SELECT * FROM `audit_schedule` 
        WHERE `auditor_id`='$employee_code' 
        AND `status`='1'
        AND '$today' BETWEEN start_date AND end_date";
$res = mysqli_query($conn, $sql);


if (mysqli_num_rows($res) == 0) {

    echo "<script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'warning',
          title: 'No Schedule Found',
          text: '🚫 There is no audit schedule available for you.',
          confirmButtonText: 'Go to Dashboard'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = 'auditor_dashboard.php'; // 🔁 Change path if needed
          }
        });
      });
    </script>";



    $dept_ids = []; // Prevents error later
        exit; // Stop further execution
} else {
    $schedule = mysqli_fetch_assoc($res);
    $dept_ids = explode(",", $schedule['department_id']);
}



?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <title>TrackR - Audit Survey Creation</title>

  <?php include '../includes/navbar.php'; ?>
  <style>
    .chart-container {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }

    .select2-container .select2-selection--single {
    height: 38px !important;      /* same as .form-control */
    padding: 5px 8px;
    border: 1px solid #ced4da;
    border-radius: 4px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 28px !important; /* align text vertically */
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;      /* center arrow */
}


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


  .btn-theme {background-color:#91171f;color:#fff;}
   .btn-theme:hover {background-color:#721019;color:#fff;}
  </style>
</head>

<body>
  <main class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Audit Survey Creation</h1>
    </div>

    <!-- Header Form -->
    <form id="surveyHeaderForm">
      <input type="hidden" name="action" value="create_survey">
      <input type="hidden" name="auditor_id" value="<?php echo $employee_code; ?>">

      <div class="form-group row">
        <div class="col-md-3 col-6 mb-2">
          <label>Audit Date</label>
          <?php $todayFormatted = date('d-m-Y'); ?>
<input type="text" class="form-control" name="audit_date" value="<?php echo $todayFormatted; ?>" readonly>

        </div>

        <div class="col-md-3 col-6 mb-2">
          <label>Team Member Name</label>
          <input type="text" class="form-control" name="team_member_name"  id="team_member_name" required>
        </div>

        <div class="col-md-3 col-6 mb-2">
          <label>Store</label>
          <select name="store_id" class="form-control store_id" id="store_id" required>
            <option value="">-- Select Store --</option>
            <option value="999">All</option>
            <?php
            $stores = mysqli_query($conn, "SELECT * FROM stores WHERE status=1");
            while ($s = mysqli_fetch_assoc($stores)) {
              echo "<option value='{$s['id']}'>{$s['store_name']}</option>";
            }
            ?>
          </select>
        </div>

        <div class="col-md-3 col-6 mb-2">
          <label>Department</label>
          <select name="dept_id" class="form-control dept_id" onchnage="call_questions(this.value)" id="dept_id"  required>
            <option value="">-- Select Department --</option>
            <?php
            $dsql = "SELECT id,name FROM departments WHERE id IN (" . implode(",", $dept_ids) . ")";
            $dres = mysqli_query($conn, $dsql);
            while ($d = mysqli_fetch_assoc($dres)) {
              echo "<option value='{$d['id']}'>{$d['name']}</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <!-- <button type="submit" class="btn btn-primary">Start Survey</button> -->
    </form>

    <!-- Question block will load after header is created -->
    <div id="questions_block" class="mt-4"></div>

  </main>


  <script>
   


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

      dependencyMarks();

});


function checkHeaderAndStart(){
  let team = $("#team_member_name").val().trim();
  let store = $("#store_id").val();
  let dept  = $("#dept_id").val();

  if(team !== "" && store !== "" && dept !== ""){
    if(!$("#surveyHeaderForm").data("submitted")){
      $("#surveyHeaderForm").data("submitted", true);

      // Build FormData for init
      let fd = new FormData($("#surveyHeaderForm")[0]);
      fd.append("mode","init");

      $.ajax({
        url: "../controllers/audit_survey_controller.php",
        type: "POST",
        data: fd,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function(r){
          if(r.ok){
            $("#surveyHeaderForm").data("survey_id", r.survey_id);
            $("#surveyHeaderForm").data("audit_id", r.audit_id);
            loadNextQuestion(r.survey_id, r.dept_id, 0);
          } else {
            Swal.fire("Error", r.error, "error");
          }
        },
        error: function(xhr, status, err){
          console.error("AJAX Error:", xhr.responseText);
          Swal.fire("Error", "Something went wrong: " + err, "error");
        }
      });
    }
  }
}









function saveAnswer(questionId, isLast=false){
  let surveyId = $("#surveyHeaderForm").data("survey_id");
  if(!surveyId){
    Swal.fire("Error","Survey not initialized","error");
    return;
  }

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
          let currentIndex = $("#questionForm_"+questionId).data("index");
          loadNextQuestion(surveyId, $("#dept_id").val(), currentIndex+1);
        }
      } else {
        Swal.fire("Error", r.error, "error");
      }
    }
  });
}













// function saveAnswer(questionId, isLast=false){
//   let surveyId = $("#surveyHeaderForm").data("survey_id");
//   if(!surveyId){
//     Swal.fire("Error","Survey not initialized","error");
//     return;
//   }

//   let fd = new FormData($("#questionForm_"+questionId)[0]);
//   fd.append("survey_id", surveyId);
//   fd.append("mode", isLast ? "finish" : "answer");

//   $.ajax({
//     url: "../controllers/audit_survey_controller.php",
//     type: "POST",
//     data: fd,
//     contentType: false,
//     processData: false,
//     dataType: "json",
//     success: function(r){
//       if(r.ok){
//         if(isLast){
//           Swal.fire("Done","Survey completed","success")
//             .then(()=> window.location.href="auditor_dashboard.php");
//         } else {
//           let currentIndex = $("#questionForm_"+questionId).data("index");
//           loadNextQuestion(surveyId, $("#dept_id").val(), currentIndex+1);
//         }
//       } else {
//         Swal.fire("Error", r.error, "error");
//       }
//     }
//   });
// }




// function checkHeaderAndStart(){
//   let team = $("#team_member_name").val().trim();
//   let store = $("#store_id").val();
//   let dept  = $("#dept_id").val();

//   if(team !== "" && store !== "" && dept !== ""){
//     // Only fire once
//     if(!$("#surveyHeaderForm").data("submitted")){
//       $("#surveyHeaderForm").data("submitted", true);

//       // Build form data
//       let formData = $("#surveyHeaderForm").serializeArray();
//       formData.push({name: "mode", value: "init"});   // ✅ important

//       $.ajax({
//         url: "../controllers/audit_survey_controller.php",
//         type: "POST",
//         data: formData,
//         // dataType: "json",
//         success: function(r){
//           if(r.ok){
//             // Save survey_id & audit_id for later
//             $("#surveyHeaderForm").data("survey_id", r.survey_id);
//             $("#surveyHeaderForm").data("audit_id", r.audit_id);

//             // Load first question
//             loadNextQuestion(r.survey_id, r.dept_id, 0);
//           } else {
//             Swal.fire("Error", r.error, "error");
//           }
//         },
//         error: function(xhr, status, err){
//           console.error("AJAX Error:", xhr.responseText);
//           Swal.fire("Error", "Something went wrong: " + err, "error");
//         }
//       });
//     }
//   }
// }




//   function checkHeaderAndStart(){
//   let team = $("#team_member_name").val().trim();
//   let store = $("#store_id").val();
//   let dept  = $("#dept_id").val();

//   if(team !== "" && store !== "" && dept !== ""){
//     // Post only once (prevent duplicate survey creation)
//     if(!$("#surveyHeaderForm").data("submitted")){
//       $("#surveyHeaderForm").data("submitted", true);

//       $.ajax({
//         url: "../controllers/audit_store_servey_add.php",
//         type: "POST",
//         data: $("#surveyHeaderForm").serialize(),
//         dataType: "json",   // 👈 tell jQuery to parse JSON
//         success: function(r){
//           if(r.ok){
//             loadNextQuestion(r.survey_id, r.dept_id, 0);
//           } else {
//             alert("Error: " + r.error);
//           }
//         },
//         error: function(xhr, status, err){
//           console.error("AJAX Error:", xhr.responseText);
//           alert("Something went wrong: " + err);
//         }
//       });
//     }
//   } 

// }



// Load one question at a time
    function loadNextQuestion(surveyId, deptId, index){
      $.post("../controllers/ajax/ajax_fetch_questions.php", 
        { dept_id: deptId, index: index, survey_id: surveyId }, 
        function(data){
          $("#questions_block").html(data);
        }
      );
    }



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


  <?php include '../includes/footer.php'; ?>