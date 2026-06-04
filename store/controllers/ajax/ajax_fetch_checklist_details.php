<?php
include 'connection.php';
include '../../includes/functions.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
  echo "<div class='alert alert-warning'>Invalid ID</div>";
  exit;
}

// Get main checklist metadata
$meta = mysqli_query($conn, "
  SELECT fcs.festive_date, fcs.s1, fcs.s1_created_on, r.register_name
  FROM festive_checklist_for_store fcs
  JOIN registers r ON fcs.festive_category_id = r.id
  WHERE fcs.id = $id
");
if (!$meta || mysqli_num_rows($meta) === 0) {
  echo "<div class='alert alert-danger'>Record not found.</div>";
  exit;
}
$header = mysqli_fetch_assoc($meta);
$employee = fetch_employeename_via_employee_code($conn, $header['s1']);
$created_on = date('d-m-Y h:i A', strtotime($header['s1_created_on']));
$festive_date = date('d-m-Y', strtotime($header['festive_date']));
$category = html_entity_decode($header['register_name']);


echo "<div class='mb-3'>";
echo "<div class='row'>";
echo "  <div class='col-md-6'><h5 class='text-danger'><b>$category</b></h5></div>";
echo "  <div class='col-md-6 text-right'><b>Created By :</b> $employee</div>";
echo "<div class='col-md-6 mt-2'><b>Festive Date :</b> $festive_date</div>";
echo "  <div class='col-md-6 text-right'><b>Created On :</b> $created_on</div>";

echo "</div>";

echo "</div>";


// Get questions and answers
$sql = "
SELECT q.subcategory, q.question, fcd.answer
FROM festive_checklist_for_store_details fcd
JOIN festive_question_bank_set fb ON fb.id = fcd.question_id
JOIN questions q ON fb.question_id = q.id
WHERE fcd.festive_checklist_for_store_id = $id AND fcd.status = 1
ORDER BY q.subcategory
";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) === 0) {
  echo "<div class='alert alert-warning'>No question answers found.</div>";
  exit;
}

// Group by subcategory
$grouped = [];
while ($row = mysqli_fetch_assoc($res)) {
  $grouped[$row['subcategory']][] = $row;
}

echo "<div class='scrollbar' style='max-height: 530px; overflow-y: auto;'>";
// Display in table format
foreach ($grouped as $sub => $qs) {
  echo "<div class='card'>";
  echo "<div class='card-header'><b>" . htmlspecialchars($sub) . "</b></div>";
  echo "<div class='card-body p-0'>";
  echo "<table class='table table-bordered table-sm mb-0'>";
  echo "<thead><tr><th style='width:5%'>#</th><th>Question</th><th style='width:25%'>Answer</th></tr></thead><tbody>";
  $i = 1;
  foreach ($qs as $q) {
    $answerLabel = match((int)$q['answer']) {
      1 => "<span class='answer-yes'>Yes</span>",
      2 => "<span class='answer-no'>No</span>",
      3 => "<span class='answer-na'>Not Applicable</span>",
      default => "<span class='text-muted'>—</span>"
    };
    echo "<tr>
            <td>{$i}</td>
            <td>" . htmlspecialchars($q['question']) . "</td>
            <td>{$answerLabel}</td>
          </tr>";
    $i++;
  }
  echo "</tbody></table></div></div>";
}
echo "</div>";