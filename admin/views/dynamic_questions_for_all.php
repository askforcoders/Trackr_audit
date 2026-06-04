<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
  <title>TrackR - PI</title>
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

    input[type="text"],
    input[type="date"],
    input[type="number"],
    select {
      padding: 10px;

      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      height: 45px;

      box-sizing: border-box;
      /* Ensures padding doesn't affect size */
    }


        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

    .error {
      color: red;
      font-size: 14px;
      margin-top: 5px;
    }

    .digit-info {
      font-size: 14px;
      color: #555;
      margin-top: 5px;
    }
  </style>
</head>

<body>

  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
    <div
      class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
      <h1 class="pageHeading h2">Sensor Tag Question Register</h1>
    </div>

 <!-- data-toggle="modal" data-target="#questionModal" -->
    <button class="btn btn-primary mb-3" onclick="call_modal_for_add()">➕ Add New Question</button>

    <!-- Modal -->
    <div class="modal fade" id="questionModal" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form id="questionForm" autocomplete="off">
          <div class="modal-content">
            <div class="modal-header bg-info text-white">
              <h5 class="modal-title">Add/Edit Question</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">

              <input type="hidden" name="id" id="qid">

              <div class="form-group row">
                  <input type="hidden" name="question_set_no" id="question_set_no" class="form-control" value="1"
                    required>
              
                <div class="col-md-12">
                  <label>Question</label>
                  <textarea name="question_text" id="question_text" class="form-control" required></textarea>
                </div>
                
              </div>

              <div class="form-group row">
                <div class="col-md-6">
                  <label>Input Type</label>
                  <select name="input_type" id="input_type" class="form-control" required>
                    <option value="number">Number</option>
                    <option value="text">Text</option>
                    <option value="dropdown">Dropdown</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label>Input Limit</label>
                  <input type="number" name="input_limit" id="input_limit" class="form-control">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6">
                  <label>Validation Type</label>
                  <select name="condition_type" id="condition_type" class="form-control" required>
                    <option value="numeric_length">Exact Length</option>
                    <option value="numeric_max">Max Digits</option>
                    <option value="dropdown_option">Dropdown Option</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label>Condition Value</label>
                  <input type="text" name="condition_value" id="condition_value" class="form-control" required>
                </div>
              </div>

              <div class="form-group ">
                <label>Status</label>
                <select name="status" id="status" class="form-control" required>
                  <option value="1">Active</option>
                  <option value="2">Inactive</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success">Save</button>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- /////////////////////////////////////////////TABLE VIEW//////////////////////////////////////////////////////// -->

    <br>
    <table class="table table-bordered table-sm" id="questionsTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Question</th>
          <th>Type</th>
          <th>Limit</th>
          <th>Validation</th>
          <th>Value</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="questionBody">
        <!-- Filled via AJAX -->
      </tbody>
    </table>
    <script>

      let table;

      $(document).ready(function () {
        table = $('#questionsTable').DataTable({
          "processing": true,
          "serverSide": true,
          "ajax": {
            "url": "../controllers/dynamic_question_cont.php",
            "type": "POST",
            "data": { action: "server_fetch" }
          },
          columns: [
            { data: "sl_no" },
            { data: "question_text" },
            { data: "input_type" },
            { data: "input_limit" },
            { data: "condition_type" },
            { data: "condition_value" },
            { data: "status" },
            { data: "action", orderable: false, searchable: false }
          ]

        });
      });

      $('#questionForm').on('submit', function (e) {
        e.preventDefault();
        $.post("../controllers/dynamic_question_cont.php", $(this).serialize() + "&action=save", function (res) {
          // alert(res);
          $('#questionModal').modal('hide');
          $('#questionForm')[0].reset();
          //  $('#qid').val('');
          //  $("#question_text").val('');
          table.ajax.reload();
        });
      });


      function call_modal_for_add(){
        $('#questionForm')[0].reset();
          $('#questionModal').modal('show');
      }
      function editQuestion(id) {
        $.post("../controllers/dynamic_question_cont.php", { id, action: 'get' }, function (res) {
          const q = JSON.parse(res);
          $('#qid').val(q.id);
          $('#question_text').val(q.question_text);
          $('#input_type').val(q.input_type);
          $('#input_limit').val(q.input_limit);
          $('#condition_type').val(q.condition_type);
          $('#condition_value').val(q.condition_value);
          $('#status').val(q.status);
          $('#questionModal').modal('show');
          
        });
      }

      function deleteQuestion(id) {
        if (confirm('Delete this question?')) {
          $.post("../controllers/dynamic_question_cont.php", { id, action: 'delete' }, function (res) {
            alert(res);
            table.ajax.reload();
          });
        }
      }
    </script>






  </main>
  <?php include '../includes/footer.php'; ?>
</body>

</html>