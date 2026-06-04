<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Audit Parameters</title>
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
            <h1 class="pageHeading h2">Audit Parameter Master</h1>
        </div>


        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Create Data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Existing data</a>
            </li>

        </ul>


        <div class='tab-content'>
            <div id='home' class='tab-pane in active'>

                <form id="questionCreateForm" class='form-horizontal'
                    action='../controllers/question_add_edit_delete.php' method='post' enctype="multipart/form-data"
                    autocomplete="off">
                    <br>
                    <input type="hidden" name="action" value="add">
                    <div class='form-group row'>
                        <!-- <div class='col-md-1'></div> -->
                        <div class='col-md-3'><label class='control-label' for='uom'><b>Select Department</b></label>
                        </div>
                        <div class='col-md-9'>
                            <select class='form-control' name='dept_id' id='dept_id'>
                                <option value=''>select</option>
                                <?php
                                $sql = 'SELECT * FROM  departments WHERE `status`="1"';
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_array($result)) {
                                    $id = $row['id'];
                                    echo '<option value="' . $id . '">' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class='form-group row'>
                        <!-- <div class='col-md-1'></div> -->
                        <div class='col-md-12'><label class='control-label' for='uom'><b>Add Audit
                                    Parameters</b></label>
                        </div>
                    </div>

                    <table class='table' style="border: 2px solid #ececec; border-radius: 5px;">
                        <tbody id='table_block'></tbody>
                    </table>

                    <div class="form-group row">
                        <div class="col-md-10">
                            <button class="btn btn-block" style="background-color:#91171f;color:#fff"
                                type="submit">Submit</button>
                        </div>
                        <div class="col-md-2">
                            <span class="btn btn-secondary btn-block" onclick="add_line();">+ Add More Line</span>
                        </div>
                    </div>
                </form>


                <script>
                    var c = 1;
                    $(document).ready(function () {
                        $('#example').DataTable();
                        $.ajax({
                            data: {
                                c: c
                            },
                            type: "GET",
                            url: "../controllers/ajax/ajax_get_lines_of_form_dynamically_FGA_questions.php",
                            success: function (data) {
                                $("#table_block").append(data);
                            }
                        });

                        $('#dept_id').select2({
                            placeholder: "Select Department",
                            allowClear: true,
                            width: '100%'
                        });

                        $('#dept_id_E').select2({
                            placeholder: "Select Department",
                            width: '100%'
                        });

                        $('.rating_section').select2({
                            placeholder: "Select Rating Section",
                            width: '100%'
                        });


                    });

                    function add_line() {
                        c++;
                        // alert(c);
                        $.ajax({
                            data: {
                                c: c
                            },
                            type: "GET",
                            url: "../controllers/ajax/ajax_get_lines_of_form_dynamically_FGA_questions.php",
                            success: function (data) {
                                $("#table_block").append(data);
                            }
                        });
                    }

                    function remove_line(id) {
                        $("#row_" + id).remove();
                    }

                    function remove_reating(id) {
                        $("#row_" + id).remove();
                    }
                </script>
            </div>

            <br>

            <div id='menu1' class='tab-pane fade'>
                <table class='table table-sm' id='example'>
                    <thead>
                        <th>#</th>
                        <th>Functional Area</th>
                        <th>Key Activity</th>
                        <th>Audit Parameter</th>
                        <!-- <th>Maximum Marks</th> -->
                        <th>Rating Details</th>
                        <th>Edit</th>
                        <!-- <th>Action</th> -->
                    </thead>

                    <tbody>
                        <!--- // ************************************************************ -->
                        <?php
                        $c = 1;
                        $sql = 'SELECT * FROM `questions_audit` WHERE `status`="1" ORDER BY id DESC';
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            $id = $row['id'];
                            $status = $row['status'];
                            $dept_id = $row['dept_id'];
                            $dept = singleRowFromTable($conn, "SELECT * FROM departments WHERE id='$dept_id'", "name");
                            $key_activity = $row['key_activity'];
                            $audit_parameter = $row['audit_parameter'];
                            $maximum_marks = $row['maximum_marks'];
                            $rating_for_js = htmlspecialchars($row['rating'], ENT_QUOTES);
                            $rating = $row['rating'];

                            echo '<tr>';
                            echo '<td>' . $c . '</td>';
                            echo '<td>' . $dept . '</td>';
                            echo '<td>' . $row['key_activity'] . '</td>';
                            echo '<td>' . $row['audit_parameter'] . '</td>';
                            // echo '<td>' . $row['maximum_marks'] . '</td>';

                            $rating_data = json_decode($rating, true);
                            $rating_html = '';
                            if (is_array($rating_data) && !empty($rating_data)) {
                                
                                foreach ($rating_data as $rt) {
                                    $label_text = $rt['label_text'] ?? '';
                                    $score = $rt['score'] ?? '';
                                    $rating_html .= '
                                    <option value="' . $score . '">
                                        ' . $label_text . ' (' . $score . ')
                                    </option>';
                                }
                            }

                            echo '<td>
                                <select class="form-control rating_section">
                                    ' . $rating_html . '
                                </select>
                            </td>';
                            $c++;
                            // $edit_modal_params_string = "'$id','$dept_id','$key_activity','$audit_parameter','$maximum_marks','$status'";
                            // $escaped_rating = addslashes($rating_for_js);
                            $escaped_rating = htmlspecialchars($rating, ENT_QUOTES, 'UTF-8');
                            $edit_modal_params_string = "'$id','$dept_id','" . addslashes($key_activity) . "','" . addslashes($audit_parameter) . "','" . $escaped_rating . "'";

                            $edit_modal_params = 'openModel(' . $edit_modal_params_string . ')';
                            echo '<td><img src="../img/edit.png" width="20px" data-toggle="modal" data-target="#myModal" onclick="' . $edit_modal_params . '"></td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!--// for tab-content  -->
        </div>


        <!-- The Modal -->
        <div class='modal' id='myModal'>
            <div class='modal-dialog modal-lg'>
                <div class='modal-content'>
                    <!-- Modal Header -->
                    <div class='modal-header'>
                        <h4 class='modal-title'>Questions Edit</h4>
                        <button type='button' class='close' data-dismiss='modal'>&times;</button>
                    </div>

                    <!-- Modal Body -->
                    <div class='modal-body'>
                        <form class='form' id="questionUpdateForm" action='../controllers/question_add_edit_delete.php'
                            method='POST' autocomplete='off'>
                            <input type='hidden' class='form-control' name='id_E' id='id_E'>
                            <input type='hidden' name='action' value="edit">
                            <!-- Department -->
                            <div class='row mt-3'>
                                <div class='col-md-4'>
                                    <label><b>Department</b></label>
                                </div>
                                <div class='col-md-8'>
                                    <select class='form-control' name='dept_id_E' id='dept_id_E'>
                                        <option value=''>select</option>
                                        <?php
                                        $sql = 'SELECT * FROM departments WHERE status="1"';
                                        $result = mysqli_query($conn, $sql);
                                        while ($row = mysqli_fetch_array($result)) {
                                            $id = $row['id'];
                                            echo '<option value="' . $id . '">' . $row['name'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Key Activity -->
                            <div class='row mt-3'>
                                <div class='col-md-4'>
                                    <label><b>Key Activity</b></label>
                                </div>

                                <div class='col-md-8'>
                                    <textarea id='key_activity_E' name='key_activity_E' rows='3'
                                        class='form-control'></textarea>
                                </div>
                            </div>

                            <!-- Audit Parameter -->
                            <div class='row mt-3'>
                                <div class='col-md-4'>
                                    <label><b>Audit Parameter</b></label>
                                </div>

                                <div class='col-md-8'>
                                    <textarea id='audit_parameter_E' name='audit_parameter_E' rows='3'
                                        class='form-control'></textarea>
                                </div>
                            </div>

                            <!-- Maximum Marks -->
                            <!-- <div class='row mt-3'>
                                <div class='col-md-4'>
                                    <label><b>Maximum Marks</b></label>
                                </div>

                                <div class='col-md-8'>
                                    <input type='number' class='form-control' name='maximum_marks_E'
                                        id='maximum_marks_E' placeholder='Enter Maximum Marks'>
                                </div>
                            </div> -->


                            <!-- Rating Section -->
                            <div class='row mt-4'>
                                <div class='col-md-12'>
                                    <h5><b>Rating Section</b></h5>
                                </div>
                            </div>
                            <div id="rating_edit_block"></div>

                            <div class="row mt-2">
                                <div class="col-md-12">
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class='form-froup row mt-2'>
                                <div class='col-md-10'>
                                    <button type='submit' class='btn btn-primary btn-block'>
                                        Submit
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-secondary btn-block"
                                        onclick="add_edit_rating_row()">
                                        + Add
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>


        <script>
            // function openModel(id, dept_id, key_activity, audit_parameter, maximum_marks) {
            //     $('#id_E').val(id);
            //     $('#dept_id_E').val(dept_id);
            //     $('#key_activity_E').val(key_activity);
            //     $('#audit_parameter_E').val(audit_parameter);
            //     $('#maximum_marks_E').val(maximum_marks);
            // }

            function openModel(
                id,
                dept_id,
                key_activity,
                audit_parameter,
                // maximum_marks,
                rating_for_js
            ) {
                $('#id_E').val(id);
                // $('#dept_id_E').val(dept_id);
                $('#dept_id_E').val(dept_id).trigger('change.select2');
                $('#key_activity_E').val(key_activity);
                $('#audit_parameter_E').val(audit_parameter);
                // $('#maximum_marks_E').val(maximum_marks);
                $('#rating_edit_block').html('');

                try {
                    if (rating_for_js && rating_for_js !== 'null' && rating_for_js !== 'undefined' && rating_for_js !== '') {
                        var ratings = JSON.parse(rating_for_js);
                        if (ratings && ratings.length > 0) {
                            ratings.forEach(function (item) {
                                add_edit_rating_row(
                                    item.label_text || '',
                                    item.score || ''
                                );
                            });
                        }
                    }
                } catch (err) {
                    console.log("Error parsing rating JSON:", err);
                }
            }
        </script>


        <script>
            function add_rating_row(id) {
                var html = '';
                html += '<div class="rating_row_' + id + ' row mb-2">';
                html += '<div class="col-md-5">';
                html += '<div class="input-group">';
                html += '<div class="input-group-prepend">';
                html += '<span class="input-group-text">Label</span>';
                html += '</div>';
                html += '<input type="text" class="form-control" name="label_text[' + id + '][]" placeholder="label name">';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-5">';
                html += '<div class="input-group">';
                html += '<div class="input-group-prepend">';
                html += '<span class="input-group-text">Score</span>';
                html += '</div>';
                html += '<input type="number" class="form-control" name="score[' + id + '][]" placeholder="Score">';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-2">';
                // html += '<button type="button" class="btn btn-danger btn-block" onclick="remove_rating_row(this)">Remove</button>';
                html += '<img src="../img/cancel.png" width="25px" onclick="remove_rating_row(this)" style="cursor:pointer;">';
                html += '</div>';
                html += '</div>';
                $("#rating_block_" + id).append(html);
            }

            function remove_rating_row(btn) {
                $(btn).closest('.row').remove();
            }



            function add_edit_rating_row(
                label_text = '',
                score = ''
            ) {
                var html = '';
                html += '<div class="input-group mb-2 rating_edit_row">';
                // Label (as input-group-prepend)
                html += '<div class="input-group-prepend">';
                html += '<span class="input-group-text">Label</span>';
                html += '</div>';

                html += '<input type="text" ';
                html += 'class="form-control" ';
                html += 'name="label_text_E[]" ';
                html += 'placeholder="Label" ';
                html += 'value="' + label_text.replace(/"/g, '&quot;') + '">';

                // Score (as input-group-prepend)
                html += '<div class="input-group-prepend">';
                html += '<span class="input-group-text">Score</span>';
                html += '</div>';

                html += '<input type="number" ';
                html += 'class="form-control" ';
                html += 'name="score_E[]" ';
                html += 'placeholder="Score" ';
                html += 'value="' + score + '">';

                // Remove button
                html += '<div class="input-group-append ml-2">';
                html += '<img src="../img/cancel.png" height="25px" onclick="remove_edit_rating_row(this)" style="cursor:pointer;">';
                html += '</div>';
                html += '</div>';
                $('#rating_edit_block').append(html);
            }
            function remove_edit_rating_row(btn) {
                $(btn).closest('.rating_edit_row').remove();
            }

            $('#questionUpdateForm').on('submit', function (e) {
                e.preventDefault();
                let form = this;
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to update this record?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    confirmButtonText: 'Yes, Update',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Updated!',
                            text: 'Record updated successfully.',
                            icon: 'success',
                            confirmButtonColor: '#91171f',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            form.submit();
                        });
                    }
                });
            });


            $('#questionCreateForm').on('submit', function (e) {
                e.preventDefault();
                if (!this.checkValidity()) {
                    this.reportValidity();
                    return false;
                }

                let form = this;
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to save this data?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#91171f',
                    cancelButtonColor: '#9FA6B2',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Saved!',
                            text: 'Data added successfully.',
                            icon: 'success',
                            confirmButtonColor: '#91171f',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            form.submit();
                        });
                    }
                });
            });
        </script>
    </main>

    <?php
    include '../includes/footer.php';
    ?>