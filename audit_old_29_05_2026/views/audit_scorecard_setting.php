<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Audit Score Card</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        body {
            background: #f4f6f9;
        }

        .page-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            padding: 18px;
            margin-bottom: 20px;
        }

        .page-title-box {
            background: #fff;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 18px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }

        .pageHeading {
            margin: 0;
            font-weight: 700;
            color: #1f2937;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 4px;
        }

        .nav-tabs {
            border-bottom: 0;
            background: #fff;
            padding: 8px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            margin-bottom: 18px;
        }

        .nav-tabs .nav-link {
            border: 0;
            border-radius: 8px;
            color: #6b7280;
            font-weight: 600;
        }

        .nav-tabs .nav-link.active {
            background: #91171f;
            color: #fff;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 12px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
        }

        .table-box {
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            overflow: hidden;
            background: #fff;
        }

        .table thead th {
            background: #f9fafb;
            color: #374151;
            /* font-size: 13px; */
            text-transform: uppercase;
            /* white-space: nowrap; */
             white-space: normal !important;
             
            border-bottom: 1px solid #e5e7eb;
        }

        .table td {
            /* vertical-align: middle; */
            /* font-size: 14px; */
        }

        .rating-badge {
            display: inline-block;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            margin: 2px;
            color: #374151;
        }

        .rating-score {
            font-weight: 700;
            color: #91171f;
        }

        .btn-theme {
            background: #91171f;
            color: #fff;
            border: 0;
        }

        .btn-theme:hover {
            background: #7a1118;
            color: #fff;
        }

        .edit-icon {
            cursor: pointer;
            width: 22px;
        }

        .modal-content {
            border-radius: 14px;
            border: 0;
        }

        .modal-header {
            background: #91171f;
            color: #fff;
            border-radius: 14px 14px 0 0;
        }

        .modal-header .close {
            color: #fff;
            opacity: 1;
        }

        .rating-edit-row {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        @media(max-width: 767px) {
            main {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .page-card {
                padding: 12px;
            }

            .btn-block-mobile {
                width: 100%;
                margin-bottom: 8px;
            }

            .table-responsive {
                font-size: 13px;
            }

    .table td,
    .table th {
        font-size: 14px;
        /* padding: 8px 6px; */
    }

  .rating-badge {
        display: inline-block;
        margin-bottom: 4px;
    }

    .table {
        table-layout: auto;
    }
        }


        .table-box {
    overflow-x: auto;
}


.table {
    table-layout: fixed;
    width: 100%;
}

.table td,
.table th {
    white-space: normal !important;
    word-wrap: break-word;
    word-break: break-word;
    vertical-align: top;
}
    </style>
</head>

<body>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4 mt-3" style="margin-bottom:100px;">

    <div class="page-title-box">
        <h1 class="pageHeading h2">Audit ScoreCard Parameter Setting</h1>
        <div class="page-subtitle">Create, manage and update audit ScoreCard with rating scores</div>
    </div>

    <ul class="nav nav-tabs nav-justified">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#home">
                Create Data
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#menu1">
                Existing Data
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <!-- CREATE TAB -->
        <div id="home" class="tab-pane active">

            <div class="page-card">
                <form id="questionCreateForm"
                      action="../controllers/questions_add.php"
                      method="post"
                      enctype="multipart/form-data"
                      autocomplete="off">

                    <div class="form-group row">
                        <label class="form-label col-md-3">Select Department</label>
                         <div class="col-md-9">
                        <select class="form-control" name="dept_id" id="dept_id" required>
                            <option value="">Select Department</option>
                            <?php
                            $sql = 'SELECT * FROM departments WHERE status="1"';
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_array($result)) {
                                echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
                            }
                            ?>
                        </select>
                        </div>
                    </div>

                    <!-- <div class="section-title mt-4">
                        Add Audit Parameters
                    </div> -->

                    <div class="table-responsive table-box">
                        <table class="table table-sm mb-0">
                            <tbody id="table_block"></tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-9">
                            <button class="btn btn-theme btn-block" type="submit">
                                Submit
                            </button>
                        </div>

                        <div class="col-md-3">
                            <button type="button" class="btn btn-secondary btn-block" onclick="add_line();">
                                + Add More Line
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

















        
        <!-- EXISTING DATA TAB -->
        <div id="menu1" class="tab-pane fade">

            <!-- <div class="page-card"> -->
                <!-- <div class="section-title">Existing Audit Parameters</div> -->

                <div class="table-responsive table-box p-2" >
                    <table class="table table-sm table-hover mb-0 " id="example" style="width:100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Functional Area</th>
                            <th>Key Activity</th>
                            <th>Audit Parameter</th>
                            <th>Rating Details</th>
                            <th class="text-center">Edit</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php
                        $c = 1;
                        $sql = 'SELECT * FROM questions_audit WHERE status="1" ORDER BY id DESC';
                        $result = mysqli_query($conn, $sql);

                        while ($row = mysqli_fetch_array($result)) {

                            $id = $row['id'];
                            $dept_id = $row['dept_id'];
                            $dept = singleRowFromTable($conn, "SELECT * FROM departments WHERE id='$dept_id'", "name");

                            $key_activity = $row['key_activity'];
                            $audit_parameter = $row['audit_parameter'];
                            $rating = $row['rating'];

                            $rating_for_js = htmlspecialchars($rating, ENT_QUOTES);
                            $escaped_rating = addslashes($rating_for_js);

                            echo '<tr>';
                            echo '<td>' . $c . '</td>';
                            echo '<td>' . htmlspecialchars($dept) . '</td>';
                            echo '<td>' . html_entity_decode($key_activity) . '</td>';
                            echo '<td>' . html_entity_decode($audit_parameter) . '</td>';

                            // echo '<td>';
                            // $rating_data = json_decode($rating, true);

                            // if (is_array($rating_data) && !empty($rating_data)) {
                            //     foreach ($rating_data as $rt) {
                            //         $label_text = htmlspecialchars($rt['label_text'] ?? '');
                            //         $score = htmlspecialchars($rt['score'] ?? '');

                            //         echo '<span class="rating-badge">';
                            //         echo $label_text . ' : <span class="rating-score">' . $score . '</span>';
                            //         echo '</span>';
                            //     }
                            // } else {
                            //     echo '<span class="text-muted">No rating</span>';
                            // }
                            // echo '</td>';


                            $rating_data = json_decode($rating, true);
                            $rating_html = '<select class="form-control rating_section">';
                            if (is_array($rating_data) && !empty($rating_data)) {
                                foreach ($rating_data as $rt) {
                                    $label_text = $rt['label_text'] ?? '';
                                    $score = $rt['score'] ?? '';
                                    $rating_html .= '
                                <div class="mb-1">
                                  <option>' . $label_text . '(' . $score . ')</option>
                                </div>
                                ';
                                }
                            $rating_html.='</select>';
                            } else {
                                 $rating_html='<span class="text-muted">No rating</span>';
                            }


                             echo '<td>' . $rating_html . '</></td>';

                            $edit_modal_params_string = "'$id','$dept_id','" . addslashes($key_activity) . "','" . addslashes($audit_parameter) . "','" . $escaped_rating . "'";

                            echo '<td class="text-center">
                                    <img src="../img/edit.png"
                                         class="edit-icon"
                                         data-toggle="modal"
                                         data-target="#myModal"
                                         onclick="openModel(' . $edit_modal_params_string . ')">
                                  </td>';

                            echo '</tr>';

                            $c++;
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            <!-- </div> -->

        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Audit Parameter</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <form id="questionUpdateForm"
                          action="../controllers/questions_update.php"
                          method="POST"
                          autocomplete="off">

                        <input type="hidden" name="id_E" id="id_E">

                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select class="form-control" name="dept_id_E" id="dept_id_E" required>
                                <option value="">Select Department</option>
                                <?php
                                $sql = 'SELECT * FROM departments WHERE status="1"';
                                $result = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_array($result)) {
                                    echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Key Activity</label>
                            <textarea id="key_activity_E"
                                      name="key_activity_E"
                                      rows="3"
                                      class="form-control"
                                      required></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Audit Parameter</label>
                            <textarea id="audit_parameter_E"
                                      name="audit_parameter_E"
                                      rows="3"
                                      class="form-control"
                                      required></textarea>
                        </div>

                        <div class="section-title mt-4">
                            Rating Section
                        </div>

                        <div id="rating_edit_block"></div>

                        <div class="row mt-3">
                            <div class="col-md-9">
                                <button type="submit" class="btn btn-theme btn-block">
                                    Update
                                </button>
                            </div>

                            <div class="col-md-3">
                                <button type="button"
                                        class="btn btn-secondary btn-block"
                                        onclick="add_edit_rating_row()">
                                    + Add Rating
                                </button>
                            </div>
                        </div>

                    </form>

                </div>

            </div>
        </div>
    </div>

</main>

<?php include '../includes/footer.php'; ?>

<script>
    var c = 1;

    $(document).ready(function () {

        $('#example').DataTable({
            responsive: true,
            pageLength: 10,
            ordering: true
        });

        $('#dept_id').select2({
            placeholder: "Select Department",
            allowClear: true,
            width: '100%'
        });

        $('#dept_id_E').select2({
            placeholder: "Select Department",
            allowClear: true,
            width: '100%'
        });

        load_first_line();
    });

    function load_first_line() {
        $.ajax({
            data: { c: c },
            type: "GET",
            url: "../controllers/ajax/ajax_get_lines_of_form_dynamically_FGA_questions.php",
            success: function (data) {
                $("#table_block").append(data);
            }
        });
    }

    function add_line() {
        c++;

        $.ajax({
            data: { c: c },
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

    function openModel(id, dept_id, key_activity, audit_parameter, rating_for_js) {

        $('#id_E').val(id);
        $('#dept_id_E').val(dept_id).trigger('change');
        $('#key_activity_E').val(key_activity);
        $('#audit_parameter_E').val(audit_parameter);
        $('#rating_edit_block').html('');

        try {
            if (rating_for_js && rating_for_js !== 'null' && rating_for_js !== 'undefined') {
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
            console.log("Rating JSON error:", err);
        }
    }

  
    function add_rating_row(id) {

    var html = '';

    html += '<div class="input-group mb-2 rating_row_' + id + '">';

    // LABEL
    html += '<div class="input-group-prepend">';
    html += '<span class="input-group-text">Label</span>';
    html += '</div>';

    html += '<input type="text" ';
    html += 'class="form-control" ';
    html += 'name="label_text[' + id + '][]" ';
    html += 'placeholder="Enter Label">';

    // SCORE
    html += '<div class="input-group-prepend">';
    html += '<span class="input-group-text">Score</span>';
    html += '</div>';

    html += '<input type="number" ';
    html += 'class="form-control" ';
    html += 'name="score[' + id + '][]" ';
    html += 'placeholder="Enter Score">';

    // REMOVE BUTTON
    html += '<div class="input-group-append">';
    html += '<button type="button" ';
    html += 'class="btn btn-danger" ';
    html += 'onclick="remove_rating_row(this)">';

    html += '<i class="fa fa-times"></i>';
    html += '</button>';
    html += '</div>';

    html += '</div>';

    $("#rating_block_" + id).append(html);
}

    function remove_rating_row(btn) {
        // $(btn).closest('.row').remove();
        $(btn).closest('.input-group').remove();
    }




    function add_edit_rating_row(
    label_text = '',
    score = ''
) {

    label_text = String(label_text).replace(/"/g, '&quot;');

    var html = '';

    html += '<div class="input-group mb-2 rating_edit_row">';

    // LABEL
    html += '<div class="input-group-prepend">';
    html += '<span class="input-group-text">Label</span>';
    html += '</div>';

    html += '<input type="text" ';
    html += 'class="form-control" ';
    html += 'name="label_text_E[]" ';
    html += 'placeholder="Enter Label" ';
    html += 'value="' + label_text + '">';

    // SCORE
    html += '<div class="input-group-prepend">';
    html += '<span class="input-group-text">Score</span>';
    html += '</div>';

    html += '<input type="number" ';
    html += 'class="form-control" ';
    html += 'name="score_E[]" ';
    html += 'placeholder="Enter Score" ';
    html += 'value="' + score + '">';

    // REMOVE BUTTON
    html += '<div class="input-group-append">';
    html += '<button type="button" ';
    html += 'class="btn btn-danger" ';
    html += 'onclick="remove_edit_rating_row(this)">';

    html += '<i class="fa fa-times"></i>';
    html += '</button>';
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
                form.submit();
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
                form.submit();
            }
        });
    });
</script>

</body>
</html>