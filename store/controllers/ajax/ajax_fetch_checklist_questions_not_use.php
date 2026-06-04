<?php
include 'connection.php';

$sub_category_id = $_POST['sub_category_id'] ?? 0;
$sub_category_id = (int) $sub_category_id;

    $sql = "SELECT * FROM festive_checklist WHERE festive_checklist_subcategory_id = $sub_category_id AND status = 1";
$res = mysqli_query($conn, $sql);
$count = 1;

if (mysqli_num_rows($res) > 0) {
    echo '<div class="card">';
    echo '<div class="card-body">';
    echo '<table class="table table-bordered table-striped">';
    echo '
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Question</th>
                <th style="width: 25%;">Answer</th>
            </tr>
        </thead>
        <tbody>
    ';

    while ($row = mysqli_fetch_assoc($res)) {
        echo '<tr>';
        echo '<td>' . $count . '</td>';
        echo '<td>' . htmlspecialchars($row['question']) . '</td>';
        echo '<td>
                <label><input type="radio" name="answer[' . $row['id'] . ']" value="1" > Yes</label>
                <label><input type="radio" name="answer[' . $row['id'] . ']" value="0" checked > No</label>
              </td>';
        echo '</tr>';

        echo '<input type="hidden" name="question_id[]" value="' . $row['id'] . '">';

        $count++;
    }

    echo '</tbody></table>';
    echo '</div></div>'; // close card-body and card
} else {
    echo "<div class='alert alert-warning'>No questions found for this department.</div>";
}
