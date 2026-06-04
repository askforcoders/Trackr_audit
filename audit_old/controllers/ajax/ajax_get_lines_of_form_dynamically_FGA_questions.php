<?php
include 'connection.php';

$c = $_GET['c'];
?>

<tr id="row_<?php echo $c; ?>">
   <td colspan="12">

      <div class="card shadow-sm mb-3 border">
         <div class="card-header" style="background-color:#91171f;color:#fff">
            <div class="d-flex justify-content-between">
               <h6 class="mb-0">
                  Audit Parameter <?php echo $c; ?>
               </h6>
               <img src="../img/cancel_white.png" width="25px" onclick="remove_line(<?php echo $c; ?>)" style="cursor:pointer;">
               <!-- <button type="button" class="btn btn-secondary btn-sm" onclick="remove_line(<?php echo $c; ?>)">
                  Remove
               </button> -->
            </div>
         </div>

         <div class="card-body">

            <div class="row">

               <div class="col-md-6 mb-3">
                  <label>
                     <b>Key Activity</b>
                  </label>

                  <textarea class="form-control" name="key_activity[]" rows="2"
                     placeholder="Enter Key Activity"></textarea>
               </div>

               <!-- <div class="col-md-6 mb-3">
                  <label>
                     <b>Maximum Marks</b>
                  </label>

                  <input type="number" class="form-control" name="maximum_marks[]" min="0"
                     placeholder="Enter Maximum Marks">
               </div> -->

               <div class="col-md-6 mb-3">
                  <label>
                     <b>Audit Parameter</b>
                  </label>

                  <textarea class="form-control" name="audit_parameter[]" rows="2"
                     placeholder="Enter Audit Parameter"></textarea>
               </div>

            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-3">
               <h6 class="mb-0">
                  Rating & Score Section
               </h6>

            </div>

            <div id="rating_block_<?php echo $c; ?>">

               <div class="row rating_row_<?php echo $c; ?> mb-2">
                  <div class="col-md-5">
                     <div class="input-group">
                        <div class="input-group-prepend">
                           <span class="input-group-text">Label</span>
                        </div>

                        <input type="text" class="form-control"
                           name="label_text[<?php echo $c; ?>][] autocomplete='off'" placeholder="Label name">

                     </div>
                  </div>

                  <div class="col-md-5">
                     <div class="input-group">
                        <div class="input-group-prepend">
                           <span class="input-group-text">Score</span>
                        </div>
                        <input type="number" class="form-control" name="score[<?php echo $c; ?>][]" placeholder="Score">
                     </div>
                  </div>
                  <div class="col-md-2">
                     <img src="../img/cancel.png" width="25px" onclick="remove_rating_row(this)" style="cursor:pointer;">
                     <!-- <button type="button" class="btn btn-danger btn-block" onclick="remove_rating_row(this)"> -->
                     <!-- Remove
                     </button> -->
                  </div>
               </div>

            </div>

            <button type="button" class="btn btn-info btn-sm mt-2" onclick="add_rating_row(<?php echo $c; ?>)" aling="right">
               + Add Rating
            </button>

            <!-- <div class="form-group">
               <label>Audit Rating</label>

               <div class="input-group mb-2">

                  <div class="input-group-prepend">
                     <span class="input-group-text">Label</span>
                  </div>
                  <input type="text" class="form-control" name="label_name[]" placeholder="Enter Label">

                  <div class="input-group-prepend">
                     <span class="input-group-text">Score</span>
                  </div>
                  <input type="number" class="form-control" name="score_value[]" placeholder="Enter Score">

               </div>
            </div> -->

         </div>
      </div>

   </td>
</tr>