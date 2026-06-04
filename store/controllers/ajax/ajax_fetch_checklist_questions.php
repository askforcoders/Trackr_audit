<?php
include 'connection.php';

//     header('Content-Type: text/html; charset=UTF-8');
    $cat = intval($_POST['festive_category_id']);


    // fetch the category name
    $catRes = mysqli_query($conn, "SELECT register_name FROM registers WHERE id = {$cat} LIMIT 1");
    $catRow = mysqli_fetch_assoc($catRes);
    $catName = html_entity_decode($catRow['register_name'] ?? 'Questions');


    echo "<h5 align='center'><b>".$catName."</b></h5><br>";
    // fetch questions + subcategories
    $sql = "
      SELECT q.id, q.question, q.subcategory,f.id AS festive_question_bank_set_id
      FROM festive_question_bank_set f
      JOIN questions q ON f.question_id = q.id
      WHERE f.category_id = $cat
        AND f.status= 1
      ORDER BY q.subcategory, q.id
    ";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        echo "<div class='alert alert-danger'>DB error: " . mysqli_error($conn) . "</div>";
        exit;
    }
    if (mysqli_num_rows($res) === 0) {
        echo "<div class='alert alert-warning'>No questions found for “{$catName}”.</div>";
        exit;
    }

    // group by subcategory
    $groups = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $groups[$r['subcategory']][] = $r;
    }

  
    echo "<input type='hidden' name='save_answers' value='1'>";
    echo "<input type='hidden' name='category_id'  value='{$cat}'>";

    // one card per subcategory
    foreach ($groups as $subcat => $questions) {
        $subEsc = htmlspecialchars($subcat);
        echo "<div class='card mb-3'>";
        echo "  <div class='card-header'><strong>{$subEsc}</strong></div>";
        echo "  <div class='card-body p-0'>";
        echo "    <table class='table table-bordered table-sm mb-0'>";
        echo "      <thead>
                  <tr>
                    <th style='width:5%'>#</th>
                    <th>Question</th>
                    <th style='width:25%'>Answer</th>
                  </tr>
                </thead>";
        echo "      <tbody>";
        $i = 1;
        foreach ($questions as $q) {
            $qid  = (int)$q['festive_question_bank_set_id'];
            $text = htmlspecialchars($q['question']);
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$text}</td>
                    <td>
                      <label class='mr-3'>
                        <input type='radio' name='answer[{$qid}]' value='1'> Yes
                      </label>
                      <label>
                        <input type='radio' name='answer[{$qid}]' value='2' checked> No
                      </label>&nbsp
                      <label>
                        <input type='radio' name='answer[{$qid}]' value='3' > Not Applicable
                      </label>
                      <input type='hidden' name='question_id[]' value='{$qid}'>
                    </td>
                  </tr>";
            $i++;
        }
        echo "      </tbody>";
        echo "    </table>";
        echo "  </div>"; // card-body
        echo "</div>";   // card
    }


    exit;















// $category_id = $_POST['category_id'] ?? 0;
// $category_id = (int) $category_id;

//     $sql = "SELECT * FROM festive_question_bank_set WHERE `category_id` = $sub_category_id AND status = 1";
// $res = mysqli_query($conn, $sql);
// $count = 1;

// if (mysqli_num_rows($res) > 0) {
//     echo '<div class="card">';
//     echo '<div class="card-body">';
//     echo '<table class="table table-bordered table-striped">';
//     echo '
//         <thead>
//             <tr>
//                 <th style="width: 5%;">#</th>
//                 <th style="width: 45%;">Question</th>
//                 <th style="width: 25%;">Answer</th>
//             </tr>
//         </thead>
//         <tbody>
//     ';

//     while ($row = mysqli_fetch_assoc($res)) {
//         echo '<tr>';
//         echo '<td>' . $count . '</td>';
//         echo '<td>' . htmlspecialchars($row['question']) . '</td>';
//         echo '<td>
//                 <label><input type="radio" name="answer[' . $row['id'] . ']" value="1" > Yes</label>
//                 <label><input type="radio" name="answer[' . $row['id'] . ']" value="0" checked > No</label>
//               </td>';
//         echo '</tr>';

//         echo '<input type="hidden" name="question_id[]" value="' . $row['id'] . '">';

//         $count++;
//     }

//     echo '</tbody></table>';
//     echo '</div></div>'; // close card-body and card
// } else {
//     echo "<div class='alert alert-warning'>No questions found for this department.</div>";
// }










?>