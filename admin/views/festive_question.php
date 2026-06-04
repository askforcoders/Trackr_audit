<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';
$message = '';


// Handle multi-question form submission from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subcategory']) && isset($_POST['questions'])) {
    $subcategory = mysqli_real_escape_string($conn, $_POST['subcategory']);
    $questions = $_POST['questions'];
    $questions = array_filter(array_map('trim', $questions)); // remove empty lines

    if (!empty($subcategory) && !empty($questions)) {
        $successCount = 0;
        foreach ($questions as $question) {
            $qEscaped = mysqli_real_escape_string($conn, $question);
            $sql = "INSERT INTO questions (subcategory, question) VALUES ('$subcategory', '$qEscaped')";
            if (mysqli_query($conn, $sql)) {
                $successCount++;
            }
        }

        if ($successCount > 0) {
            $message = "✅ $successCount question(s) added successfully.";
        } else {
            $message = "❌ Error inserting questions.";
        }
    } else {
        $message = "⚠️ Please fill all fields.";
    }
}


////////////////////////////////////////////////EDIT CODE ////////////////



if (isset($_POST['update_question'])) {
    $id = intval($_POST['edit_id']);
    $subcategory = mysqli_real_escape_string($conn, $_POST['edit_subcategory']);
    $question = mysqli_real_escape_string($conn, $_POST['edit_question']);

    $update_sql = "UPDATE questions SET subcategory='$subcategory', question='$question' WHERE id=$id";
    if (mysqli_query($conn, $update_sql)) {
        $message = "✅ Question updated successfully.";
    } else {
        $message = "❌ Update failed: " . mysqli_error($conn);
    }
}


?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Question Bank</title>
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
        /* width: 300px; Fixed width for consistency */
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        height: 45px;
        /* Fixed height to ensure consistent size */
        box-sizing: border-box;
        /* Ensures padding doesn't affect size */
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

  
    /* Remove number sliders (up/down arrows) */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield; /* For Firefox */
    }

    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Question Bank</h1>
        </div>

        <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
<!-- <br> -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
   <a href="festive_question_bank_set.php"><button type="button" class="btn btn-outline-secondary"  style="float: right;background-color: #6b161d; color:#fff;">Question SET</button></a> &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
    <button class="btn btn-outline-secondary" data-toggle="modal" data-target="#addQuestionModal" style="float:right;background-color: #6b161d; color:#fff;">+ Add Question</button><br>
        


    <table id="questionTable" class="table table-bordered table-striped table-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Subcategory</th>
            <th>Question</th>
            <th>Created On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $c = 0;
        $question_result = mysqli_query($conn, "SELECT * FROM questions ORDER BY created_on DESC");
        while ($row = mysqli_fetch_assoc($question_result)): $c++; ?>
            <tr>
                <td><?= $c ?></td>
                <td><?= htmlspecialchars($row['subcategory']) ?></td>
                <td><?= htmlspecialchars($row['question']) ?></td>
                <td><?= $row['created_on'] ?></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary editBtn"
                            data-id="<?= $row['id'] ?>"
                            data-subcategory="<?= htmlspecialchars($row['subcategory']) ?>"
                            data-question="<?= htmlspecialchars($row['question']) ?>">
                         Edit
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>


    </div>


    <!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" role="dialog" aria-labelledby="addQuestionLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addQuestionLabel">Add New Question</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-group">
                    <label>Subcategory</label>
                    <input type="text" name="subcategory" class="form-control" required>
                </div>
                <!-- <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" class="form-control" rows="3" required></textarea>
                </div> -->


                 <div id="questionContainer">
          <div class="form-group">
            <label>Question 1</label>
            <input type="text" name="questions[]" class="form-control" required>
          </div>
        </div>
 <button type="button" class="btn btn-secondary btn-sm" onclick="addMoreQuestion()">➕ Add More</button>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Add Question</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>


   
<!-- //////////////////////////////////////////////EDIT MODAL////////////////////////////////////////////////////////////////  -->


<div class="modal fade" id="editQuestionModal" tabindex="-1" role="dialog" aria-labelledby="editLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="POST" class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="editLabel">✏️ Edit Question</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="edit_id" id="edit_id">
        <div class="form-group">
            <label>Subcategory</label>
            <input type="text" name="edit_subcategory" id="edit_subcategory" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Question</label>
            <textarea name="edit_question" id="edit_question" class="form-control" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" name="update_question" class="btn btn-success">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>



</script>
            

    

       </div>

        </div>
    </main>
    <?php include '../includes/footer.php'; ?>
</body>
<script>



$(document).ready(function() {
    // $('#questionTable').DataTable();

    $('.editBtn').on('click', function() {
        let id = $(this).data('id');
        let subcat = $(this).data('subcategory');
        let question = $(this).data('question');

        $('#edit_id').val(id);
        $('#edit_subcategory').val(subcat);
        $('#edit_question').val(question);

        $('#editQuestionModal').modal('show');
    });
});



    let questionCount = 1;

function addMoreQuestion() {
  questionCount++;
  const container = document.getElementById("questionContainer");
  const div = document.createElement("div");
  div.classList.add("form-group");
  div.innerHTML = `
    <label>Question ${questionCount}</label>
    <textarea name="questions[]" class="form-control" required></textarea>
  `;
  container.appendChild(div);
}

</script>
</html>