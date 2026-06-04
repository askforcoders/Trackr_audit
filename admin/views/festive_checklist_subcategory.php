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
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Festive Checklist Subcategory</h1>
        </div>

        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Festive Checklist Subcategory Creation</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#menu1">Existing Festive Checklist Subcategory data</a>
            </li>
        </ul>

        <div class="tab-content" id="auditTabsContent">
            <div id='home' class='tab-pane in active'>

                <form class='form-horizontal mt-4' action='../controllers/festive_checklist_subcategoty_add.php'
                    method='post' autocomplete="off">
                    <br>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label><strong>Festive Checklist Category</strong></label>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control" name="category_id" id="category_id" required>
                                <option value="">-- Select Category Area --</option>
                                <?php
                                $sql = mysqli_query($conn, "SELECT * FROM registers WHERE status = '1' AND register_category='3'");
                                while ($sto = mysqli_fetch_assoc($sql)) {
                                    echo "<option value='" . $sto['id'] . "'>" . $sto['register_name'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- First Subcategory Row (Default) -->
                    <div id="categorySubcategoryContainer">
                        <div class="form-group row">
                            <div class="col-md-3">
                                <label><strong> Festive Checklist Subcategory</strong></label>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="sub_category[]"
                                    placeholder="Enter Subcategory" required>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-group row">
                        <div class="col-md-3"></div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-block" id="submit_subcategory" style="background-color:#dc3545; color:white;">
                                Submit
                            </button>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-block" id="addMoreBtn"
                                style="background-color:#6c757d; color:white;">
                                Add
                            </button>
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
                        <th>Created On</th>
                        <th>Edit</th>
                        <th>Action</th> 
                    </thead>

                    <tbody>

                        <?php
                        $c = 1;

                        $sql = 'SELECT * FROM `festive_checklist_subcategory` WHERE `status`="1" ORDER BY id DESC';
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                            $id = $row['id'];

                            $festive_checklist_category_id = $row['festive_checklist_category_id'];
                            $festive_checklist_category_name = singleRowFromTable($conn, "SELECT * FROM registers WHERE id='$festive_checklist_category_id' AND register_category='3'", "register_name");
                            echo '<tr>';
                            echo '<td>' . $c . '</td>';
                            echo '<td>' . $festive_checklist_category_name . '</td>';
                            echo '<td>' . $row['subcategory_name'] . '</td>';
                             echo '<td>' . dateForm($row['row_created_on']) . '</td>';
                             echo "<td>
                                <button type='button' class='btn btn-sm editBtn'
                                    data-id='{$id}'
                                    data-category-id='{$festive_checklist_category_id}'
                                    data-subcategory-name=\"" . htmlspecialchars($row['subcategory_name'], ENT_QUOTES) . "\"
                                    data-toggle='modal' data-target='#editModal'>
                                    <img src='../img/edit.png' width='25px'>
                                </button>
                            </td>";


                            echo '<td><a href="../controllers/festive_checklist_del.php?id=' . $id . '"><button type="button" id="remove_btn" class="btn btn-sm remove-btn" ><img src="../img/cancel.png" width=25px;></button></a></td>';
                           
                            $c++;
                        }
                        ?>
                    </tbody>
                </table>

            </div>


            <!-- Edit Modal -->
            <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <form action="../controllers/festive_checklist_subcategory_edit.php" method="post">
                        <input type="hidden" name="edit_id" id="edit_id">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Festive Checklist Subcategory </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="form-group ">
                                    <label>Select Category</label>
                                    <select class="form-control" name="edit_category_id" id="edit_category_id" required>
                                        <!-- <option value="">-- Select Category --</option> -->
                                        <?php
                                        $cat_sql = mysqli_query($conn, "SELECT * FROM registers WHERE status='1' AND register_category = '3'");
                                        while ($cat = mysqli_fetch_assoc($cat_sql)) {
                                            echo "<option value='{$cat['id']}'>{$cat['register_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Festive Checklist Subcategory Name</label>
                                    <input type="text" class="form-control" name="edit_subcategory_name"
                                        id="edit_subcategory_name" required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn"
                                    style="background-color:#dc3545; color:white;">Update</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


        </div>

        <script>
            // $(document).ready(function () {
            //     $('#example').DataTable();
            // });

            $(document).ready(function () {
                $('#example').DataTable();
            });


            document.getElementById('addMoreBtn').addEventListener('click', function () {
                const container = document.getElementById('categorySubcategoryContainer');

                const newRow = document.createElement('div');
                newRow.className = 'form-group row';
                newRow.innerHTML = `
        <div class="col-md-3">
           <lable><b> Subcategory</b></lable>
        </div>
        <div class="col-md-6">
            <input type="text" class="form-control" name="sub_category[]" placeholder="Enter Subcategory">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-sm removeRowBtn">
            <img src="../img/cancel.png" width="25px">
            </button>
          </div>`;
                container.appendChild(newRow);
            });

            document.getElementById('categorySubcategoryContainer').addEventListener('click', function (e) {
                const removeBtn = e.target.closest('.removeRowBtn');
                if (removeBtn) {
                    removeBtn.closest('.form-group.row').remove();
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                const editButtons = document.querySelectorAll('.editBtn');
                editButtons.forEach(btn => {
                    btn.addEventListener('click', function () {
                        const id = this.getAttribute('data-id');
                        const categoryId = this.getAttribute('data-category-id');
                        const subcatName = this.getAttribute('data-subcategory-name');
                        console.log(categoryId);
                         $('#edit_category_id').select2({ allowClear: true, width: '100%' });
                         $("#edit_category_id").val(categoryId).trigger('change');
                        // $("#edit_category_id").val(categoryId);
                        document.getElementById('edit_id').value = id;
                        // document.getElementById('edit_category_id').value = categoryId;
                        document.getElementById('edit_subcategory_name').value = subcatName;
                    });
                });

                $('#category_id').select2({
                    allowClear: true,
                    width: '100%'
                });

                // $('#edit_category_id').select2({
                //     allowClear: true,
                //     width: '100%'
                // });

            });


            $(document).on('click', '#submit_subcategory', function (e) {
                    const confirmed = confirm("Are you sure you want to submit the form");
                    if (!confirmed) {
                        e.preventDefault(); // cancel navigation
                    }
                });
        </script>

    </main>
</body>

</html>