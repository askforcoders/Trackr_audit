<?php
ob_start();
include '../includes/check.php';
include '../includes/functions.php';

// Fetch categories from registers
$category_result = mysqli_query($conn, "SELECT id, register_name FROM registers WHERE register_category = 3 AND status = 1");

// Handle add new question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_question'])) {
    $subcategory = mysqli_real_escape_string($conn, $_POST['subcategory']);
    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $category_id = intval($_POST['category_id']);
    if ($subcategory && $question && $category_id) {
        mysqli_query($conn, "INSERT INTO questions (subcategory, question) VALUES ('$subcategory', '$question')");
    }
}

// Handle question set submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_bank'])) {
    $category_id = intval($_POST['category_id']);
    if (!empty($_POST['question_ids'])) {
        foreach ($_POST['question_ids'] as $qid) {
            $qid = intval($qid);
            mysqli_query($conn, "INSERT INTO _festive_question_bank_set (question_id, category_id) VALUES ('$qid', '$category_id')");
        }
        $message = "✅ Question set saved.";
    } else {
        $message = "⚠️ Please select at least one question.";
    }
}

$selected_category_id = $_GET['category_id'] ?? '';
$questions = [];

if (!empty($selected_category_id)) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE subcategory = ?");
    mysqli_stmt_bind_param($stmt, "s", $selected_category_id);
    mysqli_stmt_execute($stmt);
    $questions = mysqli_stmt_get_result($stmt);
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Festive Question Bank</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
</head>
<body>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
    <div class="d-flex justify-content-between pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">🎉 Festive Question Bank</h1>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
 <form method="GET" class="form-inline mb-4">
        <label class="mr-2 font-weight-bold">Choose Category:</label>
        <select name="category_id" class="form-control mr-2" onchange="this.form.submit()" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($category_result)): ?>
                <option value="<?= $cat['id'] ?>" <?= ($selected_category_id == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['register_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php if (!empty($subcategories)): ?>
        <form method="POST">
            <input type="hidden" name="category_id" value="<?= htmlspecialchars($selected_category_id) ?>">

            <div class="accordion" id="subcategoryAccordion">
                <?php $index = 0; foreach ($subcategories as $subcategory => $questionList): ?>
                    <div class="card">
                        <div class="card-header bg-info text-white" id="heading<?= $index ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-white" type="button" data-toggle="collapse" data-target="#collapse<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $index ?>">
                                    <?= htmlspecialchars($subcategory) ?>
                                </button>
                            </h5>
                        </div>

                        <div id="collapse<?= $index ?>" class="collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="heading<?= $index ?>" data-parent="#subcategoryAccordion">
                            <div class="card-body">
                                <?php foreach ($questionList as $q): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="question_ids[]" value="<?= $q['id'] ?>" id="q<?= $q['id'] ?>">
                                        <label class="form-check-label" for="q<?= $q['id'] ?>">
                                            <?= htmlspecialchars($q['question']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php $index++; endforeach; ?>
            </div>

            <button type="submit" name="save_bank" class="btn btn-primary mt-3">💾 Save Question Set</button>
        </form>
    <?php elseif (!empty($selected_category_id)): ?>
        <div class="alert alert-warning">No subcategories/questions found under this category.</div>
    <?php endif; ?>
</main>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" role="dialog" aria-labelledby="addQuestionLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" class="modal-content">
            <input type="hidden" name="new_question" value="1">
            <input type="hidden" name="category_id" value="<?= htmlspecialchars($selected_category_id) ?>">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">➕ Add New Question</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Subcategory</label>
                    <input type="text" name="subcategory" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success">Save Question</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>


</body>
</html>
