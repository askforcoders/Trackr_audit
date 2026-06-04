<?php
include 'connection.php';
$c = $_GET['c'];

echo '<tr id="row_' . $c . '">';
echo '<td colspan="5">';

echo "<div class='form-group row'>";
echo '<div class="col-md-6">';
echo '<label><strong>Key Activity:</strong></label>';
echo '<textarea class="form-control" name="key_activity[]" id="key_activity_' . $c . '" rows="1"></textarea>';
echo '</div>';

echo '<div class="col-md-6">';
echo '<label><strong>Maximum Marks:</strong></label>';
echo '<input class="form-control" type="number" min="0" name="maximum_marks[]" id="maximum_marks_' . $c . '"/>';
echo '</div>';
echo '</div>';

echo "<div class='form-group row'>";
echo '<div class="col-md-12">';
echo '<label><strong>Audit Parameter:</strong></label>';
echo '<textarea class="form-control" name="audit_parameter[]" id="audit_parameter_' . $c . '" rows="2"></textarea>';
echo '</div>';
echo '</div>';

echo '<div class="form-group mt-2">';
echo '<button type="button" class="btn btn-sm btn-danger remove" onclick="remove_line(' . $c . ');" id="row_rem_' . $c . '" style="float:right">Remove</button>';
echo '</div>';

echo '<div class="form-group mt-2">';
echo '<div class="col-md-6">';
echo '<label><strong>Rating Field:</strong></label>';
echo '<input class="form-control" type="text"  name="reating_text[]" id="reating_text_' . $c . '"/>';
echo '</div>';
echo '<div class="col-md-6">';
echo '<label><strong>Score:</strong></label>';
echo '<input class="form-control" type="number" min="0" name="score[]" id="score_' . $c . '"/>';
echo '</div>';
echo '</div>';
echo '<div class="form-group mt-2">';
echo '<button type="button" class="btn btn-sm btn-danger remove_reating" onclick="remove_reating(' . $c . ');" id="row_reating_' . $c . '"              style="float:right">Remove</button>';
echo '</div>';

echo '</td>';
echo '</tr>';
?>