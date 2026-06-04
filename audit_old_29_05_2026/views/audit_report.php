<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
  <title>TrackR - Audit</title>
  <?php include '../includes/functions.php'; ?>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>


  <style>
    .chart-container {
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
    }
  </style>

  <style>
    .card-header {
      background-color: #007bff;
      color: white;
    }

    .question-block {
      margin-bottom: 20px;
    }

    .nav-tabs .nav-item {
      flex: 1 1 50%;
      text-align: center;
    }

    /* Remove number input arrows */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    input[type="number"] {
      -moz-appearance: textfield;
    }
  </style>

</head>

<body>

  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div
      class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Audit Survey</h1>
    </div>

    <ul class="nav nav-tabs mb-3" id="auditTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active" id="create-tab" data-toggle="tab" href="#create" role="tab" aria-controls="create"
          aria-selected="true">
          Audit Survey Creation
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="view-tab" data-toggle="tab" href="#view" role="tab" aria-controls="view"
          aria-selected="false">
          Audit Survey View Details
        </a>
      </li>
    </ul>

    <div class="tab-content" id="auditTabsContent">
      <!-- Tab 1 -->
      <div class="tab-pane fade show active" id="create" role="tabpanel" aria-labelledby="create-tab">
        <!-- Your existing form goes here -->
        <form id="surveyForm" method="post" action="../controllers/submit_survey.php" autocomplete="off"
          enctype="multipart/form-data">
          <div class="form-group row">

            <div class="col-md-2">
              <label for="audit_survey_date">Audit Date & Time</label>
              <div class="input-group date" id="audit_survey_date_group" data-target-input="nearest">
                <input type="text" class="form-control datetimepicker-input" data-target="#audit_survey_date_group"
                  id="audit_survey_date" name="audit_date" required />
                <div class="input-group-append" data-target="#audit_survey_date_group" data-toggle="datetimepicker">
                  <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
              </div>
            </div>

            <script>
              $(function () {
                const today = new Date();
                today.setSeconds(0, 0);

                const minDate = new Date();
                minDate.setDate(today.getDate() - 30);

                $('#audit_survey_date_group').datetimepicker({
                  format: 'YYYY-MM-DD ',
                  sideBySide: true,
                  maxDate: today,
                  minDate: minDate,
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
                  }
                });
              });

            </script>



 <div class="col-md-2">
              <label for="store_id"><strong>Team Members Names</strong></label>
              <input type="text" class="form-control" id="team_member_name" name="team_member_name" required>
            </div>





            <div class="col-md-3">
              <label for="store_id"><strong>Select Store</strong></label>
              <select class="form-control" id="audit_store_id" name="store_id" required>
                <option value="">-- Select Store Area --</option>
                <option value="999">All</option>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM stores WHERE status = '1'");
                while ($sto = mysqli_fetch_assoc($sql)) {
                  echo "<option value='" . $sto['id'] . "'>" . $sto['store_name'] . "</option>";
                }
                ?>
              </select>
            </div>

            <div class="col-md-3">
              <label for="dept_id"><strong>Department</strong></label>
              <select class="form-control" id="dept_id" name="dept_id">
                <option value="">-- Select Functional Area --</option>
                <option value="999">All</option>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM departments WHERE status = '1'");
                while ($row = mysqli_fetch_assoc($res)) {
                  echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
                }
                ?>
              </select>
            </div>

            <div class="col-md-2">
              <label for="auditor_name">Auditor Name</label>
              <select name="auditor_name" id="auditor_name" class="form-control" required>
                <option value="">choose Audit Name</option>
                 <option value="Xestion">Xestion</option>
                <option value="Vision">Vision</option>
                <option value="Shiv">Shiv</option>
                <option value="Others">Others</option>
                <!--<option value="Audit1">Audit1</option>-->
                <!--<option value="Audit2">Audit2</option>-->
                <!--<option value="Audit3">Audit3</option>-->
              </select>
            </div>
          </div>

          <div id="questions_block"></div>

          <button type="submit" class="btn btn-secondary mt-3 btn-block" style="display: none;" id="submitBtn">
            Submit Survey
          </button>
        </form>
      </div>

      <!-- Tab 2 -->
      <div class="tab-pane fade" id="view" role="tabpanel" aria-labelledby="view-tab">


        <div class="table-responsive">
          <table id="auditTable" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Auditor</th>
                <th>Store</th>
                <th>Audit Date</th>
                <th>Department</th>
                <th>Created On</th>
                <th>Audit</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1;
              $sql_view = "SELECT a.id, s.store_name, d.name AS dept_name, a.audit_id, a.row_created_on,a.audit_date
                     FROM audit_servey a
                     LEFT JOIN stores s ON s.id = a.store_id
                     LEFT JOIN departments d ON d.id = a.dept_id WHERE a.status='1'
                     ORDER BY a.id DESC";
              $result_view = mysqli_query($conn, $sql_view);

              while ($row = mysqli_fetch_assoc($result_view)) {
                echo "<tr>";
                echo "<td>{$i}</td>";
                echo "<td>{$row['audit_id']}</td>";
                echo "<td>{$row['store_name']}</td>";
                echo "<td>" . date('d M Y', strtotime($row['audit_date'])) . "</td>";
                echo "<td>{$row['dept_name']}</td>";
                echo "<td>" . date('d M Y h:i A', strtotime($row['row_created_on'])) . "</td>";
                echo "<td>
                  <a href='audit_survey_details_new.php?id={$row['id']}' class='btn btn-sm btn-danger'>View</a>
                </td>";
                echo "</tr>";
                $i++;
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- JS -->
      <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

      <script>

        $('#dept_id').on('change', function () {
          const dept_id = $(this).val();
          if (dept_id) {
            $.ajax({
              url: '../controllers/ajax/ajax_fetch_questions.php',
              type: 'POST',
              data: { dept_id },
              success: function (data) {
                $('#questions_block').html(data);
                $('#submitBtn').show();
              }
            });
          } else {
            $('#questions_block').html('');
            $('#submitBtn').hide();
          }
        });


        $(document).ready(function () {
          $('#auditTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [[10, 20, 50, -1], [10, 20, 50, "All"]]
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
</script>





  </main>


  <?php
  include '../includes/footer.php';
  ?>