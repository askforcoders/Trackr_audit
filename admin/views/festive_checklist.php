<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Festive Checklist</title>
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

        a {
            text-decoration-style: none;
        }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <!-- <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Festive Checklist</h1>


            <button class="btn float-right btn-sm mt-2"><a href="festive_checklist_subcategory.php"
                        class="btn float-right btn-sm" style="background-color:#dc3545; color:white; ">
                        Festive Checklist Subcategory Creation
                    </a>
                </button>

                <button class="btn float-right btn-sm mt-2"><a href="festive_checklist_category.php"
                        class="btn float-right btn-sm" style="background-color:#dc3545; color:white;">
                        Festive Checklist Category Creation
                    </a>
                </button>


        </div> -->

        <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom flex-wrap">
            <!-- Heading aligned left -->
            <h1 class="pageHeading h2 mb-2 mb-md-0">Festive Checklist</h1>

            <!-- Button group aligned right -->
            <div class="d-flex flex-column flex-md-row gap-2">

                <a href="festive_checklist_category.php" class="btn btn-sm"
                    style="background-color:#6b161d; color:white;">
                    + Festive Checklist Category Creation
                </a>
                &nbsp; &nbsp;
                <a href="festive_checklist_subcategory.php" class="btn btn-sm"
                    style="background-color:#6b161d; color:white;">
                    + Festive Checklist Subcategory Creation
                </a>
            </div>
        </div>



        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Festive Checklist Create</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Festive Checklist Existing data</a>
            </li>
        </ul>

        <div class="tab-content" id="auditTabsContent">

            <div id='home' class='tab-pane in active'>



                <form class='form-horizontal mt-4' action='../controllers/festive_checklist_add.php' method='post'
                    autocomplete="off">
                    <br>
                    <div class='form-group row'>

                        <div class="col-md-5">
                            <label for="category_id"><strong>Select Festive Checklist Category</strong></label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                <option value="">-- Select Category Area --</option>
                                <?php
                                $sql = mysqli_query($conn, "SELECT * FROM registers WHERE status = '1' AND register_category='3'");
                                while ($sto = mysqli_fetch_assoc($sql)) {
                                    echo "<option value='" . $sto['id'] . "'>" . $sto['register_name'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label for="sub_category_id"><strong>Select Festive Checklist Subcategory</strong></label>
                            <select class="form-control" id="sub_category_id" name="sub_category_id" required>
                                <option value="">-- Select Subcategory Area --</option>
                            </select>
                        </div>

                    </div>


                    <div class="form-group row">
                        <div class="col-md-12">
                            <label><strong>Question(s)</strong></label>
                            <div id="questionWrapper">
                                <div class="form-group row">
                                    <div class="col-md-10">
                                        <textarea name="questions[]" class="form-control main-question"
                                            placeholder="Enter question" rows="2" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="form-group row">
                        <div class="col-md-10">
                            <button type="submit" class="btn btn-block" id="submitBtn" name="submitBtn"
                                style="background-color:#dc3545; color:white;">
                                Submit
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn addQuestion btn-block"
                                style="background-color:#6c757d; color:white;">+ Add Row</button>
                        </div>
                    </div>
                </form>

            </div>

            <br>
            <div id='menu1' class='tab-pane fade'>

                <table class='table' id='example'>
                    <thead>
                        <th>#</th>
                        <th>Festive Checklist Category</th>
                        <th>Festive Checklist Subcategory</th>
                        <th>Question</th>
                        <!-- <th>Active Date</th>
                        <th>Inactive Date</th> -->
                        <th>Edit</th>
                        <th>Action</th>
                    </thead>

                    <tbody>
                        <?php
                        $c = 1;
                        $sql = 'SELECT * FROM `festive_checklist` WHERE `status`="1" ORDER BY id DESC';
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            $id = $row['id'];
                            $status = $row['status'];
                            $festive_checklist_category_id = $row['festive_checklist_category_id'];
                            $festive_checklist_category_name = singleRowFromTable($conn, "SELECT * FROM registers WHERE id='$festive_checklist_category_id' AND register_category='3' ", "register_name");
                            $festive_checklist_subcategory_id = $row['festive_checklist_subcategory_id'];
                            $festive_checklist_subcategory_name = singleRowFromTable($conn, "SELECT * FROM festive_checklist_subcategory WHERE id='$festive_checklist_subcategory_id'", "subcategory_name");

                            $question = $row['question'];
                            echo '<tr>';
                            echo '<td>' . $c . '</td>';
                            echo '<td>' . $festive_checklist_category_name . '</td>';
                            echo '<td>' . $festive_checklist_subcategory_name . '</td>';
                            echo '<td>' . $row['question'] . '</td>';

                            // echo '<td>' . ($row['active_date'] != '0000-00-00 00:00:00' ? $row['active_date'] : '_') . '</td>';
                            // echo '<td>' . ($row['inactive_date'] != '0000-00-00 00:00:00' ? $row['inactive_date'] : '_') . '</td>';
                        
                            // $edit_modal_params = 'openEditModal(' . $id . ')';
                            // echo '<td><button type="button" class="btn btn-sm " data-toggle="modal" data-target="#feltive_edit_model" onclick="' . $edit_modal_params . '"><img src="../img/edit.png" width="25px"></button></td>';
                        
                            echo "<td><img src='../img/edit.png' width='25px'  class='edit-btn' 
                                data-id='{$id}' 
                                data-festive_checklist_category_id='{$festive_checklist_category_id}' 
                                data-festive_checklist_subcategory_id='{$festive_checklist_subcategory_id}' 
                                data-question='{$row['question']}'
                               >
                                </td>";

                            echo '<td><a href="../controllers/festive_checklist_del.php?id=' . $id . '"><button type="button" id="remove_btn" class="btn btn-sm remove-btn" ><img src="../img/cancel.png" width=25px;></button></a></td>';
                            echo '</tr>';
                            $c++;
                        }
                        ?>
                    </tbody>
                </table>

                <script>
                    $(document).ready(function () {
                        $('#example').DataTable();
                    });

                    $(".edit-btn").click(function () {

                        var id = $(this).data("id");
                        var festive_checklist_category_id = $(this).data("festive_checklist_category_id");
                        var festive_checklist_subcategory_id = $(this).data("festive_checklist_subcategory_id");
                        var question = $(this).data("question");

                        // Set select2 initialization if not already
                        $('#edit_category_id').select2({ allowClear: true, width: '100%' });
                        $('#edit_sub_category_id').select2({ allowClear: true, width: '100%' });

                        // Set ID and question input
                        $("#edit_id").val(id);
                        $("#edit_question").val(question);

                        // Set category and trigger change for Select2 to reflect
                        $("#edit_category_id").val(festive_checklist_category_id).trigger('change');

                        // Load subcategories based on selected category
                        // After it's loaded, set the subcategory
                        // loadSubcategories(festive_checklist_category_id, festive_checklist_subcategory_id);
                        loadSubcategories(festive_checklist_category_id, selectedSubcategoryId = null)
                        $("#edit_sub_category_id").val(festive_checklist_subcategory_id);
                        // Show modal
                        $("#festive_edit_model").modal("show");

                        //                    var  festive_checklist_category_id=$(this).data("festive_checklist_category_id");
                        //   $('#edit_category_id').select2({
                        //                     allowClear: true,
                        //                     width: '100%'
                        //                 });


                        //                         $("#edit_id").val($(this).data("id"));
                        //                         $("#edit_category_id").val(festive_checklist_category_id);
                        //                         console.log(festive_checklist_category_id);

                        //                         loadSubcategories(festive_checklist_category_id, selectedSubcategoryId = null)
                        //                         $("#edit_sub_category_id").val($(this).data("festive_checklist_subcategory_id"));
                        //                         $("#edit_question").val($(this).data("question"));

                        //                         $("#festive_edit_model").modal("show");
                    });
                </script>
            </div>

        </div>



        <!-- The Modal -->
        <div class='modal' id='festive_edit_model'>

            <div class='modal-dialog modal-lg'>

                <div class='modal-content'>
                    <!-- Modal Header -->
                    <div class='modal-header'>
                        <h4 class='modal-title'>Festive Checklist Edit</h4>
                        <button type='button' class='close' data-dismiss='modal'>&times;</button>
                    </div>
                    <!-- Edit Modal body -->
                    <div class='modal-body'>
                        <form class='form' action='../controllers/festive_checklist_edit.php' method='POST'>
                            <!-- <input type='hidden' class='form-control' name='id_E' id='id_E'>
                              -->
                            <input type="hidden" name="id_E" id="edit_id">
                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label for="edit_category_id"><strong>Select Category</strong></label>
                                    <select class="form-control" id="edit_category_id" name="category_id" required>
                                        <?php
                                        $sql = mysqli_query($conn, "SELECT * FROM registers WHERE status = '1' AND register_category ='3'");
                                        while ($sto = mysqli_fetch_assoc($sql)) {
                                            echo "<option value='" . $sto['id'] . "'>" . $sto['register_name'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label for="edit_sub_category_id"><strong>Select Subcategory</strong></label>
                                    <select class="form-control" id="edit_sub_category_id" name="sub_category_id"
                                        required>
                                        <!-- <option value="">-- Select Subcategory Area --</option> -->
                                    </select>
                                </div>
                            </div>



                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label><strong>Question(s)</strong></label>
                                    <textarea name="edit_questions" id="edit_question" class="form-control"
                                        placeholder="Enter question" rows="1" required>
                                    </textarea>
                                </div>
                            </div>

                            <div class='form-group row'>
                                <div class='col-md-9'>
                                    <button type='submit' class='btn btn-block'
                                        style="background-color:#dc3545; color:white;">Update</button>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-secondary btn-block "
                                        data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () {
                $('#category_id').on('change', function () {
                    var categoryId = $(this).val();

                    if (categoryId != '') {
                        $.ajax({
                            url: '../../store/controllers/ajax/ajax_fetch_subcategories.php',
                            method: 'POST',
                            data: { category_id: categoryId },
                            success: function (data) {
                                $('#sub_category_id').html('<option value="">-- Select Subcategory Area --</option>' + data);
                            }
                        });
                    } else {
                        $('#sub_category_id').html('<option value="">-- Select Subcategory Area --</option>');
                    }
                });
            });
        </script>



        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const wrapper = document.getElementById('questionWrapper');
                const addButton = document.querySelector('.addQuestion');

                addButton.addEventListener('click', function () {
                    const newRow = document.createElement('div');
                    newRow.classList.add('form-group', 'row');

                    const col11 = document.createElement('div');
                    col11.classList.add('col-md-10');

                    const newTextarea = document.createElement('textarea');
                    newTextarea.name = 'questions[]';
                    newTextarea.className = 'form-control main-question';
                    newTextarea.placeholder = 'Enter question';
                    newTextarea.required = true;
                    newTextarea.rows = 2;

                    col11.appendChild(newTextarea);

                    const col1 = document.createElement('div');
                    col1.classList.add('col-md-2', 'd-flex', 'align-items-start');

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'btn btn-sm removeQuestion';
                    removeBtn.innerHTML = '<img src="../img/cancel.png" width="25px">';
                    col1.appendChild(removeBtn);

                    newRow.appendChild(col11);
                    newRow.appendChild(col1);

                    wrapper.appendChild(newRow);
                });

                wrapper.addEventListener('click', function (e) {
                    if (e.target.closest('.removeQuestion')) {
                        e.target.closest('.form-group.row').remove();
                    }
                });

                $('#category_id, #sub_category_id').select2({
                    allowClear: true,
                    width: '100%'
                });


            });

        </script>
    </main>

    <script>
        $(document).ready(function () {
            $('#edit_category_id').on('change', function () {
                var categoryId = $(this).val();

                if (categoryId != '') {
                    $.ajax({
                        url: '../../store/controllers/ajax/ajax_fetch_subcategories.php',
                        method: 'POST',
                        data: { category_id: categoryId },
                        success: function (data) {
                            $('#edit_sub_category_id').html(data);
                        }
                    });
                } else {
                    $('#edit_sub_category_id').html('<option value="">-- Select Subcategory Area --</option>');
                }
            });
        });




        function loadSubcategories(categoryId, selectedSubcategoryId = null) {
            if (categoryId !== '') {
                $.ajax({
                    url: '../../store/controllers/ajax/ajax_fetch_subcategories.php',
                    method: 'POST',
                    data: { category_id: categoryId },
                    success: function (data) {
                        $('#edit_sub_category_id').empty();
                        $('#edit_sub_category_id').html(data);

                        if (selectedSubcategoryId) {
                            $('#edit_sub_category_id').empty();
                            $('#edit_sub_category_id').val(selectedSubcategoryId);
                        }
                    },
                    error: function () {
                        console.error('Failed to load subcategories');
                    }
                });
            } else {
                $('#edit_sub_category_id').html('<option value="">-- Select Subcategory Area --</option>');
            }
        }
        // JS
        document.addEventListener("DOMContentLoaded", function () {
            const removeButtons = document.querySelectorAll(".remove-btn");

            removeButtons.forEach(function (button) {
                button.addEventListener("click", function (event) {
                    const userConfirmed = confirm("Are you sure you want to delete this record?");
                    if (!userConfirmed) {
                        event.preventDefault(); // Stop link from executing
                    }
                });
            });
        });

  $(document).on('click', '#submitBtn', function (e) {
            const confirmed = confirm("Are you sure you want to submit the form");
            if (!confirmed) {
                e.preventDefault(); // cancel navigation
            }
        });

    </script>

    <?php
    include '../includes/footer.php';
    ?>
</body>

</html>