<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_bank'])) {
    $category_id = intval($_POST['category_id']);
    if (!empty($category_id) && !empty($_POST['question_ids'])) {
        foreach ($_POST['question_ids'] as $qid) {
            $qid = intval($qid);
            mysqli_query($conn, "INSERT INTO festive_question_bank_set (question_id, category_id) VALUES ('$qid', '$category_id')");
        }
        $message = "✅ Question set saved.";
    } else {
        $message = "⚠️ Please select a category and at least one question.";
    }
}




// ——— AJAX handler for status toggle ———
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['toggle_status'])) {
    header('Content-Type: application/json');
    $cat_id = intval($_POST['category_id']);
    $new    = intval($_POST['new_status']);
    // update all rows for this category
    $sql = "UPDATE festive_question_bank_set
            SET status = $new
            WHERE category_id = $cat_id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
}




// Fetch all categories
$category_result = mysqli_query($conn, "SELECT id, register_name FROM registers WHERE register_category = 3 AND status = 1");

// Get selected category from GET
$selected_category_id = $_GET['category_id'] ?? '';

// Fetch all subcategories with their questions
$subcategories = [];
$subcat_result = mysqli_query($conn, "SELECT DISTINCT subcategory FROM questions ORDER BY subcategory");
while ($row = mysqli_fetch_assoc($subcat_result)) {
    $subcat = $row['subcategory'];
    $qres = mysqli_query($conn, "SELECT * FROM questions WHERE subcategory = '" . mysqli_real_escape_string($conn, $subcat) . "'");
    $questions = [];
    while ($q = mysqli_fetch_assoc($qres)) {
        $questions[] = $q;
    }
    if (!empty($questions)) {
        $subcategories[$subcat] = $questions;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Festive Question Bank Set</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
</head>
<body>

  <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">🎉 Festive Question Bank Set</h1>
        </div>


         <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">+ New Festive Question Bank Set</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#view">View</a>
            </li>
        </ul>
<br>

     <div class="tab-content">
            
        
        
        
        
        
        
        
        
        
        
                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////FORM TO ADD ALTERATION//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        
        
        
        <div class="tab-pane container-fluid active" id="home">
          <a href="festive_question.php"><button type="button" class="btn btn-sm btn-outline-secondary" style="float: right;">Question</button></a>
                <br>
    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

   <form method="POST">
    <div class="form-group row">
   <div class="col-md-3">  
        <label class="mr-2 font-weight-bold">Choose Category:</label>
        </div>
          <div class="col-md-5"> 
        <select name="category_id" class="form-control mr-2"  required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($category_result)): ?>
                <option value="<?= $cat['id'] ?>" <?= ($selected_category_id == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['register_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
  </div>

    <div class="col-md-3"> 
           <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#addQuestionModal">
    ➕ Add New Question
</button>
</div>
  </div>




    <?php if (!empty($subcategories)): ?>
      
            <!-- <input type="hidden" name="category_id" value="<?= htmlspecialchars($selected_category_id) ?>"> -->

            <div class="accordion" id="subcategoryAccordion">
                <?php $index = 0; foreach ($subcategories as $subcat => $questionList): ?>
                    <div class="card">
                        <div class="card-header" id="heading<?= $index ?>">
                            <h5 class="mb-0"><b>
                                <span  data-toggle="collapse"
                                        data-target="#collapse<?= $index ?>"
                                        aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>"
                                        aria-controls="collapse<?= $index ?>">
                                    <?= htmlspecialchars($subcat) ?>
                                </span></b>
                            </h5>
                        </div>


     <div id="collapse<?= $index ?>" class="collapse show"
                 aria-labelledby="heading<?= $index ?>">
    <div class="card-body">
        <div class="row">
            <?php
            $half = ceil(count($questionList) / 2);
            $chunks = array_chunk($questionList, $half);
            foreach ($chunks as $column): ?>
                <div class="col-md-6">
                    <?php foreach ($column as $q): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="question_ids[]"
                                   value="<?= $q['id'] ?>" id="q<?= $q['id'] ?>">
                            <label class="form-check-label" for="q<?= $q['id'] ?>">
                                <?= htmlspecialchars($q['question']) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


                    </div>
                <?php $index++; endforeach; ?>
            </div>

            <button type="submit" name="save_bank" class="btn mt-3 btn-block" style="background-color: #CD5D67; color:#fff;"> Save Question Set</button>
        </form>
    <?php elseif (!empty($selected_category_id)): ?>
        <div class="alert alert-warning">No subcategories/questions found.</div>
    <?php endif; ?>






    <!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" role="dialog" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="addQuestionForm" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addQuestionModalLabel">➕ Add New Question</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="addQuestionMsg"></div>
                <div class="form-group">
                    <label>Subcategory</label>
                    <input type="text" name="subcategory" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>


<script>
$(document).ready(function () {
    $('#addQuestionForm').on('submit', function (e) {
        e.preventDefault();

      $.ajax({
    url: '../controllers/ajax/ajax_add_question.php',
    type: 'POST',
    data: $(this).serialize(),
    dataType: 'text', // 👈 force raw text
    success: function (res) {
        try {
            const result = JSON.parse(res);
            if (result.status === 'success') {
                $('#addQuestionMsg').html('<div class="alert alert-success">Question added!</div>');
                $('#addQuestionForm')[0].reset();
                setTimeout(() => {
                    $('#addQuestionModal').modal('hide');
                    location.reload();
                }, 1000);
            } else {
                $('#addQuestionMsg').html('<div class="alert alert-danger">' + result.message + '</div>');
            }
        } catch (e) {
            console.error('Manual parse error:', e, '\nRaw response:', res);
            $('#addQuestionMsg').html('<div class="alert alert-danger">Invalid JSON returned.</div>');
        }
    },
    error: function (xhr, status, error) {
        console.error('AJAX Error:', status, error);
        $('#addQuestionMsg').html('<div class="alert alert-danger">AJAX request failed.</div>');
    }
});

    });



    $('#questionSetForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: '../controllers/ajax/ajax_submit_question_set.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    alert(res.message);
                    location.reload(); // or update the view table dynamically
                } else {
                    alert(res.message);
                }
            },
            error: function (xhr, status, err) {
                console.error("AJAX error", status, err);
                alert("AJAX error. Please try again.");
            }
        });
    });



});
</script>
</div>
<div id="view" class="tab-pane container-fluid fade">
<div class="row">
  
    <div class="col-md-12">

<?php
$category_query = mysqli_query($conn, "
  SELECT 
    r.register_name, 
    f.category_id, 
    MIN(f.created_on) as created_on, 
    MAX(f.status) as status 
  FROM festive_question_bank_set f
  INNER JOIN registers r ON f.category_id = r.id
  GROUP BY f.category_id
  ORDER BY f.created_on DESC
");

$index = 0;
while ($row = mysqli_fetch_assoc($category_query)) {
  $cat_id = $row['category_id'];
  $cat_name = htmlspecialchars($row['register_name']);
  $created_on = date('d M Y, h:i A', strtotime($row['created_on']));
  $status = $row['status'] == 1 ? 'Active' : 'Inactive';
  $badge_class = $row['status'] == 1 ? 'success' : 'danger';

  // Fetch questions grouped by subcategory
  $qres = mysqli_query($conn, "
    SELECT q.question, q.subcategory 
    FROM festive_question_bank_set f
    JOIN questions q ON f.question_id = q.id
    WHERE f.category_id = $cat_id
    ORDER BY q.subcategory, q.id
  ");

  $questions = [];
  while ($q = mysqli_fetch_assoc($qres)) {
    $questions[$q['subcategory']][] = $q['question'];
  }
?>

<div class="card mb-3 shadow-sm">
 <div class="card-header d-flex justify-content-between align-items-center" style="cursor:pointer" data-toggle="collapse" data-target="#questionSet<?= $index ?>">
    <div>
      <h5 class="mb-1">
      

<?= $cat_name ?> 



      </h5>
      <small class="text-muted">Created on: <?= $created_on ?></small>
    </div>
    <!-- <button class="btn btn-sm btn-outline-primary">✏️ Edit</button> -->
     <a href="#"
   class="badge toggle-status ml-2 badge-<?= $badge_class ?>"
   data-category-id="<?= $cat_id ?>"
   data-current-status="<?= $row['status'] ?>"
>
  <?= $row['status'] == 1 ? 'Active' : 'Inactive' ?>
</a>
  </div>










  <div id="questionSet<?= $index ?>" class="collapse show">
    <div class="card-body">
      <?php foreach ($questions as $subcat => $qList): ?>
        <h6 class="text-muted"><?= htmlspecialchars($subcat) ?></h6>
        <div class="row">
          <?php
          $half = ceil(count($qList) / 2);
          $chunks = array_chunk($qList, $half);
          foreach ($chunks as $col): ?>
            <div class="col-md-6">
              <ul class="mb-3">
                <?php foreach ($col as $question): ?>
                  <li><?= htmlspecialchars($question) ?></li>
                <?php endforeach; ?>
              </ul>
              <hr>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php $index++; } ?>










    </div>

    <!-- Right Panel -->
    <!-- <div class="col-md-8" id="questionSetView">
      <div class="text-muted">Please select a category to view question set ➡️</div>
    </div> -->
  </div>

  <script>
$('#categorySelect').change(function () {
  const categoryId = $(this).val();
  if (categoryId) {
    $.ajax({
      url: '../controllers/ajax/load_question_set_view.php',
      type: 'POST',
      data: { category_id: categoryId },
      success: function (res) {
        $('#questionSetView').html(res);
      },
      error: function () {
        $('#questionSetView').html('<div class="alert alert-danger">Failed to load data.</div>');
      }
    });
  } else {
    $('#questionSetView').html('<div class="text-muted">Please select a category to view question set ➡️</div>');
  }
});







$(document).on('click', '.toggle-status', function(e) {
  e.preventDefault();
  e.stopPropagation(); // so the collapse toggle still works independently

  const $badge = $(this);
  const catId  = $badge.data('category-id');
  const curr   = +$badge.data('current-status');
  const next   = curr ? 0 : 1;
  const verb   = curr ? 'inactivate' : 'activate';

  if (!confirm(`Are you sure you want to ${verb} this set?`)) return;

  $.post(window.location.href, {
    toggle_status: 1,
    category_id:   catId,
    new_status:    next
  }, function(res) {
    if (res.success) {
      // update the badge in‑place
      $badge
        .data('current-status', next)
        .toggleClass('badge-success badge-secondary')
        .text(next ? 'Active' : 'Inactive');
    } else {
      alert('Update failed: ' + (res.error||'unknown error'));
    }
  }, 'json');
});




</script>

</div>
</main>

</body>
</html>
